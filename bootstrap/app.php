<?php

use App\Http\Middleware\BookingViewerAuth;
use App\Http\Middleware\EnsureFeatureEnabled;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Security headers + per-request CSP nonce on every web response.
        $middleware->web(append: [
            SecurityHeaders::class,
        ]);

        $middleware->alias([
            'feature' => EnsureFeatureEnabled::class,
            'booking-viewer' => BookingViewerAuth::class,
        ]);

        // Trust the X-Forwarded-* headers from the Core++ proxy so isSecure()
        // reflects the real HTTPS scheme behind the host's load balancer.
        $middleware->trustProxies(at: '*');
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
