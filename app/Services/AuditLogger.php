<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Throwable;

class AuditLogger
{
    /**
     * Keys that should never be recorded in audit logs for security/privacy.
     *
     * @var list<string>
     */
    protected const SENSITIVE_KEYS = [
        'password',
        'password_confirmation',
        'remember_token',
        'token',
        'secret',
        'current_password',
        'temporary_password',
    ];

    /**
     * Record an audit trail log entry.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public static function log(
        string $action,
        string $description,
        string $module = 'Administration',
        ?Model $auditable = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $user = null,
    ): ?AuditLog {
        try {
            /** @var User|null $actor */
            $actor = $user ?? Auth::user();

            $sanitizedOld = self::sanitize($oldValues);
            $sanitizedNew = self::sanitize($newValues);

            return AuditLog::create([
                'user_id' => $actor?->id,
                'user_name' => $actor?->name ?? 'Guest / System',
                'user_role' => $actor?->role ?? 'guest',
                'action' => $action,
                'module' => $module,
                'description' => $description,
                'auditable_type' => $auditable ? get_class($auditable) : null,
                'auditable_id' => $auditable?->getKey(),
                'old_values' => $sanitizedOld,
                'new_values' => $sanitizedNew,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (Throwable $e) {
            Log::error('Failed to create audit log entry: '.$e->getMessage(), [
                'action' => $action,
                'module' => $module,
                'exception' => $e,
            ]);

            return null;
        }
    }

    /**
     * Sanitize array data by removing sensitive values.
     *
     * @param  array<string, mixed>|null  $values
     * @return array<string, mixed>|null
     */
    public static function sanitize(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        $sanitized = $values;
        foreach (self::SENSITIVE_KEYS as $key) {
            if (Arr::has($sanitized, $key)) {
                Arr::forget($sanitized, $key);
            }
        }

        return $sanitized;
    }
}
