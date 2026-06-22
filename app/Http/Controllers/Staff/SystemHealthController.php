<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Booking;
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
        ]);
    }

    /** @return array<int, array{label:string, ok:bool, detail:string}> */
    private function checks(): array
    {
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
            $this->check('Mail configured', fn () => (string) config('mail.from.address') !== ''),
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
            'Queue connection' => (string) config('queue.default'),
            'Pending jobs' => $pending,
            'Failed jobs' => $failed,
            'Enabled features' => implode(', ', array_keys(array_filter((array) config('features')))) ?: 'none',
            'Last booking' => optional(Booking::max('created_at')) ? (string) Booking::max('created_at') : '—',
        ];
    }

    private function check(string $label, callable $probe): array
    {
        try {
            $ok = (bool) $probe();

            return ['label' => $label, 'ok' => $ok, 'detail' => $ok ? 'OK' : 'Failed'];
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
