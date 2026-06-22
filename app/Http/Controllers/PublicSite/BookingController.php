<?php

declare(strict_types=1);

namespace App\Http\Controllers\PublicSite;

use App\Enums\VehicleType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\ServiceCategory;
use App\Services\Booking\BookingAlertNotifier;
use App\Services\Booking\BookingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function create(Request $request): View
    {
        $categories = ServiceCategory::query()->active()->ordered()
            ->with(['services' => fn ($q) => $q->active()->ordered()])
            ->get()
            ->filter(fn (ServiceCategory $c) => $c->services->isNotEmpty());

        return view('public.booking.create', [
            'categories' => $categories,
            'vehicleTypes' => VehicleType::options(),
            'preselectedSlug' => $request->query('service'),
            // One-time token in the session guards against accidental double submit.
            'idempotencyToken' => (string) Str::uuid(),
            'metaTitle' => 'Book a Service — S&L Auto Care',
            'metaDescription' => 'Request a service appointment at S&L Auto Care, Makola.',
            'noindex' => false,
        ]);
    }

    public function store(StoreBookingRequest $request, BookingService $bookings, BookingAlertNotifier $notifier): RedirectResponse
    {
        $data = $request->validated();

        // Link the booking to a signed-in customer so it shows in their portal.
        $user = $request->user();
        if ($user !== null && ! $user->isStaff()) {
            $data['user_id'] = $user->id;
        }

        $booking = $bookings->createFromPublic($data);

        // After commit: notify staff. Mail failure does NOT lose the booking.
        $notifier->send($booking);

        return redirect()->route('booking.success', $booking->reference);
    }

    public function success(Booking $booking): View
    {
        // No PII / DB ids in the URL — only the public reference is used.
        $booking->loadMissing('items');

        return view('public.booking.success', [
            'booking' => $booking,
            'metaTitle' => 'Booking received — S&L Auto Care',
            'noindex' => true,
        ]);
    }
}
