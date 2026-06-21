<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Vehicle registration normalisation for searching (spec §15). Display value is
 * preserved on the model; this produces an uppercase, alphanumeric-only key so
 * "ABC-1234", "abc 1234" and "ABC1234" all match.
 */
final class VehicleRegistration
{
    public static function normalise(?string $raw): ?string
    {
        if ($raw === null) {
            return null;
        }

        $normalised = preg_replace('/[^A-Za-z0-9]/', '', $raw) ?? '';

        if ($normalised === '') {
            return null;
        }

        return strtoupper($normalised);
    }
}
