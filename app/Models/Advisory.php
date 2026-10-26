<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Advisory extends Model
{
    use HasFactory;

    public const CATEGORY_EMERGENCY = 'emergency';

    public const CATEGORY_SECURITY = 'security';

    public const CATEGORY_MAINTENANCE = 'maintenance';

    public const CATEGORY_EVENTS = 'events';

    public const CATEGORY_GENERAL = 'general';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'reference_code',
        'title',
        'slug',
        'category',
        'summary',
        'content',
        'affected_areas',
        'issuing_office',
        'schedule_details',
        'is_pinned',
        'is_urgent',
        'status',
        'published_at',
        'expires_at',
        'author_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_pinned' => 'boolean',
            'is_urgent' => 'boolean',
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    /**
     * Author / issuer of this advisory.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Scope query to only published advisories.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at');
    }

    /**
     * Scope query to pinned advisories.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePinned(Builder $query): Builder
    {
        return $query->where('is_pinned', true);
    }

    /**
     * Scope query to a specific category if provided.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if ($category && $category !== 'all') {
            return $query->where('category', $category);
        }

        return $query;
    }

    /**
     * Scope query by search keyword.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        if (! $keyword) {
            return $query;
        }

        $term = '%'.trim($keyword).'%';

        return $query->where(function (Builder $q) use ($term) {
            $q->where('title', 'like', $term)
                ->orWhere('reference_code', 'like', $term)
                ->orWhere('summary', 'like', $term)
                ->orWhere('affected_areas', 'like', $term)
                ->orWhere('issuing_office', 'like', $term);
        });
    }

    /**
     * Human-friendly category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            self::CATEGORY_EMERGENCY => 'Emergency',
            self::CATEGORY_SECURITY => 'Security',
            self::CATEGORY_MAINTENANCE => 'Maintenance',
            self::CATEGORY_EVENTS => 'Community Event',
            default => 'General Announcement',
        };
    }

    /**
     * Category type used for card styling and badges.
     */
    public function getCategoryTypeAttribute(): string
    {
        return $this->category;
    }

    /**
     * Formatted publication date.
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->published_at ? $this->published_at->format('F j, Y') : $this->created_at->format('F j, Y');
    }

    public function getPlainContentAttribute(): string
    {
        $content = preg_replace('/<\/(?:p|div|li|h[1-6]|ul|ol)>|<br\s*\/?\s*>/i', "\n\n", $this->content);

        return html_entity_decode(strip_tags($content), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}
