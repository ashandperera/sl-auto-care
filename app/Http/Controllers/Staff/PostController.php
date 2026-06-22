<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\PostRequest;
use App\Models\Post;
use App\Services\Media\ImageUploadService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function __construct(private readonly ImageUploadService $images) {}

    public function index(): View
    {
        return view('staff-portal.posts.index', [
            'noindex' => true,
            'metaTitle' => 'News & blog',
            'posts' => Post::with('author')->orderByDesc('created_at')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('staff-portal.posts.form', [
            'noindex' => true,
            'metaTitle' => 'New post',
            'post' => new Post(['status' => 'draft']),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('cover_image')) {
            $data['cover_image_path'] = $this->images->store($request->file('cover_image'), 'posts');
        }

        $data['author_id'] = $request->user()->id;
        $post = Post::create($data);

        return redirect()->route('staff-portal.content.posts.edit', $post)->with('status', 'Post created.');
    }

    public function edit(Post $post): View
    {
        return view('staff-portal.posts.form', [
            'noindex' => true,
            'metaTitle' => 'Edit post',
            'post' => $post,
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->hasFile('cover_image')) {
            $this->images->delete($post->cover_image_path);
            $data['cover_image_path'] = $this->images->store($request->file('cover_image'), 'posts');
        }

        $post->update($data);

        return back()->with('status', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->images->delete($post->cover_image_path);
        $post->delete();

        return redirect()->route('staff-portal.content.posts.index')->with('status', 'Post deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(PostRequest $request): array
    {
        $validated = $request->validated();
        $postId = $request->route('post')?->id;
        $slug = $validated['slug'] ?? null ?: $this->uniqueSlug(Str::slug($validated['title']), $postId);

        return [
            'title' => $validated['title'],
            'slug' => $slug,
            'excerpt' => $validated['excerpt'] ?? null,
            'body' => $validated['body'],
            'status' => $validated['status'],
            // Stamp publish time when first published; keep it once set.
            'published_at' => $validated['status'] === 'published'
                ? ($request->route('post')?->published_at ?? now())
                : null,
        ];
    }

    private function uniqueSlug(string $base, ?int $ignoreId): string
    {
        $base = $base ?: 'post';
        $slug = $base;
        $n = 2;

        while (Post::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }
}
