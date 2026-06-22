<?php

declare(strict_types=1);

use App\Http\Controllers\Customer\AuthController;
use App\Http\Controllers\Customer\PortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Phase 2 customer portal (passwordless email OTP)
|--------------------------------------------------------------------------
| Gated behind phase_two + customer_accounts so the area is invisible (404)
| until activated. Session guard via the `customer` middleware + role-based
| inactivity timeout.
*/

Route::prefix('account')
    ->name('account.')
    ->middleware('feature:phase_two,customer_accounts')
    ->group(function () {
        // Auth (guest)
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'requestCode'])
            ->middleware('throttle:otp-request')
            ->name('login.request');
        Route::get('verify', [AuthController::class, 'showVerify'])->name('verify');
        Route::post('verify', [AuthController::class, 'verify'])
            ->middleware('throttle:customer-login')
            ->name('verify.attempt');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Authenticated customer
        Route::middleware(['customer', 'session-timeout:account.login'])->group(function () {
            Route::get('/', [PortalController::class, 'dashboard'])->name('dashboard');
            Route::get('bookings/{booking:reference}', [PortalController::class, 'showBooking'])->name('bookings.show');
            Route::get('profile', [PortalController::class, 'editProfile'])->name('profile');
            Route::patch('profile', [PortalController::class, 'updateProfile'])->name('profile.update');
        });
    });
