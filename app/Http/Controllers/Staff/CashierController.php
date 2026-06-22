<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Enums\BookingStatus;
use App\Exceptions\InvalidBookingTransition;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\Booking\BookingTransitionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Cashier desk: the operational queue for the front counter. Shows the bookings
 * currently in play and the next-step action for each (check-in → start →
 * complete → collected). Status changes go through BookingTransitionService.
 */
class CashierController extends Controller
{
    /** Statuses the cashier actively works, in workflow order. */
    private const ACTIVE = [
        BookingStatus::Approved,
        BookingStatus::CustomerArrived,
        BookingStatus::InProgress,
        BookingStatus::CompletedReady,
    ];

    public function __construct(private readonly BookingTransitionService $transitions) {}

    public function dashboard(Request $request): View
    {
        $bookings = Booking::query()
            ->with(['assignedStaff', 'items'])
            ->whereIn('status', array_map(fn (BookingStatus $s) => $s->value, self::ACTIVE))
            ->orderByRaw('COALESCE(scheduled_for, preferred_date) asc')
            ->get()
            ->groupBy(fn (Booking $b) => $b->status->value);

        return view('staff-portal.cashier.dashboard', [
            'noindex' => true,
            'metaTitle' => 'Cashier desk',
            'columns' => self::ACTIVE,
            'bookings' => $bookings,
        ]);
    }

    public function transition(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'to_status' => ['required', 'string'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $target = BookingStatus::tryFrom($validated['to_status']);
        if ($target === null) {
            return back()->with('error', 'Unknown status.');
        }

        try {
            $this->transitions->transition($booking, $target, $request->user(), $validated['reason'] ?? null);
        } catch (InvalidBookingTransition $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', "{$booking->reference} → {$target->label()}.");
    }
}
