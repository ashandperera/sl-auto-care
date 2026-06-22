<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\Loyalty\LoyaltyService;
use App\Support\PhoneNumber;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        $bookings = Booking::query()
            ->forCustomer($user)
            ->with('items')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('account.dashboard', [
            'noindex' => true,
            'metaTitle' => 'My account',
            'user' => $user,
            'bookings' => $bookings,
            'loyaltyBalance' => config('features.loyalty') ? app(LoyaltyService::class)->balance($user) : null,
        ]);
    }

    public function showBooking(Request $request, Booking $booking): View
    {
        abort_unless($this->ownsBooking($request, $booking), 404);

        $booking->load(['items', 'statusTransitions']);

        return view('account.booking', [
            'noindex' => true,
            'metaTitle' => 'Booking '.$booking->reference,
            'booking' => $booking,
        ]);
    }

    public function editProfile(Request $request): View
    {
        return view('account.profile', [
            'noindex' => true,
            'metaTitle' => 'My profile',
            'user' => $request->user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:32'],
        ]);

        $request->user()->forceFill([
            'name' => $validated['name'],
            'phone_display' => $validated['phone'] ?: null,
            'phone_normalised' => $validated['phone'] ? PhoneNumber::normalise($validated['phone']) : null,
        ])->save();

        return redirect()->route('account.profile')->with('status', 'Profile updated.');
    }

    /**
     * Authorisation guard against IDOR: a customer may only open a booking that
     * is theirs (linked by id or matched on their contact details).
     */
    private function ownsBooking(Request $request, Booking $booking): bool
    {
        return Booking::query()
            ->whereKey($booking->getKey())
            ->forCustomer($request->user())
            ->exists();
    }
}
