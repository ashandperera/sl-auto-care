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

<div class="mx-auto max-w-4xl px-4 py-12">
    <nav aria-label="Breadcrumb" class="text-sm text-charcoal/60">
        <a class="hover:text-navy" href="{{ route('services.index') }}">Services</a>
        <span aria-hidden="true">/</span>
        <span>{{ $service->category?->name }}</span>
    </nav>

    <h1 class="mt-3 text-3xl md:text-4xl font-bold text-navy">{{ $service->name }}</h1>
    <p class="mt-3 font-numeric text-gold text-xl font-semibold">{{ $service->priceLabel() }}</p>

    @if($service->short_description)
        <p class="mt-4 text-lg text-charcoal/80">{{ $service->short_description }}</p>
    @endif

    @if($service->full_description)
        <div class="prose mt-6 max-w-none text-charcoal/80">
            {!! nl2br(e($service->full_description)) !!}
        </div>
    @endif

    @if($service->estimated_duration_minutes)
        <p class="mt-4 text-sm text-charcoal/60">Estimated duration: ~{{ $service->estimated_duration_minutes }} minutes.</p>
    @endif

    <div class="mt-8 flex flex-wrap gap-3">
        <a href="{{ route('booking.create', ['service' => $service->slug]) }}" class="btn btn-primary">Book this service</a>
        <a href="{{ route('contact') }}" class="btn btn-outline">Ask a question</a>
    </div>

    @if($related->isNotEmpty())
        <section class="mt-12">
            <h2 class="text-xl font-bold text-navy">Related services</h2>
            <ul class="mt-4 grid gap-4 sm:grid-cols-3">
                @foreach($related as $r)
                    <li class="border rounded p-4 bg-white">
                        <a class="font-semibold text-navy hover:text-gold" href="{{ route('services.show', $r) }}">{{ $r->name }}</a>
                        <p class="mt-1 text-sm text-charcoal/60">{{ $r->priceLabel() }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
@endsection
