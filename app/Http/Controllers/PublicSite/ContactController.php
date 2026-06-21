<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('public.contact', [
            'metaTitle' => 'Contact & Directions — S&L Auto Care',
            'metaDescription' => 'Find S&L Auto Care in Makola. Address, opening hours, phone, WhatsApp and directions.',
        ]);
    }
}
