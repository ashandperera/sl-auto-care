@extends('layouts.public')

@section('content')
<section class="relative bg-hero text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 pt-16 pb-20">
        <nav aria-label="Breadcrumb" class="text-sm text-white/50">
            <a class="hover:text-gold" href="{{ route('home') }}">Home</a> <span aria-hidden="true">/</span> <span class="text-white/80">Gallery</span>
        </nav>
        <p class="eyebrow mt-4"><x-icon name="sparkles" class="w-4 h-4"/> Our work</p>
        <h1 class="mt-3 text-4xl md:text-5xl font-extrabold">Gallery</h1>
        <p class="mt-4 max-w-2xl text-white/75">Workshop, before-and-after and completed work.</p>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12">
    <nav class="flex flex-wrap gap-2" aria-label="Gallery categories">
        <a href="{{ route('gallery') }}"
           class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $activeCategory === null ? 'bg-navy text-white' : 'border border-black/10 bg-white text-navy hover:border-gold' }}">All</a>
        @foreach($categories as $cat)
            <a href="{{ route('gallery', ['category' => $cat->value]) }}"
               class="rounded-full px-4 py-2 text-sm font-semibold transition {{ $activeCategory === $cat->value ? 'bg-navy text-white' : 'border border-black/10 bg-white text-navy hover:border-gold' }}">{{ $cat->label() }}</a>
        @endforeach
    </nav>

    @if($items->isEmpty())
        <div class="mt-12 card p-12 text-center">
            <span class="inline-flex w-14 h-14 items-center justify-center rounded-2xl bg-navy/5 text-navy"><x-icon name="sparkles" class="w-7 h-7"/></span>
            <p class="mt-4 text-charcoal/70">No gallery items in this category yet. Check back soon — or <a class="text-navy underline" href="{{ route('booking.create') }}">book your vehicle in</a>.</p>
        </div>
    @else
        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($items as $item)
                <figure class="group relative aspect-[4/3] overflow-hidden rounded-2xl border border-black/5 bg-neutral-light" data-reveal>
                    @if($item->image_path)
                        <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->alt_text }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                    @endif
                    <figcaption class="absolute inset-x-0 bottom-0 translate-y-1 bg-gradient-to-t from-navy-900/85 to-transparent p-4 text-sm text-white opacity-0 group-hover:opacity-100 group-hover:translate-y-0 transition">
                        <span class="block font-semibold">{{ $item->title }}</span>
                        @if($item->caption)<span class="text-white/75">{{ $item->caption }}</span>@endif
                    </figcaption>
                </figure>
            @endforeach
        </div>
        <div class="mt-10">{{ $items->links() }}</div>
    @endif
</div>
@endsection
