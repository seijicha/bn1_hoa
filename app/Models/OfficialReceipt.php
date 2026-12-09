<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\OfficialReceiptFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfficialReceipt extends Model
{
    /** @use HasFactory<OfficialReceiptFactory> */
    use HasFactory;

    public const STATUS_ISSUED = 'issued';

    public const STATUS_VOIDED = 'voided';

    public const CATEGORY_MONTHLY_DUES = 'monthly_dues';

    public const CATEGORY_FACILITY_RENTAL = 'facility_rental';

    public const CATEGORY_CONSTRUCTION_BOND = 'construction_bond';

    public const CATEGORY_RFID_STICKER = 'rfid_sticker';

    public const CATEGORY_CLEARANCE_CERTIFICATE = 'clearance_certificate';

    public const CATEGORY_SPECIAL_ASSESSMENT = 'special_assessment';

    public const CATEGORY_PENALTY_LATE_FEE = 'penalty_late_fee';

    public const CATEGORY_OTHER = 'other';

    public const METHOD_CASH = 'cash';

    public const METHOD_GCASH = 'gcash';

    public const METHOD_MAYA = 'maya';

    public const METHOD_BANK_TRANSFER = 'bank_transfer';

    public const METHOD_CHECK = 'check';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'or_number',
        'payor_name',
        'user_id',
        'house_no',
        'street_name',
        'category',
        'facility_reservation_id',
        'amount',
        'payment_method',
        'reference_number',
        'check_bank_name',
        'payment_date',
        'status',
        'void_reason',
        'voided_at',
        'voided_by',
        'issued_by',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'facility_reservation_id' => 'integer',
            'amount' => 'decimal:2',
            'payment_date' => 'date',
            'voided_at' => 'datetime',
            'voided_by' => 'integer',
            'issued_by' => 'integer',
        ];
    }

    /**
     * User/Resident payor account if registered.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Staff/Admin user who issued this official receipt.
     */
    public function issuedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    /**
     * Staff/Admin user who voided this official receipt.
     */
    public function voidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'voided_by');
    }

    /**
     * Linked facility reservation if payment is for an amenity booking.
     */
    public function facilityReservation(): BelongsTo
    {
        return $this->belongsTo(FacilityReservation::class, 'facility_reservation_id');
    }

    /**
     * Available payment categories with descriptive labels.
     *
     * @return array<string, string>
     */
    public static function getCategoryLabels(): array
    {
        return [
            self::CATEGORY_FACILITY_RENTAL => 'Facility Rental',
            self::CATEGORY_OTHER => 'Other Collection',
        ];
    }

    /**
     * Available payment methods with labels.
     *
     * @return array<string, string>
     */
    public static function getPaymentMethodLabels(): array
    {
        return [
            self::METHOD_CASH => 'Cash',
            self::METHOD_GCASH => 'GCash',
            self::METHOD_MAYA => 'Maya',
            self::METHOD_BANK_TRANSFER => 'Bank Transfer',
            self::METHOD_CHECK => 'Check',
        ];
    }

    /**
     * Available receipt statuses.
     *
     * @return array<string, string>
     */
    public static function getStatusLabels(): array
    {
        return [
            self::STATUS_ISSUED => 'Issued',
            self::STATUS_VOIDED => 'Voided',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::getCategoryLabels()[$this->category] ?? ucfirst(str_replace('_', ' ', $this->category));
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return self::getPaymentMethodLabels()[$this->payment_method] ?? ucfirst(str_replace('_', ' ', $this->payment_method));
    }

    public function getStatusLabelAttribute(): string
    {
        return self::getStatusLabels()[$this->status] ?? ucfirst($this->status);
    }

    public function getStatusBadgeVariantAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_ISSUED => 'success',
            self::STATUS_VOIDED => 'danger',
            default => 'neutral',
        };
    }

    public function getFormattedAmountAttribute(): string
    {
        return '₱'.number_format((float) $this->amount, 2);
    }

    public function getFullPropertyAddressAttribute(): string
    {
        $parts = array_filter([$this->house_no, $this->street_name]);

        return ! empty($parts) ? implode(', ', $parts) : 'Non-resident / External';
    }

    /**
     * Scope for issued receipts only.
     */
    public function scopeIssued(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ISSUED);
    }

    /**
     * Scope for voided receipts only.
     */
    public function scopeVoided(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_VOIDED);
    }

    /**
     * Multi-facet filter scope for official receipts.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['search'] ?? ($filters['q'] ?? null), function (Builder $q, string $search) {
                $term = trim($search);
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('or_number', 'like', "%{$term}%")
                        ->orWhere('payor_name', 'like', "%{$term}%")
                        ->orWhere('reference_number', 'like', "%{$term}%")
                        ->orWhere('house_no', 'like', "%{$term}%")
                        ->orWhere('street_name', 'like', "%{$term}%")
                        ->orWhere('notes', 'like', "%{$term}%");
                });
            })
            ->when($filters['category'] ?? null, function (Builder $q, string $category) {
                if ($category !== 'all' && array_key_exists($category, self::getCategoryLabels())) {
                    $q->where('category', $category);
                }
            })
            ->when($filters['payment_method'] ?? ($filters['method'] ?? null), function (Builder $q, string $method) {
                if ($method !== 'all' && array_key_exists($method, self::getPaymentMethodLabels())) {
                    $q->where('payment_method', $method);
                }
            })
            ->when($filters['status'] ?? null, function (Builder $q, string $status) {
                if ($status !== 'all' && in_array($status, [self::STATUS_ISSUED, self::STATUS_VOIDED], true)) {
                    $q->where('status', $status);
                }
            })
            ->when($filters['date_from'] ?? ($filters['from'] ?? null), function (Builder $q, string $dateFrom) {
                $q->whereDate('payment_date', '>=', $dateFrom);
            })
            ->when($filters['date_to'] ?? ($filters['to'] ?? null), function (Builder $q, string $dateTo) {
                $q->whereDate('payment_date', '<=', $dateTo);
            });
    }
}
