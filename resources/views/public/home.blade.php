@extends('layouts.public')

@section('content')
@include('partials.structured-data')

{{-- Hero --}}
<section class="bg-navy text-white">
    <div class="mx-auto max-w-7xl px-4 py-16 md:py-24 grid gap-8 md:grid-cols-2 items-center">
        <div>
            <p class="text-gold font-semibold uppercase tracking-wide text-sm">Vehicle care in Makola</p>
            <h1 class="mt-3 text-3xl md:text-5xl font-bold leading-tight">
                {{ $settings->get('business.tagline') }}
            </h1>
            <p class="mt-4 text-white/80 max-w-prose">
                Detailing, protection, maintenance and related auto-care services delivered with
                experienced workmanship and attention to detail.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}" class="btn btn-primary">Book a Service</a>
                <a href="{{ route('services.index') }}" class="btn btn-outline !text-white !border-white">Explore Services</a>
                <a href="{{ route('contact') }}" class="btn btn-outline !text-white !border-white">Get Directions</a>
            </div>
        </div>
        <div class="flex justify-center">
            <img src="{{ asset('images/logo.jpg') }}" alt="{{ $settings->get('business.name') }} logo"
                 class="bg-white rounded-lg p-6 max-h-56 w-auto" width="320" height="224">
        </div>
    </div>
</section>

{{-- Trust indicators --}}
<section class="bg-white border-y">
    <div class="mx-auto max-w-7xl px-4 py-8 grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        @foreach(['Experienced workmanship','Attention to detail','Premium but accessible','One trusted Makola workshop'] as $point)
            <div>
                <p class="font-semibold text-navy">{{ $point }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Featured services --}}
<section class="mx-auto max-w-7xl px-4 py-14">
    <div class="flex items-end justify-between">
        <h2 class="text-2xl md:text-3xl font-bold text-navy">Featured Services</h2>
        <a href="{{ route('services.index') }}" class="text-sm font-semibold text-navy hover:text-gold">View all services →</a>
    </div>
    @if($featuredServices->isEmpty())
        <p class="mt-6 text-charcoal/70">Services will be listed here soon.</p>
    @else
        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($featuredServices as $service)
                <article class="bg-white rounded-lg border p-6 flex flex-col">
                    <h3 class="text-lg font-semibold text-navy">{{ $service->name }}</h3>
                    <p class="mt-2 text-sm text-charcoal/70 flex-1">{{ $service->short_description }}</p>
                    <p class="mt-4 font-numeric text-gold font-semibold">{{ $service->priceLabel() }}</p>
                    <a href="{{ route('services.show', $service) }}" class="btn btn-outline mt-4">Learn more</a>
                </article>
            @endforeach
        </div>
    @endif
</section>

{{-- Gallery preview --}}
@if($galleryPreview->isNotEmpty())
<section class="bg-white border-t">
    <div class="mx-auto max-w-7xl px-4 py-14">
        <div class="flex items-end justify-between">
            <h2 class="text-2xl md:text-3xl font-bold text-navy">Our Work</h2>
            <a href="{{ route('gallery') }}" class="text-sm font-semibold text-navy hover:text-gold">View gallery →</a>
        </div>
        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($galleryPreview as $item)
                <figure class="aspect-video bg-neutral-light rounded overflow-hidden border">
                    @if($item->image_path)
                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->alt_text }}" class="h-full w-full object-cover" loading="lazy">
                    @else
                        <figcaption class="p-4 text-sm text-charcoal/60">{{ $item->title }}</figcaption>
                    @endif
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Location / CTA --}}
<section class="mx-auto max-w-7xl px-4 py-14 grid gap-8 md:grid-cols-2">
    <div>
        <h2 class="text-2xl font-bold text-navy">Visit us in Makola</h2>
        <address class="mt-3 not-italic text-charcoal/80">{!! nl2br(e($settings->get('business.address'))) !!}</address>
        <p class="mt-3 text-charcoal/80">{!! nl2br(e($settings->get('business.hours'))) !!}</p>
        <a href="{{ route('contact') }}" class="btn btn-secondary mt-4">Get Directions</a>
    </div>
    <div class="bg-navy text-white rounded-lg p-8 flex flex-col justify-center">
        <h2 class="text-xl font-bold">Ready to book?</h2>
        <p class="mt-2 text-white/80">Request your preferred date and time. Our team will confirm with you directly.</p>
        <a href="{{ route('booking.create') }}" class="btn btn-primary mt-4 self-start">Book a Service</a>
    </div>
</section>
@endsection
