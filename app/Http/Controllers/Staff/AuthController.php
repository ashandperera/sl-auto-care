<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Middleware\EnforceRoleSessionTimeout;
use App\Http\Requests\Staff\StaffLoginRequest;
use App\Models\StaffAccessLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Phase 2 staff portal authentication (real DB users with roles), distinct from
 * the Phase 1 fixed-credential booking viewer. Session-based web guard with
 * fixation protection, active-account enforcement and access logging. Customers
 * authenticate through a separate flow; only staff roles may sign in here.
 */
class AuthController extends Controller
{
    private const CONTEXT = 'phase2_staff_portal';

    public function show(Request $request): View|RedirectResponse
    {
        if (Auth::check() && $request->user()->isStaff()) {
            return redirect()->route('staff-portal.dashboard');
        }

        return view('staff-portal.auth.login', ['noindex' => true, 'metaTitle' => 'Staff sign in']);
    }

    public function login(StaffLoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        /** @var User|null $user */
        $user = User::where('email', $credentials['email'])->first();

        // Generic failure for unknown user, customer account, inactive account or
        // wrong password — never reveal which condition failed.
        if (
            $user === null
            || ! $user->isStaff()
            || ! $user->is_active
            || ! Auth::attempt([
                'email' => $credentials['email'],
                'password' => $credentials['password'],
                'is_active' => true,
            ], $request->boolean('remember'))
        ) {
            $this->log($request, 'failure', $credentials['email']);

            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        // Prevent session fixation, then seed the inactivity-timeout clock.
        $request->session()->regenerate();
        $request->session()->put(EnforceRoleSessionTimeout::SESSION_LAST_ACTIVITY, time());

        $user->forceFill(['last_login_at' => now()])->save();

        $this->log($request, 'success', $user->email);

        return redirect()->intended(route('staff-portal.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $email = optional($request->user())->email;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $this->log($request, 'logout', $email);

        return redirect()->route('staff-portal.login')->with('status', 'You have been signed out.');
    }

    private function log(Request $request, string $result, ?string $username): void
    {
        StaffAccessLog::create([
            'username' => $username,
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'result' => $result,
            'context' => self::CONTEXT,
            'created_at' => now(),
        ]);
    }
}
