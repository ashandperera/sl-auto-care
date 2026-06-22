<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Exceptions\InvalidBookingTransition;
use App\Models\Booking;
use App\Models\User;
use App\Services\Booking\BookingTransitionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTransitionServiceTest extends TestCase
{
    use RefreshDatabase;

    private BookingTransitionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new BookingTransitionService;
    }

    public function test_valid_forward_transition_records_audit_row(): void
    {
        $booking = Booking::factory()->create();
        $actor = User::factory()->admin()->create();

        $this->service->transition($booking, BookingStatus::Approved, $actor);

        $this->assertSame(BookingStatus::Approved, $booking->fresh()->status);
        $this->assertNotNull($booking->fresh()->status_changed_at);
        $this->assertDatabaseHas('booking_status_transitions', [
            'booking_id' => $booking->id,
            'changed_by' => $actor->id,
            'from_status' => BookingStatus::Requested->value,
            'to_status' => BookingStatus::Approved->value,
        ]);
    }

    public function test_invalid_transition_is_rejected(): void
    {
        $booking = Booking::factory()->create(); // requested

        $this->expectException(InvalidBookingTransition::class);

        $this->service->transition($booking, BookingStatus::CollectedClosed);
    }

    public function test_cancelling_stores_reason(): void
    {
        $booking = Booking::factory()->create();

        $this->service->transition($booking, BookingStatus::Cancelled, null, 'Customer requested');

        $this->assertSame('Customer requested', $booking->fresh()->cancellation_reason);
    }

    public function test_admin_can_restore_cancelled_booking_to_requested(): void
    {
        $booking = Booking::factory()->status(BookingStatus::Cancelled)->create([
            'cancellation_reason' => 'No longer needed',
        ]);
        $admin = User::factory()->admin()->create();

        $this->service->transition($booking, BookingStatus::Requested, $admin, 'Customer rebooked');

        $fresh = $booking->fresh();
        $this->assertSame(BookingStatus::Requested, $fresh->status);
        $this->assertNull($fresh->cancellation_reason);
    }

    public function test_non_admin_cannot_restore_cancelled_booking(): void
    {
        $booking = Booking::factory()->status(BookingStatus::Cancelled)->create();
        $cashier = User::factory()->role(UserRole::Cashier)->create();

        $this->expectException(InvalidBookingTransition::class);

        $this->service->transition($booking, BookingStatus::Requested, $cashier);
    }

    public function test_assign_and_schedule(): void
    {
        $booking = Booking::factory()->create();
        $staff = User::factory()->admin()->create();
        $when = now()->addDay()->setTime(10, 30);

        $this->service->assign($booking, $staff);
        $this->service->schedule($booking, $when);

        $fresh = $booking->fresh();
        $this->assertSame($staff->id, $fresh->assigned_to);
        $this->assertEquals($when->format('Y-m-d H:i'), $fresh->scheduled_for->format('Y-m-d H:i'));
    }
}
