@extends('layouts.public')

@section('content')
@push('structured-data')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service->name,
        'description' => $service->short_description,
        'provider' => ['@type' => 'AutoRepair', 'name' => $settings->get('business.name')],
        'areaServed' => 'Makola, Sri Lanka',
    ], JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

{{-- Hero header --}}
<section class="relative bg-hero text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-5xl px-4 pt-14 pb-16">
        <nav aria-label="Breadcrumb" class="text-sm text-white/50">
            <a class="hover:text-gold" href="{{ route('services.index') }}">Services</a>
            <span aria-hidden="true">/</span>
            <span class="text-white/80">{{ $service->category?->name }}</span>
        </nav>
        <h1 class="mt-4 text-3xl md:text-5xl font-extrabold">{{ $service->name }}</h1>
        <p class="mt-4 font-numeric text-xl font-semibold text-gold">{{ $service->priceLabel() }}</p>
    </div>
</section>

<div class="mx-auto max-w-5xl px-4 py-12 grid gap-10 lg:grid-cols-3">
    <div class="lg:col-span-2">
        @if($service->short_description)
            <p class="text-lg text-charcoal/80">{{ $service->short_description }}</p>
        @endif
        @if($service->full_description)
            <div class="mt-6 text-charcoal/80 leading-relaxed whitespace-pre-line">{{ $service->full_description }}</div>
        @endif

        @if($related->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-xl font-bold text-navy">Related services</h2>
                <ul class="mt-4 grid gap-4 sm:grid-cols-3">
                    @foreach($related as $r)
                        <li class="card card-hover p-4">
                            <a class="font-semibold text-navy hover:text-gold transition" href="{{ route('services.show', $r) }}">{{ $r->name }}</a>
                            <p class="mt-1 text-sm text-charcoal/60">{{ $r->priceLabel() }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>

    {{-- Sticky booking aside --}}
    <aside class="lg:col-span-1">
        <div class="card p-6 lg:sticky lg:top-24">
            <h2 class="text-lg font-semibold text-navy">Book this service</h2>
            <ul class="mt-4 space-y-2 text-sm text-charcoal/70">
                <li class="flex items-center gap-2"><x-icon name="check-circle" class="w-4 h-4 text-gold"/> Request your preferred time</li>
                <li class="flex items-center gap-2"><x-icon name="check-circle" class="w-4 h-4 text-gold"/> We confirm by phone</li>
                @if($service->estimated_duration_minutes)
                    <li class="flex items-center gap-2"><x-icon name="clock" class="w-4 h-4 text-gold"/> ~{{ $service->estimated_duration_minutes }} minutes</li>
                @endif
            </ul>
            <a href="{{ route('booking.create', ['service' => $service->slug]) }}" class="btn btn-primary w-full mt-6">Book now <x-icon name="arrow-right" class="w-4 h-4"/></a>
            <a href="{{ route('contact') }}" class="btn btn-outline w-full mt-2">Ask a question</a>
        </div>
    </aside>
</div>
@endsection
