<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunityInquiry extends Model
{
    public const STATUS_OPEN = 'open';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_RESOLVED = 'resolved';

    public const TOPICS = [
        'General inquiry',
        'Dues & billing',
        'Facility rental',
        'Maintenance / public works',
        'Community suggestion',
    ];

    protected $fillable = [
        'reference_code',
        'user_id',
        'name',
        'email',
        'phone',
        'topic',
        'message',
        'admin_reply',
        'replied_by',
        'replied_at',
        'status',
        'ip_address',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'replied_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function repliedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    public static function generateReferenceCode(): string
    {
        $year = now('Asia/Manila')->format('Y');
        $prefix = "INQ-{$year}-";
        $latest = static::where('reference_code', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('reference_code');

        $next = 1;
        if (is_string($latest) && preg_match('/(\d+)$/', $latest, $matches)) {
            $next = ((int) $matches[1]) + 1;
        }

        return sprintf('%s%04d', $prefix, $next);
    }
}
