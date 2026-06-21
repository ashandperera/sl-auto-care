<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/**
 * Generates a bcrypt hash for the Phase 1 fixed booking-viewer password so the
 * plaintext password is never stored in source or .env (spec §25). Paste the
 * output into BOOKING_VIEWER_PASSWORD_HASH.
 */
class HashBookingViewerPassword extends Command
{
    protected $signature = 'booking-viewer:hash-password';

    protected $description = 'Securely hash a password for the Phase 1 booking viewer (set BOOKING_VIEWER_PASSWORD_HASH).';

    public function handle(): int
    {
        $password = $this->secret('Enter the booking-viewer password');

        if (! is_string($password) || strlen($password) < 10) {
            $this->error('Password must be at least 10 characters.');

            return self::FAILURE;
        }

        $confirm = $this->secret('Confirm the password');
        if ($password !== $confirm) {
            $this->error('Passwords do not match.');

            return self::FAILURE;
        }

        $hash = Hash::make($password);

        $this->newLine();
        $this->info('Add this to your .env (do NOT commit it):');
        $this->newLine();
        $this->line('BOOKING_VIEWER_PASSWORD_HASH='.$hash);
        $this->newLine();

        return self::SUCCESS;
    }
}
