<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Support\PhoneNumber;
use App\Support\VehicleRegistration;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $phoneDisplay = '07'.$this->faker->numberBetween(10000000, 79999999);
        $reg = strtoupper($this->faker->bothify('???-####'));
        $name = $this->faker->name();

        return [
            'reference' => 'SL-'.now()->year.'-'.str_pad((string) $this->faker->unique()->numberBetween(1, 999999), 6, '0', STR_PAD_LEFT),
            'source' => BookingSource::PublicWeb,
            'customer_name' => $name,
            'customer_phone_display' => $phoneDisplay,
            'customer_phone_normalised' => PhoneNumber::normalise($phoneDisplay),
            'customer_email' => $this->faker->optional()->safeEmail(),
            'customer_email_normalised' => null,
            'vehicle_registration_display' => $reg,
            'vehicle_registration_normalised' => VehicleRegistration::normalise($reg),
            'vehicle_type' => $this->faker->randomElement(['car', 'suv', 'van', 'pickup']),
            'vehicle_make' => $this->faker->randomElement(['Toyota', 'Honda', 'Nissan', 'Suzuki']),
            'vehicle_model' => $this->faker->randomElement(['Axio', 'Vezel', 'Prado', 'Wagon R']),
            'preferred_date' => now()->addDays($this->faker->numberBetween(1, 14))->toDateString(),
            'preferred_time_label' => $this->faker->randomElement(['9:30 AM', '11:00 AM', '2:00 PM', '4:00 PM']),
            'notes' => $this->faker->optional()->sentence(),
            'status' => BookingStatus::Requested,
            'privacy_consent' => true,
            'privacy_consent_at' => now(),
            'marketing_consent' => $this->faker->boolean(40),
            'marketing_consent_at' => null,
            'consent_version' => '1',
            'idempotency_key' => (string) Str::uuid(),
        ];
    }

    public function contacted(): static
    {
        return $this->state(fn () => ['contacted_at' => now()]);
    }

    public function status(BookingStatus $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
