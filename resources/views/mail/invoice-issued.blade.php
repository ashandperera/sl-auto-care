<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Invoice {{ $invoice->number }}</title></head>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;background:#f7f8fa;padding:16px;">
    <div style="max-width:560px;margin:auto;background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;">
        <div style="background:#0d1b3d;color:#fff;padding:16px 24px;">
            <h1 style="margin:0;font-size:18px;color:#d4a017;">Invoice {{ $invoice->number }}</h1>
        </div>
        <div style="padding:24px;font-size:14px;">
            <p style="margin:0 0 12px;">Hi {{ $invoice->customer_name }},</p>
            <p style="margin:0 0 12px;">Please find your invoice attached. The total due is
                <strong>{{ $invoice->total()->format() }}</strong>.</p>
            <p style="margin:0;color:#6b7280;">Thank you for choosing S&amp;L Auto Care.</p>
        </div>
    </div>
</body>
</html>
