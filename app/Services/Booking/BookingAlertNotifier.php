<?php

declare(strict_types=1);

namespace App\Services\Booking;

use App\Mail\StaffBookingAlertMail;
use App\Models\Booking;
use App\Models\MailLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends the new-booking alert to the official address AFTER the booking commits
 * (spec §22/§23). A mail failure must never lose the booking: it is logged and
 * surfaced via mail_logs / system health, and the customer still sees success.
 */
class BookingAlertNotifier
{
    public function send(Booking $booking): MailLog
    {
        $recipient = (string) config('business.booking_alert_to');
        $subject = sprintf(
            '[New Booking] %s - %s - %s',
            $booking->reference,
            $booking->customer_name,
            $booking->preferred_date?->format('j M Y'),
        );

        $log = MailLog::create([
            'booking_id' => $booking->id,
            'mailable' => StaffBookingAlertMail::class,
            'recipient' => $recipient,
            'subject' => $subject,
            'status' => 'queued',
        ]);

        try {
            Mail::to($recipient)->send(new StaffBookingAlertMail($booking));
            $log->update(['status' => 'sent', 'sent_at' => now()]);
        } catch (Throwable $e) {
            $log->update(['status' => 'failed', 'error' => $e->getMessage()]);
            Log::error('Booking alert email failed', [
                'booking_reference' => $booking->reference,
                'error' => $e->getMessage(),
            ]);
        }

        return $log;
    }
}
