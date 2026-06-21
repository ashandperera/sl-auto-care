<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\ApplicationSetting;
use App\Services\Settings\SettingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeds owner-manageable settings from SettingService::DEFINITIONS. Values that
 * are still placeholders (unconfirmed business data, see OPEN_BUSINESS_VALUES.md)
 * are flagged is_placeholder=true so the admin UI and reports can surface them.
 * Safe to run in production (only inserts missing keys).
 */
class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SettingService::DEFINITIONS as $key => $def) {
            $isPlaceholder = is_string($def['default']) && Str::contains($def['default'], 'PLACEHOLDER');

            ApplicationSetting::firstOrCreate(
                ['key' => $key],
                [
                    'group' => $def['group'],
                    'type' => $def['type'],
                    'value' => is_bool($def['default']) ? ($def['default'] ? '1' : '0') : (string) $def['default'],
                    'label' => $def['label'],
                    'is_placeholder' => $isPlaceholder,
                ],
            );
        }

        app(SettingService::class)->flush();
    }
}
