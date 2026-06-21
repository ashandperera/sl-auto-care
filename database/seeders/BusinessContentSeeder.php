<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Services\Settings\SettingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Applies the owner-confirmed business contact/identity values (from the S&L Auto
 * Care brochure & business profile) to the settings table, marking them as
 * confirmed (is_placeholder = false). Idempotent and production-safe. Values that
 * remain genuinely open (exact map pin, prices, loyalty rules, marketing consent
 * wording) are intentionally NOT forced here — see OPEN_BUSINESS_VALUES.md.
 */
class BusinessContentSeeder extends Seeder
{
    public function run(): void
    {
        /** @var SettingService $settings */
        $settings = app(SettingService::class);

        $confirmedKeys = [
            'business.name', 'business.tagline', 'business.address', 'business.phone',
            'business.whatsapp', 'business.email', 'business.map_url', 'business.map_lat',
            'business.map_lng', 'business.map_embed_url', 'business.landmark',
            'business.directions', 'business.hours', 'business.areas_served',
            'social.facebook', 'social.instagram',
            'seo.default_title', 'seo.default_description',
        ];

        foreach ($confirmedKeys as $key) {
            $default = SettingService::DEFINITIONS[$key]['default'] ?? null;
            if ($default !== null && ! Str::contains((string) $default, 'PLACEHOLDER')) {
                $settings->set($key, $default);
            }
        }

        $settings->flush();
    }
}
