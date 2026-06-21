<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Central feature-flag check (spec §10). A feature being "enabled" is necessary
 * but not sufficient — route middleware additionally enforces authentication and
 * permissions. Navigation must hide disabled features (not rely on hidden links
 * for security).
 */
class FeatureService
{
    public function enabled(string $feature): bool
    {
        return (bool) config("features.{$feature}", false);
    }

    public function phaseTwo(): bool
    {
        return $this->enabled('phase_two');
    }

    /** @param string ...$features */
    public function anyEnabled(string ...$features): bool
    {
        foreach ($features as $feature) {
            if ($this->enabled($feature)) {
                return true;
            }
        }

        return false;
    }
}
