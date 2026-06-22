<?php

declare(strict_types=1);

namespace App\Services\Notification;

use App\Mail\BookingReadyMail;
use App\Mail\InvoiceIssuedMail;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\NotificationLog;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends customer-facing notifications idempotently (spec §41). Each notification
 * has a stable dedupe key; if a log row already records a successful send the
 * call is a no-op, so retries and repeated transitions never double-notify.
 */
class CustomerNotifier
{
    /**
     * Notify the customer that their vehicle is ready for collection. Safe to call
     * multiple times — sends at most once per booking. A delivery failure is
     * recorded and swallowed so it never breaks the status transition.
     */
    public function notifyCompletedReady(Booking $booking): void
    {
        $dedupeKey = "completed_ready:{$booking->id}";

        if (NotificationLog::where('dedupe_key', $dedupeKey)->where('status', 'sent')->exists()) {
            return;
        }

        $recipient = $booking->customer_email
            ?? $booking->customer?->email;

        if (! $recipient) {
            NotificationLog::firstOrCreate(
                ['dedupe_key' => $dedupeKey],
                ['booking_id' => $booking->id, 'channel' => 'email', 'type' => 'completed_ready',
                    'status' => 'skipped', 'error' => 'No email on file', 'created_at' => now()],
            );

            return;
        }

        try {
            Mail::to($recipient)->send(new BookingReadyMail($booking));

            NotificationLog::updateOrCreate(
                ['dedupe_key' => $dedupeKey],
                ['booking_id' => $booking->id, 'channel' => 'email', 'type' => 'completed_ready',
                    'recipient' => $recipient, 'status' => 'sent', 'error' => null, 'created_at' => now()],
            );
        } catch (Throwable $e) {
            NotificationLog::updateOrCreate(
                ['dedupe_key' => $dedupeKey],
                ['booking_id' => $booking->id, 'channel' => 'email', 'type' => 'completed_ready',
                    'recipient' => $recipient, 'status' => 'failed', 'error' => substr($e->getMessage(), 0, 500),
                    'created_at' => now()],
            );
        }
    }

    /**
     * Email an issued invoice (with the PDF attached) to the customer. Idempotent
     * per invoice; a delivery failure is recorded and swallowed.
     */
    public function notifyInvoiceIssued(Invoice $invoice): void
    {
        $dedupeKey = "invoice_issued:{$invoice->id}";

        if (NotificationLog::where('dedupe_key', $dedupeKey)->where('status', 'sent')->exists()) {
            return;
        }

        $recipient = $invoice->customer_email;

        if (! $recipient) {
            NotificationLog::firstOrCreate(
                ['dedupe_key' => $dedupeKey],
                ['booking_id' => $invoice->booking_id, 'channel' => 'email', 'type' => 'invoice_issued',
                    'status' => 'skipped', 'error' => 'No email on file', 'created_at' => now()],
            );

            return;
        }

        try {
            Mail::to($recipient)->send(new InvoiceIssuedMail($invoice));

            NotificationLog::updateOrCreate(
                ['dedupe_key' => $dedupeKey],
                ['booking_id' => $invoice->booking_id, 'channel' => 'email', 'type' => 'invoice_issued',
                    'recipient' => $recipient, 'status' => 'sent', 'error' => null, 'created_at' => now()],
            );
        } catch (Throwable $e) {
            NotificationLog::updateOrCreate(
                ['dedupe_key' => $dedupeKey],
                ['booking_id' => $invoice->booking_id, 'channel' => 'email', 'type' => 'invoice_issued',
                    'recipient' => $recipient, 'status' => 'failed', 'error' => substr($e->getMessage(), 0, 500),
                    'created_at' => now()],
            );
        }
    }
}
