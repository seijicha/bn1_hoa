<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommunityInquiryReply extends Model
{
    public const SENDER_ADMIN = 'admin';

    public const SENDER_RESIDENT = 'resident';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'community_inquiry_id',
        'user_id',
        'sender_type',
        'sender_name',
        'message',
    ];

    /**
     * @return BelongsTo<CommunityInquiry, $this>
     */
    public function inquiry(): BelongsTo
    {
        return $this->belongsTo(CommunityInquiry::class, 'community_inquiry_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isFromAdmin(): bool
    {
        return $this->sender_type === self::SENDER_ADMIN;
    }

    public function isFromResident(): bool
    {
        return $this->sender_type === self::SENDER_RESIDENT;
    }
}
