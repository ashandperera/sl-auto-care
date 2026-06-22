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

@section('content')
@include('partials.structured-data')

{{-- ============ HERO ============ --}}
<section class="relative bg-hero text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 pt-20 pb-24 md:pt-28 md:pb-32">
        <div class="max-w-3xl" data-reveal>
            <p class="eyebrow"><x-icon name="map-pin" class="w-4 h-4"/> Makola · Kiribathgoda</p>
            <h1 class="mt-4 text-4xl sm:text-5xl md:text-6xl font-extrabold leading-[1.05]">
                We take care of <span class="text-gradient-gold">your vehicle</span>, like it's our own.
            </h1>
            <p class="mt-6 text-lg text-white/75 max-w-xl">
                Professional detailing, paint protection, lubrication, mechanical, electrical and
                diagnostic care — delivered with experienced workmanship and real attention to detail.
            </p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}" class="btn btn-primary">Book a Service <x-icon name="arrow-right" class="w-4 h-4"/></a>
                <a href="{{ route('services.index') }}" class="btn btn-ghost-light">Explore Services</a>
                <a href="{{ route('contact') }}" class="btn btn-ghost-light"><x-icon name="navigation" class="w-5 h-5"/> Get Directions</a>
            </div>
        </div>

        {{-- Stat chips --}}
        <dl class="relative mt-14 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-3xl" data-reveal data-reveal-delay="120">
            @php
                $stats = [
                    ['n' => $serviceCount.'+', 'l' => 'Services offered'],
                    ['n' => $categoryCount, 'l' => 'Care categories'],
                    ['n' => '7', 'l' => 'Days a week'],
                    ['n' => '8–6', 'l' => 'Open daily'],
                ];
            @endphp
            @foreach($stats as $stat)
                <div class="glass-dark rounded-2xl px-5 py-4">
                    <dd class="font-numeric text-3xl font-bold text-gold leading-none">{{ $stat['n'] }}</dd>
                    <dt class="mt-1 text-xs uppercase tracking-wide text-white/60">{{ $stat['l'] }}</dt>
                </div>
            @endforeach
        </dl>
    </div>
    <div class="absolute bottom-0 inset-x-0 h-16 bg-gradient-to-b from-transparent to-neutral-light"></div>
</section>

{{-- ============ CAPABILITIES STRIP ============ --}}
<section class="border-y border-black/5 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-6 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm font-semibold text-navy/70">
        @foreach(['Vehicle Detailing','Paint Protection','Oil & Lubrication','Mechanical Repairs','EFI Tuning & Diagnostics','Genuine Parts'] as $cap)
            <span class="inline-flex items-center gap-2"><x-icon name="check-circle" class="w-4 h-4 text-gold"/> {{ $cap }}</span>
        @endforeach
    </div>
</section>

{{-- ============ FEATURED SERVICES (BENTO) ============ --}}
<section class="mx-auto max-w-7xl px-4 py-20">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4" data-reveal>
        <div>
            <p class="eyebrow"><x-icon name="sparkles" class="w-4 h-4"/> What we do</p>
            <h2 class="mt-3 text-3xl md:text-4xl font-bold text-navy">Signature services</h2>
        </div>
        <a href="{{ route('services.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold transition">
            View all services <x-icon name="arrow-right" class="w-4 h-4"/>
        </a>
    </div>

    @if($featuredServices->isEmpty())
        <p class="mt-8 text-charcoal/70">Services will be listed here soon.</p>
    @else
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($featuredServices as $i => $service)
                <article class="card card-hover p-6 flex flex-col {{ $i === 0 ? 'lg:row-span-2 lg:col-span-1 bg-navy text-white !border-navy-700' : '' }}"
                         data-reveal data-reveal-delay="{{ $i * 70 }}">
                    <span class="inline-flex w-12 h-12 items-center justify-center rounded-xl {{ $i === 0 ? 'bg-white/10 text-gold' : 'bg-gold/10 text-gold' }}">
                        <x-icon :name="$iconFor($service)" class="w-6 h-6"/>
                    </span>
                    <h3 class="mt-5 text-xl font-semibold {{ $i === 0 ? 'text-white' : 'text-navy' }}">{{ $service->name }}</h3>
                    <p class="mt-2 text-sm {{ $i === 0 ? 'text-white/70' : 'text-charcoal/70' }} flex-1">{{ $service->short_description }}</p>
                    <div class="mt-5 flex items-center justify-between">
                        <span class="font-numeric font-semibold {{ $i === 0 ? 'text-gold' : 'text-navy' }}">{{ $service->priceLabel() }}</span>
                        <a href="{{ route('services.show', $service) }}" class="inline-flex items-center gap-1 text-sm font-semibold {{ $i === 0 ? 'text-gold' : 'text-navy hover:text-gold' }} transition">
                            Learn more <x-icon name="chevron-right" class="w-4 h-4"/>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>

{{-- ============ WHY US ============ --}}
<section class="bg-white border-y border-black/5">
    <div class="mx-auto max-w-7xl px-4 py-20">
        <div class="max-w-2xl" data-reveal>
            <p class="eyebrow"><x-icon name="shield-check" class="w-4 h-4"/> Why S&L Auto Care</p>
            <h2 class="mt-3 text-3xl md:text-4xl font-bold text-navy">Established care you can trust</h2>
            <p class="mt-3 text-charcoal/70">Originally S&amp;L Importers — a genuine oil and spare-parts dealer — now a full-service auto-care centre serving Makola and the greater Colombo north.</p>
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
                    <span class="inline-flex w-11 h-11 items-center justify-center rounded-xl bg-navy/5 text-navy">
                        <x-icon :name="$v['icon']" class="w-6 h-6"/>
                    </span>
                    <h3 class="mt-4 font-semibold text-navy">{{ $v['title'] }}</h3>
                    <p class="mt-1.5 text-sm text-charcoal/70">{{ $v['body'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ PROCESS ============ --}}
<section class="mx-auto max-w-7xl px-4 py-20">
    <div class="text-center max-w-2xl mx-auto" data-reveal>
        <p class="eyebrow justify-center"><x-icon name="check-circle" class="w-4 h-4"/> Simple process</p>
        <h2 class="mt-3 text-3xl md:text-4xl font-bold text-navy">From booking to collection</h2>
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
                <span class="font-numeric text-5xl font-bold text-gold/30">0{{ $i + 1 }}</span>
                <h3 class="mt-2 font-semibold text-navy">{{ $step[0] }}</h3>
                <p class="mt-1 text-sm text-charcoal/70">{{ $step[1] }}</p>
            </li>
        @endforeach
    </ol>
</section>

{{-- ============ GALLERY PREVIEW ============ --}}
@if($galleryPreview->isNotEmpty())
<section class="bg-white border-y border-black/5">
    <div class="mx-auto max-w-7xl px-4 py-20">
        <div class="flex items-end justify-between" data-reveal>
            <div>
                <p class="eyebrow"><x-icon name="sparkles" class="w-4 h-4"/> Our work</p>
                <h2 class="mt-3 text-3xl md:text-4xl font-bold text-navy">Recent results</h2>
            </div>
            <a href="{{ route('gallery') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-navy hover:text-gold transition">View gallery <x-icon name="arrow-right" class="w-4 h-4"/></a>
        </div>
        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($galleryPreview as $item)
                <figure class="group relative aspect-[4/3] overflow-hidden rounded-2xl border border-black/5 bg-neutral-light" data-reveal>
                    @if($item->image_path)
                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->alt_text }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                    @endif
                    @if($item->caption)
                        <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-navy-900/80 to-transparent p-4 text-sm text-white">{{ $item->caption }}</figcaption>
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
            <h2 class="mt-3 text-2xl md:text-3xl font-bold text-navy">Find us in Makola</h2>
            <address class="mt-4 not-italic text-charcoal/80">{!! nl2br(e($settings->get('business.address'))) !!}</address>
            <p class="mt-3 inline-flex items-center gap-2 text-charcoal/70"><x-icon name="clock" class="w-5 h-5 text-gold"/> {!! nl2br(e($settings->get('business.hours'))) !!}</p>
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
