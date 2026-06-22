<?php

declare(strict_types=1);

namespace App\Http\Controllers\Customer;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Otp\OtpService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Passwordless customer authentication by email OTP (owner decision). Step 1
 * collects the email and issues a code; step 2 verifies it and signs the
 * customer in, creating the account on first successful verification.
 */
class AuthController extends Controller
{
    private const SESSION_EMAIL = 'account.otp_email';

    public function __construct(private readonly OtpService $otp) {}

    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check() && $request->user()->role === UserRole::Customer) {
            return redirect()->route('account.dashboard');
        }

        return view('account.auth.login', ['noindex' => true, 'metaTitle' => 'Sign in']);
    }

    public function requestCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $email = Str::lower(trim($validated['email']));

        $this->otp->issue($email, 'login');

        $request->session()->put(self::SESSION_EMAIL, $email);

        return redirect()->route('account.verify')
            ->with('status', "We've sent a 6-digit code to {$email}.");
    }

    public function showVerify(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has(self::SESSION_EMAIL)) {
            return redirect()->route('account.login');
        }

        return view('account.auth.verify', [
            'noindex' => true,
            'metaTitle' => 'Enter code',
            'email' => $request->session()->get(self::SESSION_EMAIL),
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:'.OtpService::CODE_LENGTH],
        ]);

        $email = $request->session()->get(self::SESSION_EMAIL);
        if (! is_string($email) || $email === '') {
            return redirect()->route('account.login');
        }

        if (! $this->otp->verify($email, $validated['code'], 'login')) {
            throw ValidationException::withMessages([
                'code' => 'That code is invalid or has expired. Please try again.',
            ]);
        }

        $user = User::firstOrCreate(
            ['email' => $email, 'role' => UserRole::Customer],
            ['name' => Str::before($email, '@'), 'is_active' => true, 'email_verified_at' => now()],
        );

        if (! $user->is_active) {
            $request->session()->forget(self::SESSION_EMAIL);

            return redirect()->route('account.login')->with('status', 'This account is not active.');
        }

        Auth::login($user, remember: true);
        $request->session()->regenerate();
        $request->session()->forget(self::SESSION_EMAIL);
        $user->forceFill(['last_login_at' => now(), 'email_verified_at' => $user->email_verified_at ?? now()])->save();

        return redirect()->intended(route('account.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('account.login')->with('status', 'You have been signed out.');
    }
}
