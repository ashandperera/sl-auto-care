<?php

declare(strict_types=1);

namespace App\Support;

final class Csv
{
    /**
     * Neutralise CSV / formula injection (OWASP). A cell beginning with a formula
     * trigger (= + - @, tab or CR) is prefixed with a single quote so spreadsheet
     * apps treat it as text rather than executing it.
     */
    public static function safe(int|float|string|null $value): string
    {
        $value = (string) $value;

        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$value;
        }

        return $value;
    }
}
