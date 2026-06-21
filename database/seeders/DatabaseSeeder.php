<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Always safe — only inserts missing setting keys (placeholders flagged).
        $this->call(SettingsSeeder::class);

        // Development-only sample data. NEVER seeds real customer data or a
        // predictable Super Admin (those are created via Artisan commands).
        if (! app()->environment('production')) {
            $this->call([
                ServiceSeeder::class,
                DevBookingSeeder::class,
            ]);
        }
    }
}
