@extends('layouts.public')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12">
    <h1 class="text-3xl md:text-4xl font-bold text-navy">About {{ $settings->get('business.name') }}</h1>
    <p class="mt-2 text-gold font-semibold">{{ $settings->get('business.tagline') }}</p>

    <div class="mt-6 space-y-4 text-charcoal/80">
        <p>
            {{ $settings->get('business.name') }} is an established automotive detailing and vehicle-care
            centre in Makola, near Kiribathgoda, Sri Lanka. The business originally operated as
            <strong>S&amp;L Importers</strong>, specialising in automotive spare parts and lubricants, and
            has since grown into a full-service auto-care and detailing centre.
        </p>
        <p>
            Today we offer washing and detailing, paint protection, oil and lubrication, mechanical,
            electrical, electronic and diagnostic services — backed by experienced workmanship and
            attention to detail. We serve general car and SUV owners while remaining credible to premium
            vehicle owners.
        </p>
        <p>
            As an authorised genuine oil and spare-parts dealer, we also supply engine oils, filters,
            lubricants, vehicle consumables and genuine spare parts.
        </p>
    </div>

    <div class="mt-8 grid gap-4 sm:grid-cols-2">
        <div class="bg-white border rounded-lg p-6">
            <h2 class="text-lg font-semibold text-navy">What we do</h2>
            <ul class="mt-3 text-sm text-charcoal/80 space-y-1 list-disc list-inside">
                <li>Vehicle detailing — interior &amp; exterior</li>
                <li>Paint protection &amp; waxing</li>
                <li>Oil &amp; lubrication services</li>
                <li>Mechanical, electrical &amp; electronic repairs</li>
                <li>EFI tuning, diagnostics &amp; vehicle scanning</li>
                <li>Accident repairs &amp; auto painting</li>
                <li>Genuine spare parts &amp; lubricants</li>
            </ul>
        </div>
        <div class="bg-white border rounded-lg p-6">
            <h2 class="text-lg font-semibold text-navy">Areas we serve</h2>
            <p class="mt-3 text-sm text-charcoal/80">{{ $settings->get('business.areas_served') }}</p>
        </div>
    </div>

    <div class="mt-8 bg-white border rounded-lg p-6">
        <h2 class="text-lg font-semibold text-navy">Visit our workshop</h2>
        <address class="mt-2 not-italic text-charcoal/80">{!! nl2br(e($settings->get('business.address'))) !!}</address>
        <a href="{{ route('contact') }}" class="btn btn-secondary mt-4">Contact &amp; Directions</a>
    </div>
</div>
@endsection
