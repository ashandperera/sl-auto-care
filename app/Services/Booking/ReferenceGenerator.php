<?php

declare(strict_types=1);

namespace App\Services\Booking;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Concurrency-safe booking reference generator: SL-YYYY-NNNNNN (spec §15).
 * Must be called inside a database transaction so the row lock holds.
 */
class ReferenceGenerator
{
    public function nextBookingReference(?int $year = null): string
    {
        $prefix = (string) config('business.reference_prefix', 'SL');

        return $this->next('booking', $prefix, $year);
    }

    /**
     * Concurrency-safe invoice number: INV-YYYY-NNNNNN. Must be called inside a
     * database transaction so the row lock holds (same guarantee as bookings).
     */
    public function nextInvoiceNumber(?int $year = null): string
    {
        return $this->next('invoice', 'INV', $year);
    }

    private function next(string $entity, string $prefix, ?int $year): string
    {
        $year ??= (int) Carbon::now(config('business.timezone'))->year;
        $scope = "{$entity}:{$year}";

        // Atomic upsert + lock. Works on MariaDB/MySQL.
        DB::table('reference_counters')->insertOrIgnore([
            'scope' => $scope,
            'last_number' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $row = DB::table('reference_counters')->where('scope', $scope)->lockForUpdate()->first();
        $next = (int) $row->last_number + 1;

        DB::table('reference_counters')->where('scope', $scope)->update([
            'last_number' => $next,
            'updated_at' => now(),
        ]);

        return sprintf('%s-%d-%06d', $prefix, $year, $next);
    }
}
