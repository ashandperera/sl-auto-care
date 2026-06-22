<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function about(): View
    {
        // Approved reviews are shown only when content management is active.
        $reviews = config('features.content_management')
            ? Review::approved()->orderByDesc('is_featured')->orderByDesc('created_at')->take(6)->get()
            : collect();

        return view('public.about', [
            'metaTitle' => 'About — S&L Auto Care',
            'metaDescription' => 'S&L Auto Care is a trusted professional vehicle-care provider in Makola, Sri Lanka.',
            'reviews' => $reviews,
        ]);
    }

    public function privacy(): View
    {
        return view('public.privacy', [
            'metaTitle' => 'Privacy Policy — S&L Auto Care',
            'metaDescription' => 'How S&L Auto Care collects and uses booking and contact information.',
            'noindex' => false,
        ]);
    }

    public function bookingTerms(): View
    {
        return view('public.booking-notice', [
            'metaTitle' => 'Booking Notice — S&L Auto Care',
            'metaDescription' => 'Important information about how booking requests are handled.',
        ]);
    }
}
