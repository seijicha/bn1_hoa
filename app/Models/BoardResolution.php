<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoardResolution extends Model
{
    use HasFactory;

    public const CATEGORY_POLICY = 'policy';

    public const CATEGORY_FINANCE = 'finance';

    public const CATEGORY_ADMINISTRATIVE = 'administrative';

    public const CATEGORY_INFRASTRUCTURE = 'infrastructure';

    public const CATEGORY_SPECIAL = 'special';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REPEALED = 'repealed';

    public const STATUS_ARCHIVED = 'archived';

    public const MEETING_REGULAR_BOARD = 'regular_board';

    public const MEETING_SPECIAL_BOARD = 'special_board';

    public const MEETING_GENERAL_ASSEMBLY = 'general_assembly';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'resolution_number',
        'title',
        'slug',
        'series_year',
        'category',
        'summary',
        'content',
        'status',
        'meeting_type',
        'voting_result',
        'signatories',
        'adopted_at',
        'effective_date',
        'attachment_path',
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
            'adopted_at' => 'date',
            'effective_date' => 'date',
            'series_year' => 'integer',
        ];
    }

    /**
     * Author / drafter of this board resolution.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Scope query to only approved board resolutions.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * Scope query to specific category.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeCategory(Builder $query, string $category): Builder
    {
        return $query->where('category', $category);
    }

    /**
     * Scope query to specific status.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope query to specific series year.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeYear(Builder $query, int $year): Builder
    {
        return $query->where('series_year', $year);
    }

    /**
     * Scope query by search keyword matching resolution number, title, summary, or content.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        $term = trim($term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('resolution_number', 'like', "%{$term}%")
                ->orWhere('title', 'like', "%{$term}%")
                ->orWhere('summary', 'like', "%{$term}%")
                ->orWhere('content', 'like', "%{$term}%")
                ->orWhere('signatories', 'like', "%{$term}%");
        });
    }

    /**
     * Get human readable category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            self::CATEGORY_POLICY => 'Policy & House Rules',
            self::CATEGORY_FINANCE => 'Finance & Appropriations',
            self::CATEGORY_ADMINISTRATIVE => 'Administrative & Governance',
            self::CATEGORY_INFRASTRUCTURE => 'Infrastructure & Maintenance',
            self::CATEGORY_SPECIAL => 'Special Directives',
            default => ucfirst(str_replace('_', ' ', (string) $this->category)),
        };
    }

    /**
     * Get human readable meeting type label.
     */
    public function getMeetingTypeLabelAttribute(): string
    {
        return match ($this->meeting_type) {
            self::MEETING_REGULAR_BOARD => 'Regular Board Meeting',
            self::MEETING_SPECIAL_BOARD => 'Special Board Meeting',
            self::MEETING_GENERAL_ASSEMBLY => 'General Assembly',
            default => ucfirst(str_replace('_', ' ', (string) $this->meeting_type)),
        };
    }

    /**
     * Get human readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT => 'Draft Formulation',
            self::STATUS_APPROVED => 'Approved & Enacted',
            self::STATUS_REPEALED => 'Repealed / Superseded',
            self::STATUS_ARCHIVED => 'Archived Record',
            default => ucfirst((string) $this->status),
        };
    }
}
