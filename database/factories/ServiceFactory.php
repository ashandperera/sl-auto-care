<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\PricingType;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $name = ucwords($this->faker->unique()->words(2, true));
        $pricing = $this->faker->randomElement(PricingType::cases());

        return [
            'service_category_id' => ServiceCategory::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.$this->faker->unique()->numberBetween(1, 99999),
            'short_description' => $this->faker->sentence(),
            'full_description' => $this->faker->paragraphs(2, true),
            'pricing_type' => $pricing,
            'price_minor' => $pricing === PricingType::Enquiry ? null : $this->faker->numberBetween(250000, 5000000),
            'currency' => 'LKR',
            'estimated_duration_minutes' => $this->faker->randomElement([30, 60, 90, 120, 180]),
            'active' => true,
            'featured' => $this->faker->boolean(30),
            'display_order' => $this->faker->numberBetween(0, 20),
            'seo_title' => $name.' — S&L Auto Care',
            'seo_description' => $this->faker->sentence(),
        ];
    }

    public function featured(): static
    {
        return $this->state(fn () => ['featured' => true]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['active' => false]);
    }
}
