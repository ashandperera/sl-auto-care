<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PricingType;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Service;
use Illuminate\Database\Seeder;

/**
 * DEVELOPMENT-ONLY sample bookings with item snapshots. Not real customer data.
 */
class DevBookingSeeder extends Seeder
{
    public function run(): void
    {
        $services = Service::query()->active()->get();
        if ($services->isEmpty()) {
            return;
        }

        Booking::factory()->count(15)->create()->each(function (Booking $booking) use ($services) {
            foreach ($services->random(rand(1, 3)) as $service) {
                BookingItem::create([
                    'booking_id' => $booking->id,
                    'service_id' => $service->id,
                    'name_snapshot' => $service->name,
                    'pricing_type_snapshot' => $service->pricing_type,
                    'price_snapshot_minor' => $service->pricing_type === PricingType::Enquiry ? null : $service->price_minor,
                    'currency_snapshot' => $service->currency,
                ]);
            }
        });
    }
}
