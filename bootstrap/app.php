<?php

use App\Http\Middleware\BookingViewerAuth;
use App\Http\Middleware\EnforceRoleSessionTimeout;
use App\Http\Middleware\EnsureCustomer;
use App\Http\Middleware\EnsureFeatureEnabled;
use App\Http\Middleware\EnsureUserRole;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware('web')
                ->group(__DIR__.'/../routes/staff-portal.php');
            Route::middleware('web')
                ->group(__DIR__.'/../routes/customer.php');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Security headers + per-request CSP nonce on every web response.
        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        $middleware->alias([
            'feature' => EnsureFeatureEnabled::class,
            'booking-viewer' => BookingViewerAuth::class,
            'role' => EnsureUserRole::class,
            'session-timeout' => EnforceRoleSessionTimeout::class,
            'customer' => EnsureCustomer::class,
        ]);

        // Trust the X-Forwarded-* headers from the Core++ proxy so isSecure()
        // reflects the real HTTPS scheme behind the host's load balancer.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
