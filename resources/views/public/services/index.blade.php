@extends('layouts.public')

@php
    $iconFor = function ($name): string {
        $name = strtolower($name);
        return match (true) {
            str_contains($name, 'paint'), str_contains($name, 'wax'), str_contains($name, 'sealant'), str_contains($name, 'protection') => 'shield-check',
            str_contains($name, 'oil'), str_contains($name, 'lube'), str_contains($name, 'wash'), str_contains($name, 'quick'), str_contains($name, 'cleaning'), str_contains($name, 'detail') => 'droplet',
            str_contains($name, 'mechanical'), str_contains($name, 'repair'), str_contains($name, 'bodywork'), str_contains($name, 'engine'), str_contains($name, 'brake') => 'wrench',
            str_contains($name, 'diagnos'), str_contains($name, 'technical'), str_contains($name, 'efi'), str_contains($name, 'electr') => 'bolt',
            default => 'sparkles',
        };
    };
@endphp

@section('content')
{{-- Page hero --}}
<section class="relative bg-hero text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 pt-16 pb-20">
        <nav aria-label="Breadcrumb" class="text-sm text-white/50">
            <a class="hover:text-gold" href="{{ route('home') }}">Home</a> <span aria-hidden="true">/</span> <span class="text-white/80">Services</span>
        </nav>
        <p class="eyebrow mt-4"><x-icon name="sparkles" class="w-4 h-4"/> What we do</p>
        <h1 class="mt-3 text-4xl md:text-5xl font-extrabold">Our <span class="text-gradient-gold">services</span></h1>
        <p class="mt-4 max-w-2xl text-white/75">Detailing, paint protection, oil &amp; lubrication, mechanical, electrical and diagnostic care — carried out with attention to detail. Prices are confirmed on enquiry.</p>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-16">
    {{-- Category quick-nav --}}
    @if($categories->isNotEmpty())
        <nav class="flex flex-wrap gap-2 mb-12" aria-label="Service categories">
            @foreach($categories as $category)
                <a href="#cat-{{ $category->slug }}" class="rounded-full border border-black/10 bg-white px-4 py-2 text-sm font-semibold text-navy hover:border-gold hover:text-gold transition">{{ $category->name }}</a>
            @endforeach
        </nav>
    @endif

    @forelse($categories as $category)
        <section id="cat-{{ $category->slug }}" class="scroll-mt-24 mt-14 first:mt-0" data-reveal>
            <div class="flex items-center gap-3">
                <span class="inline-flex w-11 h-11 items-center justify-center rounded-xl bg-navy/5 text-navy">
                    <x-icon :name="$iconFor($category->name)" class="w-6 h-6"/>
                </span>
                <div>
                    <h2 class="text-2xl font-bold text-navy">{{ $category->name }}</h2>
                    @if($category->description)<p class="text-sm text-charcoal/60">{{ $category->description }}</p>@endif
                </div>
            </div>

            <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($category->services as $service)
                    <article class="card card-hover p-6 flex flex-col group">
                        <h3 class="text-lg font-semibold text-navy">{{ $service->name }}</h3>
                        <p class="mt-2 text-sm text-charcoal/70 flex-1">{{ $service->short_description }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="font-numeric font-semibold text-navy">{{ $service->priceLabel() }}</span>
                            @if($service->estimated_duration_minutes)
                                <span class="inline-flex items-center gap-1 text-xs text-charcoal/50"><x-icon name="clock" class="w-3.5 h-3.5"/> ~{{ $service->estimated_duration_minutes }} min</span>
                            @endif
                        </div>
                        <div class="mt-5 flex gap-2">
                            <a href="{{ route('services.show', $service) }}" class="btn btn-outline flex-1 !py-2.5">Details</a>
                            <a href="{{ route('booking.create', ['service' => $service->slug]) }}" class="btn btn-primary flex-1 !py-2.5">Book</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <p class="text-charcoal/70">Services will be published here soon. Please <a class="text-navy underline" href="{{ route('contact') }}">contact us</a> for details.</p>
    @endforelse
</div>
@endsection
