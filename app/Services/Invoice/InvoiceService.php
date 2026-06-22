<?php

declare(strict_types=1);

namespace App\Services\Invoice;

use App\Enums\InvoiceStatus;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\User;
use App\Services\Booking\ReferenceGenerator;
use App\Services\Loyalty\LoyaltyService;
use App\Services\Notification\CustomerNotifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Owns invoice integrity (spec §15, §41). All multi-row work runs in a
 * transaction; totals are derived from line items in integer minor units (never
 * floats, D-011); the PDF is rendered through the InvoicePdfRenderer interface
 * and written to PRIVATE storage.
 */
class InvoiceService
{
    public const DISK = 'local';

    public function __construct(
        private readonly ReferenceGenerator $references,
        private readonly InvoicePdfRenderer $renderer,
        private readonly CustomerNotifier $notifier,
    ) {}

    /**
     * Create a draft invoice for a booking, snapshotting customer/vehicle details
     * and seeding line items from the booking's priced services.
     */
    public function createForBooking(Booking $booking, User $actor): Invoice
    {
        return DB::transaction(function () use ($booking, $actor) {
            $booking->loadMissing('items');

            $invoice = Invoice::create([
                'number' => $this->references->nextInvoiceNumber(),
                'booking_id' => $booking->id,
                'created_by' => $actor->id,
                'status' => InvoiceStatus::Draft,
                'customer_name' => $booking->customer_name,
                'customer_phone_display' => $booking->customer_phone_display,
                'customer_email' => $booking->customer_email,
                'vehicle_label' => trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')) ?: null,
                'currency' => (string) config('business.currency', 'LKR'),
            ]);

            foreach ($booking->items as $item) {
                $unit = (int) ($item->price_snapshot_minor ?? 0);
                $invoice->items()->create([
                    'description' => $item->name_snapshot,
                    'quantity' => 1,
                    'unit_price_minor' => $unit,
                    'line_total_minor' => $unit,
                    'currency' => $item->currency_snapshot ?? $invoice->currency,
                ]);
            }

            return $this->recalculate($invoice);
        });
    }

    /** Recompute subtotal/total from line items. discount/tax are set externally. */
    public function recalculate(Invoice $invoice): Invoice
    {
        $invoice->loadMissing('items');
        $subtotal = (int) $invoice->items->sum('line_total_minor');

        $invoice->subtotal_minor = $subtotal;
        $invoice->total_minor = max(0, $subtotal - $invoice->discount_minor + $invoice->tax_minor);
        $invoice->save();

        return $invoice;
    }

    /**
     * Finalise a draft: render the PDF, store it privately and mark issued. Only
     * draft invoices may be issued.
     */
    public function issue(Invoice $invoice): Invoice
    {
        if (! $invoice->status->isEditable()) {
            throw new RuntimeException('Only a draft invoice can be issued.');
        }

        DB::transaction(function () use ($invoice) {
            $this->recalculate($invoice);

            $bytes = $this->renderer->render($invoice);
            $path = "invoices/{$invoice->number}.pdf";
            Storage::disk(self::DISK)->put($path, $bytes);

            $invoice->forceFill([
                'status' => InvoiceStatus::Issued,
                'pdf_path' => $path,
                'issued_at' => now(),
            ])->save();
        });

        // After commit: email the invoice (idempotent, failure-tolerant).
        $this->notifier->notifyInvoiceIssued($invoice);

        return $invoice;
    }

    public function markPaid(Invoice $invoice): Invoice
    {
        if ($invoice->status !== InvoiceStatus::Issued) {
            throw new RuntimeException('Only an issued invoice can be marked paid.');
        }

        $invoice->forceFill(['status' => InvoiceStatus::Paid, 'paid_at' => now()])->save();

        // Award loyalty points (idempotent + flag-gated inside the service).
        app(LoyaltyService::class)->awardForPaidInvoice($invoice);

        return $invoice;
    }

    public function void(Invoice $invoice): Invoice
    {
        if ($invoice->status === InvoiceStatus::Paid) {
            throw new RuntimeException('A paid invoice cannot be voided.');
        }

        $invoice->forceFill(['status' => InvoiceStatus::Void])->save();

        return $invoice;
    }
}
