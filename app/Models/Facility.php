<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Facility extends Model
{
    use HasFactory;

    public const CATEGORY_COURT = 'court';

    public const CATEGORY_HALL = 'hall';

    public const CATEGORY_CLUBHOUSE = 'clubhouse';

    public const CATEGORY_PARK = 'park';

    public const CATEGORY_POOL = 'pool';

    public const CATEGORY_OTHER = 'other';

    public const STATUS_OPEN = 'open';

    public const STATUS_MAINTENANCE = 'maintenance';

    public const STATUS_CLOSED = 'closed';

    public const RATE_PER_4_HOURS = 'per_4_hours';

    public const RATE_PER_HOUR = 'per_hour';

    public const RATE_FLAT = 'flat_rate';

    public const RATE_FREE_RESIDENT = 'free_resident';

    public const WEEKDAYS = [
        'mon' => 'Mon',
        'tue' => 'Tue',
        'wed' => 'Wed',
        'thu' => 'Thu',
        'fri' => 'Fri',
        'sat' => 'Sat',
        'sun' => 'Sun',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'name',
        'slug',
        'category',
        'location',
        'description',
        'capacity_seated',
        'capacity_standing',
        'amenities',
        'rules',
        'member_rate',
        'non_member_rate',
        'rate_unit',
        'lighting_fee',
        'security_deposit',
        'is_open_for_reservation',
        'status',
        'opening_time',
        'closing_time',
        'min_booking_hours',
        'max_booking_hours',
        'advance_lead_days',
        'available_from_date',
        'available_until_date',
        'available_days',
        'unavailable_dates',
        'availability_notes',
        'created_by',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'capacity_seated' => 'integer',
            'capacity_standing' => 'integer',
            'member_rate' => 'decimal:2',
            'non_member_rate' => 'decimal:2',
            'lighting_fee' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'is_open_for_reservation' => 'boolean',
            'min_booking_hours' => 'integer',
            'max_booking_hours' => 'integer',
            'advance_lead_days' => 'integer',
            'available_from_date' => 'date',
            'available_until_date' => 'date',
            'available_days' => 'array',
        ];
    }

    /**
     * Administrator or staff member who created the facility record.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * All reservations scheduled for this facility.
     *
     * @return HasMany<FacilityReservation, $this>
     */
    public function reservations(): HasMany
    {
        return $this->hasMany(FacilityReservation::class, 'facility_id');
    }

    /**
     * Scope query to facilities currently open for reservation.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOpenForReservation(Builder $query): Builder
    {
        return $query->where('is_open_for_reservation', true)
            ->where('status', self::STATUS_OPEN);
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
            $q->where('name', 'like', $term)
                ->orWhere('code', 'like', $term)
                ->orWhere('location', 'like', $term)
                ->orWhere('description', 'like', $term)
                ->orWhere('amenities', 'like', $term);
        });
    }

    /**
     * Human-friendly category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            self::CATEGORY_COURT => 'Sports Court',
            self::CATEGORY_HALL => 'Function Hall',
            self::CATEGORY_CLUBHOUSE => 'Clubhouse',
            self::CATEGORY_PARK => 'Park & Pavilion',
            self::CATEGORY_POOL => 'Swimming Pool',
            default => 'Community Facility',
        };
    }

    /**
     * Human-friendly operational status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_OPEN => 'Operational',
            self::STATUS_MAINTENANCE => 'Under Maintenance',
            default => 'Closed',
        };
    }

    /**
     * Badge variant for operational status.
     */
    public function getStatusBadgeVariantAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_OPEN => 'success',
            self::STATUS_MAINTENANCE => 'warning',
            default => 'neutral',
        };
    }

    /**
     * Human-friendly rate unit label.
     */
    public function getRateUnitLabelAttribute(): string
    {
        return match ($this->rate_unit) {
            self::RATE_PER_4_HOURS => 'per 4 hours',
            self::RATE_PER_HOUR => 'per hour',
            self::RATE_FLAT => 'flat rate',
            self::RATE_FREE_RESIDENT => 'free for residents',
            default => 'per booking',
        };
    }

    /**
     * Formatted operating time window (e.g. 6:00 AM – 10:00 PM).
     */
    public function getFormattedHoursAttribute(): string
    {
        $open = Carbon::createFromFormat('H:i', substr((string) $this->opening_time, 0, 5))?->format('g:i A') ?? $this->opening_time;
        $close = Carbon::createFromFormat('H:i', substr((string) $this->closing_time, 0, 5))?->format('g:i A') ?? $this->closing_time;

        return "{$open} – {$close}";
    }

    /**
     * Formatted available days summary (e.g. Daily (Mon–Sun) or Mon, Wed, Fri).
     */
    public function getFormattedAvailableDaysAttribute(): string
    {
        $days = is_array($this->available_days) ? array_values(array_intersect(array_keys(self::WEEKDAYS), $this->available_days)) : [];

        if (count($days) === 7 || empty($days)) {
            return 'Daily (Mon–Sun)';
        }

        if ($days === ['mon', 'tue', 'wed', 'thu', 'fri']) {
            return 'Weekdays (Mon–Fri)';
        }

        if ($days === ['sat', 'sun']) {
            return 'Weekends (Sat–Sun)';
        }

        return implode(', ', array_map(fn (string $d) => self::WEEKDAYS[$d] ?? ucfirst($d), $days));
    }

    /**
     * Formatted reservation date window summary.
     */
    public function getFormattedDateWindowAttribute(): string
    {
        if ($this->available_from_date && $this->available_until_date) {
            return $this->available_from_date->format('M j, Y').' – '.$this->available_until_date->format('M j, Y');
        }

        if ($this->available_from_date) {
            return 'From '.$this->available_from_date->format('M j, Y');
        }

        if ($this->available_until_date) {
            return 'Until '.$this->available_until_date->format('M j, Y');
        }

        return 'Year-round';
    }

    /**
     * Parsed list of blackout / unavailable dates (YYYY-MM-DD).
     *
     * @return list<string>
     */
    public function getUnavailableDatesListAttribute(): array
    {
        if (! $this->unavailable_dates) {
            return [];
        }

        $parts = preg_split('/[\r\n,;]+/', (string) $this->unavailable_dates) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $val) => $val !== ''));
    }

    /**
     * Parsed list of amenities.
     *
     * @return list<string>
     */
    public function getAmenitiesListAttribute(): array
    {
        if (! $this->amenities) {
            return [];
        }

        $parts = preg_split('/[\r\n]+/', (string) $this->amenities) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $val) => $val !== ''));
    }

    /**
     * Parsed list of rental rules.
     *
     * @return list<string>
     */
    public function getRulesListAttribute(): array
    {
        if (! $this->rules) {
            return [];
        }

        $parts = preg_split('/[\r\n]+/', (string) $this->rules) ?: [];

        return array_values(array_filter(array_map('trim', $parts), fn (string $val) => $val !== ''));
    }
}
