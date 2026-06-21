@extends('layouts.public')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12">
    <h1 class="text-3xl md:text-4xl font-bold text-navy">Book a Service</h1>

    <p class="mt-4 bg-white border-l-4 border-gold p-4 text-charcoal/80">
        {{ $settings->get('booking.terms_notice') }}
    </p>

    @if($errors->any())
        <div role="alert" class="mt-6 border border-accent-red bg-red-50 text-accent-red rounded p-4">
            <p class="font-semibold">Please fix the following:</p>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('booking.store') }}" class="mt-8 space-y-6" novalidate>
        @csrf
        <input type="hidden" name="idempotency_token" value="{{ old('idempotency_token', $idempotencyToken) }}">
        {{-- Honeypot: visually hidden, must stay empty --}}
        <div aria-hidden="true" style="position:absolute;left:-9999px;" tabindex="-1">
            <label>Website<input type="text" name="website" value="{{ old('website') }}" tabindex="-1" autocomplete="off"></label>
        </div>

        <fieldset class="bg-white border rounded-lg p-6 space-y-4">
            <legend class="font-semibold text-navy px-1">Your details</legend>

            <div>
                <label for="customer_name" class="block text-sm font-medium">Full name <span class="text-accent-red">*</span></label>
                <input id="customer_name" name="customer_name" type="text" required value="{{ old('customer_name') }}"
                       class="mt-1 w-full rounded border-gray-300 @error('customer_name') border-accent-red @enderror"
                       @error('customer_name') aria-invalid="true" aria-describedby="customer_name_err" @enderror>
                @error('customer_name')<p id="customer_name_err" class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="customer_phone" class="block text-sm font-medium">Mobile phone <span class="text-accent-red">*</span></label>
                    <input id="customer_phone" name="customer_phone" type="tel" required value="{{ old('customer_phone') }}"
                           placeholder="07X XXX XXXX"
                           class="mt-1 w-full rounded border-gray-300 @error('customer_phone') border-accent-red @enderror">
                    @error('customer_phone')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="customer_email" class="block text-sm font-medium">Email <span class="text-charcoal/50">(recommended)</span></label>
                    <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}"
                           class="mt-1 w-full rounded border-gray-300 @error('customer_email') border-accent-red @enderror">
                    @error('customer_email')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
            </div>
        </fieldset>

        <fieldset class="bg-white border rounded-lg p-6 space-y-4">
            <legend class="font-semibold text-navy px-1">Vehicle</legend>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="vehicle_type" class="block text-sm font-medium">Vehicle type <span class="text-accent-red">*</span></label>
                    <select id="vehicle_type" name="vehicle_type" required class="mt-1 w-full rounded border-gray-300">
                        <option value="">Select…</option>
                        @foreach($vehicleTypes as $value => $label)
                            <option value="{{ $value }}" @selected(old('vehicle_type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('vehicle_type')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="vehicle_registration" class="block text-sm font-medium">Registration <span class="text-charcoal/50">(optional)</span></label>
                    <input id="vehicle_registration" name="vehicle_registration" type="text" value="{{ old('vehicle_registration') }}"
                           class="mt-1 w-full rounded border-gray-300">
                </div>
                <div>
                    <label for="vehicle_make" class="block text-sm font-medium">Make <span class="text-accent-red">*</span></label>
                    <input id="vehicle_make" name="vehicle_make" type="text" required value="{{ old('vehicle_make') }}"
                           class="mt-1 w-full rounded border-gray-300">
                    @error('vehicle_make')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="vehicle_model" class="block text-sm font-medium">Model <span class="text-accent-red">*</span></label>
                    <input id="vehicle_model" name="vehicle_model" type="text" required value="{{ old('vehicle_model') }}"
                           class="mt-1 w-full rounded border-gray-300">
                    @error('vehicle_model')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
            </div>
        </fieldset>

        <fieldset class="bg-white border rounded-lg p-6 space-y-4">
            <legend class="font-semibold text-navy px-1">Services <span class="text-accent-red">*</span></legend>
            @error('services')<p class="text-sm text-accent-red">{{ $message }}</p>@enderror
            @forelse($categories as $category)
                <div>
                    <p class="text-sm font-semibold text-charcoal/70">{{ $category->name }}</p>
                    <div class="mt-2 grid sm:grid-cols-2 gap-2">
                        @foreach($category->services as $service)
                            <label class="flex items-start gap-2 border rounded p-2 cursor-pointer">
                                <input type="checkbox" name="services[]" value="{{ $service->id }}" class="mt-1"
                                       @checked(collect(old('services'))->contains($service->id) || $preselectedSlug === $service->slug)>
                                <span>
                                    <span class="font-medium">{{ $service->name }}</span>
                                    <span class="block text-xs text-charcoal/60">{{ $service->priceLabel() }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="text-charcoal/60">No services available to book online right now.</p>
            @endforelse
        </fieldset>

        <fieldset class="bg-white border rounded-lg p-6 space-y-4">
            <legend class="font-semibold text-navy px-1">Preferred appointment</legend>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="preferred_date" class="block text-sm font-medium">Preferred date <span class="text-accent-red">*</span></label>
                    <input id="preferred_date" name="preferred_date" type="date" required value="{{ old('preferred_date') }}"
                           min="{{ now(config('business.timezone'))->toDateString() }}"
                           class="mt-1 w-full rounded border-gray-300">
                    @error('preferred_date')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="preferred_time" class="block text-sm font-medium">Preferred time <span class="text-accent-red">*</span></label>
                    <input id="preferred_time" name="preferred_time" type="text" required value="{{ old('preferred_time') }}"
                           placeholder="e.g. 9:30 AM" class="mt-1 w-full rounded border-gray-300">
                    @error('preferred_time')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="notes" class="block text-sm font-medium">Notes <span class="text-charcoal/50">(optional)</span></label>
                <textarea id="notes" name="notes" rows="3" maxlength="1000" class="mt-1 w-full rounded border-gray-300">{{ old('notes') }}</textarea>
            </div>
        </fieldset>

        <fieldset class="bg-white border rounded-lg p-6 space-y-3">
            <legend class="font-semibold text-navy px-1">Consent</legend>
            <label class="flex items-start gap-2">
                <input type="checkbox" name="privacy_consent" value="1" required class="mt-1" @checked(old('privacy_consent'))>
                <span class="text-sm">I agree to the storing of my booking information as described in the
                    <a href="{{ route('privacy') }}" class="underline text-navy">Privacy Policy</a>. <span class="text-accent-red">*</span></span>
            </label>
            @error('privacy_consent')<p class="text-sm text-accent-red">{{ $message }}</p>@enderror
            <label class="flex items-start gap-2">
                <input type="checkbox" name="marketing_consent" value="1" class="mt-1" @checked(old('marketing_consent'))>
                <span class="text-sm">{{ $settings->get('consent.marketing_wording') }}</span>
            </label>
        </fieldset>

        <button type="submit" class="btn btn-primary w-full sm:w-auto">Submit Booking</button>
    </form>
</div>
@endsection
