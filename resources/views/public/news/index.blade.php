@extends('layouts.public')

@section('content')
<section class="relative bg-hero text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid" aria-hidden="true"></div>
    <div class="relative mx-auto max-w-7xl px-4 pt-16 pb-20">
        <nav aria-label="Breadcrumb" class="text-sm text-white/50">
            <a class="hover:text-gold" href="{{ route('home') }}">Home</a> <span aria-hidden="true">/</span> <span class="text-white/80">News</span>
        </nav>
        <h1 class="mt-3 text-4xl md:text-5xl font-extrabold">News &amp; <span class="text-gradient-gold">updates</span></h1>
    </div>
</section>

<div class="mx-auto max-w-7xl px-4 py-12">
    @if($posts->isEmpty())
        <div class="card p-12 text-center text-charcoal/60">No news yet. Check back soon.</div>
    @else
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($posts as $post)
                <a href="{{ route('news.show', $post) }}" class="card overflow-hidden group" data-reveal>
                    @if($post->cover_image_path)
                        <img src="{{ asset('storage/'.$post->cover_image_path) }}" alt="{{ $post->title }}" class="aspect-[16/9] w-full object-cover transition group-hover:scale-105" loading="lazy">
                    @endif
                    <div class="p-5">
                        <p class="text-xs text-charcoal/50">{{ $post->published_at?->format('j M Y') }}</p>
                        <h2 class="mt-1 font-semibold text-navy group-hover:text-gold transition">{{ $post->title }}</h2>
                        @if($post->excerpt)<p class="mt-2 text-sm text-charcoal/70">{{ $post->excerpt }}</p>@endif
                    </div>
                </a>
            @endforeach
        </div>
        <div class="mt-10">{{ $posts->links() }}</div>
    @endif
</div>
@endsection
