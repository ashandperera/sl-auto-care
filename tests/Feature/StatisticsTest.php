<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\InvoiceStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\User;
use App\Services\Statistics\StatisticsService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.phase_two' => true, 'features.staff_accounts' => true]);
    }

    public function test_cashier_cannot_view_statistics(): void
    {
        $cashier = User::factory()->role(UserRole::Cashier)->create();

        $this->actingAs($cashier)->get('/admin/statistics')->assertForbidden();
    }

    public function test_admin_sees_statistics_page(): void
    {
        $admin = User::factory()->admin()->create();
        Booking::factory()->count(3)->create();

        $this->actingAs($admin)->get('/admin/statistics')
            ->assertOk()
            ->assertSee('Statistics')
            ->assertSee('Bookings by status');
    }

    public function test_summary_counts_and_revenue(): void
    {
        Booking::factory()->count(2)->create();
        $completed = Booking::factory()->status(BookingStatus::CompletedReady)->create(['status_changed_at' => now()]);
        User::factory()->role(UserRole::Customer)->count(2)->create();

        Invoice::create([
            'number' => 'INV-2026-000123', 'status' => InvoiceStatus::Paid, 'customer_name' => 'Payer',
            'total_minor' => 1500000, 'currency' => 'LKR', 'paid_at' => now(),
        ]);

        $summary = app(StatisticsService::class)->summary(
            CarbonImmutable::now()->subDay(),
            CarbonImmutable::now()->addDay(),
        );

        $this->assertSame(3, $summary['bookings_total']);
        $this->assertSame(1, $summary['completed_services']);
        $this->assertSame(2, $summary['new_customers']);
        $this->assertSame(1, $summary['invoices_paid']);
        $this->assertSame('LKR 15,000.00', $summary['revenue']->format());
    }
}
