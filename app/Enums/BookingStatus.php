<?php

declare(strict_types=1);

namespace App\Enums;

enum BookingStatus: string
{
    case Requested = 'requested';
    case Approved = 'approved';
    case CustomerArrived = 'customer_arrived';
    case InProgress = 'in_progress';
    case CompletedReady = 'completed_ready';
    case CollectedClosed = 'collected_closed';
    case Cancelled = 'cancelled';
    case NoShow = 'no_show';

    public function label(): string
    {
        return match ($this) {
            self::Requested => 'Requested',
            self::Approved => 'Approved',
            self::CustomerArrived => 'Customer Arrived',
            self::InProgress => 'In Progress',
            self::CompletedReady => 'Completed - Ready',
            self::CollectedClosed => 'Collected / Closed',
            self::Cancelled => 'Cancelled',
            self::NoShow => 'No-show',
        };
    }

    /**
     * Allowed default transitions (spec §34). Restoration/rebooking from
     * cancelled/no_show back to requested is authorised-only and handled
     * explicitly by the transition service, not listed here.
     *
     * @return array<int, self>
     */
    public function allowedNext(): array
    {
        return match ($this) {
            self::Requested => [self::Approved, self::Cancelled],
            self::Approved => [self::CustomerArrived, self::Cancelled, self::NoShow],
            self::CustomerArrived => [self::InProgress, self::Cancelled],
            self::InProgress => [self::CompletedReady],
            self::CompletedReady => [self::CollectedClosed],
            self::CollectedClosed, self::Cancelled, self::NoShow => [],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return in_array($target, $this->allowedNext(), true);
    }

    /** Tailwind utility classes for a status badge (board + cashier views). */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Requested => 'bg-amber-100 text-amber-800',
            self::Approved => 'bg-blue-100 text-blue-800',
            self::CustomerArrived => 'bg-indigo-100 text-indigo-800',
            self::InProgress => 'bg-purple-100 text-purple-800',
            self::CompletedReady => 'bg-emerald-100 text-emerald-800',
            self::CollectedClosed => 'bg-green-100 text-green-800',
            self::Cancelled => 'bg-red-100 text-red-700',
            self::NoShow => 'bg-gray-200 text-gray-700',
        };
    }

    /** Statuses counted as completed service for statistics (spec §15.4 of PDF). */
    public function isCompletedService(): bool
    {
        return in_array($this, [self::CompletedReady, self::CollectedClosed], true);
    }
}
