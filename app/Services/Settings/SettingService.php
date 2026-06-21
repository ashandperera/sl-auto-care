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
        // --- Business identity & contact (UNCONFIRMED placeholders) ---
        'business.name' => ['type' => 'string', 'default' => 'S&L Auto Care', 'group' => 'business', 'label' => 'Business name'],
        'business.tagline' => ['type' => 'string', 'default' => 'Trusted professional vehicle care in Makola', 'group' => 'business', 'label' => 'Tagline'],
        'business.address' => ['type' => 'text', 'default' => '[PLACEHOLDER — confirm] Makola, Sri Lanka', 'group' => 'business', 'label' => 'Workshop address'],
        'business.phone' => ['type' => 'string', 'default' => '[PLACEHOLDER] +94 00 000 0000', 'group' => 'business', 'label' => 'Primary phone'],
        'business.whatsapp' => ['type' => 'string', 'default' => '[PLACEHOLDER] +94 00 000 0000', 'group' => 'business', 'label' => 'WhatsApp number'],
        'business.email' => ['type' => 'email', 'default' => 'official@yourdomain.com', 'group' => 'business', 'label' => 'Official email'],
        'business.map_lat' => ['type' => 'string', 'default' => '6.9000', 'group' => 'business', 'label' => 'Map latitude (placeholder)'],
        'business.map_lng' => ['type' => 'string', 'default' => '79.9000', 'group' => 'business', 'label' => 'Map longitude (placeholder)'],
        'business.map_url' => ['type' => 'url', 'default' => 'https://maps.google.com/?q=Makola+Sri+Lanka', 'group' => 'business', 'label' => 'Google Maps URL'],
        'business.map_embed_url' => ['type' => 'url', 'default' => '', 'group' => 'business', 'label' => 'Map embed URL (optional)'],
        'business.landmark' => ['type' => 'string', 'default' => '[PLACEHOLDER] Near landmark', 'group' => 'business', 'label' => 'Nearby landmark'],
        'business.directions' => ['type' => 'text', 'default' => '[PLACEHOLDER] Written directions to the workshop.', 'group' => 'business', 'label' => 'Written directions'],
        'business.parking' => ['type' => 'text', 'default' => '[PLACEHOLDER] Parking / drop-off instructions.', 'group' => 'business', 'label' => 'Parking / drop-off'],
        'business.hours' => ['type' => 'text', 'default' => "[PLACEHOLDER] Mon–Sat: 8:30 AM – 6:00 PM\nSun: Closed", 'group' => 'business', 'label' => 'Opening hours'],
        'business.holiday_notice' => ['type' => 'text', 'default' => '', 'group' => 'business', 'label' => 'Holiday notice'],

        // --- Social ---
        'social.facebook' => ['type' => 'url', 'default' => '', 'group' => 'social', 'label' => 'Facebook URL'],
        'social.instagram' => ['type' => 'url', 'default' => '', 'group' => 'social', 'label' => 'Instagram URL'],

        // --- SEO defaults ---
        'seo.default_title' => ['type' => 'string', 'default' => 'S&L Auto Care — Professional Vehicle Care in Makola', 'group' => 'seo', 'label' => 'Default SEO title'],
        'seo.default_description' => ['type' => 'text', 'default' => 'Detailing, protection and maintenance services with experienced workmanship and attention to detail in Makola, Sri Lanka.', 'group' => 'seo', 'label' => 'Default SEO description'],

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
