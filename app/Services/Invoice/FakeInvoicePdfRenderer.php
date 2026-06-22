<?php

declare(strict_types=1);

namespace App\Services\Invoice;

use App\Models\Invoice;

/**
 * Test/CI renderer — returns deterministic minimal PDF bytes without invoking
 * Dompdf, so the suite never depends on the HTML→PDF engine (AGENTS.md testing).
 */
class FakeInvoicePdfRenderer implements InvoicePdfRenderer
{
    public function render(Invoice $invoice): string
    {
        return "%PDF-1.4 fake invoice {$invoice->number}\n%%EOF";
    }
}
