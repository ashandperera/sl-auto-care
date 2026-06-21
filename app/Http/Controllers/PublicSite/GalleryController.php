<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Enums\GalleryCategory;
use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('category');
        $valid = collect(GalleryCategory::cases())->map(fn ($c) => $c->value)->all();
        if (! in_array($filter, $valid, true)) {
            $filter = null;
        }

        $items = GalleryItem::query()->published()->ordered()
            ->when($filter, fn ($q) => $q->where('category', $filter))
            ->paginate(24)->withQueryString();

        return view('public.gallery', [
            'items' => $items,
            'activeCategory' => $filter,
            'categories' => GalleryCategory::cases(),
            'metaTitle' => 'Gallery — S&L Auto Care',
            'metaDescription' => 'Workshop, before-and-after and completed work from S&L Auto Care, Makola.',
        ]);
    }
}
