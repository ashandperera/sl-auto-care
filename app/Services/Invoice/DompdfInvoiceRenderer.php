<?php

declare(strict_types=1);

namespace App\Services\Invoice;

use App\Models\Invoice;
use App\Services\Settings\SettingService;
use Barryvdh\DomPDF\Facade\Pdf;

class DompdfInvoiceRenderer implements InvoicePdfRenderer
{
    public function render(Invoice $invoice): string
    {
        $invoice->loadMissing('items');

        return Pdf::loadView('invoices.pdf', [
            'invoice' => $invoice,
            'settings' => app(SettingService::class),
        ])->setPaper('a4')->output();
    }
}
