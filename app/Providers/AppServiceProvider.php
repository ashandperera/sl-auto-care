<?php

declare(strict_types=1);

namespace App\Providers;

use App\Events\BookingStatusChanged;
use App\Listeners\SendBookingReadyNotification;
use App\Services\Invoice\DompdfInvoiceRenderer;
use App\Services\Invoice\FakeInvoicePdfRenderer;
use App\Services\Invoice\InvoicePdfRenderer;
use App\Services\Otp\EmailOtpSender;
use App\Services\Otp\OtpSender;
use App\Services\Settings\SettingService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SettingService::class);

        // Invoice PDF rendering behind an interface (D-009/D-013): the real
        // Dompdf renderer in normal runs, a deterministic Fake under tests so the
        // suite never invokes the HTML→PDF engine.
        $this->app->bind(
            InvoicePdfRenderer::class,
            fn ($app) => $app->environment('testing')
                ? new FakeInvoicePdfRenderer
                : new DompdfInvoiceRenderer,
        );

        // OTP delivery channel. Email now (owner decision); a WhatsApp sender
        // slots in behind the same interface once the WhatsApp client lands.
        $this->app->bind(
            OtpSender::class,
            EmailOtpSender::class,
        );
    }

    public function boot(): void
    {
        // Force HTTPS links in production (Core++ terminates SSL at the proxy).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // Make business settings available to every view as $settings (lazy DB access).
        View::share('settings', $this->app->make(SettingService::class));

        Event::listen(
            BookingStatusChanged::class,
            SendBookingReadyNotification::class,
        );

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
