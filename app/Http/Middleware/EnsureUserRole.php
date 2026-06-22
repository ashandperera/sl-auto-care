<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Authorisation guard for the Phase 2 staff portal. Requires an authenticated,
 * active user whose role is in the allowed list. Usage:
 *   ->middleware('role:admin,super_admin')
 *
 * Authentication itself (the `auth` guard) must run first; this layer only
 * enforces role and active status. An inactive or under-privileged user is
 * signed out / rejected rather than shown the page.
 */
class EnsureUserRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user === null) {
            return redirect()->route('staff-portal.login');
        }

        if (! $user->is_active) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('staff-portal.login')
                ->with('status', 'This account is no longer active.');
        }

        $allowed = array_map(
            fn (string $role): UserRole => UserRole::from($role),
            $roles,
        );

        if ($allowed !== [] && ! $user->hasRole(...$allowed)) {
            abort(403);
        }

        return $next($request);
    }
}
