<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use App\Services\Audit\AuditLogger;
use App\Services\Invoice\InvoiceService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    public function __construct(private readonly InvoiceService $invoices) {}

    public function index(): View
    {
        Gate::authorize('viewAny', Invoice::class);

        $invoices = Invoice::query()
            ->with('booking')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('staff-portal.invoices.index', [
            'noindex' => true,
            'metaTitle' => 'Invoices',
            'invoices' => $invoices,
        ]);
    }

    public function storeFromBooking(Request $request, Booking $booking): RedirectResponse
    {
        Gate::authorize('create', Invoice::class);

        $invoice = $this->invoices->createForBooking($booking, $request->user());

        return redirect()
            ->route('staff-portal.invoices.show', $invoice)
            ->with('status', "Draft invoice {$invoice->number} created.");
    }

    public function show(Invoice $invoice): View
    {
        Gate::authorize('view', $invoice);

        $invoice->load(['items', 'booking', 'createdBy']);

        return view('staff-portal.invoices.show', [
            'noindex' => true,
            'metaTitle' => 'Invoice '.$invoice->number,
            'invoice' => $invoice,
        ]);
    }

    public function issue(Invoice $invoice): RedirectResponse
    {
        Gate::authorize('issue', $invoice);

        $this->invoices->issue($invoice);

        return back()->with('status', "Invoice {$invoice->number} issued.");
    }

    public function markPaid(Invoice $invoice): RedirectResponse
    {
        Gate::authorize('pay', $invoice);

        $this->invoices->markPaid($invoice);

        return back()->with('status', "Invoice {$invoice->number} marked paid.");
    }

    public function void(Invoice $invoice, AuditLogger $audit): RedirectResponse
    {
        Gate::authorize('void', $invoice);

        $this->invoices->void($invoice);

        $audit->record('invoice.void', request()->user(), ['number' => $invoice->number], Invoice::class, $invoice->id);

        return back()->with('status', "Invoice {$invoice->number} voided.");
    }

    public function download(Invoice $invoice): StreamedResponse
    {
        Gate::authorize('download', $invoice);

        abort_unless(Storage::disk(InvoiceService::DISK)->exists($invoice->pdf_path), 404);

        return Storage::disk(InvoiceService::DISK)->download(
            $invoice->pdf_path,
            "{$invoice->number}.pdf",
        );
    }
}
