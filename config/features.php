<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Feature Flags
|--------------------------------------------------------------------------
|
| Phase 2 functionality is built but gated behind these flags. A feature is
| only truly "available" when its flag is enabled AND the user is authorised
| AND any required external configuration is valid (see FeatureService and the
| `feature` middleware). Disabled routes must not appear in navigation.
|
*/

return [
    'phase_two' => env('FEATURE_PHASE_TWO', false),
    'customer_accounts' => env('FEATURE_CUSTOMER_ACCOUNTS', false),
    'staff_accounts' => env('FEATURE_STAFF_ACCOUNTS', false),
    'invoices' => env('FEATURE_INVOICES', false),
    'loyalty' => env('FEATURE_LOYALTY', false),
    'whatsapp' => env('FEATURE_WHATSAPP', false),
    'campaigns' => env('FEATURE_CAMPAIGNS', false),
    'content_management' => env('FEATURE_CONTENT_MANAGEMENT', false),
];
