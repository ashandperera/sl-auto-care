<?php

declare(strict_types=1);

namespace App\Services\Audit;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Records sensitive staff actions to the audit log (spec §62). Captures the
 * actor, action key, optional subject and request context. Callers must never
 * pass secrets in $meta.
 */
class AuditLogger
{
    public function __construct(private readonly Request $request) {}

    /**
     * @param  array<string, mixed>  $meta
     */
    public function record(string $action, ?User $actor = null, array $meta = [], ?string $subjectType = null, ?int $subjectId = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => $actor?->id,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'meta' => $meta ?: null,
            'ip' => $this->request->ip(),
            'user_agent' => substr((string) $this->request->userAgent(), 0, 255),
            'created_at' => now(),
        ]);
    }
}
