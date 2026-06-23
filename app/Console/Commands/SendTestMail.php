<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Sends a one-off test message so operators can verify SMTP / sendmail before
 * relying on booking alerts or customer notifications.
 */
class SendTestMail extends Command
{
    protected $signature = 'mail:test
        {to? : Recipient address (defaults to BOOKING_ALERT_TO)}
        {--show-config : Print resolved mail settings without sending}';

    protected $description = 'Send a test email to verify mail delivery is configured.';

    public function handle(): int
    {
        $to = (string) ($this->argument('to') ?: config('business.booking_alert_to'));

        if ($to === '' || ! filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->error('No valid recipient. Pass an address or set BOOKING_ALERT_TO in .env.');

            return self::FAILURE;
        }

        $mailer = (string) config('mail.default');
        $from = (string) config('mail.from.address');

        $this->line('Mailer: '.$mailer);
        $this->line('From: '.$from.' ('.config('mail.from.name').')');
        $this->line('To: '.$to);

        if ($mailer === 'log') {
            $this->warn('MAIL_MAILER=log — messages are written to storage/logs, not delivered.');
            $this->line('Set MAIL_MAILER=smtp (or sendmail) and real SMTP credentials in .env, then run: php artisan config:cache');
        }

        if (str_contains($from, 'yourdomain') || str_contains($from, 'example.com')) {
            $this->warn('MAIL_FROM_ADDRESS still looks like a placeholder — many hosts reject this.');
        }

        if ($this->option('show-config')) {
            return self::SUCCESS;
        }

        if (! $this->confirm('Send test email now?', true)) {
            return self::SUCCESS;
        }

        try {
            Mail::raw(
                'S&L Auto Care mail test — '.now()->timezone(config('business.timezone'))->format('j M Y, g:i A T'),
                fn ($message) => $message->to($to)->subject('[S&L Auto Care] Mail test'),
            );

            if ($mailer === 'log') {
                $this->info('Message logged (not emailed). Check storage/logs/laravel.log for the body.');
            } else {
                $this->info('Test email dispatched. Check the inbox (and spam) for '.$to);
            }

            return self::SUCCESS;
        } catch (Throwable $e) {
            $this->error('Send failed: '.$e->getMessage());

            return self::FAILURE;
        }
    }
}
