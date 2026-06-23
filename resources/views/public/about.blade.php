@extends('layouts.public')

@section('content')
<section class="relative bg-hero text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-5xl px-4 pt-16 pb-20">
        <nav aria-label="Breadcrumb" class="text-sm text-white/50">
            <a class="hover:text-gold" href="{{ route('home') }}">Home</a> <span aria-hidden="true">/</span> <span class="text-white/80">About</span>
        </nav>
        <p class="eyebrow mt-4"><x-icon name="shield-check" class="w-4 h-4"/> {{ $settings->get('business.tagline') }}</p>
        <h1 class="mt-3 text-4xl md:text-5xl font-extrabold">About <span class="text-gradient-gold">{{ $settings->get('business.name') }}</span></h1>
    </div>
</section>

<div class="mx-auto max-w-5xl px-4 py-14">
    <div class="grid gap-10 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-4 text-cream/80 leading-relaxed">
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

        <div class="card p-6">
            <h2 class="text-sm font-semibold uppercase tracking-[0.18em] text-gold">Areas we serve</h2>
            <p class="mt-3 text-sm text-cream/80">{{ $settings->get('business.areas_served') }}</p>
            <a href="{{ route('contact') }}" class="btn btn-secondary w-full mt-5"><x-icon name="navigation" class="w-5 h-5"/> Contact &amp; Directions</a>
        </div>
    </div>

    {{-- Workshop image --}}
    <div class="mt-12 workshop-img-wrap" data-reveal>
        <img src="{{ asset('images/sample.jpg') }}"
             alt="{{ $settings->get('business.name') }} workshop — Makola, Sri Lanka"
             class="w-full h-60 sm:h-72 md:h-80 object-cover"
             loading="lazy" width="1200" height="500">
        <div class="workshop-img-caption">
            <p class="text-sm font-semibold text-white drop-shadow">S&L Auto Care — Our Workshop in Makola</p>
        </div>
    </div>

    <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @php
            $caps = [
                ['droplet', 'Detailing', 'Interior & exterior'],
                ['shield-check', 'Protection', 'Paint sealant & waxing'],
                ['wrench', 'Repairs', 'Mechanical & accident'],
                ['bolt', 'Diagnostics', 'EFI tuning & scanning'],
            ];
        @endphp
        @foreach($caps as $i => $c)
            <div class="card p-6" data-reveal data-reveal-delay="{{ $i * 60 }}">
                <span class="inline-flex w-11 h-11 items-center justify-center rounded-xl bg-white/5 text-cream"><x-icon :name="$c[0]" class="w-6 h-6"/></span>
                <h3 class="mt-4 font-semibold text-cream">{{ $c[1] }}</h3>
                <p class="mt-1 text-sm text-cream/70">{{ $c[2] }}</p>
            </div>
        @endforeach
    </div>

    @if($reviews->isNotEmpty())
        <div class="mt-16">
            <h2 class="text-2xl font-extrabold text-cream">What our customers say</h2>
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($reviews as $review)
                    <figure class="card p-6" data-reveal>
                        <div class="text-gold" aria-label="{{ $review->rating }} out of 5">
                            {{ str_repeat('★', $review->rating) }}<span class="text-cream/20">{{ str_repeat('★', 5 - $review->rating) }}</span>
                        </div>
                        <blockquote class="mt-3 text-sm text-cream/80">{{ $review->body }}</blockquote>
                        <figcaption class="mt-3 text-sm font-semibold text-cream">— {{ $review->author_name }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
