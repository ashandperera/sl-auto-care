@extends('layouts.public')

@section('content')
<article class="mx-auto max-w-3xl px-4 py-12">
    <nav aria-label="Breadcrumb" class="text-sm text-charcoal/50">
        <a class="hover:text-gold" href="{{ route('news.index') }}">News</a> <span aria-hidden="true">/</span> <span>{{ $post->title }}</span>
    </nav>
    <h1 class="mt-3 text-3xl md:text-4xl font-extrabold text-navy">{{ $post->title }}</h1>
    <p class="mt-2 text-sm text-charcoal/50">{{ $post->published_at?->format('j M Y') }}@if($post->author) · {{ $post->author->name }}@endif</p>

    @if($post->cover_image_path)
        <img src="{{ asset('storage/'.$post->cover_image_path) }}" alt="{{ $post->title }}" class="mt-6 w-full rounded-2xl object-cover">
    @endif

    <div class="prose prose-navy mt-6 max-w-none text-charcoal/85 leading-relaxed whitespace-pre-line">{{ $post->body }}</div>
</article>
@endsection
