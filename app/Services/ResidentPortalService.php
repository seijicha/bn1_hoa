<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AccountVerification;
use App\Models\Advisory;
use App\Models\CommunityInquiry;
use App\Models\CommunityInquiryReply;
use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\OfficialReceipt;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ResidentPortalService
{
    public function __construct(
        protected FacilityService $facilityService,
        protected FacilityReservationService $reservationService,
        protected AccountVerificationService $verificationService,
    ) {}

    /**
     * Retrieve resident dashboard KPIs, upcoming bookings, recent official receipts, and community notices.
     *
     * @return array{
     *     metrics: array<string, mixed>,
     *     upcomingReservations: Collection<int, FacilityReservation>,
     *     recentReceipts: Collection<int, OfficialReceipt>,
     *     repliedInquiries: Collection<int, CommunityInquiry>,
     *     latestAdvisories: Collection<int, Advisory>,
     *     latestVerification: ?AccountVerification
     * }
     */
    public function getDashboardData(User $resident): array
    {
        $today = Carbon::now('Asia/Manila')->toDateString();

        $upcomingCount = FacilityReservation::query()
            ->where('user_id', $resident->id)
            ->whereIn('status', [
                FacilityReservation::STATUS_PENDING,
                FacilityReservation::STATUS_APPROVED,
            ])
            ->whereDate('reservation_date', '>=', $today)
            ->count();

        $pendingCount = FacilityReservation::query()
            ->where('user_id', $resident->id)
            ->where('status', FacilityReservation::STATUS_PENDING)
            ->count();

        $issuedReceiptsQuery = OfficialReceipt::query()
            ->where('user_id', $resident->id)
            ->where('status', OfficialReceipt::STATUS_ISSUED);

        $receiptsCount = (clone $issuedReceiptsQuery)->count();
        $totalPaid = (float) (clone $issuedReceiptsQuery)->sum('amount');

        $latestVerification = $resident->latestVerification()->with('reviewer')->first();

        $upcomingReservations = FacilityReservation::query()
            ->with('facility')
            ->where('user_id', $resident->id)
            ->whereIn('status', [
                FacilityReservation::STATUS_PENDING,
                FacilityReservation::STATUS_APPROVED,
            ])
            ->whereDate('reservation_date', '>=', $today)
            ->orderBy('reservation_date')
            ->orderBy('start_time')
            ->limit(4)
            ->get();

        $recentReceipts = OfficialReceipt::query()
            ->with(['issuedBy', 'facilityReservation.facility'])
            ->where('user_id', $resident->id)
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $repliedInquiries = $this->residentInquiriesQuery($resident)
            ->with('repliedBy')
            ->whereNotNull('admin_reply')
            ->orderByDesc('replied_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $latestAdvisories = Advisory::query()
            ->published()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return [
            'metrics' => [
                'upcoming_reservations' => $upcomingCount,
                'pending_reservations' => $pendingCount,
                'issued_receipts_count' => $receiptsCount,
                'total_paid' => $totalPaid,
                'formatted_total_paid' => '₱'.number_format($totalPaid, 2),
                'verification_status' => $latestVerification?->status ?? ($resident->is_active ? AccountVerification::STATUS_APPROVED : AccountVerification::STATUS_PENDING),
                'verification_label' => $latestVerification?->status_label ?? ($resident->is_active ? 'Verified Member' : 'Pending Review'),
            ],
            'upcomingReservations' => $upcomingReservations,
            'recentReceipts' => $recentReceipts,
            'repliedInquiries' => $repliedInquiries,
            'latestAdvisories' => $latestAdvisories,
            'latestVerification' => $latestVerification,
        ];
    }

    /**
     * Retrieve resident-scoped paginated official receipts and summary totals.
     *
     * @param  array<string, mixed>  $filters
     * @return array{
     *     receipts: LengthAwarePaginator<OfficialReceipt>,
     *     metrics: array<string, mixed>,
     *     categories: array<string, string>,
     *     paymentMethods: array<string, string>
     * }
     */
    public function getReceiptsData(User $resident, array $filters = []): array
    {
        $perPage = (int) ($filters['per_page'] ?? 15);
        if (! in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $receipts = OfficialReceipt::query()
            ->with(['user', 'issuedBy', 'voidedBy', 'facilityReservation.facility'])
            ->where('user_id', $resident->id)
            ->filter($filters)
            ->orderByDesc('payment_date')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $issuedTotal = (float) OfficialReceipt::query()
            ->where('user_id', $resident->id)
            ->where('status', OfficialReceipt::STATUS_ISSUED)
            ->sum('amount');

        $issuedCount = OfficialReceipt::query()
            ->where('user_id', $resident->id)
            ->where('status', OfficialReceipt::STATUS_ISSUED)
            ->count();

        $voidedCount = OfficialReceipt::query()
            ->where('user_id', $resident->id)
            ->where('status', OfficialReceipt::STATUS_VOIDED)
            ->count();

        $yearTotal = (float) OfficialReceipt::query()
            ->where('user_id', $resident->id)
            ->where('status', OfficialReceipt::STATUS_ISSUED)
            ->whereYear('payment_date', Carbon::now('Asia/Manila')->year)
            ->sum('amount');

        return [
            'receipts' => $receipts,
            'metrics' => [
                'issued_total' => $issuedTotal,
                'formatted_issued_total' => '₱'.number_format($issuedTotal, 2),
                'year_total' => $yearTotal,
                'formatted_year_total' => '₱'.number_format($yearTotal, 2),
                'issued_count' => $issuedCount,
                'voided_count' => $voidedCount,
            ],
            'categories' => OfficialReceipt::getCategoryLabels(),
            'paymentMethods' => OfficialReceipt::getPaymentMethodLabels(),
        ];
    }

    /**
     * Find a specific official receipt belonging strictly to the given resident.
     */
    public function findReceiptForResident(User $resident, int $receiptId): ?OfficialReceipt
    {
        return OfficialReceipt::query()
            ->with(['user', 'issuedBy', 'voidedBy', 'facilityReservation.facility'])
            ->where('user_id', $resident->id)
            ->find($receiptId);
    }

    /**
     * Retrieve resident-scoped paginated inquiries and reply summary metrics.
     *
     * @param  array<string, mixed>  $filters
     * @return array{
     *     inquiries: LengthAwarePaginator<CommunityInquiry>,
     *     metrics: array<string, int>,
     *     topics: list<string>
     * }
     */
    public function getInquiriesData(User $resident, array $filters = []): array
    {
        $perPage = (int) ($filters['per_page'] ?? 15);
        if (! in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $query = $this->residentInquiriesQuery($resident)
            ->with('repliedBy');

        $search = trim((string) ($filters['q'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('reference_code', 'like', "%{$search}%")
                    ->orWhere('topic', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%")
                    ->orWhere('admin_reply', 'like', "%{$search}%");
            });
        }

        $replyState = (string) ($filters['reply_state'] ?? 'all');
        if ($replyState === 'replied') {
            $query->whereNotNull('admin_reply');
        } elseif ($replyState === 'awaiting') {
            $query->whereNull('admin_reply');
        }

        $status = (string) ($filters['status'] ?? 'all');
        if (in_array($status, [
            CommunityInquiry::STATUS_OPEN,
            CommunityInquiry::STATUS_IN_PROGRESS,
            CommunityInquiry::STATUS_RESOLVED,
        ], true)) {
            $query->where('status', $status);
        }

        $topic = (string) ($filters['topic'] ?? 'all');
        if ($topic !== '' && $topic !== 'all') {
            $query->where('topic', $topic);
        }

        $inquiries = $query
            ->orderByRaw('COALESCE(replied_at, created_at) DESC')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $baseQuery = $this->residentInquiriesQuery($resident);

        return [
            'inquiries' => $inquiries,
            'metrics' => [
                'total' => (clone $baseQuery)->count(),
                'replied' => (clone $baseQuery)->whereNotNull('admin_reply')->count(),
                'awaiting' => (clone $baseQuery)->whereNull('admin_reply')->count(),
                'resolved' => (clone $baseQuery)->where('status', CommunityInquiry::STATUS_RESOLVED)->count(),
            ],
            'topics' => CommunityInquiry::TOPICS,
        ];
    }

    /**
     * Find a specific community inquiry belonging strictly to the given resident.
     */
    public function findInquiryForResident(User $resident, int $inquiryId): ?CommunityInquiry
    {
        return $this->residentInquiriesQuery($resident)
            ->with(['repliedBy', 'replies.user'])
            ->find($inquiryId);
    }

    /**
     * Append a resident follow-up reply to an already-replied community inquiry.
     *
     * @throws ValidationException
     */
    public function replyToInquiryForResident(User $resident, int $inquiryId, string $message): CommunityInquiryReply
    {
        $replyText = trim($message);

        return DB::transaction(function () use ($resident, $inquiryId, $replyText): CommunityInquiryReply {
            $inquiry = $this->residentInquiriesQuery($resident)
                ->with('repliedBy')
                ->lockForUpdate()
                ->findOrFail($inquiryId);

            if (! $inquiry->hasAdminReply()) {
                throw ValidationException::withMessages([
                    'replyMessage' => 'You can reply once the HOA office has responded to your inquiry.',
                ]);
            }

            if ($inquiry->replies()->doesntExist() && is_string($inquiry->admin_reply) && trim($inquiry->admin_reply) !== '') {
                $initialReply = new CommunityInquiryReply([
                    'community_inquiry_id' => $inquiry->id,
                    'user_id' => $inquiry->replied_by,
                    'sender_type' => CommunityInquiryReply::SENDER_ADMIN,
                    'sender_name' => $inquiry->repliedBy?->name ?? 'BN1 HOA Administration',
                    'message' => $inquiry->admin_reply,
                ]);
                $initialReply->created_at = $inquiry->replied_at ?? $inquiry->updated_at ?? now();
                $initialReply->updated_at = $initialReply->created_at;
                $initialReply->save();
            }

            $reply = $inquiry->replies()->create([
                'user_id' => $resident->id,
                'sender_type' => CommunityInquiryReply::SENDER_RESIDENT,
                'sender_name' => $resident->name,
                'message' => $replyText,
            ]);

            $oldStatus = $inquiry->status;
            if ($inquiry->status === CommunityInquiry::STATUS_RESOLVED) {
                $inquiry->update([
                    'status' => CommunityInquiry::STATUS_IN_PROGRESS,
                ]);
            }

            AuditLogger::log(
                action: 'community_inquiry.resident_reply',
                description: "Resident {$resident->name} replied to inquiry [{$inquiry->reference_code}].",
                module: 'Inquiries',
                auditable: $inquiry,
                oldValues: ['status' => $oldStatus],
                newValues: ['status' => $inquiry->status, 'reply_id' => $reply->id],
            );

            return $reply;
        });
    }

    /**
     * Base query scoping community inquiries to the given resident by user ID or email.
     *
     * @return Builder<CommunityInquiry>
     */
    private function residentInquiriesQuery(User $resident): Builder
    {
        return CommunityInquiry::query()->where(function (Builder $query) use ($resident): void {
            $query->where('user_id', $resident->id);

            if (is_string($resident->email) && trim($resident->email) !== '') {
                $query->orWhereRaw('LOWER(email) = ?', [strtolower(trim($resident->email))]);
            }
        });
    }

    /**
     * Retrieve resident-scoped paginated facility reservations, KPI counts, and reservable facilities.
     *
     * @param  array<string, mixed>  $filters
     * @return array{
     *     reservations: LengthAwarePaginator<FacilityReservation>,
     *     metrics: array<string, int>,
     *     facilities: Collection<int, Facility>,
     *     reservableFacilities: Collection<int, Facility>
     * }
     */
    public function getReservationsData(User $resident, array $filters = []): array
    {
        $today = Carbon::now('Asia/Manila')->toDateString();

        $perPage = (int) ($filters['per_page'] ?? 15);
        if (! in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 15;
        }

        $query = FacilityReservation::query()
            ->with(['facility', 'reviewer'])
            ->where('user_id', $resident->id);

        if (! empty($filters['q'])) {
            $query->search((string) $filters['q']);
        }

        if (! empty($filters['facility_id']) && $filters['facility_id'] !== 'all') {
            $query->where('facility_id', (int) $filters['facility_id']);
        }

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', (string) $filters['status']);
        }

        $reservations = $query
            ->orderByDesc('reservation_date')
            ->orderBy('start_time')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        $metrics = [
            'total' => FacilityReservation::where('user_id', $resident->id)->count(),
            'upcoming' => FacilityReservation::where('user_id', $resident->id)
                ->whereIn('status', [FacilityReservation::STATUS_PENDING, FacilityReservation::STATUS_APPROVED])
                ->whereDate('reservation_date', '>=', $today)
                ->count(),
            'pending' => FacilityReservation::where('user_id', $resident->id)
                ->where('status', FacilityReservation::STATUS_PENDING)
                ->count(),
            'approved' => FacilityReservation::where('user_id', $resident->id)
                ->where('status', FacilityReservation::STATUS_APPROVED)
                ->count(),
        ];

        return [
            'reservations' => $reservations,
            'metrics' => $metrics,
            'facilities' => Facility::orderBy('name')->get(),
            'reservableFacilities' => $this->facilityService->getReservableFacilities(),
        ];
    }

    /**
     * Find a specific facility reservation belonging strictly to the given resident.
     */
    public function findReservationForResident(User $resident, int $reservationId): ?FacilityReservation
    {
        return FacilityReservation::query()
            ->with(['facility', 'reviewer'])
            ->where('user_id', $resident->id)
            ->find($reservationId);
    }

    /**
     * Find an ongoing (pending or approved) facility reservation for the given resident.
     */
    public function findOngoingReservationForResident(User $resident): ?FacilityReservation
    {
        return FacilityReservation::query()
            ->with('facility')
            ->where('user_id', $resident->id)
            ->activeSchedule()
            ->orderBy('reservation_date')
            ->first();
    }

    /**
     * Create a new pending facility reservation request for the authenticated resident.
     *
     * @param  array<string, mixed>  $data
     */
    public function createReservationForResident(User $resident, array $data): FacilityReservation
    {
        return DB::transaction(function () use ($resident, $data): FacilityReservation {
            $ongoing = FacilityReservation::query()
                ->where('user_id', $resident->id)
                ->activeSchedule()
                ->lockForUpdate()
                ->first();

            if ($ongoing) {
                throw ValidationException::withMessages([
                    'facility_id' => "You already have an ongoing {$ongoing->status_label} reservation ({$ongoing->reference_code}). Please wait until it is completed or cancel it before requesting another.",
                ]);
            }

            $reservation = $this->reservationService->create([
                'facility_id' => (int) $data['facility_id'],
                'user_id' => $resident->id,
                'booker_type' => FacilityReservation::BOOKER_RESIDENT,
                'booked_by_name' => $resident->name,
                'booked_by_phone' => $resident->mobile_number ?: 'Not provided',
                'house_no' => $resident->house_no,
                'street_name' => $resident->street_name,
                'event_title' => trim((string) $data['event_title']),
                'purpose' => (string) $data['purpose'],
                'reservation_date' => (string) $data['reservation_date'],
                'start_time' => (string) $data['start_time'],
                'end_time' => (string) $data['end_time'],
                'attendees_count' => isset($data['attendees_count']) && $data['attendees_count'] !== '' ? (int) $data['attendees_count'] : 10,
                'with_lighting' => (bool) ($data['with_lighting'] ?? false),
                'notes' => isset($data['notes']) && trim((string) $data['notes']) !== '' ? trim((string) $data['notes']) : null,
                'status' => FacilityReservation::STATUS_PENDING,
                'payment_status' => FacilityReservation::PAYMENT_UNPAID,
            ], $resident->id);

            return $reservation;
        });
    }

    /**
     * Cancel a resident's own pending facility reservation.
     */
    public function cancelReservationForResident(User $resident, int $reservationId, ?string $reason = null): FacilityReservation
    {
        return DB::transaction(function () use ($resident, $reservationId, $reason): FacilityReservation {
            $reservation = FacilityReservation::query()
                ->where('user_id', $resident->id)
                ->lockForUpdate()
                ->findOrFail($reservationId);

            if ($reservation->status !== FacilityReservation::STATUS_PENDING) {
                throw ValidationException::withMessages([
                    'cancel' => 'Only pending reservation requests can be cancelled online. Please contact the HOA office for approved bookings.',
                ]);
            }

            $oldStatus = $reservation->status;
            $note = trim((string) $reason);

            $reservation->update([
                'status' => FacilityReservation::STATUS_CANCELLED,
                'notes' => $note !== ''
                    ? trim(($reservation->notes ? $reservation->notes."\n" : '')."Cancelled by resident: {$note}")
                    : $reservation->notes,
            ]);

            AuditLogger::log(
                action: 'facility_reservation.resident_cancel',
                description: "Resident {$resident->name} cancelled pending reservation [{$reservation->reference_code}].",
                module: 'Facilities',
                auditable: $reservation,
                oldValues: ['status' => $oldStatus],
                newValues: ['status' => FacilityReservation::STATUS_CANCELLED],
            );

            return $reservation->fresh(['facility', 'reviewer']);
        });
    }

    /**
     * Retrieve resident profile and verification ticket history.
     *
     * @return array{
     *     resident: User,
     *     verifications: Collection<int, AccountVerification>,
     *     latestVerification: ?AccountVerification,
     *     canResubmitVerification: bool
     * }
     */
    public function getProfileData(User $resident): array
    {
        $verifications = $resident->verifications()
            ->with('reviewer')
            ->orderByDesc('submitted_at')
            ->orderByDesc('id')
            ->get();

        $latest = $verifications->first();

        $canResubmit = $latest === null || $latest->status === AccountVerification::STATUS_REJECTED;

        return [
            'resident' => $resident,
            'verifications' => $verifications,
            'latestVerification' => $latest,
            'canResubmitVerification' => $canResubmit,
        ];
    }

    /**
     * Update resident contact and emergency details.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateProfile(User $resident, array $data): User
    {
        return DB::transaction(function () use ($resident, $data): User {
            $oldValues = $resident->only([
                'mobile_number',
                'emergency_contact_name',
                'emergency_contact_phone',
            ]);

            $resident->update([
                'mobile_number' => trim((string) $data['mobile_number']),
                'emergency_contact_name' => isset($data['emergency_contact_name']) && trim((string) $data['emergency_contact_name']) !== ''
                    ? trim((string) $data['emergency_contact_name'])
                    : null,
                'emergency_contact_phone' => isset($data['emergency_contact_phone']) && trim((string) $data['emergency_contact_phone']) !== ''
                    ? trim((string) $data['emergency_contact_phone'])
                    : null,
            ]);

            AuditLogger::log(
                action: 'resident.profile_update',
                description: "Resident {$resident->name} updated their contact and emergency details.",
                module: 'Residents',
                auditable: $resident,
                oldValues: $oldValues,
                newValues: $resident->only([
                    'mobile_number',
                    'emergency_contact_name',
                    'emergency_contact_phone',
                ]),
            );

            return $resident->fresh();
        });
    }

    /**
     * Update resident account password after verifying current credentials.
     */
    public function updatePassword(User $resident, string $currentPassword, string $newPassword): void
    {
        if (! Hash::check($currentPassword, (string) $resident->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Your current password is incorrect.',
            ]);
        }

        DB::transaction(function () use ($resident, $newPassword): void {
            $resident->update([
                'password' => Hash::make($newPassword),
            ]);

            AuditLogger::log(
                action: 'resident.password_change',
                description: "Resident {$resident->name} changed their portal account password.",
                module: 'Residents',
                auditable: $resident,
            );
        });
    }

    /**
     * Submit or re-submit a residency proof document for HOA verification review.
     */
    public function resubmitVerification(User $resident, string $documentType, UploadedFile $document): AccountVerification
    {
        $latest = $resident->latestVerification()->first();
        if ($latest && $latest->status === AccountVerification::STATUS_PENDING) {
            throw ValidationException::withMessages([
                'proof_document' => 'You already have a verification request pending review.',
            ]);
        }

        if ($latest && $latest->status === AccountVerification::STATUS_APPROVED) {
            throw ValidationException::withMessages([
                'proof_document' => 'Your residency verification is already approved.',
            ]);
        }

        return DB::transaction(function () use ($resident, $documentType, $document): AccountVerification {
            $path = $document->store(
                'proofs_of_residency',
                (string) config('filesystems.default', 'local'),
            );

            $resident->update([
                'proof_of_residency_path' => $path,
            ]);

            $verification = $this->verificationService->createForUser($resident, [
                'document_type' => $documentType,
                'document_path' => $path,
            ]);

            AuditLogger::log(
                action: 'account_verification.resubmit',
                description: "Resident {$resident->name} submitted a residency verification proof ({$documentType}).",
                module: 'Residents',
                auditable: $verification,
                newValues: [
                    'document_type' => $documentType,
                    'status' => AccountVerification::STATUS_PENDING,
                ],
            );

            return $verification;
        });
    }
}
