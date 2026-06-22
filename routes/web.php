<?php

declare(strict_types=1);

use App\Http\Controllers\PublicSite\BookingController;
use App\Http\Controllers\PublicSite\ContactController;
use App\Http\Controllers\PublicSite\GalleryController;
use App\Http\Controllers\PublicSite\HomeController;
use App\Http\Controllers\PublicSite\NewsController;
use App\Http\Controllers\PublicSite\PageController;
use App\Http\Controllers\PublicSite\ServiceController;
use App\Http\Controllers\PublicSite\SitemapController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website (Phase 1)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/booking-notice', [PageController::class, 'bookingTerms'])->name('booking.terms');

// Booking (Phase 1)
Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book', [BookingController::class, 'store'])
    ->middleware('throttle:booking-submit')
    ->name('booking.store');
Route::get('/book/success/{reference}', [BookingController::class, 'success'])->name('booking.success');

// News / blog (Phase 2, content-management flag)
Route::middleware('feature:content_management')->group(function () {
    Route::get('/news', [NewsController::class, 'index'])->name('news.index');
    Route::get('/news/{post:slug}', [NewsController::class, 'show'])->name('news.show');
});

// SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

/*
|--------------------------------------------------------------------------
| Phase 1 protected staff booking viewer (fixed credential)
|--------------------------------------------------------------------------
*/
require __DIR__.'/phase-one-staff.php';
