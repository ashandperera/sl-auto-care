<?php

declare(strict_types=1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Always safe & production-ready: settings keys, owner-confirmed business
        // content, and the real service catalogue (idempotent).
        $this->call([
            SettingsSeeder::class,
            BusinessContentSeeder::class,
            ServiceSeeder::class,
        ]);

        // Development-only sample bookings. NEVER seeds real customer data or a
        // predictable Super Admin (those are created via Artisan commands).
        if (! app()->environment('production')) {
            $this->call(DevBookingSeeder::class);
        }
    }
}
