<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Enums\BookingStatus;
use App\Exceptions\InvalidBookingTransition;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Services\Booking\BookingTransitionService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Admin/super-admin booking board: full visibility of bookings plus the
 * authority to approve, schedule, assign, progress and cancel them. All status
 * changes go through BookingTransitionService so the audit trail and state
 * machine are never bypassed.
 */
class BookingBoardController extends Controller
{
    public function __construct(private readonly BookingTransitionService $transitions) {}

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'string'],
            'assigned' => ['nullable', 'integer'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $status = BookingStatus::tryFrom($validated['status'] ?? '');

        $bookings = Booking::query()
            ->with('assignedStaff')
            ->search($validated['q'] ?? null)
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($validated['assigned'] ?? null, fn ($query, $id) => $query->where('assigned_to', $id))
            ->when($validated['from'] ?? null, fn ($query, $date) => $query->whereDate('preferred_date', '>=', $date))
            ->when($validated['to'] ?? null, fn ($query, $date) => $query->whereDate('preferred_date', '<=', $date))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('staff-portal.bookings.index', [
            'noindex' => true,
            'metaTitle' => 'Booking board',
            'bookings' => $bookings,
            'statuses' => BookingStatus::cases(),
            'staff' => User::query()->whereIn('role', ['cashier', 'admin', 'super_admin'])->orderBy('name')->get(),
            'filters' => $validated,
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['items', 'assignedStaff', 'statusTransitions.changedBy']);

        return view('staff-portal.bookings.show', [
            'noindex' => true,
            'metaTitle' => 'Booking '.$booking->reference,
            'booking' => $booking,
            'nextStatuses' => $booking->status->allowedNext(),
            'canRestore' => in_array($booking->status, [BookingStatus::Cancelled, BookingStatus::NoShow], true),
            'staff' => User::query()->whereIn('role', ['cashier', 'admin', 'super_admin'])->orderBy('name')->get(),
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

        return back()->with('status', "Booking moved to {$target->label()}.");
    }

    public function assign(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $assignee = $validated['assigned_to']
            ? User::find($validated['assigned_to'])
            : null;

        $this->transitions->assign($booking, $assignee);

        return back()->with('status', $assignee ? "Assigned to {$assignee->name}." : 'Assignment cleared.');
    }

    public function schedule(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'scheduled_for' => ['nullable', 'date'],
        ]);

        $this->transitions->schedule(
            $booking,
            $validated['scheduled_for'] ? new \DateTimeImmutable($validated['scheduled_for']) : null,
        );

        return back()->with('status', 'Schedule updated.');
    }
}
