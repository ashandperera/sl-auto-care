@extends('layouts.public')

@section('content')
@php
    use App\Support\PhoneNumber;
    $phone = PhoneNumber::normalise($settings->get('business.phone'));
    $wa = PhoneNumber::normalise($settings->get('business.whatsapp'));
@endphp
<div class="mx-auto max-w-2xl px-4 py-14 text-center">
    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 text-green-700 text-3xl">✓</div>
    <h1 class="mt-4 text-3xl font-bold text-navy">Booking received</h1>
    <p class="mt-2 text-charcoal/70">Thank you. Your request has been submitted.</p>

    <div class="mt-6 bg-white border rounded-lg p-6 text-left">
        <p class="text-sm text-charcoal/60">Booking reference</p>
        <p class="font-numeric text-2xl font-bold text-gold">{{ $booking->reference }}</p>

        <dl class="mt-4 space-y-2 text-sm">
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Services</dt>
                <dd class="text-right">{{ $booking->items->pluck('name_snapshot')->implode(', ') }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Vehicle</dt>
                <dd class="text-right">{{ trim(($booking->vehicle_make ?? '').' '.($booking->vehicle_model ?? '')) }} / {{ ucfirst($booking->vehicle_type) }}</dd></div>
            <div class="flex justify-between gap-4"><dt class="text-charcoal/60">Requested</dt>
                <dd class="text-right">{{ $booking->preferred_date?->format('j M Y') }} at {{ $booking->preferred_time_label }}</dd></div>
        </dl>

        <p class="mt-4 bg-neutral-light border-l-4 border-gold p-3 text-sm text-charcoal/80">
            {{ $settings->get('booking.terms_notice') }}
        </p>
    </div>

    <div class="mt-6 flex flex-wrap justify-center gap-3">
        @if($phone)<a href="tel:{{ $phone }}" class="btn btn-secondary">Call the Workshop</a>@endif
        @if($wa)<a href="https://wa.me/{{ ltrim($wa, '+') }}" rel="noopener" class="btn btn-outline">WhatsApp Us</a>@endif
        <a href="{{ route('contact') }}" class="btn btn-outline">Get Directions</a>
        <a href="{{ route('home') }}" class="btn btn-outline">Return home</a>
    </div>
</div>
@endsection
