<?php

declare(strict_types=1);

namespace App\Services\Booking;

use App\Enums\BookingSource;
use App\Enums\BookingStatus;
use App\Enums\PricingType;
use App\Models\Booking;
use App\Models\Service;
use App\Services\Settings\SettingService;
use App\Support\PhoneNumber;
use App\Support\VehicleRegistration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService
{
    public function __construct(
        private readonly ReferenceGenerator $references,
        private readonly SettingService $settings,
    ) {}

    /**
     * Create a public-web booking inside one transaction (spec §22):
     * validate active services, create booking, snapshot items, record consents,
     * generate a unique reference. Idempotent on idempotency_token.
     *
     * @param  array<string, mixed>  $data  validated input
     */
    public function createFromPublic(array $data): Booking
    {
        $token = $data['idempotency_token'] ?? null;

        if (is_string($token) && $token !== '') {
            $existing = Booking::query()->where('idempotency_key', $token)->first();
            if ($existing !== null) {
                return $existing; // duplicate submission — return original
            }
        }

        return DB::transaction(function () use ($data, $token): Booking {
            $serviceIds = collect($data['services'])->map(fn ($i) => (int) $i)->unique()->all();

            // Lock the selected services for the snapshot; re-confirm they are active.
            $services = Service::query()->whereIn('id', $serviceIds)->lockForUpdate()->get();
            $activeServices = $services->where('active', true);

            if ($activeServices->count() !== count($serviceIds)) {
                throw new \RuntimeException('One or more selected services are no longer available.');
            }

            $phoneDisplay = (string) $data['customer_phone'];
            $email = $data['customer_email'] ?? null;
            $regDisplay = $data['vehicle_registration'] ?? null;
            $marketing = (bool) ($data['marketing_consent'] ?? false);

            $booking = Booking::create([
                'reference' => $this->references->nextBookingReference(),
                'source' => BookingSource::PublicWeb,
                'user_id' => $data['user_id'] ?? null,
                'customer_name' => trim((string) $data['customer_name']),
                'customer_phone_display' => $phoneDisplay,
                'customer_phone_normalised' => PhoneNumber::normalise($phoneDisplay),
                'customer_email' => $email,
                'customer_email_normalised' => $email ? Str::lower(trim($email)) : null,
                'vehicle_registration_display' => $regDisplay,
                'vehicle_registration_normalised' => VehicleRegistration::normalise($regDisplay),
                'vehicle_type' => $data['vehicle_type'],
                'vehicle_make' => $data['vehicle_make'] ?? null,
                'vehicle_model' => $data['vehicle_model'] ?? null,
                'preferred_date' => Carbon::parse($data['preferred_date'])->toDateString(),
                'preferred_time_label' => (string) $data['preferred_time'],
                'notes' => $data['notes'] ?? null,
                'status' => BookingStatus::Requested,
                'privacy_consent' => true,
                'privacy_consent_at' => now(),
                'marketing_consent' => $marketing,
                'marketing_consent_at' => $marketing ? now() : null,
                'consent_version' => (string) $this->settings->get('legal.version', '1'),
                'idempotency_key' => $token ?: (string) Str::uuid(),
            ]);

            foreach ($activeServices as $service) {
                $booking->items()->create([
                    'service_id' => $service->id,
                    'name_snapshot' => $service->name,
                    'pricing_type_snapshot' => $service->pricing_type,
                    'price_snapshot_minor' => $service->pricing_type === PricingType::Enquiry ? null : $service->price_minor,
                    'currency_snapshot' => $service->currency,
                ]);
            }

            return $booking;
        });
    }
}
