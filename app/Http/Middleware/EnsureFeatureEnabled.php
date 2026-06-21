<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\FeatureService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Route guard: aborts 404 when a required feature flag is disabled, so Phase 2
 * routes are invisible (not just unlinked) until activated. Usage:
 *   ->middleware('feature:phase_two')
 */
class EnsureFeatureEnabled
{
    public function __construct(private readonly FeatureService $features)
    {
    }

    public function handle(Request $request, Closure $next, string ...$features): Response
    {
        foreach ($features as $feature) {
            if (! $this->features->enabled($feature)) {
                abort(404);
            }
        }

        return $next($request);
    }
}
