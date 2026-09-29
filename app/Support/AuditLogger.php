<?php

namespace App\Support;

use App\Models\AuditLog;
use Illuminate\Support\Str;
use Throwable;

class AuditLogger
{
    /**
     * Record a personal data processing activity in audit_logs (UU PDP Pasal 31).
     *
     * @param  array<string, mixed>  $metadata
     */
    public static function log(
        string $action,
        ?string $auditableType = null,
        int|string|null $auditableId = null,
        ?string $description = null,
        array $metadata = []
    ): void {
        try {
            $user = auth()->user();
            $request = app()->bound('request') ? request() : null;

            AuditLog::create([
                'user_id' => $user?->id,
                'user_name' => $user?->name ?? 'System / Guest',
                'user_role' => $user?->role ?? 'guest',
                'action' => $action,
                'auditable_type' => $auditableType,
                'auditable_id' => $auditableId !== null ? (string) $auditableId : null,
                'description' => $description,
                'ip_address' => $request?->ip(),
                'user_agent' => $request ? Str::limit((string) $request->userAgent(), 500, '') : null,
                'metadata' => $metadata !== [] ? $metadata : null,
            ]);
        } catch (Throwable) {
            // Ensure audit logging never interrupts primary application transactions.
        }
    }
}
