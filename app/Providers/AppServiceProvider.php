<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\Settings\SettingService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingService::class);
    }

    public function boot(): void
    {
        // Force HTTPS links in production (Core++ terminates SSL at the proxy).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Make business settings available to every view as $settings (lazy DB access).
        View::share('settings', $this->app->make(SettingService::class));

        $this->registerRateLimiters();
    }

    /**
     * Named rate limiters (spec §64). Safe, generic messages; identifier + IP keys.
     */
    private function registerRateLimiters(): void
    {
        RateLimiter::for('booking-submit', fn (Request $r) => [
            Limit::perMinute(5)->by($r->ip()),
            Limit::perDay(40)->by($r->ip()),
        ]);

        RateLimiter::for('staff-login', fn (Request $r) => [
            Limit::perMinute(5)->by('staff-login:'.$r->ip()),
            Limit::perHour(20)->by('staff-login:'.$r->ip()),
        ]);

        RateLimiter::for('otp-request', fn (Request $r) => [
            Limit::perMinute(3)->by('otp:'.$r->ip()),
            Limit::perHour(15)->by('otp:'.$r->ip()),
        ]);

        RateLimiter::for('customer-login', fn (Request $r) => Limit::perMinute(10)->by($r->ip()));

        RateLimiter::for('csv-export', fn (Request $r) => Limit::perMinute(3)->by(optional($r->user())->id ?: $r->ip()));

        RateLimiter::for('webhook', fn (Request $r) => Limit::perMinute(120)->by($r->ip()));
    }
}
