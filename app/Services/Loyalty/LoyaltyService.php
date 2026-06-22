<?php

declare(strict_types=1);

namespace App\Services\Loyalty;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\LoyaltyTransaction;
use App\Models\User;
use App\Services\Settings\SettingService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Loyalty points ledger (spec §43). Balance is the signed sum of ledger rows.
 * Earning on paid invoices is idempotent (dedupe key) and gated by the loyalty
 * feature flag; the earn rate is an owner-managed setting, not hardcoded.
 */
class LoyaltyService
{
    public function __construct(private readonly SettingService $settings) {}

    public function balance(User $user): int
    {
        return (int) LoyaltyTransaction::where('user_id', $user->id)->sum('points');
    }

    public function earn(User $user, int $points, string $reason, array $refs = [], ?string $dedupeKey = null): ?LoyaltyTransaction
    {
        if ($points <= 0) {
            return null;
        }

        if ($dedupeKey !== null && LoyaltyTransaction::where('dedupe_key', $dedupeKey)->exists()) {
            return null;
        }

        return $this->record($user, 'earn', $points, $reason, $refs, $dedupeKey);
    }

    public function redeem(User $user, int $points, string $reason, ?User $actor = null): LoyaltyTransaction
    {
        if ($points <= 0) {
            throw new RuntimeException('Redeemed points must be positive.');
        }

        return DB::transaction(function () use ($user, $points, $reason, $actor) {
            if ($this->balance($user) < $points) {
                throw new RuntimeException('Insufficient loyalty balance.');
            }

            return $this->record($user, 'redeem', -$points, $reason, ['created_by' => $actor?->id]);
        });
    }

    public function adjust(User $user, int $signedPoints, string $reason, ?User $actor = null): LoyaltyTransaction
    {
        return $this->record($user, 'adjust', $signedPoints, $reason, ['created_by' => $actor?->id]);
    }

    /**
     * Award points for a paid invoice (idempotent, flag-gated, no-op without a
     * resolvable customer). Earn rate: 1 point per N rupees, N from settings.
     */
    public function awardForPaidInvoice(Invoice $invoice): ?LoyaltyTransaction
    {
        if (! config('features.loyalty')) {
            return null;
        }

        $user = $this->resolveCustomer($invoice);
        if ($user === null) {
            return null;
        }

        $rupeesPerPoint = max(1, (int) $this->settings->get('loyalty.rupees_per_point', 100));
        $wholeRupees = intdiv((int) $invoice->total_minor, 100);
        $points = intdiv($wholeRupees, $rupeesPerPoint);

        return $this->earn(
            $user,
            $points,
            "Invoice {$invoice->number}",
            ['booking_id' => $invoice->booking_id, 'invoice_id' => $invoice->id],
            "invoice:{$invoice->id}",
        );
    }

    private function resolveCustomer(Invoice $invoice): ?User
    {
        $invoice->loadMissing('booking');

        if ($invoice->booking?->user_id) {
            return $invoice->booking->customer;
        }

        if ($invoice->customer_email) {
            return User::where('email', mb_strtolower($invoice->customer_email))
                ->where('role', UserRole::Customer)
                ->first();
        }

        return null;
    }

    private function record(User $user, string $type, int $points, string $reason, array $refs, ?string $dedupeKey = null): LoyaltyTransaction
    {
        return LoyaltyTransaction::create([
            'user_id' => $user->id,
            'booking_id' => $refs['booking_id'] ?? null,
            'invoice_id' => $refs['invoice_id'] ?? null,
            'created_by' => $refs['created_by'] ?? null,
            'type' => $type,
            'points' => $points,
            'reason' => $reason,
            'dedupe_key' => $dedupeKey,
            'created_at' => now(),
        ]);
    }
}
