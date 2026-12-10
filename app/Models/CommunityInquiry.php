<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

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

    /**
     * Chronological follow-up replies exchanged between HOA admins and the resident.
     *
     * @return HasMany<CommunityInquiryReply, $this>
     */
    public function replies(): HasMany
    {
        return $this->hasMany(CommunityInquiryReply::class, 'community_inquiry_id')
            ->orderBy('created_at')
            ->orderBy('id');
    }

    /**
     * Determine whether the HOA office has replied to this inquiry at least once.
     */
    public function hasAdminReply(): bool
    {
        if (is_string($this->admin_reply) && trim($this->admin_reply) !== '') {
            return true;
        }

        if ($this->relationLoaded('replies')) {
            return $this->replies->contains(fn (CommunityInquiryReply $reply): bool => $reply->isFromAdmin());
        }

        return $this->replies()->where('sender_type', CommunityInquiryReply::SENDER_ADMIN)->exists();
    }

    /**
     * Return all chronological replies, falling back to the legacy admin_reply column when no reply rows exist.
     *
     * @return Collection<int, CommunityInquiryReply>
     */
    public function getConversationRepliesAttribute(): Collection
    {
        $replies = $this->relationLoaded('replies')
            ? $this->replies
            : $this->replies()->with('user')->get();

        if ($replies->isNotEmpty()) {
            return $replies;
        }

        if (is_string($this->admin_reply) && trim($this->admin_reply) !== '') {
            $legacy = new CommunityInquiryReply([
                'community_inquiry_id' => $this->id,
                'user_id' => $this->replied_by,
                'sender_type' => CommunityInquiryReply::SENDER_ADMIN,
                'sender_name' => $this->repliedBy?->name ?? 'BN1 HOA Administration',
                'message' => $this->admin_reply,
            ]);
            $legacy->created_at = $this->replied_at ?? $this->updated_at;

            return collect([$legacy]);
        }

        return collect();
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
