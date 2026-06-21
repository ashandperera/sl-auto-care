<?php

declare(strict_types=1);

namespace App\Services\Settings;

use App\Models\ApplicationSetting;
use Illuminate\Support\Facades\Cache;

/**
 * Typed, cached access to owner-manageable business settings (spec §60).
 * Defaults are provided here so the application is usable before the owner has
 * confirmed real values; unconfirmed values are flagged is_placeholder=true and
 * surfaced in non-production seed data / docs/OPEN_BUSINESS_VALUES.md.
 */
class SettingService
{
    private const CACHE_KEY = 'application_settings.all';

    /** @var array<string, array{type:string, default:mixed, group:string, label:string}> */
    public const DEFINITIONS = [
        // --- Business identity & contact (confirmed from owner brochure/profile) ---
        'business.name' => ['type' => 'string', 'default' => 'S&L Auto Care', 'group' => 'business', 'label' => 'Business name'],
        'business.tagline' => ['type' => 'string', 'default' => 'We Take Care of Your Vehicle', 'group' => 'business', 'label' => 'Tagline'],
        'business.address' => ['type' => 'text', 'default' => "S&L Auto Care\n329/3 Makola Road,\nKiribathgoda 11850,\nMakola, Sri Lanka", 'group' => 'business', 'label' => 'Workshop address'],
        'business.phone' => ['type' => 'string', 'default' => '+94 11 442 2699', 'group' => 'business', 'label' => 'Primary phone (landline)'],
        'business.whatsapp' => ['type' => 'string', 'default' => '+94 77 370 0499', 'group' => 'business', 'label' => 'WhatsApp / mobile number'],
        'business.email' => ['type' => 'email', 'default' => 'sandlautocare@outlook.com', 'group' => 'business', 'label' => 'Official email'],
        'business.map_lat' => ['type' => 'string', 'default' => '6.9786272', 'group' => 'business', 'label' => 'Map latitude'],
        'business.map_lng' => ['type' => 'string', 'default' => '79.9380936', 'group' => 'business', 'label' => 'Map longitude'],
        'business.map_url' => ['type' => 'url', 'default' => 'https://www.google.com/maps/search/?api=1&query=6.9786272,79.9380936', 'group' => 'business', 'label' => 'Google Maps URL'],
        'business.map_embed_url' => ['type' => 'url', 'default' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4697.652069909496!2d79.9380936!3d6.9786272!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3ae25751bd728837%3A0x88d3df88dc85a6e9!2sS%20and%20L%20Auto%20Care!5e1!3m2!1sen!2slk!4v1782076882306!5m2!1sen!2slk', 'group' => 'business', 'label' => 'Map embed URL'],
        'business.landmark' => ['type' => 'string', 'default' => 'Munasinghe Mahal, near Thambiligasmulla Junction (between Makola, Thambiligasmulla and Kiribathgoda)', 'group' => 'business', 'label' => 'Nearby landmark'],
        'business.directions' => ['type' => 'text', 'default' => 'We are on Makola Road (Munasinghe Mahal), near Thambiligasmulla Junction, between Makola and Kiribathgoda.', 'group' => 'business', 'label' => 'Written directions'],
        'business.parking' => ['type' => 'text', 'default' => '', 'group' => 'business', 'label' => 'Parking / drop-off'],
        'business.hours' => ['type' => 'text', 'default' => 'Monday – Sunday: 8:00 AM – 6:00 PM', 'group' => 'business', 'label' => 'Opening hours'],
        'business.holiday_notice' => ['type' => 'text', 'default' => '', 'group' => 'business', 'label' => 'Holiday notice'],
        'business.areas_served' => ['type' => 'text', 'default' => 'Makola, Kiribathgoda, Gonawala, Kelaniya, Kadawatha, Ragama, Wattala, Ja-Ela and Colombo suburbs', 'group' => 'business', 'label' => 'Areas served'],

        // --- Social ---
        'social.facebook' => ['type' => 'url', 'default' => 'https://www.facebook.com/sandlautocare/', 'group' => 'social', 'label' => 'Facebook URL'],
        'social.instagram' => ['type' => 'url', 'default' => 'https://www.instagram.com/sandlautocare/', 'group' => 'social', 'label' => 'Instagram URL'],

        // --- SEO defaults ---
        'seo.default_title' => ['type' => 'string', 'default' => 'S&L Auto Care — Vehicle Detailing & Auto Care in Makola, Kiribathgoda', 'group' => 'seo', 'label' => 'Default SEO title'],
        'seo.default_description' => ['type' => 'text', 'default' => 'S&L Auto Care offers vehicle detailing, paint protection, oil & lubrication, mechanical, electrical and diagnostic services in Makola, Kiribathgoda, Sri Lanka.', 'group' => 'seo', 'label' => 'Default SEO description'],

        // --- Booking rules (Phase 2 mostly; safe defaults) ---
        'booking.ready_requires_role' => ['type' => 'string', 'default' => 'cashier', 'group' => 'booking', 'label' => 'Who may mark ready (cashier|admin) — owner decision'],
        'booking.terms_notice' => ['type' => 'text', 'default' => 'Your requested date and time are not confirmed until the S&L Auto Care team contacts you.', 'group' => 'booking', 'label' => 'Booking notice'],

        // --- Legal ---
        'legal.version' => ['type' => 'string', 'default' => '1', 'group' => 'legal', 'label' => 'Legal copy version'],
        'consent.marketing_wording' => ['type' => 'text', 'default' => '[PLACEHOLDER — REQUIRES BUSINESS / LEGAL APPROVAL] I agree to receive occasional service offers and updates.', 'group' => 'consent', 'label' => 'Marketing consent wording'],
    ];

    /**
     * @return array<string, ApplicationSetting>
     */
    private function all(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            return ApplicationSetting::all()->keyBy('key')->all();
        });
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $row = $this->all()[$key] ?? null;

        if ($row instanceof ApplicationSetting) {
            return $row->typedValue();
        }

        if (array_key_exists($key, self::DEFINITIONS)) {
            return self::DEFINITIONS[$key]['default'];
        }

        return $default;
    }

    public function isPlaceholder(string $key): bool
    {
        $row = $this->all()[$key] ?? null;

        return $row instanceof ApplicationSetting ? $row->is_placeholder : true;
    }

    public function set(string $key, mixed $value, ?string $type = null): ApplicationSetting
    {
        $definition = self::DEFINITIONS[$key] ?? null;
        $resolvedType = $type ?? ($definition['type'] ?? 'string');

        $stored = match ($resolvedType) {
            'bool' => $value ? '1' : '0',
            'json' => json_encode($value),
            default => $value === null ? null : (string) $value,
        };

        $setting = ApplicationSetting::updateOrCreate(
            ['key' => $key],
            [
                'group' => $definition['group'] ?? 'general',
                'type' => $resolvedType,
                'value' => $stored,
                'label' => $definition['label'] ?? $key,
                'is_placeholder' => false,
            ],
        );

        $this->flush();

        return $setting;
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
