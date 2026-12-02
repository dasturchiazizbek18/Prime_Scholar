<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditService
{
    public static function log(
        string $action,
        string $entityType,
        ?int $entityId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $branchId = null
    ): AuditLog {
        $user = Auth::user();

        return AuditLog::create([
            'branch_id' => $branchId ?? $user?->branch_id,
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Tizim',
            'user_role' => $user?->role ?? 'system',
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'old_values_json' => $oldValues,
            'new_values_json' => $newValues,
            'ip_address' => request()?->ip() ?? '127.0.0.1',
        ]);
    }
}
