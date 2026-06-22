<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardRenderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.phase_two' => true, 'features.staff_accounts' => true]);
    }

    public function test_dashboard_renders_with_stats_for_admin(): void
    {
        $admin = User::factory()->admin()->create();
        Booking::factory()->create(['status' => BookingStatus::Requested]);
        Booking::factory()->status(BookingStatus::InProgress)->create();

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee('New requests')
            ->assertSee('Needs attention');
    }

    public function test_dashboard_renders_for_cashier(): void
    {
        $cashier = User::factory()->cashier()->create();

        $this->actingAs($cashier)->get('/admin')
            ->assertOk()
            ->assertSee('Quick actions');
    }
}
