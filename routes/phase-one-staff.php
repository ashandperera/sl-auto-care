<?php

declare(strict_types=1);

use App\Http\Controllers\PhaseOneStaff\BookingViewerAuthController;
use App\Http\Controllers\PhaseOneStaff\BookingViewerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Phase 1 fixed-credential booking viewer (spec §25)
|--------------------------------------------------------------------------
| Not exposed in public navigation. HTTPS + hashed env credential + session +
| strict rate limiting + inactivity timeout + access logging. Read-only viewer
| (no approve/cancel/complete/message/invoice/loyalty/campaign).
*/

Route::prefix('staff')->name('staff.')->group(function () {
    // Auth
    Route::get('login', [BookingViewerAuthController::class, 'show'])->name('login');
    Route::post('login', [BookingViewerAuthController::class, 'login'])
        ->middleware('throttle:staff-login')
        ->name('login.attempt');
    Route::post('logout', [BookingViewerAuthController::class, 'logout'])->name('logout');

    // Protected viewer
    Route::middleware('booking-viewer')->group(function () {
        Route::get('bookings', [BookingViewerController::class, 'index'])->name('bookings.index');
        Route::get('bookings/{booking:reference}', [BookingViewerController::class, 'show'])->name('bookings.show');
        Route::patch('bookings/{booking:reference}/note', [BookingViewerController::class, 'updateNote'])->name('bookings.note');
        Route::patch('bookings/{booking:reference}/contacted', [BookingViewerController::class, 'markContacted'])->name('bookings.contacted');
        Route::patch('bookings/{booking:reference}/archive', [BookingViewerController::class, 'archive'])->name('bookings.archive');
    });
});
