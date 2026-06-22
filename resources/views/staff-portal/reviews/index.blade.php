@extends('layouts.staff-portal')

@section('content')
<h1 class="text-2xl font-bold text-navy">Reviews</h1>

@if($errors->any())
    <div role="alert" class="mt-4 rounded border border-accent-red bg-red-50 px-4 py-3 text-sm text-accent-red">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('staff-portal.content.reviews.store') }}"
      class="mt-4 grid gap-3 sm:grid-cols-4 items-end bg-white border rounded-lg p-4">
    @csrf
    <div><label class="block text-xs text-charcoal/60">Customer name</label>
        <input name="author_name" required class="mt-1 w-full rounded border-gray-300 text-sm"></div>
    <div><label class="block text-xs text-charcoal/60">Rating</label>
        <select name="rating" class="mt-1 w-full rounded border-gray-300 text-sm">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor</select></div>
    <div class="sm:col-span-2"><label class="block text-xs text-charcoal/60">Review</label>
        <input name="body" required maxlength="2000" class="mt-1 w-full rounded border-gray-300 text-sm"></div>
    <button type="submit" class="btn btn-primary sm:col-span-4 sm:w-auto">Add review</button>
</form>

<div class="mt-6 space-y-3">
    @forelse($reviews as $review)
        <div class="rounded-lg border bg-white p-4">
            <div class="flex items-center justify-between">
                <span class="font-medium text-navy">{{ $review->author_name }} <span class="text-gold">{{ str_repeat('★', $review->rating) }}</span></span>
                <span class="text-xs rounded-full px-2 py-0.5 {{ ['pending'=>'bg-amber-100 text-amber-800','approved'=>'bg-green-100 text-green-800','rejected'=>'bg-red-100 text-red-700'][$review->status] }}">{{ ucfirst($review->status) }}@if($review->is_featured) · Featured @endif</span>
            </div>
            <p class="mt-2 text-sm text-charcoal/80">{{ $review->body }}</p>
            <div class="mt-3 flex flex-wrap gap-3 text-xs">
                @foreach(['approved'=>'Approve','pending'=>'Pending','rejected'=>'Reject'] as $st => $label)
                    <form method="POST" action="{{ route('staff-portal.content.reviews.status', $review) }}">@csrf @method('PATCH')
                        <input type="hidden" name="status" value="{{ $st }}">
                        <button class="underline {{ $review->status === $st ? 'text-navy font-semibold' : 'text-charcoal/60' }}">{{ $label }}</button></form>
                @endforeach
                <form method="POST" action="{{ route('staff-portal.content.reviews.featured', $review) }}">@csrf @method('PATCH')
                    <button class="underline text-navy">{{ $review->is_featured ? 'Unfeature' : 'Feature' }}</button></form>
                <form method="POST" action="{{ route('staff-portal.content.reviews.destroy', $review) }}" onsubmit="return confirm('Delete review?')">@csrf @method('DELETE')
                    <button class="underline text-accent-red">Delete</button></form>
            </div>
        </div>
    @empty
        <p class="text-center text-charcoal/60 py-10">No reviews yet.</p>
    @endforelse
</div>
<div class="mt-6">{{ $reviews->links() }}</div>
@endsection
