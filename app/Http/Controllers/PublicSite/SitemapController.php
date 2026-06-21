<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('services.index'), 'priority' => '0.9'],
            ['loc' => route('gallery'), 'priority' => '0.7'],
            ['loc' => route('about'), 'priority' => '0.6'],
            ['loc' => route('contact'), 'priority' => '0.8'],
            ['loc' => route('booking.create'), 'priority' => '0.9'],
            ['loc' => route('privacy'), 'priority' => '0.3'],
        ];

        foreach (Service::query()->active()->ordered()->get() as $service) {
            $urls[] = ['loc' => route('services.show', $service), 'priority' => '0.7'];
        }

        // Staff/admin/customer routes are intentionally excluded (spec §61).
        $xml = view('public.sitemap', ['urls' => $urls])->render();

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /staff',
            'Disallow: /customer',
            'Disallow: /cashier',
            'Disallow: /admin',
            'Disallow: /book/success',
            'Allow: /',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
