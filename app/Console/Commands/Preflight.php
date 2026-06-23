<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Deployment readiness check (docs/HOSTING_PREFLIGHT.md §B). Verifies the host
 * meets the application's runtime requirements before go-live. Read-only:
 * returns a non-zero exit code if any required check fails so it can gate CI/CD.
 */
class Preflight extends Command
{
    protected $signature = 'app:preflight';

    protected $description = 'Verify environment readiness for deployment.';

    public function handle(): int
    {
        $required = [];
        $warnings = [];

        // PHP version (production target 8.4; 8.2 is the supported build floor).
        $required[] = $this->result('PHP >= 8.2', version_compare(PHP_VERSION, '8.2.0', '>='), PHP_VERSION);

        foreach (['pdo_mysql', 'mbstring', 'openssl', 'fileinfo', 'json'] as $ext) {
            $required[] = $this->result("ext-{$ext}", extension_loaded($ext));
        }

        // GD/Imagick enable secure image re-encoding; degraded (validated passthrough) without.
        $hasImage = extension_loaded('gd') || extension_loaded('imagick');
        $warnings[] = $this->result('image re-encode (gd/imagick)', $hasImage, $hasImage ? 'available' : 'absent — uploads validated but not re-encoded');

        // App key.
        $required[] = $this->result('APP_KEY set', (string) config('app.key') !== '');

        // Database connectivity + core tables.
        try {
            DB::select('select 1');
            $dbOk = true;
        } catch (Throwable $e) {
            $dbOk = false;
        }
        $required[] = $this->result('database connection', $dbOk);
        $required[] = $this->result('migrations table', $dbOk && Schema::hasTable('migrations'));
        $required[] = $this->result('queue (jobs) table', $dbOk && Schema::hasTable('jobs'));

        // Storage writable + public symlink (gallery/blog images).
        $required[] = $this->result('private storage writable', $this->storageWritable());
        $warnings[] = $this->result('public storage symlink', is_link(public_path('storage')) || file_exists(public_path('storage')), 'run php artisan storage:link');

        // Mail — warn when not deliverable (log driver or placeholder from).
        $mailer = (string) config('mail.default');
        $from = (string) config('mail.from.address');
        $mailDeliverable = $mailer !== 'log' && $mailer !== 'array';
        $fromReal = $from !== '' && ! str_contains($from, 'yourdomain') && ! str_contains($from, 'example.com');
        $warnings[] = $this->result(
            'mail delivery (not log/array)',
            $mailDeliverable,
            $mailDeliverable ? $mailer : 'MAIL_MAILER=log — set smtp or sendmail on production',
        );
        $warnings[] = $this->result(
            'mail from address',
            $fromReal,
            $fromReal ? $from : 'set a real MAIL_FROM_ADDRESS matching your SMTP account',
        );
        $warnings[] = $this->result(
            'booking alert recipient',
            filter_var((string) config('business.booking_alert_to'), FILTER_VALIDATE_EMAIL) !== false,
            'set BOOKING_ALERT_TO to the inbox that should receive new bookings',
        );

        $this->line('');
        $this->line('<options=bold>Required</>');
        foreach ($required as $r) {
            $this->renderLine($r);
        }
        $this->line('');
        $this->line('<options=bold>Advisory</>');
        foreach ($warnings as $w) {
            $this->renderLine($w);
        }

        $failed = collect($required)->where('ok', false)->count();
        $this->line('');
        if ($failed > 0) {
            $this->error("{$failed} required check(s) failed — not ready to deploy.");

            return self::FAILURE;
        }

        $this->info('All required checks passed.');

        return self::SUCCESS;
    }

    private function storageWritable(): bool
    {
        try {
            $path = 'preflight/'.uniqid().'.txt';
            Storage::disk('local')->put($path, 'ok');
            $ok = Storage::disk('local')->exists($path);
            Storage::disk('local')->delete($path);

            return $ok;
        } catch (Throwable) {
            return false;
        }
    }

    /** @return array{label:string, ok:bool, detail:string} */
    private function result(string $label, bool $ok, string $detail = ''): array
    {
        return ['label' => $label, 'ok' => $ok, 'detail' => $detail];
    }

    /** @param array{label:string, ok:bool, detail:string} $r */
    private function renderLine(array $r): void
    {
        $mark = $r['ok'] ? '<fg=green>✓</>' : '<fg=red>✗</>';
        $detail = $r['detail'] !== '' ? " <fg=gray>({$r['detail']})</>" : '';
        $this->line("  {$mark} {$r['label']}{$detail}");
    }
}
