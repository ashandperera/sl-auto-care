<?php

declare(strict_types=1);

namespace App\Services\Statistics;

use App\Enums\BookingStatus;
use App\Enums\InvoiceStatus;
use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\User;
use App\Support\Money;
use Carbon\CarbonImmutable;

/**
 * Read-only business statistics for the admin dashboard (spec §15.4). All
 * figures are computed live from authoritative tables; revenue uses paid invoice
 * totals in integer minor units (no floats).
 */
class StatisticsService
{
    /**
     * @return array{
     *   from: string, to: string,
     *   bookings_total: int,
     *   bookings_by_status: array<string, int>,
     *   completed_services: int,
     *   new_customers: int,
     *   invoices_paid: int,
     *   revenue: Money
     * }
     */
    public function summary(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $from = $from->startOfDay();
        $to = $to->endOfDay();

        $byStatus = Booking::query()
            ->whereBetween('created_at', [$from, $to])
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->toArray();

        $completed = Booking::query()
            ->whereIn('status', [BookingStatus::CompletedReady->value, BookingStatus::CollectedClosed->value])
            ->whereBetween('status_changed_at', [$from, $to])
            ->count();

        $paid = Invoice::query()
            ->where('status', InvoiceStatus::Paid)
            ->whereBetween('paid_at', [$from, $to]);

        return [
            'from' => $from->toDateString(),
            'to' => $to->toDateString(),
            'bookings_total' => array_sum($byStatus),
            'bookings_by_status' => $byStatus,
            'completed_services' => $completed,
            'new_customers' => User::where('role', UserRole::Customer)->whereBetween('created_at', [$from, $to])->count(),
            'invoices_paid' => (clone $paid)->count(),
            'revenue' => Money::of((int) (clone $paid)->sum('total_minor')),
        ];
    }
}
