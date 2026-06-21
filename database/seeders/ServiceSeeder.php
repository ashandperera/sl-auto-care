<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\PricingType;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Real S&L Auto Care service catalogue, taken from the owner-supplied brochure and
 * business profile. The brochure's price fields were blank, so every service is
 * "Price on enquiry" (PricingType::Enquiry) until the owner confirms pricing.
 * Idempotent (firstOrCreate by slug) and production-safe.
 */
class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // category => [order, [ [name, short, full, featured], ... ] ]
        $catalogue = [
            'Detailing Services' => [
                ['Interior Detail', 'Complete interior cleaning with shampooing of all seats and upholstery.',
                    'A complete interior cleaning with shampooing of all seats and upholstery, plus full interior vacuuming. Leather Care, Fabric Guard and Diamond-Kote Paint Sealant are available as optional add-ons.', true],
                ['Exterior Detail', 'De-oxidising, polishing and waxing of exterior paintwork.',
                    'De-oxidising, polishing and waxing of exterior paintwork, including cleaning and dressing of all rubber, vinyl and chrome surfaces.', true],
                ['Full Detail', 'Interior and exterior detailing plus underbody blasting.',
                    "Our most complete package, including:\n• Interior detailing\n• Exterior detailing\n• Underbody blasting", true],
                ['Leather Care', 'Cleaning and conditioning of natural leather interiors.',
                    'Cleaning and conditioning of natural leather interiors. An optional service available with the Interior Detail package.', false],
                ['Fabric Guard', 'Interior fabric protection against spills and stains.',
                    'Special interior fabric protection against liquid spills and stains on fabric surfaces. An optional service available with the Interior Detail or Full Detail package.', false],
                ['Diamond-Kote Paint Sealant', 'High-gloss, long-lasting protective wax coating.',
                    "Application of a special, high-gloss and long-lasting protective wax coating on the vehicle's paintwork. An optional service available with the Interior Detail or Full Detail package.", false],
            ],
            'Quick Services' => [
                ['Quick Wash', 'Pressure wash, wheel-well cleaning, tyre dressing, mat cleaning and interior vacuum.',
                    "Includes:\n• Quick wash\n• Wheel-well pressure washing\n• Tyre dressing\n• Mat cleaning\n• Interior vacuuming", true],
                ['Body Wash', 'Quick body wash with tyre dressing.',
                    'A quick body wash with tyre dressing only.', false],
                ['Quick Waxing', 'Exterior waxing, tar removal and quick wash.',
                    "Includes:\n• Exterior body waxing\n• Tar removal\n• Quick wash\n• Wheel-well pressure washing\n• Tyre dressing\n• Mat cleaning\n• Interior vacuuming", false],
                ['Quick Detail', 'Body wash, undercarriage wash, engine-bay dry clean and cabin care.',
                    "Includes:\n• Body wash\n• Undercarriage wash\n• Engine-bay dry cleaning\n• Wheel removal\n• Wheel-well pressure washing\n• Tyre dressing\n• Cabin vacuuming and fragrance\n• Dashboard and console dressing\n• Mat cleaning (up to five pieces)", true],
            ],
            'Oil & Lubrication' => [
                ['Oil & Filter Change', 'Labour charges free when oil and filters are purchased from S&L Auto Care (conditions apply).',
                    'When engine oil and filters are purchased from S&L Auto Care, they will be changed without a labour charge. Conditions apply.', true],
                ['Lube Service', 'Complete lubrication: engine oil, oil filter and cabin filter.',
                    "A total lubrication service package that includes:\n• Engine oil changing\n• Oil-filter changing\n• Cabin-filter changing or cleaning\n\nOil, additives and filters are charged separately. Labour is waived when the required oil and filters are purchased from S&L Auto Care.", false],
                ['Synthetic Oil Package (Mobil)', 'Synthetic oil service package.',
                    'Synthetic oil service package using Mobil products.', false],
            ],
            'Individual Cleaning Services' => [
                ['Dashboard & Console Cleaning', 'Cleaning of dashboard and console box.', 'Individual cleaning of the dashboard and console box surfaces.', false],
                ['Seat & Upholstery Cleaning', 'Per-seat and hood upholstery cleaning.', 'Individual cleaning of seats and hood upholstery (priced per item).', false],
                ['Floor & Boot Carpet Cleaning', 'Fabric or rexine floor and boot carpet cleaning.', 'Cleaning of floor-board and boot carpets, fabric or rexine (priced per item).', false],
                ['Engine Room Cleaning', 'Water/chemical engine-room cleaning, including hybrid & EFI-safe.',
                    'Engine room cleaning options including water, kerosene and high-pressure cleaning, normal chemical washing, full engine and engine-room greasing, and safe cleaning for hybrid and EFI vehicles (100% no transfer of electrons).', false],
                ['Undercarriage Washing', 'Undercarriage washing, with or without tyre removal.', 'Undercarriage washing without tyre removal, with optional tyre removal and per-nipple greasing.', false],
                ['Headlight Cleaning & Polishing', 'Headlight cleaning and polishing (per light).', 'Cleaning and polishing of headlights, priced per light.', false],
            ],
            'Mechanical & Technical Services' => [
                ['Engine Service', 'Full engine service.', 'Engine service carried out by experienced technicians.', false],
                ['Brake Service', 'Brake inspection and service.', 'Brake service and inspection.', false],
                ['Coolant Service', 'Coolant system service.', 'Coolant system service and replacement.', false],
                ['Fuel Injector Service', 'Fuel injector cleaning and service.', 'Fuel injector cleaning and service.', false],
                ['ATF / MTF Service', 'Automatic / manual transmission fluid service.', 'ATF/MTF transmission fluid service.', false],
                ['Diagnostics & Vehicle Scanning', 'Computerised diagnostics and vehicle scanning.', 'Diagnostic services and full vehicle scanning to identify faults.', true],
                ['EFI Engine Tune-up', 'EFI engine tuning.', 'EFI engine tune-ups for improved performance and efficiency.', false],
            ],
            'Repairs & Bodywork' => [
                ['Mechanical Repairs', 'General mechanical repairs.', 'Mechanical repairs for a wide range of vehicles.', false],
                ['Electrical Repairs', 'Auto electrical repairs.', 'Electrical repairs and fault finding.', false],
                ['Electronic Repairs', 'Vehicle electronic repairs.', 'Electronic system repairs.', false],
                ['Accident Repairs', 'Accident repair and restoration.', 'Accident repairs, with insurance estimates available.', true],
                ['Auto Painting', 'Auto painting and refinishing.', 'Auto painting and panel refinishing.', false],
                ['Insurance Estimates', 'Insurance repair estimates.', 'Insurance estimates for accident and repair work.', false],
            ],
        ];

        $order = 0;
        foreach ($catalogue as $categoryName => $services) {
            $category = ServiceCategory::firstOrCreate(
                ['slug' => Str::slug($categoryName)],
                ['name' => $categoryName, 'display_order' => $order++, 'active' => true],
            );

            $sOrder = 0;
            foreach ($services as [$name, $short, $full, $featured]) {
                Service::firstOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'service_category_id' => $category->id,
                        'name' => $name,
                        'short_description' => $short,
                        'full_description' => $full,
                        'pricing_type' => PricingType::Enquiry,
                        'price_minor' => null,
                        'currency' => 'LKR',
                        'estimated_duration_minutes' => null,
                        'active' => true,
                        'featured' => $featured,
                        'display_order' => $sOrder++,
                        'seo_title' => "{$name} — S&L Auto Care",
                        'seo_description' => $short,
                    ],
                );
            }
        }
    }
}
