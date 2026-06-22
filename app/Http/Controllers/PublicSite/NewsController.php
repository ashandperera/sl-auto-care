<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Contracts\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        return view('public.news.index', [
            'metaTitle' => 'News & updates',
            'posts' => Post::published()->orderByDesc('published_at')->paginate(9),
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->isPublished(), 404);

        return view('public.news.show', [
            'metaTitle' => $post->title,
            'metaDescription' => $post->excerpt,
            'post' => $post,
        ]);
    }
}
