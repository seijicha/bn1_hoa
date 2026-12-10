<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\FacilityBookingReceiptMail;
use App\Models\FacilityReservation;
use App\Models\OfficialReceipt;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;
use Throwable;

class OfficialReceiptService
{
    /**
     * Get management view dataset including filtered receipts and KPI aggregates.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function getManagementData(array $filters = []): array
    {
        $perPage = (int) ($filters['per_page'] ?? 15);
        if (! in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $query = OfficialReceipt::query()
            ->with(['user', 'issuedBy', 'voidedBy', 'facilityReservation.facility'])
            ->filter($filters);

        // Sorting: newest payments first
        $receipts = $query
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $metrics = $this->calculateMetrics();

        $categories = OfficialReceipt::getCategoryLabels();
        $paymentMethods = OfficialReceipt::getPaymentMethodLabels();
        $nextOrNumber = $this->generateNextOrNumber();

        $residents = User::query()
            ->where('role', User::ROLE_RESIDENT)
            ->orderBy('name')
            ->get(['id', 'name', 'house_no', 'street_name', 'mobile_number']);

        $unpaidReservations = FacilityReservation::query()
            ->whereIn('payment_status', [
                FacilityReservation::PAYMENT_UNPAID,
                FacilityReservation::PAYMENT_PARTIAL,
            ])
            ->whereNotIn('status', [
                FacilityReservation::STATUS_CANCELLED,
                FacilityReservation::STATUS_REJECTED,
            ])
            ->with('facility')
            ->latest()
            ->get();

        return [
            'receipts' => $receipts,
            'metrics' => $metrics,
            'categories' => $categories,
            'paymentMethods' => $paymentMethods,
            'nextOrNumber' => $nextOrNumber,
            'residents' => $residents,
            'reservations' => $unpaidReservations,
            'filters' => $filters,
        ];
    }

    /**
     * Calculate financial KPI summary metrics.
     *
     * @return array<string, mixed>
     */
    public function calculateMetrics(): array
    {
        $today = Carbon::today()->toDateString();

        $totalCollections = (float) OfficialReceipt::query()
            ->where('status', OfficialReceipt::STATUS_ISSUED)
            ->sum('amount');

        $todayCollections = (float) OfficialReceipt::query()
            ->where('status', OfficialReceipt::STATUS_ISSUED)
            ->whereDate('payment_date', $today)
            ->sum('amount');

        $duesCollections = (float) OfficialReceipt::query()
            ->where('status', OfficialReceipt::STATUS_ISSUED)
            ->where('category', OfficialReceipt::CATEGORY_MONTHLY_DUES)
            ->sum('amount');

        $facilityCollections = (float) OfficialReceipt::query()
            ->where('status', OfficialReceipt::STATUS_ISSUED)
            ->where('category', OfficialReceipt::CATEGORY_FACILITY_RENTAL)
            ->sum('amount');

        $issuedCount = OfficialReceipt::query()
            ->where('status', OfficialReceipt::STATUS_ISSUED)
            ->count();

        $voidedCount = OfficialReceipt::query()
            ->where('status', OfficialReceipt::STATUS_VOIDED)
            ->count();

        return [
            'total_collections' => $totalCollections,
            'formatted_total_collections' => '₱'.number_format($totalCollections, 2),
            'today_collections' => $todayCollections,
            'formatted_today_collections' => '₱'.number_format($todayCollections, 2),
            'dues_collections' => $duesCollections,
            'formatted_dues_collections' => '₱'.number_format($duesCollections, 2),
            'facility_collections' => $facilityCollections,
            'formatted_facility_collections' => '₱'.number_format($facilityCollections, 2),
            'issued_count' => $issuedCount,
            'voided_count' => $voidedCount,
            'total_receipts_count' => $issuedCount + $voidedCount,
        ];
    }

    /**
     * Generate the next sequential Official Receipt number.
     * Format: OR-YYYY-XXXX
     */
    public function generateNextOrNumber(): string
    {
        $year = Carbon::now()->format('Y');
        $prefix = "OR-{$year}-";

        $latest = OfficialReceipt::query()
            ->where('or_number', 'like', "{$prefix}%")
            ->orderByDesc('or_number')
            ->value('or_number');

        if (! $latest) {
            $nextNumber = 1001;
        } else {
            $numericPart = (int) substr($latest, strlen($prefix));
            $nextNumber = $numericPart + 1;
        }

        $candidate = sprintf('%s%04d', $prefix, $nextNumber);
        while (OfficialReceipt::where('or_number', $candidate)->exists()) {
            $nextNumber++;
            $candidate = sprintf('%s%04d', $prefix, $nextNumber);
        }

        return $candidate;
    }

    /**
     * Create and issue an official receipt.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, int $issuedById): OfficialReceipt
    {
        $receipt = DB::transaction(function () use ($data, $issuedById): OfficialReceipt {
            $orNumber = ! empty($data['or_number']) ? trim((string) $data['or_number']) : $this->generateNextOrNumber();

            // Auto-fill address from selected resident user if missing
            $userId = ! empty($data['user_id']) ? (int) $data['user_id'] : null;
            $houseNo = $data['house_no'] ?? null;
            $streetName = $data['street_name'] ?? null;

            if ($userId && (empty($houseNo) || empty($streetName))) {
                $user = User::find($userId);
                if ($user) {
                    $houseNo = $houseNo ?: $user->house_no;
                    $streetName = $streetName ?: $user->street_name;
                }
            }

            $receipt = OfficialReceipt::create([
                'or_number' => $orNumber,
                'payor_name' => trim((string) $data['payor_name']),
                'user_id' => $userId,
                'house_no' => $houseNo,
                'street_name' => $streetName,
                'category' => $data['category'],
                'facility_reservation_id' => ! empty($data['facility_reservation_id']) ? (int) $data['facility_reservation_id'] : null,
                'amount' => $data['amount'],
                'payment_method' => $data['payment_method'],
                'reference_number' => $data['reference_number'] ?? null,
                'check_bank_name' => $data['check_bank_name'] ?? null,
                'payment_date' => $data['payment_date'] ?? Carbon::today()->toDateString(),
                'status' => OfficialReceipt::STATUS_ISSUED,
                'notes' => $data['notes'] ?? null,
                'issued_by' => $issuedById,
            ]);

            // If linked to a reservation, update its payment state
            if ($receipt->facility_reservation_id) {
                $reservation = FacilityReservation::find($receipt->facility_reservation_id);
                if ($reservation) {
                    $reservation->update([
                        'payment_status' => ((float) $receipt->amount >= (float) $reservation->total_amount)
                            ? FacilityReservation::PAYMENT_PAID
                            : FacilityReservation::PAYMENT_PARTIAL,
                        'or_number' => $receipt->or_number,
                    ]);
                }
            }

            AuditLogger::log(
                action: 'finance.receipt_issue',
                description: "Issued Official Receipt {$receipt->or_number} for {$receipt->formatted_amount} to {$receipt->payor_name} ({$receipt->category_label}).",
                module: 'Finance',
                auditable: $receipt,
                newValues: [
                    'or_number' => $receipt->or_number,
                    'payor_name' => $receipt->payor_name,
                    'amount' => $receipt->amount,
                    'category' => $receipt->category,
                    'payment_method' => $receipt->payment_method,
                    'reference_number' => $receipt->reference_number,
                    'payment_date' => (string) $receipt->payment_date,
                    'facility_reservation_id' => $receipt->facility_reservation_id,
                ]
            );

            return $receipt->load(['user', 'issuedBy', 'facilityReservation.facility', 'facilityReservation.resident']);
        });

        $recipient = $receipt->user ?? $receipt->facilityReservation?->resident;
        if ($recipient && is_string($recipient->email) && filter_var($recipient->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($recipient->email)->queue(new FacilityBookingReceiptMail(
                    reservation: $receipt->facilityReservation,
                    receipt: $receipt,
                ));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return $receipt;
    }

    /**
     * Void an official receipt with mandatory rationale.
     */
    public function void(OfficialReceipt $receipt, string $reason, int $voidedById): OfficialReceipt
    {
        if ($receipt->status === OfficialReceipt::STATUS_VOIDED) {
            throw new InvalidArgumentException("Official Receipt {$receipt->or_number} is already voided.");
        }

        return DB::transaction(function () use ($receipt, $reason, $voidedById) {
            $oldValues = [
                'status' => $receipt->status,
                'void_reason' => $receipt->void_reason,
                'voided_at' => (string) $receipt->voided_at,
                'voided_by' => $receipt->voided_by,
            ];

            $receipt->update([
                'status' => OfficialReceipt::STATUS_VOIDED,
                'void_reason' => trim($reason),
                'voided_at' => Carbon::now(),
                'voided_by' => $voidedById,
            ]);

            // Revert linked reservation payment if applicable
            if ($receipt->facility_reservation_id) {
                $reservation = FacilityReservation::find($receipt->facility_reservation_id);
                if ($reservation && $reservation->or_number === $receipt->or_number) {
                    $reservation->update([
                        'payment_status' => FacilityReservation::PAYMENT_UNPAID,
                        'or_number' => null,
                    ]);
                }
            }

            AuditLogger::log(
                action: 'finance.receipt_void',
                description: "Voided Official Receipt {$receipt->or_number} ({$receipt->formatted_amount}) for payor {$receipt->payor_name}. Reason: {$reason}",
                module: 'Finance',
                auditable: $receipt,
                oldValues: $oldValues,
                newValues: [
                    'status' => OfficialReceipt::STATUS_VOIDED,
                    'void_reason' => $receipt->void_reason,
                    'voided_at' => (string) $receipt->voided_at,
                    'voided_by' => $receipt->voided_by,
                ]
            );

            return $receipt->fresh(['user', 'issuedBy', 'voidedBy', 'facilityReservation.facility']);
        });
    }

    /**
     * Convert numeric amount to Philippine Peso words.
     */
    public static function amountInWords(float $amount): string
    {
        $amount = round($amount, 2);
        $pesos = (int) floor($amount);
        $centavos = (int) round(($amount - $pesos) * 100);

        $words = self::convertNumberToWords($pesos).' Pesos';

        if ($centavos > 0) {
            $words .= sprintf(' and %02d/100', $centavos);
        } else {
            $words .= ' Only';
        }

        return ucfirst($words);
    }

    private static function convertNumberToWords(int $num): string
    {
        if ($num === 0) {
            return 'Zero';
        }

        $units = [
            '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
            'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen',
        ];

        $tens = [
            '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety',
        ];

        if ($num < 20) {
            return $units[$num];
        }

        if ($num < 100) {
            $remainder = $num % 10;

            return $tens[(int) ($num / 10)].($remainder > 0 ? ' '.$units[$remainder] : '');
        }

        if ($num < 1000) {
            $remainder = $num % 100;

            return $units[(int) ($num / 100)].' Hundred'.($remainder > 0 ? ' '.self::convertNumberToWords($remainder) : '');
        }

        if ($num < 1000000) {
            $remainder = $num % 1000;

            return self::convertNumberToWords((int) ($num / 1000)).' Thousand'.($remainder > 0 ? ' '.self::convertNumberToWords($remainder) : '');
        }

        if ($num < 1000000000) {
            $remainder = $num % 1000000;

            return self::convertNumberToWords((int) ($num / 1000000)).' Million'.($remainder > 0 ? ' '.self::convertNumberToWords($remainder) : '');
        }

        return (string) $num;
    }
}
