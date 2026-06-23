@extends('layouts.public')

@php
    // Map a service to a representative icon by category keyword.
    $iconFor = function (\App\Models\Service $s): string {
        $name = strtolower(($s->category?->name ?? '').' '.$s->name);
        return match (true) {
            str_contains($name, 'paint'), str_contains($name, 'wax'), str_contains($name, 'sealant') => 'shield-check',
            str_contains($name, 'oil'), str_contains($name, 'lube'), str_contains($name, 'wash'), str_contains($name, 'quick') => 'droplet',
            str_contains($name, 'mechanical'), str_contains($name, 'repair'), str_contains($name, 'engine'), str_contains($name, 'brake') => 'wrench',
            str_contains($name, 'diagnos'), str_contains($name, 'scan'), str_contains($name, 'efi'), str_contains($name, 'electr') => 'bolt',
            default => 'sparkles',
        };
    };
@endphp

@push('head')
    {{-- Display serif for the redesigned hero headline (elegant, editorial) --}}
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
@endpush

@section('content')
@include('partials.structured-data')

{{-- ============ HERO (premium showcase) ============ --}}
@php
    $heroVehicles = [
        ['key' => 'rangerover', 'label' => 'Range Rover', 'img' => 'images/hero_section/hero_rangerover.png'],
        ['key' => 'bens',       'label' => 'Mercedes-AMG', 'img' => 'images/hero_section/hero_bens.png'],
        ['key' => 'byd',        'label' => 'BYD Sealion',  'img' => 'images/hero_section/hero_byd.png'],
        ['key' => 'toyota',     'label' => 'Toyota Aqua',  'img' => 'images/hero_section/hero_toyota.png'],
    ];
    $heroStats = [
        ['icon' => 'car',          'n' => '16,868+',  'raw' => '16868', 'l' => 'Vehicles Serviced'],
        ['icon' => 'check-circle', 'n' => '7 Days',   'raw' => null,    'l' => 'A Week Available'],
        ['icon' => 'clock',        'n' => '8AM–6PM',  'raw' => null,    'l' => 'Opening Hours'],
        ['icon' => 'shield-check', 'n' => 'Premium',  'raw' => null,    'l' => 'Care Promise'],
    ];
    $heroCaps = [
        ['icon' => 'sparkles',     't' => 'Detailing',         's' => 'Interior & Exterior'],
        ['icon' => 'shield-check', 't' => 'Paint Protection',  's' => 'PPF & Sealants'],
        ['icon' => 'droplet',      't' => 'Lubrication',       's' => 'Engine & Drivetrain'],
        ['icon' => 'bolt',         't' => 'Diagnostics',       's' => 'Advanced Scanning'],
        ['icon' => 'wrench',       't' => 'Mechanical Repairs','s' => 'Reliable & Precise'],
    ];
@endphp

<section class="hero-screen relative isolate flex h-dvh max-h-dvh flex-col overflow-hidden bg-ink text-white"
         data-hero-morph
         data-hero-vehicles="{{ json_encode(array_map(fn($v) => ['label' => $v['label'], 'img' => asset($v['img'])], $heroVehicles), JSON_HEX_APOS | JSON_HEX_QUOT) }}">

    {{-- Background: gooey blur-morph between the vehicle scenes (full bleed) --}}
    <div class="hero-morph absolute inset-0 -z-20" aria-hidden="true">
        <img data-hero-img="1" src="{{ asset($heroVehicles[0]['img']) }}"
             alt="S&L Auto Care — featured vehicle on the detailing stage"
             class="absolute inset-0 h-full w-full object-cover md:object-[70%_center] lg:object-[right_center] will-change-[opacity,filter]"
             width="1672" height="941" loading="eager" fetchpriority="high">
        <img data-hero-img="2" src="{{ asset($heroVehicles[1]['img']) }}" alt=""
             class="absolute inset-0 h-full w-full object-cover md:object-[70%_center] lg:object-[right_center] will-change-[opacity,filter]"
             width="1672" height="941" loading="eager">
    </div>
    {{-- Legibility scrims: darken only behind the left copy; keep the vehicle side open --}}
    <div class="absolute inset-y-0 left-0 -z-10 w-full max-w-xl bg-gradient-to-r from-ink via-ink/45 to-transparent lg:max-w-2xl" aria-hidden="true"></div>
    <div class="absolute inset-0 -z-10 bg-gradient-to-t from-ink/25 via-transparent to-ink/15" aria-hidden="true"></div>

    {{-- Upper area: copy + stats + dots --}}
    <div class="hero-body relative mx-auto flex w-full max-w-7xl min-h-0 flex-1 flex-col justify-center px-4 pb-2 pt-[4.75rem]">
        <div class="w-full min-h-0" data-reveal>
            <a href="{{ route('home') }}" class="hero-brand group mb-4 inline-block sm:mb-5 lg:mb-6" data-hero-brand aria-label="{{ $settings->get('business.name') }} — home">
                <img src="{{ asset('images/logo.png') }}" alt="" class="hero-brand-logo h-12 w-auto sm:h-14 lg:h-16" width="160" height="126" role="presentation">
            </a>

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-start lg:gap-x-8 xl:gap-x-12">
                <div class="max-w-xl">
                    <h1 class="hero-headline text-4xl sm:text-5xl lg:text-[3.15rem] xl:text-[3.35rem]">
                        Excellence<br>
                        in every <span class="text-gradient-gold italic">detail.</span><br>
                        Every time.
                    </h1>

                    <div class="hero-rule mt-4 lg:mt-5"></div>

                    <p class="mt-4 max-w-md text-sm leading-relaxed text-white/70 sm:text-base lg:mt-5">
                        Premium auto care with meticulous attention. From advanced protection to
                        precision service, we elevate every drive.
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-3 lg:mt-6">
                        <a href="{{ route('booking.create') }}" class="btn btn-primary !px-5 !py-2.5">Book Appointment <x-icon name="arrow-right" class="w-4 h-4"/></a>
                        <a href="{{ route('services.index') }}" class="btn btn-ghost-light !px-5 !py-2.5">Explore Services <x-icon name="arrow-right" class="w-4 h-4"/></a>
                    </div>

                    <a href="{{ $settings->get('business.map_url') }}" rel="noopener" target="_blank"
                       class="mt-4 inline-flex items-center gap-2 text-sm font-semibold text-gold transition hover:text-gold-300 lg:mt-5">
                        <x-icon name="navigation" class="w-4 h-4"/> Get Directions <x-icon name="chevron-right" class="w-4 h-4"/>
                    </a>
                </div>

                {{-- Stats: vertical stack, top-aligned with the headline --}}
                <dl class="hero-stats hidden lg:block lg:self-start">
                    @foreach($heroStats as $stat)
                        <div class="hero-stat">
                            <span class="hero-stat-ico">
                                <x-icon :name="$stat['icon']" class="w-5 h-5"/>
                            </span>
                            <div class="min-w-0">
                                <dd class="font-numeric text-lg font-bold leading-none text-white"
                                    @if(!empty($stat['raw'])) data-counter="{{ $stat['raw'] }}" data-counter-target="{{ $stat['n'] }}" @endif>{{ $stat['n'] }}</dd>
                                <dt class="mt-1.5 text-xs leading-snug text-white/55">{{ $stat['l'] }}</dt>
                            </div>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>

        {{-- Carousel dots (above capability strip) --}}
        <div class="hero-dots mt-3 flex shrink-0 items-center justify-end gap-2.5 lg:mt-4">
            @foreach($heroVehicles as $i => $v)
                <button type="button" class="hero-dot" data-hero-dot data-index="{{ $i }}"
                        aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                        aria-label="Show {{ $v['label'] }}"></button>
            @endforeach
        </div>
    </div>

    {{-- Capability strip (bottom band) --}}
    <div class="hero-cap-strip relative z-10 shrink-0 border-t border-white/10 bg-ink/20 backdrop-blur-sm">
        {{-- Mobile: slow horizontal carousel (original hero-cap design) --}}
        <div class="hero-cap-carousel md:hidden" data-hero-cap-carousel>
            <div class="hero-cap-carousel-viewport">
                <ul class="hero-cap-carousel-track">
                    @foreach($heroCaps as $cap)
                        <li class="hero-cap">
                            <span class="hero-cap-ico"><x-icon :name="$cap['icon']" class="w-5 h-5"/></span>
                            <span class="min-w-0">
                                <span class="block text-sm font-semibold text-white">{{ $cap['t'] }}</span>
                                <span class="block text-xs text-white/55">{{ $cap['s'] }}</span>
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Tablet / desktop: grid --}}
        <ul class="mx-auto hidden max-w-7xl grid-cols-2 gap-x-4 gap-y-3 px-4 py-3 sm:grid-cols-3 sm:gap-x-5 md:grid lg:grid-cols-5 lg:gap-x-6 lg:py-4">
            @foreach($heroCaps as $cap)
                <li class="hero-cap">
                    <span class="hero-cap-ico"><x-icon :name="$cap['icon']" class="w-5 h-5"/></span>
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-white">{{ $cap['t'] }}</span>
                        <span class="block text-xs text-white/55">{{ $cap['s'] }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

{{-- ============ MOBILE STATS STRIP (lg+ shows the hero stats card) ============ --}}
<div class="mobile-stats-strip" role="region" aria-label="Key statistics">
    @foreach($heroStats as $stat)
    <div class="mobile-stats-strip-item">
        <span class="inline-flex w-9 h-9 shrink-0 items-center justify-center rounded-xl bg-gold/10 text-gold">
            <x-icon :name="$stat['icon']" class="w-4 h-4"/>
        </span>
        <div class="min-w-0">
            <p class="font-numeric text-sm font-bold text-white leading-none"
               @if(!empty($stat['raw'])) data-counter="{{ $stat['raw'] }}" data-counter-target="{{ $stat['n'] }}" @endif>{{ $stat['n'] }}</p>
            <p class="mt-0.5 text-[0.7rem] text-white/50 leading-tight truncate">{{ $stat['l'] }}</p>
        </div>
    </div>
    @endforeach
</div>

{{-- Sticky Book button visible on mobile until hero scrolls out of view --}}
<a href="{{ route('booking.create') }}" class="sticky-book-btn btn btn-primary shadow-[0_8px_32px_-8px_rgba(201,162,74,0.6)] hide md:hidden">
    Book a Service <x-icon name="arrow-right" class="w-4 h-4"/>
</a>

<!-- {{-- ============ CAPABILITIES STRIP ============ --}}
<section class="border-y border-white/10 bg-surface">
    <div class="mx-auto max-w-7xl px-4 py-6 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm font-semibold text-cream/70">
        @foreach(['Vehicle Detailing','Paint Protection','Oil & Lubrication','Mechanical Repairs','EFI Tuning & Diagnostics','Genuine Parts'] as $cap)
            <span class="inline-flex items-center gap-2"><x-icon name="check-circle" class="w-4 h-4 text-gold"/> {{ $cap }}</span>
        @endforeach
    </div>
</section> -->

{{-- ============ FEATURED SERVICES (BENTO) ============ --}}
<section class="mx-auto max-w-7xl px-4 py-20">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-reveal>
        <div>
            <p class="eyebrow"><x-icon name="sparkles" class="w-4 h-4"/> What we do</p>
            <h2 class="mt-3 text-3xl md:text-4xl font-bold text-cream">Signature services</h2>
        </div>
        <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-cream hover:text-gold transition">
            View all services <x-icon name="arrow-right" class="w-4 h-4"/>
        </a>
    </div>

    @if($featuredServices->isEmpty())
        <p class="mt-8 text-cream/70">Services will be listed here soon.</p>
    @else
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($featuredServices as $i => $service)
                <article class="card card-hover p-6 flex flex-col {{ $i === 0 ? 'lg:row-span-2 lg:col-span-1 bg-surface text-white !border-white/10' : '' }}"
                         data-reveal data-reveal-delay="{{ $i * 70 }}">
                    <span class="inline-flex w-12 h-12 items-center justify-center rounded-xl {{ $i === 0 ? 'bg-white/10 text-gold' : 'bg-gold/10 text-gold' }}">
                        <x-icon :name="$iconFor($service)" class="w-6 h-6"/>
                    </span>
                    <h3 class="mt-5 text-xl font-semibold {{ $i === 0 ? 'text-white' : 'text-cream' }}">{{ $service->name }}</h3>
                    <p class="mt-2 text-sm {{ $i === 0 ? 'text-white/70' : 'text-cream/70' }} flex-1">{{ $service->short_description }}</p>
                    <div class="mt-5 flex items-center justify-between">
                        <span class="font-numeric font-semibold {{ $i === 0 ? 'text-gold' : 'text-cream' }}">{{ $service->priceLabel() }}</span>
                        <a href="{{ route('services.show', $service) }}" class="inline-flex items-center gap-1 text-sm font-semibold {{ $i === 0 ? 'text-gold' : 'text-cream hover:text-gold' }} transition">
                            Learn more <x-icon name="chevron-right" class="w-4 h-4"/>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

{{-- ============ WHY US ============ --}}
<section class="bg-surface border-y border-white/10">
    <div class="mx-auto max-w-7xl px-4 py-20">
        <div class="max-w-2xl" data-reveal>
            <p class="eyebrow"><x-icon name="shield-check" class="w-4 h-4"/> Why S&L Auto Care</p>
            <h2 class="mt-3 text-3xl md:text-4xl font-bold text-cream">Established care you can trust</h2>
            <p class="mt-3 text-cream/70">Originally S&amp;L Importers — a genuine oil and spare-parts dealer — now a full-service auto-care centre serving Makola and the greater Colombo north.</p>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @php
                $values = [
                    ['icon' => 'sparkles', 'title' => 'Attention to detail', 'body' => 'Careful, methodical work on every vehicle — from interiors to paintwork.'],
                    ['icon' => 'shield-check', 'title' => 'Genuine parts & oils', 'body' => 'An authorised dealer for genuine engine oils, filters and spare parts.'],
                    ['icon' => 'wrench', 'title' => 'Full-service workshop', 'body' => 'Detailing, mechanical, electrical, electronic and accident repairs under one roof.'],
                    ['icon' => 'bolt', 'title' => 'EFI tuning & diagnostics', 'body' => 'Computerised diagnostics, vehicle scanning and EFI engine tune-ups.'],
                    ['icon' => 'droplet', 'title' => 'Hybrid & EFI safe', 'body' => 'Engine-room cleaning designed to be safe for hybrid and EFI vehicles.'],
                    ['icon' => 'map-pin', 'title' => 'Easy to reach', 'body' => 'On Makola Road near Thambiligasmulla Junction, open seven days a week.'],
                ];
            @endphp
            @foreach($values as $i => $v)
                <div class="card p-6" data-reveal data-reveal-delay="{{ $i * 60 }}">
                    <span class="inline-flex w-11 h-11 items-center justify-center rounded-xl bg-white/5 text-cream">
                        <x-icon :name="$v['icon']" class="w-6 h-6"/>
                    </span>
                    <h3 class="mt-4 font-semibold text-cream">{{ $v['title'] }}</h3>
                    <p class="mt-1.5 text-sm text-cream/70">{{ $v['body'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PROCESS ============ --}}
<section class="mx-auto max-w-7xl px-4 py-20">
    <div class="text-center max-w-2xl mx-auto" data-reveal>
        <p class="eyebrow justify-center"><x-icon name="check-circle" class="w-4 h-4"/> Simple process</p>
        <h2 class="mt-3 text-3xl md:text-4xl font-bold text-cream">From booking to collection</h2>
    </div>
    <ol class="mt-12 grid gap-6 md:grid-cols-4">
        @php
            $steps = [
                ['Request', 'Send your preferred date, time and services online.'],
                ['We confirm', 'Our team contacts you to confirm the appointment.'],
                ['We care for it', 'Your vehicle is serviced with attention to detail.'],
                ['Collect', 'We let you know the moment it’s ready for collection.'],
            ];
        @endphp
        @foreach($steps as $i => $step)
            <li class="relative" data-reveal data-reveal-delay="{{ $i * 80 }}">
                @if($i < count($steps) - 1)
                    <span class="process-connector" aria-hidden="true"></span>
                @endif
                <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gold/10 border border-gold/20 text-gold font-numeric text-xl font-bold mb-4">
                    0{{ $i + 1 }}
                </span>
                <h3 class="mt-2 font-semibold text-cream">{{ $step[0] }}</h3>
                <p class="mt-1 text-sm text-cream/70">{{ $step[1] }}</p>
            </li>
        @endforeach
    </ol>
</section>

{{-- ============ GALLERY PREVIEW ============ --}}
@if($galleryPreview->isNotEmpty())
<section class="bg-surface border-y border-white/10">
    <div class="mx-auto max-w-7xl px-4 py-20">
        <div class="flex items-end justify-between" data-reveal>
            <div>
                <p class="eyebrow"><x-icon name="sparkles" class="w-4 h-4"/> Our work</p>
                <h2 class="mt-3 text-3xl md:text-4xl font-bold text-cream">Recent results</h2>
            </div>
            <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-cream hover:text-gold transition">View gallery <x-icon name="arrow-right" class="w-4 h-4"/></a>
        </div>
        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($galleryPreview as $item)
                <figure class="group relative aspect-[4/3] overflow-hidden rounded-2xl border border-white/10 bg-ink" data-reveal>
                    @if($item->image_path)
                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->alt_text }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                    @endif
                    @if($item->caption)
                        <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink/90 to-transparent p-4 text-sm text-white">{{ $item->caption }}</figcaption>
                    @endif
                </figure>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ LOCATION / CTA ============ --}}
<section class="mx-auto max-w-7xl px-4 py-20">
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="card p-8 lg:p-10" data-reveal>
            <p class="eyebrow"><x-icon name="map-pin" class="w-4 h-4"/> Visit the workshop</p>
            <h2 class="mt-3 text-2xl md:text-3xl font-bold text-cream">Find us in Makola</h2>
            <address class="mt-4 not-italic text-cream/80">{!! nl2br(e($settings->get('business.address'))) !!}</address>
            <p class="mt-3 inline-flex items-center gap-2 text-cream/70"><x-icon name="clock" class="w-5 h-5 text-gold"/> {!! nl2br(e($settings->get('business.hours'))) !!}</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ $settings->get('business.map_url') }}" rel="noopener" target="_blank" class="btn btn-secondary"><x-icon name="navigation" class="w-5 h-5"/> Get Directions</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Contact details</a>
            </div>
        </div>
        <div class="relative overflow-hidden rounded-2xl bg-hero text-white p-8 lg:p-10 flex flex-col justify-center" data-reveal data-reveal-delay="100">
            <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
            <div class="relative">
                <h2 class="text-2xl md:text-3xl font-bold">Ready to book your vehicle in?</h2>
                <p class="mt-3 text-white/75 max-w-md">Request your preferred date and time online — our team confirms the rest.</p>
                <a href="{{ route('booking.create') }}" class="btn btn-primary mt-6 self-start">Book a Service <x-icon name="arrow-right" class="w-4 h-4"/></a>
            </div>
        </div>
    </div>
</section>
@endsection
