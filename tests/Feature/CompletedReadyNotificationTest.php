<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Mail\BookingReadyMail;
use App\Models\Booking;
use App\Services\Booking\BookingTransitionService;
use App\Services\Notification\CustomerNotifier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CompletedReadyNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_transition_to_completed_ready_notifies_customer(): void
    {
        Mail::fake();
        $booking = Booking::factory()->status(BookingStatus::InProgress)->create([
            'customer_email' => 'driver@example.com',
        ]);

        app(BookingTransitionService::class)->transition($booking, BookingStatus::CompletedReady);

        Mail::assertSent(BookingReadyMail::class, fn (BookingReadyMail $m) => $m->hasTo('driver@example.com'));
        $this->assertDatabaseHas('notification_logs', [
            'booking_id' => $booking->id,
            'type' => 'completed_ready',
            'status' => 'sent',
        ]);
    }

    public function test_other_transitions_do_not_notify(): void
    {
        Mail::fake();
        $booking = Booking::factory()->create(['customer_email' => 'driver@example.com']); // requested

        app(BookingTransitionService::class)->transition($booking, BookingStatus::Approved);

        Mail::assertNothingSent();
        $this->assertDatabaseCount('notification_logs', 0);
    }

    public function test_notification_is_idempotent(): void
    {
        Mail::fake();
        $booking = Booking::factory()->status(BookingStatus::CompletedReady)->create([
            'customer_email' => 'driver@example.com',
        ]);
        $notifier = app(CustomerNotifier::class);

        $notifier->notifyCompletedReady($booking);
        $notifier->notifyCompletedReady($booking);
        $notifier->notifyCompletedReady($booking);

        Mail::assertSent(BookingReadyMail::class, 1);
        $this->assertDatabaseCount('notification_logs', 1);
    }

    public function test_booking_without_email_is_logged_as_skipped(): void
    {
        Mail::fake();
        $booking = Booking::factory()->status(BookingStatus::CompletedReady)->create([
            'customer_email' => null,
            'user_id' => null,
        ]);

        app(CustomerNotifier::class)->notifyCompletedReady($booking);

        Mail::assertNothingSent();
        $this->assertDatabaseHas('notification_logs', [
            'booking_id' => $booking->id,
            'status' => 'skipped',
        ]);
    }
}
