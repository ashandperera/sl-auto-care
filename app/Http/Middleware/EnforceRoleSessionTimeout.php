<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Enforces a role-based inactivity timeout for authenticated staff/customer
 * sessions (spec §62). Timeouts come from config/business.php via UserRole and
 * are deliberately shorter for higher-privilege roles. Signs the user out and
 * redirects to the appropriate login on expiry.
 */
class EnforceRoleSessionTimeout
{
    public const SESSION_LAST_ACTIVITY = 'auth.last_activity';

    public function handle(Request $request, Closure $next, string $loginRoute = 'staff-portal.login'): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user === null) {
            return $next($request);
        }

        $timeoutSeconds = $user->role->sessionTimeoutMinutes() * 60;
        $last = (int) $request->session()->get(self::SESSION_LAST_ACTIVITY, 0);

        if ($last > 0 && (time() - $last) > $timeoutSeconds) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route($loginRoute)
                ->with('status', 'Your session timed out. Please sign in again.');
        }

        $request->session()->put(self::SESSION_LAST_ACTIVITY, time());

        return $next($request);
    }
}
