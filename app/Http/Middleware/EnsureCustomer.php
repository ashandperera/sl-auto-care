<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\UserRole;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Guards the customer portal: requires an authenticated, active customer account.
 * Staff accounts are not customers and are redirected to the customer login
 * rather than being shown customer data.
 */
class EnsureCustomer
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();

        if ($user === null || $user->role !== UserRole::Customer || ! $user->is_active) {
            return redirect()->route('account.login');
        }

        return $next($request);
    }
}
