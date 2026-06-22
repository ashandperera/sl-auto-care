@extends('layouts.public')

@section('content')
<section class="relative bg-hero text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-3xl px-4 pt-16 pb-20">
        <nav aria-label="Breadcrumb" class="text-sm text-white/50">
            <a class="hover:text-gold" href="{{ route('home') }}">Home</a> <span aria-hidden="true">/</span> <span class="text-white/80">Book</span>
        </nav>
        <p class="eyebrow mt-4"><x-icon name="car" class="w-4 h-4"/> Request an appointment</p>
        <h1 class="mt-3 text-4xl md:text-5xl font-extrabold">Book a <span class="text-gradient-gold">service</span></h1>
        <p class="mt-4 text-white/75 max-w-xl">{{ $settings->get('booking.terms_notice') }}</p>
    </div>
</section>

<div class="mx-auto max-w-3xl px-4 py-12">
    @if($errors->any())
        <div role="alert" class="mb-8 rounded-2xl border border-accent-red/30 bg-red-50 text-accent-red p-4">
            <p class="font-semibold inline-flex items-center gap-2"><x-icon name="x" class="w-4 h-4"/> Please fix the following:</p>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('booking.store') }}" class="space-y-6" novalidate>
        @csrf
        <input type="hidden" name="idempotency_token" value="{{ old('idempotency_token', $idempotencyToken) }}">
        <div aria-hidden="true" style="position:absolute;left:-9999px;" tabindex="-1">
            <label>Website<input type="text" name="website" value="{{ old('website') }}" tabindex="-1" autocomplete="off"></label>
        </div>

        <fieldset class="card p-6 space-y-4">
            <legend class="px-1 inline-flex items-center gap-2 font-semibold text-navy"><x-icon name="phone" class="w-5 h-5 text-gold"/> Your details</legend>
            <div>
                <label for="customer_name" class="block text-sm font-medium">Full name <span class="text-accent-red">*</span></label>
                <input id="customer_name" name="customer_name" type="text" required value="{{ old('customer_name') }}"
                       class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold @error('customer_name') border-accent-red @enderror">
                @error('customer_name')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
            </div>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="customer_phone" class="block text-sm font-medium">Mobile phone <span class="text-accent-red">*</span></label>
                    <input id="customer_phone" name="customer_phone" type="tel" required value="{{ old('customer_phone') }}" placeholder="07X XXX XXXX"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold @error('customer_phone') border-accent-red @enderror">
                    @error('customer_phone')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="customer_email" class="block text-sm font-medium">Email <span class="text-charcoal/50">(recommended)</span></label>
                    <input id="customer_email" name="customer_email" type="email" value="{{ old('customer_email') }}"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold @error('customer_email') border-accent-red @enderror">
                    @error('customer_email')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
            </div>
        </fieldset>

        <fieldset class="card p-6 space-y-4">
            <legend class="px-1 inline-flex items-center gap-2 font-semibold text-navy"><x-icon name="car" class="w-5 h-5 text-gold"/> Vehicle</legend>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="vehicle_type" class="block text-sm font-medium">Vehicle type <span class="text-accent-red">*</span></label>
                    <select id="vehicle_type" name="vehicle_type" required class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold">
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
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold">
                </div>
                <div>
                    <label for="vehicle_make" class="block text-sm font-medium">Make <span class="text-accent-red">*</span></label>
                    <input id="vehicle_make" name="vehicle_make" type="text" required value="{{ old('vehicle_make') }}"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold">
                    @error('vehicle_make')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="vehicle_model" class="block text-sm font-medium">Model <span class="text-accent-red">*</span></label>
                    <input id="vehicle_model" name="vehicle_model" type="text" required value="{{ old('vehicle_model') }}"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold">
                    @error('vehicle_model')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
            </div>
        </fieldset>

        <fieldset class="card p-6 space-y-4">
            <legend class="px-1 inline-flex items-center gap-2 font-semibold text-navy"><x-icon name="sparkles" class="w-5 h-5 text-gold"/> Services <span class="text-accent-red">*</span></legend>
            @error('services')<p class="text-sm text-accent-red">{{ $message }}</p>@enderror
            @forelse($categories as $category)
                <div>
                    <p class="text-sm font-semibold text-charcoal/70">{{ $category->name }}</p>
                    <div class="mt-2 grid sm:grid-cols-2 gap-2">
                        @foreach($category->services as $service)
                            <label class="flex items-start gap-2 rounded-xl border border-black/10 p-3 cursor-pointer hover:border-gold has-[:checked]:border-gold has-[:checked]:bg-gold/5 transition">
                                <input type="checkbox" name="services[]" value="{{ $service->id }}" class="mt-1 rounded text-gold focus:ring-gold"
                                       @checked(collect(old('services'))->contains($service->id) || $preselectedSlug === $service->slug)>
                                <span>
                                    <span class="font-medium text-navy">{{ $service->name }}</span>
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

        <fieldset class="card p-6 space-y-4">
            <legend class="px-1 inline-flex items-center gap-2 font-semibold text-navy"><x-icon name="clock" class="w-5 h-5 text-gold"/> Preferred appointment</legend>
            <div class="grid sm:grid-cols-2 gap-4">
                <div>
                    <label for="preferred_date" class="block text-sm font-medium">Preferred date <span class="text-accent-red">*</span></label>
                    <input id="preferred_date" name="preferred_date" type="date" required value="{{ old('preferred_date') }}"
                           min="{{ now(config('business.timezone'))->toDateString() }}"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold">
                    @error('preferred_date')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="preferred_time" class="block text-sm font-medium">Preferred time <span class="text-accent-red">*</span></label>
                    <input id="preferred_time" name="preferred_time" type="text" required value="{{ old('preferred_time') }}" placeholder="e.g. 9:30 AM"
                           class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold">
                    @error('preferred_time')<p class="mt-1 text-sm text-accent-red">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label for="notes" class="block text-sm font-medium">Notes <span class="text-charcoal/50">(optional)</span></label>
                <textarea id="notes" name="notes" rows="3" maxlength="1000" class="mt-1 w-full rounded-xl border-gray-300 focus:border-gold focus:ring-gold">{{ old('notes') }}</textarea>
            </div>
        </fieldset>

        <fieldset class="card p-6 space-y-3">
            <legend class="px-1 inline-flex items-center gap-2 font-semibold text-navy"><x-icon name="shield-check" class="w-5 h-5 text-gold"/> Consent</legend>
            <label class="flex items-start gap-2">
                <input type="checkbox" name="privacy_consent" value="1" required class="mt-1 rounded text-gold focus:ring-gold" @checked(old('privacy_consent'))>
                <span class="text-sm">I agree to the storing of my booking information as described in the
                    <a href="{{ route('privacy') }}" class="underline text-navy">Privacy Policy</a>. <span class="text-accent-red">*</span></span>
            </label>
            @error('privacy_consent')<p class="text-sm text-accent-red">{{ $message }}</p>@enderror
            <label class="flex items-start gap-2">
                <input type="checkbox" name="marketing_consent" value="1" class="mt-1 rounded text-gold focus:ring-gold" @checked(old('marketing_consent'))>
                <span class="text-sm">{{ $settings->get('consent.marketing_wording') }}</span>
            </label>
        </fieldset>

        <button type="submit" class="btn btn-primary w-full sm:w-auto">Submit Booking <x-icon name="arrow-right" class="w-4 h-4"/></button>
    </form>
</div>
@endsection
