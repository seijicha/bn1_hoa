<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\AuditLogFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;

class AuditLog extends Model
{
    /** @use HasFactory<AuditLogFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'user_name',
        'user_role',
        'action',
        'module',
        'description',
        'auditable_type',
        'auditable_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    /**
     * The actor (user) who performed the audited action.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The target model that was affected by the action.
     */
    public function auditable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope query to search across description, action, user_name, and IP address.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if (blank($search)) {
            return $query;
        }

        $term = trim($search);

        return $query->where(function (Builder $q) use ($term): void {
            $q->where('description', 'like', "%{$term}%")
                ->orWhere('action', 'like', "%{$term}%")
                ->orWhere('user_name', 'like', "%{$term}%")
                ->orWhere('module', 'like', "%{$term}%")
                ->orWhere('ip_address', 'like', "%{$term}%");
        });
    }

    /**
     * Scope query to filter by system module.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeModule(Builder $query, ?string $module): Builder
    {
        if (blank($module) || $module === 'all') {
            return $query;
        }

        return $query->where('module', $module);
    }

    /**
     * Scope query to filter by action key.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeAction(Builder $query, ?string $action): Builder
    {
        if (blank($action) || $action === 'all') {
            return $query;
        }

        return $query->where('action', $action);
    }

    /**
     * Scope query to filter by date range based on Asia/Manila calendar days.
     *
     * @param  Builder<$this>  $query
     */
    public function scopeDateRange(Builder $query, ?string $startDate, ?string $endDate): Builder
    {
        if (! blank($startDate)) {
            $from = Carbon::parse($startDate, 'Asia/Manila')->startOfDay()->setTimezone('UTC');
            $query->where('created_at', '>=', $from);
        }

        if (! blank($endDate)) {
            $to = Carbon::parse($endDate, 'Asia/Manila')->endOfDay()->setTimezone('UTC');
            $query->where('created_at', '<=', $to);
        }

        return $query;
    }
}
