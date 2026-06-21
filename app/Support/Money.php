<?php

declare(strict_types=1);

namespace App\Support;

use InvalidArgumentException;

/**
 * Immutable money value stored as integer minor units (spec §15).
 * Never use floats for money. LKR has 2 minor digits (1 LKR = 100 minor).
 */
final class Money
{
    public function __construct(
        public readonly int $amountMinor,
        public readonly string $currency = 'LKR',
    ) {
    }

    public static function of(int $amountMinor, ?string $currency = null): self
    {
        return new self($amountMinor, $currency ?? (string) config('business.currency', 'LKR'));
    }

    /** Build from a major-unit amount (e.g. 1250.00 rupees) — for admin input only. */
    public static function fromMajor(int|float|string $major, ?string $currency = null): self
    {
        if (! is_numeric($major)) {
            throw new InvalidArgumentException('Money major amount must be numeric.');
        }

        $digits = (int) config('business.currency_minor_digits', 2);
        $minor = (int) round((float) $major * (10 ** $digits));

        return self::of($minor, $currency);
    }

    public function format(bool $withSymbol = true): string
    {
        $digits = (int) config('business.currency_minor_digits', 2);
        $major = $this->amountMinor / (10 ** $digits);
        $formatted = number_format($major, $digits);

        return $withSymbol ? "{$this->currency} {$formatted}" : $formatted;
    }

    public function isZero(): bool
    {
        return $this->amountMinor === 0;
    }

    public function __toString(): string
    {
        return $this->format();
    }
}
