@extends('layouts.public')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12">
    <h1 class="text-3xl md:text-4xl font-bold text-navy">About {{ $settings->get('business.name') }}</h1>
    <div class="mt-6 space-y-4 text-charcoal/80">
        <p>
            {{ $settings->get('business.name') }} is a trusted professional vehicle-care provider in
            Makola, delivering detailing, protection, maintenance and related auto-care services with
            experienced workmanship and attention to detail.
        </p>
        <p>
            We serve general car and SUV owners while remaining credible to premium vehicle owners.
            Our focus is straightforward: careful work, clear communication and looking after the value
            of your vehicle.
        </p>
    </div>

    <div class="mt-8 bg-white border rounded-lg p-6">
        <h2 class="text-lg font-semibold text-navy">Visit our workshop</h2>
        <address class="mt-2 not-italic text-charcoal/80">{!! nl2br(e($settings->get('business.address'))) !!}</address>
        <a href="{{ route('contact') }}" class="btn btn-secondary mt-4">Contact &amp; Directions</a>
    </div>
</div>
@endsection
