Hi {{ $invoice->customer_name }},

Please find your invoice {{ $invoice->number }} attached.
Total due: {{ $invoice->total()->format() }}.

Thank you for choosing S&L Auto Care.
