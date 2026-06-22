@extends('layouts.public')

@section('content')
@php
    use App\Support\PhoneNumber;
    $phone = PhoneNumber::normalise($settings->get('business.phone'));
    $wa = PhoneNumber::normalise($settings->get('business.whatsapp'));
@endphp
<div class="mx-auto max-w-2xl px-4 py-16 text-center" data-reveal>
    <span class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gold/15 text-gold ring-8 ring-gold/5">
        <x-icon name="check-circle" class="w-10 h-10"/>
    </span>
    <h1 class="mt-6 text-3xl md:text-4xl font-extrabold text-navy">Booking received</h1>
    <p class="mt-2 text-charcoal/70">Thank you. Your request has been submitted.</p>

    <div class="mt-8 card p-6 sm:p-8 text-left">
        <p class="text-sm text-charcoal/60">Booking reference</p>
        <p class="font-numeric text-3xl font-bold text-gradient-gold">{{ $booking->reference }}</p>

        <dl class="mt-5 space-y-2.5 text-sm border-t border-black/5 pt-5">
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Services</dt>
                <dd class="text-right font-medium text-navy">{{ $booking->items->pluck('name_snapshot')->implode(', ') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Vehicle</dt>
                <dd class="text-right">{{ trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')) }} / {{ ucfirst($booking->vehicle_type) }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Requested</dt>
                <dd class="text-right">{{ $booking->preferred_date?->format('j M Y') }} at {{ $booking->preferred_time_label }}</dd></div>
        </dl>

        <p class="mt-5 rounded-xl bg-neutral-light border-l-4 border-gold p-3 text-sm text-charcoal/80">
            {{ $settings->get('booking.terms_notice') }}
        </p>
    </div>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        @if($phone)<a href="tel:{{ $phone }}" class="btn btn-secondary"><x-icon name="phone" class="w-5 h-5"/> Call the Workshop</a>@endif
        @if($wa)<a href="https://wa.me/{{ ltrim($wa, '+') }}" rel="noopener" class="btn btn-outline"><x-icon name="whatsapp" class="w-5 h-5 text-[#25D366]"/> WhatsApp Us</a>@endif
        <a href="{{ route('contact') }}" class="btn btn-outline"><x-icon name="navigation" class="w-5 h-5"/> Directions</a>
        <a href="{{ route('home') }}" class="btn btn-outline">Return home</a>
    </div>
</div>
@endsection
