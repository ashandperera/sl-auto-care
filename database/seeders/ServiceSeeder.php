<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PricingType;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * DEVELOPMENT-ONLY sample services. The final service list, descriptions,
 * durations and price display rules are UNCONFIRMED (OPEN_BUSINESS_VALUES.md).
 * Prices are illustrative placeholders, not real S&L Auto Care prices.
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $catalogue = [
            'Detailing' => [
                ['Full Exterior Detailing', PricingType::StartingFrom, 1200000, 180],
                ['Interior Deep Clean', PricingType::StartingFrom, 850000, 120],
                ['Full Detailing Package', PricingType::Fixed, 2500000, 300],
            ],
            'Paint Protection' => [
                ['Ceramic Coating', PricingType::Enquiry, null, 480],
                ['Paint Sealant', PricingType::StartingFrom, 1800000, 240],
            ],
            'Interior Care' => [
                ['Leather Care & Conditioning', PricingType::Fixed, 650000, 90],
                ['Odour Removal Treatment', PricingType::Fixed, 450000, 60],
            ],
            'Maintenance & Wash' => [
                ['Premium Hand Wash', PricingType::Fixed, 150000, 45],
                ['Engine Bay Cleaning', PricingType::Fixed, 350000, 60],
            ],
        ];

        $order = 0;
        foreach ($catalogue as $categoryName => $services) {
            $category = ServiceCategory::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'display_order' => $order++, 'active' => true],
            );

            $sOrder = 0;
            foreach ($services as [$name, $pricing, $priceMinor, $duration]) {
                Service::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'service_category_id' => $category->id,
                        'name' => $name,
                        'short_description' => "[DEV SAMPLE] {$name} — illustrative description.",
                        'full_description' => "[DEV SAMPLE] Detailed description of {$name}. Replace with confirmed copy before launch.",
                        'pricing_type' => $pricing,
                        'price_minor' => $priceMinor,
                        'currency' => 'LKR',
                        'estimated_duration_minutes' => $duration,
                        'active' => true,
                        'featured' => $sOrder === 0,
                        'display_order' => $sOrder++,
                        'seo_title' => "{$name} — S&L Auto Care",
                        'seo_description' => "[DEV SAMPLE] {$name} at S&L Auto Care, Makola.",
                    ],
                );
            }
        }
    }
}
