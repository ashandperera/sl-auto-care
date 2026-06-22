<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Verification code</title></head>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;background:#f7f8fa;padding:16px;">
    <div style="max-width:480px;margin:auto;background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;">
        <div style="background:#0d1b3d;color:#fff;padding:16px 24px;">
            <h1 style="margin:0;font-size:18px;color:#d4a017;">S&amp;L Auto Care</h1>
        </div>
        <div style="padding:24px;">
            <p style="margin:0 0 12px;font-size:14px;">Use this code to sign in:</p>
            <p style="margin:0 0 16px;font-size:32px;font-weight:bold;letter-spacing:6px;color:#0d1b3d;">{{ $code }}</p>
            <p style="margin:0;font-size:13px;color:#6b7280;">
                This code expires in {{ $ttlMinutes }} minutes. If you didn't request it, you can ignore this email.
                Never share this code with anyone.
            </p>
        </div>
    </div>
</body>
</html>
