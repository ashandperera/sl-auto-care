<?php

declare(strict_types=1);

namespace App\Services\Invoice;

use App\Models\Invoice;

/**
 * Renders an invoice to raw PDF bytes. Behind an interface (D-009) so tests use
 * a Fake and never invoke the real renderer. The Dompdf implementation is the
 * production binding (D-013).
 */
interface InvoicePdfRenderer
{
    public function render(Invoice $invoice): string;
}
