<?php

declare(strict_types=1);

namespace App\Services\Otp;

use App\Models\OtpChallenge;
use Illuminate\Support\Facades\Hash;

/**
 * Issues and verifies one-time codes (spec §28). Stores only the hash, enforces
 * a short TTL and an attempt cap, and consumes the challenge on success so a code
 * is single-use. Channel-agnostic: delivery is delegated to an OtpSender.
 */
class OtpService
{
    public const TTL_MINUTES = 10;

    public const MAX_ATTEMPTS = 5;

    public const CODE_LENGTH = 6;

    public function __construct(private readonly OtpSender $sender) {}

    /**
     * Generate, persist (hashed) and send a code. Any prior unconsumed challenge
     * for the same identifier+purpose is invalidated so only the latest is valid.
     */
    public function issue(string $identifier, string $purpose = 'login'): void
    {
        $channel = $this->sender->channel();

        OtpChallenge::query()
            ->where('channel', $channel)
            ->where('identifier', $identifier)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->update(['consumed_at' => now()]);

        $code = $this->generateCode();

        OtpChallenge::create([
            'channel' => $channel,
            'identifier' => $identifier,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
        ]);

        $this->sender->send($identifier, $code, $purpose);
    }

    /**
     * Verify a submitted code. Returns true and consumes the challenge on success;
     * increments the attempt counter and returns false otherwise.
     */
    public function verify(string $identifier, string $code, string $purpose = 'login'): bool
    {
        $challenge = OtpChallenge::query()
            ->where('channel', $this->sender->channel())
            ->where('identifier', $identifier)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->latest('id')
            ->first();

        if ($challenge === null || $challenge->isExpired()) {
            return false;
        }

        if ($challenge->attempts >= self::MAX_ATTEMPTS) {
            return false;
        }

        if (! Hash::check($code, $challenge->code_hash)) {
            $challenge->increment('attempts');

            return false;
        }

        $challenge->forceFill(['consumed_at' => now()])->save();

        return true;
    }

    private function generateCode(): string
    {
        return str_pad((string) random_int(0, 10 ** self::CODE_LENGTH - 1), self::CODE_LENGTH, '0', STR_PAD_LEFT);
    }
}
