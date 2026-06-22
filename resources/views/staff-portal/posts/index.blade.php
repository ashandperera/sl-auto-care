@extends('layouts.staff-portal')

@section('content')
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-navy">News &amp; blog</h1>
    <a href="{{ route('staff-portal.content.posts.create') }}" class="btn btn-primary">New post</a>
</div>

<div class="mt-6 overflow-x-auto bg-white border rounded-lg">
    <table class="min-w-full text-sm">
        <thead class="bg-neutral-light text-left text-charcoal/60">
            <tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Published</th><th class="px-4 py-3">Author</th></tr>
        </thead>
        <tbody class="divide-y">
            @forelse($posts as $post)
                <tr class="hover:bg-neutral-light/50">
                    <td class="px-4 py-3"><a href="{{ route('staff-portal.content.posts.edit', $post) }}" class="font-medium text-navy hover:text-gold">{{ $post->title }}</a></td>
                    <td class="px-4 py-3">{{ ucfirst($post->status) }}</td>
                    <td class="px-4 py-3">{{ $post->published_at?->format('j M Y') ?? '—' }}</td>
                    <td class="px-4 py-3 text-charcoal/70">{{ $post->author?->name ?? '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-charcoal/60">No posts yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $posts->links() }}</div>
@endsection
