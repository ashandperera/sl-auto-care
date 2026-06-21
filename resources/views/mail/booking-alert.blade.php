@php
    $servicesList = $booking->items->pluck('name_snapshot')->implode(', ');
@endphp
<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>New Booking {{ $booking->reference }}</title></head>
<body style="font-family:Arial,Helvetica,sans-serif;color:#1a1a1a;background:#f7f8fa;padding:16px;">
    <div style="max-width:640px;margin:auto;background:#fff;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;">
        <div style="background:#0d1b3d;color:#fff;padding:16px 24px;">
            <h1 style="margin:0;font-size:18px;color:#d4a017;">New Booking Request</h1>
            <p style="margin:4px 0 0;font-size:14px;">Reference: <strong>{{ $booking->reference }}</strong></p>
        </div>
        <table style="width:100%;border-collapse:collapse;font-size:14px;">
            <tbody>
                @php
                    $rows = [
                        'Submitted at' => $booking->created_at?->timezone(config('business.timezone'))->format('j M Y, g:i A'),
                        'Customer' => $booking->customer_name,
                        'Phone' => $booking->customer_phone_display,
                        'Email' => $booking->customer_email ?: '—',
                        'Vehicle' => trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')).' / '.ucfirst($booking->vehicle_type),
                        'Registration' => $booking->vehicle_registration_display ?: '—',
                        'Services' => $servicesList,
                        'Preferred date' => $booking->preferred_date?->format('j M Y'),
                        'Preferred time' => $booking->preferred_time_label,
                        'Notes' => $booking->notes ?: '—',
                        'Privacy consent' => $booking->privacy_consent ? 'Yes' : 'No',
                        'Marketing consent' => $booking->marketing_consent ? 'Yes' : 'No',
                    ];
                @endphp
                @foreach($rows as $label => $value)
                    <tr style="border-bottom:1px solid #f0f0f0;">
                        <td style="padding:10px 24px;color:#6b7280;width:160px;vertical-align:top;">{{ $label }}</td>
                        <td style="padding:10px 24px;">{{ $value }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="padding:20px 24px;">
            <a href="{{ route('staff.bookings.show', $booking->reference) }}"
               style="background:#d4a017;color:#0d1b3d;text-decoration:none;padding:10px 18px;border-radius:6px;font-weight:bold;">
               Open booking
            </a>
        </div>
    </div>
</body>
</html>
