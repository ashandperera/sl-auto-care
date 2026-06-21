<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Business Configuration (non-secret defaults)
|--------------------------------------------------------------------------
|
| These are framework-level defaults. Owner-manageable business values (address,
| phone, hours, prices, loyalty rules, etc.) live in the `application_settings`
| table via SettingService — NOT here. Secrets live in `.env`. See
| docs/OPEN_BUSINESS_VALUES.md for the list of values awaiting owner confirmation.
|
*/

return [
    'currency' => env('BUSINESS_CURRENCY', 'LKR'),
    'currency_minor_digits' => 2, // LKR uses 2 minor digits (cents)
    'timezone' => env('BUSINESS_TIMEZONE', 'Asia/Colombo'),

    // Booking public reference: SL-YYYY-NNNNNN
    'reference_prefix' => 'SL',

    // Phase 1 fixed staff viewer credential (hash + username from env).
    'booking_viewer' => [
        'username' => env('BOOKING_VIEWER_USERNAME', 'sl_booking_viewer'),
        'password_hash' => env('BOOKING_VIEWER_PASSWORD_HASH', ''),
        'session_timeout_minutes' => (int) env('BOOKING_VIEWER_SESSION_TIMEOUT', 30),
    ],

    'booking_alert_to' => env('BOOKING_ALERT_TO', 'official@yourdomain.com'),

    // System-email throttling (confirm hard limit with host — never invent it).
    'email_limits' => [
        'hourly_soft' => env('SYSTEM_EMAIL_HOURLY_SOFT_LIMIT') !== null
            ? (int) env('SYSTEM_EMAIL_HOURLY_SOFT_LIMIT')
            : null,
        'hourly_hard' => env('SYSTEM_EMAIL_HOURLY_HARD_LIMIT') !== null
            ? (int) env('SYSTEM_EMAIL_HOURLY_HARD_LIMIT')
            : null,
    ],

    // Role-based session inactivity timeouts (minutes). Configurable, not hardcoded.
    'session_timeouts' => [
        'customer' => 120,
        'cashier' => 60,
        'admin' => 30,
        'super_admin' => 20,
    ],
];
