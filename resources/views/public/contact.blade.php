@extends('layouts.public')

@section('content')
@include('partials.structured-data')
@php
    use App\Support\PhoneNumber;
    $phone = PhoneNumber::normalise($settings->get('business.phone'));
    $wa = PhoneNumber::normalise($settings->get('business.whatsapp'));
    $mapUrl = $settings->get('business.map_url');
    $embed = $settings->get('business.map_embed_url');
@endphp

<div class="mx-auto max-w-7xl px-4 py-12">
    <h1 class="text-3xl md:text-4xl font-bold text-navy">Contact &amp; Directions</h1>

    <div class="mt-8 grid gap-8 md:grid-cols-2" x-data="{ copied: false }">
        <div class="bg-white border rounded-lg p-6 space-y-4">
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wide text-charcoal/60">Address</h2>
                <address id="business-address" class="mt-1 not-italic text-charcoal/90">{!! nl2br(e($settings->get('business.address'))) !!}</address>
                @if($settings->get('business.landmark'))
                    <p class="mt-1 text-sm text-charcoal/60">Landmark: {{ $settings->get('business.landmark') }}</p>
                @endif
            </div>

            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wide text-charcoal/60">Opening hours</h2>
                <p class="mt-1 text-charcoal/90">{!! nl2br(e($settings->get('business.hours'))) !!}</p>
                @if($settings->get('business.holiday_notice'))
                    <p class="mt-1 text-sm text-accent-red">{{ $settings->get('business.holiday_notice') }}</p>
                @endif
            </div>

            @if($settings->get('business.directions'))
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-charcoal/60">Directions</h2>
                    <p class="mt-1 text-charcoal/90">{!! nl2br(e($settings->get('business.directions'))) !!}</p>
                </div>
            @endif

            @if($settings->get('business.parking'))
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-charcoal/60">Parking &amp; drop-off</h2>
                    <p class="mt-1 text-charcoal/90">{!! nl2br(e($settings->get('business.parking'))) !!}</p>
                </div>
            @endif

            <div class="flex flex-wrap gap-2 pt-2">
                <a href="{{ $mapUrl }}" rel="noopener" target="_blank" class="btn btn-primary">Get Directions</a>
                @if($phone)<a href="tel:{{ $phone }}" class="btn btn-outline">Call</a>@endif
                @if($wa)<a href="https://wa.me/{{ ltrim($wa, '+') }}" rel="noopener" class="btn btn-outline">WhatsApp</a>@endif
                <button type="button" class="btn btn-outline"
                        @click="navigator.clipboard.writeText(document.getElementById('business-address').innerText).then(() => { copied = true; setTimeout(() => copied = false, 2000); })">
                    <span x-show="!copied">Copy Address</span>
                    <span x-show="copied" x-cloak>Copied!</span>
                </button>
            </div>
        </div>

        <div class="bg-white border rounded-lg overflow-hidden min-h-80">
            @if($embed)
                <iframe src="{{ $embed }}" title="Map to {{ $settings->get('business.name') }}" class="w-full h-full min-h-80" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            @else
                <div class="p-6 h-full flex flex-col items-center justify-center text-center text-charcoal/60">
                    <p>Map preview not configured.</p>
                    <a href="{{ $mapUrl }}" rel="noopener" target="_blank" class="btn btn-secondary mt-4">Open in Google Maps</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
