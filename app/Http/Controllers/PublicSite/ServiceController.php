<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $categories = ServiceCategory::query()->active()->ordered()
            ->with(['services' => fn ($q) => $q->active()->ordered()])
            ->get()
            ->filter(fn (ServiceCategory $c) => $c->services->isNotEmpty());

        return view('public.services.index', [
            'categories' => $categories,
            'metaTitle' => 'Our Services — S&L Auto Care',
            'metaDescription' => 'Explore detailing, paint protection, interior care and maintenance services at S&L Auto Care, Makola.',
        ]);
    }

    public function show(Service $service): View
    {
        abort_unless($service->active, 404);
        $service->loadMissing('category');

        $related = Service::query()->active()
            ->where('service_category_id', $service->service_category_id)
            ->where('id', '!=', $service->id)
            ->ordered()->limit(3)->get();

        return view('public.services.show', [
            'service' => $service,
            'related' => $related,
            'metaTitle' => $service->seo_title ?: ($service->name.' — S&L Auto Care'),
            'metaDescription' => $service->seo_description ?: $service->short_description,
        ]);
    }
}
