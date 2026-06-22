<?php

declare(strict_types=1);

namespace App\Services\Booking;

use App\Enums\BookingStatus;
use App\Events\BookingStatusChanged;
use App\Exceptions\InvalidBookingTransition;
use App\Models\Booking;
use App\Models\BookingStatusTransition;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Single authority for booking status changes (spec §34). Validates against the
 * BookingStatus state machine, enforces the authorised-only restoration path
 * (cancelled / no_show → requested), writes an append-only audit row and the
 * denormalised cache fields — all inside one transaction.
 */
class BookingTransitionService
{
    /**
     * @throws InvalidBookingTransition
     */
    public function transition(
        Booking $booking,
        BookingStatus $to,
        ?User $actor = null,
        ?string $reason = null,
    ): Booking {
        $from = $booking->status;

        if ($from === $to) {
            throw InvalidBookingTransition::between($from, $to);
        }

        if ($this->isRestoration($from, $to)) {
            if (! ($actor?->isAdmin() ?? false)) {
                throw InvalidBookingTransition::unauthorisedRestore();
            }
        } elseif (! $from->canTransitionTo($to)) {
            throw InvalidBookingTransition::between($from, $to);
        }

        $booking = DB::transaction(function () use ($booking, $from, $to, $actor, $reason) {
            $booking->forceFill([
                'status' => $to,
                'status_changed_at' => now(),
            ]);

            if ($to === BookingStatus::Cancelled) {
                $booking->cancellation_reason = $reason;
            }

            // Restoration clears the prior terminal-state reason.
            if ($to === BookingStatus::Requested) {
                $booking->cancellation_reason = null;
            }

            $booking->save();

            BookingStatusTransition::create([
                'booking_id' => $booking->id,
                'changed_by' => $actor?->id,
                'from_status' => $from,
                'to_status' => $to,
                'reason' => $reason,
                'created_at' => now(),
            ]);

            return $booking;
        });

        // After commit: fire the domain event (customer notifications etc.).
        BookingStatusChanged::dispatch($booking, $from, $to, $actor);

        return $booking;
    }

    /** Assign (or unassign) a staff member to a booking. */
    public function assign(Booking $booking, ?User $assignee): Booking
    {
        $booking->forceFill(['assigned_to' => $assignee?->id])->save();

        return $booking;
    }

    /** Set or clear the confirmed appointment slot. */
    public function schedule(Booking $booking, ?\DateTimeInterface $when): Booking
    {
        $booking->forceFill(['scheduled_for' => $when])->save();

        return $booking;
    }

    private function isRestoration(BookingStatus $from, BookingStatus $to): bool
    {
        return in_array($from, [BookingStatus::Cancelled, BookingStatus::NoShow], true)
            && $to === BookingStatus::Requested;
    }
}
