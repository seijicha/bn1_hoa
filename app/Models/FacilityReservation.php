<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FacilityReservation extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_REJECTED = 'rejected';

    public const PAYMENT_UNPAID = 'unpaid';

    public const PAYMENT_PARTIAL = 'partial';

    public const PAYMENT_PAID = 'paid';

    public const PAYMENT_WAIVED = 'waived';

    public const PAYMENT_REFUNDED = 'refunded';

    public const BOOKER_RESIDENT = 'resident';

    public const BOOKER_NON_MEMBER = 'non_member';

    public const BOOKER_HOA_OFFICIAL = 'hoa_official';

    public const PURPOSE_SPORTS = 'sports';

    public const PURPOSE_ASSEMBLY = 'assembly';

    public const PURPOSE_PRIVATE_EVENT = 'private_event';

    public const PURPOSE_COMMUNITY_PROGRAM = 'community_program';

    public const PURPOSE_OTHER = 'other';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'reference_code',
        'facility_id',
        'user_id',
        'booker_type',
        'booked_by_name',
        'booked_by_phone',
        'house_no',
        'street_name',
        'event_title',
        'purpose',
        'reservation_date',
        'start_time',
        'end_time',
        'duration_hours',
        'attendees_count',
        'with_lighting',
        'base_fee',
        'lighting_fee',
        'security_deposit',
        'total_amount',
        'payment_status',
        'or_number',
        'status',
        'notes',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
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
            'facility_id' => 'integer',
            'user_id' => 'integer',
            'reservation_date' => 'date',
            'duration_hours' => 'decimal:2',
            'attendees_count' => 'integer',
            'with_lighting' => 'boolean',
            'base_fee' => 'decimal:2',
            'lighting_fee' => 'decimal:2',
            'security_deposit' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'reviewed_by' => 'integer',
            'reviewed_at' => 'datetime',
            'created_by' => 'integer',
        ];
    }

    /**
     * Reserved community facility.
     *
     * @return BelongsTo<Facility, $this>
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class, 'facility_id');
    }

    /**
     * Resident or homeowner user account linked to the reservation.
     *
     * @return BelongsTo<User, $this>
     */
    public function resident(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Administrator or staff officer who reviewed the reservation.
     *
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Administrator or staff officer who recorded the reservation.
     *
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Scope query to reservations holding an active time slot (pending or approved).
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActiveSchedule(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_PENDING, self::STATUS_APPROVED]);
    }

    /**
     * Scope query by keyword search.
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
            $q->where('reference_code', 'like', $term)
                ->orWhere('event_title', 'like', $term)
                ->orWhere('booked_by_name', 'like', $term)
                ->orWhere('booked_by_phone', 'like', $term)
                ->orWhere('street_name', 'like', $term)
                ->orWhere('or_number', 'like', $term)
                ->orWhereHas('facility', function (Builder $fq) use ($term) {
                    $fq->where('name', 'like', $term)
                        ->orWhere('code', 'like', $term);
                });
        });
    }

    /**
     * Human-friendly reservation status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'Approved',
            self::STATUS_COMPLETED => 'Completed',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_REJECTED => 'Rejected',
            default => 'Pending Review',
        };
    }

    /**
     * Semantic badge variant for reservation status.
     */
    public function getStatusBadgeVariantAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_APPROVED => 'success',
            self::STATUS_COMPLETED => 'info',
            self::STATUS_CANCELLED => 'neutral',
            self::STATUS_REJECTED => 'danger',
            default => 'warning',
        };
    }

    /**
     * Human-friendly payment status label.
     */
    public function getPaymentStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            self::PAYMENT_PAID => 'Paid',
            self::PAYMENT_PARTIAL => 'Partial Payment',
            self::PAYMENT_WAIVED => 'Fee Waived',
            self::PAYMENT_REFUNDED => 'Refunded',
            default => 'Unpaid',
        };
    }

    /**
     * Semantic badge variant for payment status.
     */
    public function getPaymentBadgeVariantAttribute(): string
    {
        return match ($this->payment_status) {
            self::PAYMENT_PAID => 'success',
            self::PAYMENT_PARTIAL => 'warning',
            self::PAYMENT_WAIVED => 'info',
            default => 'neutral',
        };
    }

    /**
     * Human-friendly purpose label.
     */
    public function getPurposeLabelAttribute(): string
    {
        return match ($this->purpose) {
            self::PURPOSE_SPORTS => 'Sports & Recreation',
            self::PURPOSE_ASSEMBLY => 'HOA Assembly / Meeting',
            self::PURPOSE_PRIVATE_EVENT => 'Private Celebration / Event',
            self::PURPOSE_COMMUNITY_PROGRAM => 'Community Program',
            default => 'General Reservation',
        };
    }

    /**
     * Human-friendly booker classification label.
     */
    public function getBookerTypeLabelAttribute(): string
    {
        return match ($this->booker_type) {
            self::BOOKER_NON_MEMBER => 'Non-Member / Guest',
            self::BOOKER_HOA_OFFICIAL => 'HOA Board / Committee',
            default => 'Homeowner / Resident',
        };
    }

    /**
     * Formatted time range (e.g. 8:00 AM – 12:00 PM).
     */
    public function getFormattedTimeRangeAttribute(): string
    {
        $start = Carbon::createFromFormat('H:i', substr((string) $this->start_time, 0, 5))?->format('g:i A') ?? $this->start_time;
        $end = Carbon::createFromFormat('H:i', substr((string) $this->end_time, 0, 5))?->format('g:i A') ?? $this->end_time;

        return "{$start} – {$end}";
    }

    /**
     * Formatted date and time summary.
     */
    public function getFormattedScheduleAttribute(): string
    {
        $dateText = $this->reservation_date?->format('M j, Y (D)') ?? '';

        return "{$dateText} · {$this->formatted_time_range}";
    }

    /**
     * Formatted booker street address.
     */
    public function getFormattedAddressAttribute(): string
    {
        $parts = array_filter([$this->house_no, $this->street_name]);

        return ! empty($parts) ? implode(', ', $parts) : 'External / HOA Office';
    }
}
