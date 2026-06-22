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

<section class="relative bg-hero text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 pt-16 pb-20">
        <nav aria-label="Breadcrumb" class="text-sm text-white/50">
            <a class="hover:text-gold" href="{{ route('home') }}">Home</a> <span aria-hidden="true">/</span> <span class="text-white/80">Contact</span>
        </nav>
        <p class="eyebrow mt-4"><x-icon name="map-pin" class="w-4 h-4"/> Makola · Kiribathgoda</p>
        <h1 class="mt-3 text-4xl md:text-5xl font-extrabold">Contact &amp; <span class="text-gradient-gold">directions</span></h1>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12">
    <div class="grid gap-8 lg:grid-cols-2" x-data="{ copied: false }">
        <div class="card p-7 space-y-6">
            {{-- quick actions --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <a href="{{ $mapUrl }}" rel="noopener" target="_blank" class="flex flex-col items-center gap-1 rounded-xl bg-navy/5 py-3 text-xs font-semibold text-navy hover:bg-navy/10 transition"><x-icon name="navigation" class="w-5 h-5 text-gold"/> Directions</a>
                @if($phone)<a href="tel:{{ $phone }}" class="flex flex-col items-center gap-1 rounded-xl bg-navy/5 py-3 text-xs font-semibold text-navy hover:bg-navy/10 transition"><x-icon name="phone" class="w-5 h-5 text-gold"/> Call</a>@endif
                @if($wa)<a href="https://wa.me/{{ ltrim($wa, '+') }}" rel="noopener" class="flex flex-col items-center gap-1 rounded-xl bg-navy/5 py-3 text-xs font-semibold text-navy hover:bg-navy/10 transition"><x-icon name="whatsapp" class="w-5 h-5 text-[#25D366]"/> WhatsApp</a>@endif
                <button type="button" class="flex flex-col items-center gap-1 rounded-xl bg-navy/5 py-3 text-xs font-semibold text-navy hover:bg-navy/10 transition"
                        @click="navigator.clipboard.writeText(document.getElementById('business-address').innerText).then(() => { copied = true; setTimeout(() => copied = false, 2000); })">
                    <x-icon name="copy" class="w-5 h-5 text-gold"/>
                    <span x-show="!copied">Copy address</span>
                    <span x-show="copied" x-cloak>Copied!</span>
                </button>
            </div>

            <div class="flex gap-3">
                <span class="inline-flex w-10 h-10 shrink-0 items-center justify-center rounded-xl bg-navy/5 text-navy"><x-icon name="map-pin" class="w-5 h-5"/></span>
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-charcoal/60">Address</h2>
                    <address id="business-address" class="mt-1 not-italic text-charcoal/90">{!! nl2br(e($settings->get('business.address'))) !!}</address>
                    @if($settings->get('business.landmark'))<p class="mt-1 text-sm text-charcoal/60">{{ $settings->get('business.landmark') }}</p>@endif
                </div>
            </div>

            <div class="flex gap-3">
                <span class="inline-flex w-10 h-10 shrink-0 items-center justify-center rounded-xl bg-navy/5 text-navy"><x-icon name="clock" class="w-5 h-5"/></span>
                <div>
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-charcoal/60">Opening hours</h2>
                    <p class="mt-1 text-charcoal/90">{!! nl2br(e($settings->get('business.hours'))) !!}</p>
                    @if($settings->get('business.holiday_notice'))<p class="mt-1 text-sm text-accent-red">{{ $settings->get('business.holiday_notice') }}</p>@endif
                </div>
            </div>

            @if($settings->get('business.directions'))
                <div class="flex gap-3">
                    <span class="inline-flex w-10 h-10 shrink-0 items-center justify-center rounded-xl bg-navy/5 text-navy"><x-icon name="navigation" class="w-5 h-5"/></span>
                    <div>
                        <h2 class="text-sm font-semibold uppercase tracking-wide text-charcoal/60">Directions</h2>
                        <p class="mt-1 text-charcoal/90">{!! nl2br(e($settings->get('business.directions'))) !!}</p>
                    </div>
                </div>
            @endif
        </div>

        <div class="overflow-hidden rounded-2xl border border-black/5 bg-white min-h-96 shadow-[var(--shadow-soft)]">
            @if($embed)
                <iframe src="{{ $embed }}" title="Map to {{ $settings->get('business.name') }}" class="w-full h-full min-h-96" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            @else
                <div class="p-8 h-full flex flex-col items-center justify-center text-center text-charcoal/60">
                    <p>Map preview not configured.</p>
                    <a href="{{ $mapUrl }}" rel="noopener" target="_blank" class="btn btn-secondary mt-4">Open in Google Maps</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
