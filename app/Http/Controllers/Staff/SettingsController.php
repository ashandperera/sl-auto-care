<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\Audit\AuditLogger;
use App\Services\Settings\SettingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/**
 * Owner-managed business settings editor (spec §60). Super-admin only. Iterates
 * the typed SettingService definitions, persists changes through the service
 * (which re-types and flushes the cache) and audit-logs which keys changed.
 */
class SettingsController extends Controller
{
    public function __construct(private readonly SettingService $settings) {}

    public function edit(): View
    {
        return view('staff-portal.settings.edit', [
            'noindex' => true,
            'metaTitle' => 'Business settings',
            'groups' => $this->groupedDefinitions(),
            'values' => $this->currentValues(),
        ]);
    }

    public function update(Request $request, AuditLogger $audit): RedirectResponse
    {
        $submitted = (array) $request->input('settings', []);
        $changed = [];

        foreach (SettingService::DEFINITIONS as $key => $definition) {
            // Checkboxes are absent when unchecked; everything else must be present.
            if ($definition['type'] === 'bool') {
                $new = array_key_exists($key, $submitted);
            } elseif (! array_key_exists($key, $submitted)) {
                continue;
            } else {
                $new = (string) $submitted[$key];
            }

            $current = $this->settings->get($key);
            if ((string) $current !== (string) (is_bool($new) ? ($new ? '1' : '0') : $new)) {
                $this->settings->set($key, $new);
                $changed[] = $key;
            }
        }

        if ($changed !== []) {
            $audit->record('settings.update', $request->user(), ['keys' => $changed]);
        }

        return redirect()->route('staff-portal.settings.edit')
            ->with('status', $changed === [] ? 'No changes.' : count($changed).' setting(s) updated.');
    }

    /** @return Collection<string, array<string, array{type:string,label:string}>> */
    private function groupedDefinitions(): Collection
    {
        // preserveKeys so each group keeps its setting keys (business.name, …).
        return collect(SettingService::DEFINITIONS)
            ->groupBy(fn (array $d) => $d['group'], preserveKeys: true);
    }

    /** @return array<string, mixed> */
    private function currentValues(): array
    {
        $values = [];
        foreach (array_keys(SettingService::DEFINITIONS) as $key) {
            $values[$key] = $this->settings->get($key);
        }

        return $values;
    }
}
