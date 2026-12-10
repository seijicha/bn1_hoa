<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\AccountVerifiedMail;
use App\Models\AccountVerification;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AccountVerificationService
{
    /**
     * Predefined Bagong Nayon 1 residential street names.
     *
     * @var list<string>
     */
    protected const STREETS = [
        'Sampaguita St.',
        'Rosal St.',
        'Ilang-Ilang St.',
        'Camia St.',
        'Gumamela St.',
        'Santan St.',
        'Jasmine St.',
        'Dahlia St.',
    ];

    /**
     * Retrieve paginated verifications directory, summary metrics, and street options.
     *
     * @param  array<string, mixed>  $filters
     * @return array{verifications: LengthAwarePaginator<AccountVerification>, metrics: array<string, int>, streets: list<string>}
     */
    public function getManagementData(array $filters = []): array
    {
        $metrics = [
            'total' => AccountVerification::count(),
            'pending' => AccountVerification::pending()->count(),
            'approved' => AccountVerification::approved()->count(),
            'rejected' => AccountVerification::rejected()->count(),
            'today' => AccountVerification::whereBetween('submitted_at', [Carbon::now('Asia/Manila')->startOfDay()->utc(), Carbon::now('Asia/Manila')->endOfDay()->utc()])->count(),
        ];

        $query = AccountVerification::query()->with(['user', 'reviewer']);

        if (! empty($filters['q'])) {
            $search = trim((string) $filters['q']);
            $query->where(function ($q) use ($search): void {
                $q->whereHas('user', function ($uq) use ($search): void {
                    $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile_number', 'like', "%{$search}%")
                        ->orWhere('house_no', 'like', "%{$search}%")
                        ->orWhere('street_name', 'like', "%{$search}%");
                })->orWhere('rejection_reason', 'like', "%{$search}%")
                    ->orWhere('admin_notes', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['residency_type']) && $filters['residency_type'] !== 'all') {
            $query->whereHas('user', function ($uq) use ($filters): void {
                $uq->where('residency_type', $filters['residency_type']);
            });
        }

        if (! empty($filters['street']) && $filters['street'] !== 'all') {
            $query->whereHas('user', function ($uq) use ($filters): void {
                $uq->where('street_name', $filters['street']);
            });
        }

        $perPage = (isset($filters['per_page']) && in_array((int) $filters['per_page'], [10, 15, 25, 50, 100], true))
            ? (int) $filters['per_page']
            : 15;

        // Display pending tickets first, then sort by newest submission
        $verifications = $query->orderByRaw("CASE WHEN status = 'pending' THEN 1 WHEN status = 'rejected' THEN 2 ELSE 3 END")
            ->orderByDesc('submitted_at')
            ->paginate($perPage)
            ->withQueryString();

        return [
            'verifications' => $verifications,
            'metrics' => $metrics,
            'streets' => $this->getStreetOptions(),
        ];
    }

    /**
     * Create an account verification ticket for a newly registered resident.
     *
     * @param  array<string, mixed>  $data
     */
    public function createForUser(User $user, array $data = []): AccountVerification
    {
        return AccountVerification::create([
            'user_id' => $user->id,
            'status' => AccountVerification::STATUS_PENDING,
            'document_type' => $data['document_type'] ?? 'barangay_cert',
            'document_path' => $data['document_path'] ?? $user->proof_of_residency_path,
            'submitted_at' => now(),
        ]);
    }

    /**
     * Approve an account verification request and activate the resident account.
     */
    public function approveVerification(AccountVerification $verification, ?string $notes = null): AccountVerification
    {
        abort_unless($verification->user?->isResident(), 404);

        return DB::transaction(function () use ($verification, $notes): AccountVerification {
            $oldValues = [
                'verification_status' => $verification->status,
                'reviewed_by' => $verification->reviewed_by,
                'reviewed_at' => $verification->reviewed_at?->toIso8601String(),
                'user_is_active' => $verification->user?->is_active,
                'user_email_verified_at' => $verification->user?->email_verified_at?->toIso8601String(),
            ];

            $reviewerId = Auth::id();
            $now = now();

            $verification->update([
                'status' => AccountVerification::STATUS_APPROVED,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => $now,
                'admin_notes' => $notes ?: $verification->admin_notes,
            ]);

            if ($verification->user) {
                $verification->user->update([
                    'is_active' => true,
                    'email_verified_at' => $verification->user->email_verified_at ?: $now,
                ]);
            }

            $newValues = [
                'verification_status' => AccountVerification::STATUS_APPROVED,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => $now->toIso8601String(),
                'user_is_active' => true,
                'user_email_verified_at' => $verification->user?->email_verified_at?->toIso8601String(),
            ];

            AuditLogger::log(
                action: 'verification.approve',
                description: "Approved account verification for resident '{$verification->user?->name}' ({$verification->user?->residencyTypeLabel()}). Account activated.",
                module: 'Residents',
                auditable: $verification,
                oldValues: $oldValues,
                newValues: $newValues,
            );

            $freshVerification = $verification->fresh(['user', 'reviewer']);

            if ($freshVerification->user && ! empty($freshVerification->user->email)) {
                Mail::to($freshVerification->user->email)->queue(new AccountVerifiedMail(
                    resident: $freshVerification->user,
                    verification: $freshVerification,
                ));
            }

            return $freshVerification;
        });
    }

    /**
     * Reject an account verification request with a specified reason.
     */
    public function rejectVerification(AccountVerification $verification, string $reason, ?string $notes = null): AccountVerification
    {
        abort_unless($verification->user?->isResident(), 404);

        return DB::transaction(function () use ($verification, $reason, $notes): AccountVerification {
            $oldValues = [
                'verification_status' => $verification->status,
                'rejection_reason' => $verification->rejection_reason,
                'reviewed_by' => $verification->reviewed_by,
                'reviewed_at' => $verification->reviewed_at?->toIso8601String(),
                'user_is_active' => $verification->user?->is_active,
            ];

            $reviewerId = Auth::id();
            $now = now();

            $verification->update([
                'status' => AccountVerification::STATUS_REJECTED,
                'rejection_reason' => $reason,
                'admin_notes' => $notes ?: $verification->admin_notes,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => $now,
            ]);

            if ($verification->user) {
                $verification->user->update([
                    'is_active' => false,
                ]);
            }

            $newValues = [
                'verification_status' => AccountVerification::STATUS_REJECTED,
                'rejection_reason' => $reason,
                'reviewed_by' => $reviewerId,
                'reviewed_at' => $now->toIso8601String(),
                'user_is_active' => false,
            ];

            AuditLogger::log(
                action: 'verification.reject',
                description: "Rejected account verification for resident '{$verification->user?->name}'. Reason: {$reason}",
                module: 'Residents',
                auditable: $verification,
                oldValues: $oldValues,
                newValues: $newValues,
            );

            return $verification->fresh(['user', 'reviewer']);
        });
    }

    /**
     * Delete an account verification record.
     */
    public function deleteVerification(AccountVerification $verification): bool
    {
        $applicantName = $verification->user?->name ?? 'Unknown Applicant';
        $verificationId = $verification->id;

        AuditLogger::log(
            action: 'verification.delete',
            description: "Deleted verification ticket #{$verificationId} for applicant '{$applicantName}'.",
            module: 'Residents',
            auditable: $verification,
            oldValues: [
                'id' => $verificationId,
                'user_id' => $verification->user_id,
                'status' => $verification->status,
            ],
        );

        return (bool) $verification->delete();
    }

    /**
     * Return list of Bagong Nayon 1 streets.
     *
     * @return list<string>
     */
    public function getStreetOptions(): array
    {
        return self::STREETS;
    }

    public function proofDocumentDisk(): string
    {
        return (string) config('filesystems.default', 'local');
    }

    public function proofDocumentPath(AccountVerification $verification): ?string
    {
        $path = $verification->document_path;
        if (! is_string($path) || ! str_starts_with($path, 'proofs_of_residency/') || str_contains($path, "\0") || str_contains($path, '..') || str_contains($path, '\\') || ! in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'pdf'], true)) {
            return null;
        }

        $diskName = $this->proofDocumentDisk();
        $disk = Storage::disk($diskName);

        if (config("filesystems.disks.{$diskName}.driver") === 'local') {
            $root = realpath($disk->path(''));
            $file = realpath($disk->path($path));
            if (! $root || ! $file || ! is_file($file) || ! str_starts_with(str_replace('\\', '/', $file), rtrim(str_replace('\\', '/', $root), '/').'/')) {
                return null;
            }

            return $path;
        }

        if (! $disk->exists($path)) {
            return null;
        }

        return $path;
    }
}
