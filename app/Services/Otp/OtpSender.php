<?php

declare(strict_types=1);

namespace App\Services\Otp;

/**
 * Delivers a one-time code over some channel (D-009). Email is implemented now;
 * a WhatsApp sender slots in behind the same interface once the WhatsApp client
 * is wired. Implementations must never log the plain code.
 */
interface OtpSender
{
    public function send(string $identifier, string $code, string $purpose): void;

    public function channel(): string;
}
