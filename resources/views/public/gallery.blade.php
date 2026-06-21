@extends('layouts.public')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12">
    <h1 class="text-3xl md:text-4xl font-bold text-navy">Gallery</h1>
    <p class="mt-3 text-charcoal/70">Workshop, before-and-after and completed work.</p>

    <nav class="mt-6 flex flex-wrap gap-2" aria-label="Gallery categories">
        <a href="{{ route('gallery') }}"
           class="btn {{ $activeCategory === null ? 'btn-secondary' : 'btn-outline' }} !py-2 !px-4 text-sm">All</a>
        @foreach($categories as $cat)
            <a href="{{ route('gallery', ['category' => $cat->value]) }}"
               class="btn {{ $activeCategory === $cat->value ? 'btn-secondary' : 'btn-outline' }} !py-2 !px-4 text-sm">{{ $cat->label() }}</a>
        @endforeach
    </nav>

    @if($items->isEmpty())
        <p class="mt-10 text-charcoal/70">No gallery items yet. Check back soon.</p>
    @else
        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($items as $item)
                <figure class="bg-white border rounded overflow-hidden">
                    <div class="aspect-video bg-neutral-light">
                        @if($item->image_path)
                            <img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->alt_text }}" class="h-full w-full object-cover" loading="lazy">
                        @endif
                    </div>
                    @if($item->caption)
                        <figcaption class="p-3 text-sm text-charcoal/70">{{ $item->caption }}</figcaption>
                    @endif
                </figure>
            @endforeach
        </div>
        <div class="mt-8">{{ $items->links() }}</div>
    @endif
</div>
@endsection
