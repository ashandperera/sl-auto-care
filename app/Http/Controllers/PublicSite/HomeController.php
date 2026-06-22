<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredServices = Service::query()->active()->featured()->ordered()
            ->with('category')->limit(6)->get();

        if ($featuredServices->isEmpty()) {
            $featuredServices = Service::query()->active()->ordered()->with('category')->limit(6)->get();
        }

        $galleryPreview = GalleryItem::query()->published()->ordered()->limit(6)->get();

        return view('public.home', [
            'featuredServices' => $featuredServices,
            'galleryPreview' => $galleryPreview,
            'serviceCount' => Service::query()->active()->count(),
            'categoryCount' => ServiceCategory::query()->active()->whereHas('services', fn ($q) => $q->active())->count(),
        ]);
    }
}
