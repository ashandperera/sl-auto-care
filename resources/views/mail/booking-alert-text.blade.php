NEW BOOKING REQUEST
Reference: {{ $booking->reference }}

Submitted at: {{ $booking->created_at?->timezone(config('business.timezone'))->format('j M Y, g:i A') }}
Customer: {{ $booking->customer_name }}
Phone: {{ $booking->customer_phone_display }}
Email: {{ $booking->customer_email ?: '—' }}
Vehicle: {{ trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')) }} / {{ ucfirst($booking->vehicle_type) }}
Registration: {{ $booking->vehicle_registration_display ?: '—' }}
Services: {{ $booking->items->pluck('name_snapshot')->implode(', ') }}
Preferred date: {{ $booking->preferred_date?->format('j M Y') }}
Preferred time: {{ $booking->preferred_time_label }}
Notes: {{ $booking->notes ?: '—' }}
Privacy consent: {{ $booking->privacy_consent ? 'Yes' : 'No' }}
Marketing consent: {{ $booking->marketing_consent ? 'Yes' : 'No' }}

Open booking: {{ route('staff.bookings.show', $booking->reference) }}
