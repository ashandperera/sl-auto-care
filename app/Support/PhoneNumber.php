<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Sri Lankan phone normalisation to an E.164-compatible representation (spec §15).
 * Matching must never rely on spaces or leading zeroes. A display value is kept
 * separately on the model; this produces the normalised key.
 *
 * Rules (Sri Lanka, country code +94):
 *  - strip spaces, dashes, parentheses, dots
 *  - "0XXXXXXXXX" (10 digits, leading 0) -> "+94XXXXXXXXX"
 *  - "94XXXXXXXXX" -> "+94XXXXXXXXX"
 *  - "+94XXXXXXXXX" -> unchanged
 *  - "XXXXXXXXX" (9 digits, no leading 0) -> "+94XXXXXXXXX"
 */
final class PhoneNumber
{
    public static function normalise(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }

        $digits = preg_replace('/[^0-9+]/', '', $raw) ?? '';

        if ($digits === '') {
            return null;
        }

        // Already +94...
        if (str_starts_with($digits, '+94')) {
            $national = substr($digits, 3);

            return self::compose($national);
        }

        // Strip a leading + that is not +94 (best-effort: keep digits only).
        $digits = ltrim($digits, '+');

        if (str_starts_with($digits, '94')) {
            return self::compose(substr($digits, 2));
        }

        if (str_starts_with($digits, '0')) {
            return self::compose(substr($digits, 1));
        }

        return self::compose($digits);
    }

    /** True when the value normalises to a plausible 9-digit SL subscriber number. */
    public static function isValidSriLankan(?string $raw): bool
    {
        $normalised = self::normalise($raw);

        return $normalised !== null && preg_match('/^\+94[0-9]{9}$/', $normalised) === 1;
    }

    /** Mask for safe logging/display: +94 7X XXX 1234 -> +9477•••1234 */
    public static function mask(?string $normalised): ?string
    {
        if ($normalised === null || strlen($normalised) < 7) {
            return $normalised;
        }

        return substr($normalised, 0, 5).'•••'.substr($normalised, -4);
    }

    private static function compose(string $national): ?string
    {
        $national = preg_replace('/[^0-9]/', '', $national) ?? '';

        if ($national === '') {
            return null;
        }

        return '+94'.$national;
    }
}
