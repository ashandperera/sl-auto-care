<?php

declare(strict_types=1);

use App\Http\Controllers\Staff\AuthController;
use App\Http\Controllers\Staff\BookingBoardController;
use App\Http\Controllers\Staff\CashierController;
use App\Http\Controllers\Staff\CustomerExportController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\GalleryController;
use App\Http\Controllers\Staff\InvoiceController;
use App\Http\Controllers\Staff\PostController;
use App\Http\Controllers\Staff\ReviewController;
use App\Http\Controllers\Staff\SettingsController;
use App\Http\Controllers\Staff\StatisticsController;
use App\Http\Controllers\Staff\SystemHealthController;
use App\Http\Controllers\Staff\UserManagementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Phase 2 staff portal (role-based DB accounts)
|--------------------------------------------------------------------------
| Gated behind the `staff_accounts` feature flag so the entire area is
| invisible (404) until activated. Separate from the Phase 1 fixed-credential
| booking viewer under /staff. HTTPS + session guard + role authorisation +
| role-based inactivity timeout + access logging.
*/

Route::prefix('admin')
    ->name('staff-portal.')
    ->middleware('feature:phase_two,staff_accounts')
    ->group(function () {
        // Auth (guest)
        Route::get('login', [AuthController::class, 'show'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:staff-login')
            ->name('login.attempt');
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');

        // Authenticated staff (any staff role). The `role` middleware enforces
        // presence + active status and redirects guests to the portal login, so
        // the framework `auth` alias (which redirects to a non-existent `login`
        // route and reorders ahead of the feature gate) is intentionally omitted.
        Route::middleware(['role:cashier,admin,super_admin', 'session-timeout'])->group(function () {
            Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

            // Cashier desk
            Route::get('desk', [CashierController::class, 'dashboard'])->name('cashier.dashboard');
            Route::patch('desk/{booking:reference}/transition', [CashierController::class, 'transition'])->name('cashier.transition');

            // Invoices (additionally gated by the invoices feature flag)
            Route::prefix('invoices')->name('invoices.')->middleware('feature:invoices')->group(function () {
                Route::get('/', [InvoiceController::class, 'index'])->name('index');
                Route::post('from-booking/{booking:reference}', [InvoiceController::class, 'storeFromBooking'])->name('store');
                Route::get('{invoice:number}', [InvoiceController::class, 'show'])->name('show');
                Route::patch('{invoice:number}/issue', [InvoiceController::class, 'issue'])->name('issue');
                Route::patch('{invoice:number}/paid', [InvoiceController::class, 'markPaid'])->name('paid');
                Route::patch('{invoice:number}/void', [InvoiceController::class, 'void'])->name('void');
                Route::get('{invoice:number}/download', [InvoiceController::class, 'download'])->name('download');
            });
        });

        // Admin booking board (admin / super_admin only)
        Route::middleware(['role:admin,super_admin', 'session-timeout'])
            ->prefix('bookings')->name('bookings.')->group(function () {
                Route::get('/', [BookingBoardController::class, 'index'])->name('index');
                Route::get('{booking:reference}', [BookingBoardController::class, 'show'])->name('show');
                Route::patch('{booking:reference}/transition', [BookingBoardController::class, 'transition'])->name('transition');
                Route::patch('{booking:reference}/assign', [BookingBoardController::class, 'assign'])->name('assign');
                Route::patch('{booking:reference}/schedule', [BookingBoardController::class, 'schedule'])->name('schedule');
            });

        // Statistics (admin / super_admin)
        Route::middleware(['role:admin,super_admin', 'session-timeout'])
            ->get('statistics', [StatisticsController::class, 'index'])->name('statistics');

        // Customer data export (super_admin only, rate-limited, audited)
        Route::middleware(['role:super_admin', 'session-timeout'])
            ->get('customers/export', CustomerExportController::class)
            ->middleware('throttle:csv-export')
            ->name('customers.export');

        // Content management (admin / super_admin, content_management flag)
        Route::middleware(['role:admin,super_admin', 'session-timeout', 'feature:content_management'])
            ->prefix('content')->name('content.')->group(function () {
                // Blog / news
                Route::get('posts', [PostController::class, 'index'])->name('posts.index');
                Route::get('posts/create', [PostController::class, 'create'])->name('posts.create');
                Route::post('posts', [PostController::class, 'store'])->name('posts.store');
                Route::get('posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
                Route::patch('posts/{post}', [PostController::class, 'update'])->name('posts.update');
                Route::delete('posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

                // Gallery
                Route::get('gallery', [GalleryController::class, 'index'])->name('gallery.index');
                Route::post('gallery', [GalleryController::class, 'store'])->name('gallery.store');
                Route::patch('gallery/{galleryItem}/publish', [GalleryController::class, 'togglePublish'])->name('gallery.publish');
                Route::delete('gallery/{galleryItem}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

                // Reviews
                Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
                Route::post('reviews', [ReviewController::class, 'store'])->name('reviews.store');
                Route::patch('reviews/{review}/status', [ReviewController::class, 'setStatus'])->name('reviews.status');
                Route::patch('reviews/{review}/featured', [ReviewController::class, 'toggleFeatured'])->name('reviews.featured');
                Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
            });

        // Staff accounts, settings + system health (super_admin only)
        Route::middleware(['role:super_admin', 'session-timeout'])->group(function () {
            Route::get('staff', [UserManagementController::class, 'index'])->name('users.index');
            Route::get('staff/create', [UserManagementController::class, 'create'])->name('users.create');
            Route::post('staff', [UserManagementController::class, 'store'])->name('users.store');
            Route::get('staff/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
            Route::patch('staff/{user}', [UserManagementController::class, 'update'])->name('users.update');
            Route::delete('staff/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');

            Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
            Route::patch('settings', [SettingsController::class, 'update'])->name('settings.update');
            Route::get('system/health', [SystemHealthController::class, 'index'])->name('system.health');
        });
    });
