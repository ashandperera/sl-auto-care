<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Console\Command;

/**
 * Backfills the Phase 2 customer link on historical (Phase 1 / guest) bookings.
 * A booking with no `user_id` is matched to an existing customer account by
 * normalised email, then normalised phone. Idempotent and safe to re-run;
 * supports --dry-run to preview without writing.
 */
class LinkPhaseOneData extends Command
{
    protected $signature = 'phase-two:link-phase-one-data {--dry-run : Report matches without saving}';

    protected $description = 'Link historical bookings to customer accounts by email/phone.';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $linked = 0;
        $examined = 0;

        Booking::query()
            ->whereNull('user_id')
            ->where(function ($q) {
                $q->whereNotNull('customer_email_normalised')
                    ->orWhereNotNull('customer_phone_normalised');
            })
            ->chunkById(500, function ($bookings) use (&$linked, &$examined, $dryRun) {
                foreach ($bookings as $booking) {
                    $examined++;
                    $user = $this->matchCustomer($booking);

                    if ($user === null) {
                        continue;
                    }

                    if (! $dryRun) {
                        $booking->forceFill(['user_id' => $user->id])->save();
                    }
                    $linked++;
                }
            });

        $verb = $dryRun ? 'Would link' : 'Linked';
        $this->info("{$verb} {$linked} of {$examined} unlinked booking(s) with contact details.");

        if ($dryRun) {
            $this->comment('Dry run — no changes were saved.');
        }

        return self::SUCCESS;
    }

    private function matchCustomer(Booking $booking): ?User
    {
        $query = User::query()->where('role', UserRole::Customer);

        if ($booking->customer_email_normalised !== null) {
            $byEmail = (clone $query)->whereRaw('LOWER(email) = ?', [$booking->customer_email_normalised])->first();
            if ($byEmail !== null) {
                return $byEmail;
            }
        }

        if ($booking->customer_phone_normalised !== null) {
            return (clone $query)->where('phone_normalised', $booking->customer_phone_normalised)->first();
        }

        return null;
    }
}
