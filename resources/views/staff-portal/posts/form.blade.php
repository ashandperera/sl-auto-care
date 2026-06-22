@extends('layouts.staff-portal')

@section('content')
@php($isNew = ! $post->exists)
<a href="{{ route('staff-portal.content.posts.index') }}" class="text-sm text-charcoal/60 hover:text-gold">&larr; All posts</a>
<h1 class="mt-1 text-2xl font-bold text-navy">{{ $isNew ? 'New post' : 'Edit post' }}</h1>

@if($errors->any())
    <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">
        <ul class="list-disc list-inside">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST"
      action="{{ $isNew ? route('staff-portal.content.posts.store') : route('staff-portal.content.posts.update', $post) }}"
      enctype="multipart/form-data" class="mt-6 space-y-4 max-w-2xl">
    @csrf
    @unless($isNew)@method('PATCH')@endunless

    <div>
        <label for="title" class="block text-sm font-medium">Title</label>
        <input id="title" name="title" type="text" required value="{{ old('title', $post->title) }}" class="mt-1 w-full rounded border-gray-300">
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium">Slug <span class="text-charcoal/50">(optional)</span></label>
        <input id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" placeholder="auto from title" class="mt-1 w-full rounded border-gray-300">
    </div>
    <div>
        <label for="excerpt" class="block text-sm font-medium">Excerpt</label>
        <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" class="mt-1 w-full rounded border-gray-300">{{ old('excerpt', $post->excerpt) }}</textarea>
    </div>
    <div>
        <label for="body" class="block text-sm font-medium">Body</label>
        <textarea id="body" name="body" rows="12" required class="mt-1 w-full rounded border-gray-300">{{ old('body', $post->body) }}</textarea>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label for="status" class="block text-sm font-medium">Status</label>
            <select id="status" name="status" class="mt-1 w-full rounded border-gray-300">
                <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
                <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
            </select>
        </div>
        <div>
            <label for="cover_image" class="block text-sm font-medium">Cover image</label>
            <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png,image/webp" class="mt-1 w-full text-sm">
            @if($post->cover_image_path)<img src="{{ asset('storage/'.$post->cover_image_path) }}" class="mt-2 h-16 rounded" alt="">@endif
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn btn-primary">{{ $isNew ? 'Create' : 'Save' }}</button>
        @unless($isNew)
            <a href="{{ route('news.show', $post) }}" target="_blank" class="text-sm text-navy underline">View public page</a>
        @endunless
    </div>
</form>

@unless($isNew)
    <form method="POST" action="{{ route('staff-portal.content.posts.destroy', $post) }}" class="mt-6 max-w-2xl"
          onsubmit="return confirm('Delete this post?')">
        @csrf @method('DELETE')
        <button type="submit" class="text-sm text-accent-red underline">Delete post</button>
    </form>
@endunless
@endsection
