<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\MailLog;
use App\Models\NotificationLog;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

/**
 * Read-only operational diagnostics for super-admins (spec §59). Runs cheap
 * liveness checks (DB, cache, private storage) and surfaces queue depth, mail
 * configuration, enabled features and runtime versions. Never mutates state
 * beyond a self-cleaning storage probe.
 */
class SystemHealthController extends Controller
{
    public function index(): View
    {
        return view('staff-portal.system.health', [
            'noindex' => true,
            'metaTitle' => 'System health',
            'checks' => $this->checks(),
            'info' => $this->info(),
            'mailHints' => $this->mailHints(),
            'recentMailFailures' => $this->recentMailFailures(),
        ]);
    }

    /** @return array<int, array{label:string, ok:bool, detail:string}> */
    private function checks(): array
    {
        $mailer = (string) config('mail.default');
        $from = (string) config('mail.from.address');
        $alertTo = (string) config('business.booking_alert_to');

        return [
            $this->check('Database', fn () => DB::select('select 1') !== null),
            $this->check('Cache', function () {
                $key = 'health:'.Str::random(8);
                Cache::put($key, 'ok', 5);
                $ok = Cache::get($key) === 'ok';
                Cache::forget($key);

                return $ok;
            }),
            $this->check('Private storage writable', function () {
                $path = 'health/'.Str::random(8).'.txt';
                Storage::disk('local')->put($path, 'ok');
                $ok = Storage::disk('local')->exists($path);
                Storage::disk('local')->delete($path);

                return $ok;
            }),
            $this->check(
                'Mail delivery enabled',
                fn () => $mailer !== 'log' && $mailer !== 'array',
                $mailer === 'log' ? 'MAIL_MAILER=log — emails only go to logs' : $mailer,
            ),
            $this->check(
                'Mail from address',
                fn () => $from !== '' && ! str_contains($from, 'yourdomain') && ! str_contains($from, 'example.com'),
                $from !== '' ? $from : 'set MAIL_FROM_ADDRESS',
            ),
            $this->check(
                'Booking alert recipient',
                fn () => $alertTo !== '' && filter_var($alertTo, FILTER_VALIDATE_EMAIL) !== false,
                $alertTo !== '' ? $alertTo : 'set BOOKING_ALERT_TO',
            ),
        ];
    }

    /** @return array<string, string|int> */
    private function info(): array
    {
        $pending = $this->safeCount('jobs');
        $failed = $this->safeCount('failed_jobs');

        return [
            'Laravel' => app()->version(),
            'PHP' => PHP_VERSION,
            'Environment' => app()->environment(),
            'Mailer' => (string) config('mail.default'),
            'SMTP host' => (string) config('mail.mailers.smtp.host'),
            'Booking alerts to' => (string) config('business.booking_alert_to'),
            'Queue connection' => (string) config('queue.default'),
            'Pending jobs' => $pending,
            'Failed jobs' => $failed,
            'Failed mail (recent)' => $this->failedMailCount(),
            'Failed notifications (recent)' => $this->failedNotificationCount(),
            'Enabled features' => implode(', ', array_keys(array_filter((array) config('features')))) ?: 'none',
            'Last booking' => optional(Booking::max('created_at')) ? (string) Booking::max('created_at') : '—',
        ];
    }

    /** @return list<string> */
    private function mailHints(): array
    {
        return [
            'New booking → staff email only (BOOKING_ALERT_TO). Customers do not get a confirmation email on submit.',
            'Booking approved → no customer email.',
            'Vehicle ready (Completed) → customer email if they provided an address.',
            'Invoice issued → customer email with PDF attachment.',
            'On the server run: php artisan mail:test your@email.com — then php artisan config:cache after .env changes.',
        ];
    }

    /** @return \Illuminate\Support\Collection<int, MailLog> */
    private function recentMailFailures()
    {
        try {
            return MailLog::query()
                ->where('status', 'failed')
                ->latest('id')
                ->limit(5)
                ->get(['id', 'recipient', 'subject', 'error', 'created_at']);
        } catch (Throwable) {
            return collect();
        }
    }

    private function failedMailCount(): int
    {
        try {
            return (int) MailLog::query()->where('status', 'failed')->count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function failedNotificationCount(): int
    {
        try {
            return (int) NotificationLog::query()->where('status', 'failed')->count();
        } catch (Throwable) {
            return 0;
        }
    }

    private function check(string $label, callable $probe, ?string $detail = null): array
    {
        try {
            $ok = (bool) $probe();

            return [
                'label' => $label,
                'ok' => $ok,
                'detail' => $detail ?? ($ok ? 'OK' : 'Failed'),
            ];
        } catch (Throwable $e) {
            return ['label' => $label, 'ok' => false, 'detail' => substr($e->getMessage(), 0, 120)];
        }
    }

    private function safeCount(string $table): int
    {
        try {
            return (int) DB::table($table)->count();
        } catch (Throwable) {
            return 0;
        }
    }
}
