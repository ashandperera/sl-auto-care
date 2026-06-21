<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\StaffAccessLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards the Phase 1 booking viewer. Requires an authenticated viewer session and
 * enforces inactivity timeout (configurable). Never exposes the credential.
 */
class BookingViewerAuth
{
    public const SESSION_AUTHED = 'booking_viewer.authenticated';

    public const SESSION_LAST_ACTIVITY = 'booking_viewer.last_activity';

    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session();

        if (! $session->get(self::SESSION_AUTHED)) {
            return redirect()->route('staff.login');
        }

        $timeout = (int) config('business.booking_viewer.session_timeout_minutes', 30);
        $last = (int) $session->get(self::SESSION_LAST_ACTIVITY, 0);

        if ($last > 0 && (time() - $last) > ($timeout * 60)) {
            StaffAccessLog::create([
                'username' => config('business.booking_viewer.username'),
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 255),
                'result' => 'timeout',
                'created_at' => now(),
            ]);

            $session->forget([self::SESSION_AUTHED, self::SESSION_LAST_ACTIVITY]);
            $session->invalidate();
            $session->regenerateToken();

            return redirect()->route('staff.login')->with('status', 'Your session timed out. Please sign in again.');
        }

        $session->put(self::SESSION_LAST_ACTIVITY, time());

        return $next($request);
    }
}
