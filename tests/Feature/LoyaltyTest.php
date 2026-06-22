<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\User;
use App\Services\Invoice\InvoiceService;
use App\Services\Loyalty\LoyaltyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LoyaltyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['features.loyalty' => true]);
    }

    public function test_balance_is_sum_of_ledger(): void
    {
        $user = User::factory()->role(UserRole::Customer)->create();
        $service = app(LoyaltyService::class);

        $service->earn($user, 100, 'Welcome');
        $service->redeem($user, 30, 'Discount');

        $this->assertSame(70, $service->balance($user));
    }

    public function test_redeem_beyond_balance_is_blocked(): void
    {
        $user = User::factory()->role(UserRole::Customer)->create();
        $service = app(LoyaltyService::class);
        $service->earn($user, 10, 'Welcome');

        $this->expectException(\RuntimeException::class);
        $service->redeem($user, 50, 'Too much');
    }

    public function test_paying_invoice_awards_points_once(): void
    {
        Storage::fake('local');
        Mail::fake();
        config(['features.staff_accounts' => true, 'features.phase_two' => true]);

        $customer = User::factory()->role(UserRole::Customer)->create(['email' => 'buyer@example.com']);
        $booking = Booking::factory()->status(BookingStatus::CompletedReady)->create([
            'user_id' => $customer->id, 'customer_email' => 'buyer@example.com',
        ]);
        $booking->items()->create([
            'name_snapshot' => 'Full Detail', 'pricing_type_snapshot' => 'fixed',
            'price_snapshot_minor' => 5000000, 'currency_snapshot' => 'LKR', // LKR 50,000
        ]);

        $cashier = User::factory()->role(UserRole::Cashier)->create();
        $service = app(InvoiceService::class);
        $invoice = $service->markPaid($service->issue($service->createForBooking($booking, $cashier)));

        // 50,000 rupees ÷ 100 rupees/point = 500 points
        $this->assertSame(500, app(LoyaltyService::class)->balance($customer));

        // Re-running markPaid logic must not double-award (idempotent dedupe).
        app(LoyaltyService::class)->awardForPaidInvoice($invoice);
        $this->assertSame(500, app(LoyaltyService::class)->balance($customer));
    }

    public function test_no_points_when_feature_disabled(): void
    {
        config(['features.loyalty' => false]);
        $customer = User::factory()->role(UserRole::Customer)->create(['email' => 'x@example.com']);
        $invoice = Invoice::create([
            'number' => 'INV-2026-000999', 'status' => 'paid', 'customer_name' => 'X',
            'customer_email' => 'x@example.com', 'total_minor' => 5000000, 'currency' => 'LKR',
        ]);

        $this->assertNull(app(LoyaltyService::class)->awardForPaidInvoice($invoice));
        $this->assertSame(0, app(LoyaltyService::class)->balance($customer));
    }
}
