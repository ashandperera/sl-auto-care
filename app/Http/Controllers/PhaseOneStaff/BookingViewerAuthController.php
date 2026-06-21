<?php

declare(strict_types=1);

namespace App\Http\Controllers\PhaseOneStaff;

use App\Http\Controllers\Controller;
use App\Http\Middleware\BookingViewerAuth;
use App\Models\StaffAccessLog;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class BookingViewerAuthController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->session()->get(BookingViewerAuth::SESSION_AUTHED)) {
            return redirect()->route('staff.bookings.index');
        }

        return view('staff.login', ['noindex' => true, 'metaTitle' => 'Staff sign in']);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'max:200'],
        ]);

        $expectedUser = (string) config('business.booking_viewer.username');
        $expectedHash = (string) config('business.booking_viewer.password_hash');

        $userOk = hash_equals($expectedUser, $credentials['username']);
        // Never reveal which part failed; generic message either way.
        $passOk = $expectedHash !== '' && Hash::check($credentials['password'], $expectedHash);

        if (! $userOk || ! $passOk) {
            $this->log($request, 'failure', $credentials['username']);

            throw ValidationException::withMessages([
                'username' => 'Invalid credentials.',
            ]);
        }

        // Prevent session fixation.
        $request->session()->regenerate();
        $request->session()->put(BookingViewerAuth::SESSION_AUTHED, true);
        $request->session()->put(BookingViewerAuth::SESSION_LAST_ACTIVITY, time());

        $this->log($request, 'success', $expectedUser);

        return redirect()->intended(route('staff.bookings.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $this->log($request, 'logout', (string) config('business.booking_viewer.username'));

        $request->session()->forget([BookingViewerAuth::SESSION_AUTHED, BookingViewerAuth::SESSION_LAST_ACTIVITY]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('staff.login')->with('status', 'You have been signed out.');
    }

    private function log(Request $request, string $result, ?string $username): void
    {
        StaffAccessLog::create([
            'username' => $username,
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'result' => $result,
            'context' => 'phase1_booking_viewer',
            'created_at' => now(),
        ]);
    }
}
