@extends('layouts.staff-portal')

@php(use App\Enums\GalleryCategory)

@section('content')
<h1 class="text-2xl font-bold text-navy">Gallery</h1>

@if($errors->any())
    <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('staff-portal.content.gallery.store') }}" enctype="multipart/form-data"
      class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5 items-end bg-white border rounded-lg p-4">
    @csrf
    <div class="lg:col-span-1"><label class="block text-xs text-charcoal/60">Title</label>
        <input name="title" required class="mt-1 w-full rounded border-gray-300 text-sm"></div>
    <div><label class="block text-xs text-charcoal/60">Category</label>
        <select name="category" class="mt-1 w-full rounded border-gray-300 text-sm">
            @foreach(GalleryCategory::cases() as $cat)<option value="{{ $cat->value }}">{{ $cat->label() }}</option>@endforeach
        </select></div>
    <div><label class="block text-xs text-charcoal/60">Alt text</label>
        <input name="alt_text" required class="mt-1 w-full rounded border-gray-300 text-sm"></div>
    <div><label class="block text-xs text-charcoal/60">Image</label>
        <input name="image" type="file" accept="image/jpeg,image/png,image/webp" required class="mt-1 w-full text-sm"></div>
    <button type="submit" class="btn btn-primary">Upload</button>
</form>

<div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
    @forelse($items as $item)
        <div class="rounded-lg border bg-white overflow-hidden">
            @if($item->image_path)<img src="{{ asset('storage/'.$item->image_path) }}" alt="{{ $item->alt_text }}" class="aspect-[4/3] w-full object-cover">@endif
            <div class="p-3">
                <p class="text-sm font-medium text-navy">{{ $item->title }}</p>
                <p class="text-xs text-charcoal/50">{{ $item->category->label() }} · {{ $item->published ? 'Visible' : 'Hidden' }}</p>
                <div class="mt-2 flex gap-2">
                    <form method="POST" action="{{ route('staff-portal.content.gallery.publish', $item) }}">@csrf @method('PATCH')
                        <button class="text-xs text-navy underline">{{ $item->published ? 'Hide' : 'Show' }}</button></form>
                    <form method="POST" action="{{ route('staff-portal.content.gallery.destroy', $item) }}" onsubmit="return confirm('Remove image?')">@csrf @method('DELETE')
                        <button class="text-xs text-accent-red underline">Delete</button></form>
                </div>
            </div>
        </div>
    @empty
        <p class="col-span-full text-center text-charcoal/60 py-10">No gallery images yet.</p>
    @endforelse
</div>
<div class="mt-6">{{ $items->links() }}</div>
@endsection
