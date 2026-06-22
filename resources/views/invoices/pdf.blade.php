<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { color: #1f2933; font-size: 12px; margin: 0; }
        .wrap { padding: 32px 40px; }
        .head { display: flex; justify-content: space-between; border-bottom: 2px solid #0b1f3a; padding-bottom: 12px; }
        .brand { font-size: 20px; font-weight: bold; color: #0b1f3a; }
        .muted { color: #687686; }
        .num { font-size: 16px; font-weight: bold; color: #0b1f3a; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th { text-align: left; border-bottom: 1px solid #cbd2d9; padding: 6px 4px; color: #687686; font-size: 11px; }
        td { padding: 6px 4px; border-bottom: 1px solid #e4e7eb; }
        .r { text-align: right; }
        .totals { width: 240px; margin-left: auto; margin-top: 12px; }
        .totals td { border: none; padding: 3px 4px; }
        .grand { font-weight: bold; color: #0b1f3a; border-top: 1px solid #0b1f3a !important; }
        .meta { margin-top: 18px; }
        .meta td { border: none; padding: 2px 0; vertical-align: top; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="head">
        <div>
            <div class="brand">{{ $settings->get('business.name') ?? 'S&L Auto Care' }}</div>
            <div class="muted">{{ $settings->get('business.address') }}</div>
            <div class="muted">{{ $settings->get('business.phone') }}</div>
        </div>
        <div style="text-align:right">
            <div class="num">INVOICE</div>
            <div class="num">{{ $invoice->number }}</div>
            <div class="muted">{{ ($invoice->issued_at ?? now())->format('j M Y') }}</div>
        </div>
    </div>

    <table class="meta">
        <tr>
            <td style="width:50%">
                <strong>Billed to</strong><br>
                {{ $invoice->customer_name }}<br>
                {{ $invoice->customer_phone_display }}<br>
                {{ $invoice->customer_email }}
            </td>
            <td style="width:50%">
                <strong>Vehicle</strong><br>
                {{ $invoice->vehicle_label ?: '—' }}<br>
                @if($invoice->booking)<span class="muted">Booking {{ $invoice->booking->reference }}</span>@endif
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th class="r">Qty</th>
                <th class="r">Unit</th>
                <th class="r">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="r">{{ $item->quantity }}</td>
                    <td class="r">{{ $item->unitPrice()->format(false) }}</td>
                    <td class="r">{{ $item->lineTotal()->format(false) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Subtotal</td><td class="r">{{ $invoice->subtotal()->format() }}</td></tr>
        <tr><td>Discount</td><td class="r">{{ $invoice->discount()->format() }}</td></tr>
        <tr><td>Tax</td><td class="r">{{ $invoice->tax()->format() }}</td></tr>
        <tr class="grand"><td>Total</td><td class="r">{{ $invoice->total()->format() }}</td></tr>
    </table>

    @if($invoice->notes)
        <p class="muted" style="margin-top:24px">{{ $invoice->notes }}</p>
    @endif
</div>
</body>
</html>
