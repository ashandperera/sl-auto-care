<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\VehicleType;
use App\Models\Service;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'customer_email' => ['nullable', 'email:rfc', 'max:160'],
            'vehicle_registration' => ['nullable', 'string', 'max:20'],
            'vehicle_type' => ['required', Rule::in(array_keys(VehicleType::options()))],
            'vehicle_make' => ['required', 'string', 'max:60'],
            'vehicle_model' => ['required', 'string', 'max:60'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer', 'distinct'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'string', 'max:40'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'privacy_consent' => ['accepted'],
            'marketing_consent' => ['nullable', 'boolean'],
            // Honeypot: must be empty. Real users never see this field.
            'website' => ['nullable', 'size:0'],
            'idempotency_token' => ['nullable', 'string', 'max:64'],
        ];
    }

    public function messages(): array
    {
        return [
            'privacy_consent.accepted' => 'You must accept the privacy notice to submit a booking.',
            'services.required' => 'Please select at least one service.',
            'preferred_date.after_or_equal' => 'Please choose today or a future date.',
            'website.size' => 'Invalid submission.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            // Phone must normalise to a plausible Sri Lankan number.
            if (! PhoneNumber::isValidSriLankan($this->input('customer_phone'))) {
                $v->errors()->add('customer_phone', 'Please enter a valid Sri Lankan mobile number.');
            }

            // Selected services must all be active (server-side trust, spec §21).
            $ids = collect($this->input('services', []))->filter()->map(fn ($i) => (int) $i)->all();
            if ($ids !== []) {
                $activeCount = Service::query()->active()->whereIn('id', $ids)->count();
                if ($activeCount !== count(array_unique($ids))) {
                    $v->errors()->add('services', 'One or more selected services are unavailable.');
                }
            }
        });
    }
}
