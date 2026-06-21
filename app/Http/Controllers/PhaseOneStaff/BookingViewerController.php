<?php

declare(strict_types=1);

namespace App\Http\Controllers\PhaseOneStaff;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Read-only Phase 1 booking viewer (spec §25). Permitted writes are limited to an
 * internal note, a contacted flag and archiving. No approve/cancel/complete/
 * message/invoice/loyalty/campaign actions exist in Phase 1.
 */
class BookingViewerController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'string'],
            'submitted_date' => ['nullable', 'date'],
            'preferred_date' => ['nullable', 'date'],
            'show_archived' => ['nullable', 'boolean'],
        ]);

        $query = Booking::query()->with('items')->latest();

        if (empty($filters['show_archived'])) {
            $query->notArchived();
        }
        if (! empty($filters['q'])) {
            $query->search($filters['q']);
        }
        if (! empty($filters['status']) && in_array($filters['status'], array_map(fn ($c) => $c->value, BookingStatus::cases()), true)) {
            $query->where('status', $filters['status']);
        }
        if (! empty($filters['submitted_date'])) {
            $query->whereDate('created_at', $filters['submitted_date']);
        }
        if (! empty($filters['preferred_date'])) {
            $query->whereDate('preferred_date', $filters['preferred_date']);
        }

        $bookings = $query->paginate(20)->withQueryString();

        return view('staff.bookings.index', [
            'bookings' => $bookings,
            'filters' => $filters,
            'statuses' => BookingStatus::cases(),
            'noindex' => true,
            'metaTitle' => 'Bookings — Staff',
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->loadMissing('items', 'mailLogs');

        return view('staff.bookings.show', [
            'booking' => $booking,
            'noindex' => true,
            'metaTitle' => $booking->reference.' — Staff',
        ]);
    }

    public function updateNote(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate(['internal_note' => ['nullable', 'string', 'max:2000']]);
        $booking->update(['internal_note' => $data['internal_note'] ?? null]);

        return back()->with('status', 'Internal note saved.');
    }

    public function markContacted(Booking $booking): RedirectResponse
    {
        if (! $booking->isContacted()) {
            $booking->update(['contacted_at' => now()]);
        }

        return back()->with('status', 'Marked as contacted.');
    }

    public function archive(Booking $booking): RedirectResponse
    {
        $booking->update(['archived_at' => $booking->isArchived() ? null : now()]);

        return back()->with('status', $booking->isArchived() ? 'Booking archived.' : 'Booking unarchived.');
    }
}
