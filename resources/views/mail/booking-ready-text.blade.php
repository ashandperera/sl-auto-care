Hi {{ $booking->customer_name }},

Good news — the work on your {{ trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')) ?: 'vehicle' }} is complete and it's ready for collection.

Booking reference: {{ $booking->reference }}

Please bring your reference when collecting. Thank you for choosing S&L Auto Care.
