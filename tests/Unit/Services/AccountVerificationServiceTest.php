<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\AccountVerification;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AccountVerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

describe('AccountVerificationService Unit Tests', function () {
    beforeEach(function () {
        $this->service = new AccountVerificationService;

        $this->admin = User::factory()->create([
            'name' => 'Admin Reviewer',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
        $this->actingAs($this->admin);
    });

    it('calculates verification metrics and retrieves paginated list', function () {
        $user1 = User::factory()->create(['role' => User::ROLE_RESIDENT]);
        $user2 = User::factory()->create(['role' => User::ROLE_RESIDENT]);
        $user3 = User::factory()->create(['role' => User::ROLE_RESIDENT]);

        AccountVerification::create([
            'user_id' => $user1->id,
            'status' => AccountVerification::STATUS_PENDING,
            'document_type' => 'government_id',
            'submitted_at' => now(),
        ]);
        AccountVerification::create([
            'user_id' => $user2->id,
            'status' => AccountVerification::STATUS_APPROVED,
            'document_type' => 'utility_bill',
            'reviewed_by' => $this->admin->id,
            'reviewed_at' => now(),
            'submitted_at' => now(),
        ]);
        AccountVerification::create([
            'user_id' => $user3->id,
            'status' => AccountVerification::STATUS_REJECTED,
            'document_type' => 'lease_contract',
            'rejection_reason' => 'Expired lease',
            'reviewed_by' => $this->admin->id,
            'reviewed_at' => now(),
            'submitted_at' => now(),
        ]);

        $data = $this->service->getManagementData();

        expect($data)->toHaveKeys(['verifications', 'metrics', 'streets'])
            ->and($data['metrics']['total'])->toBe(3)
            ->and($data['metrics']['pending'])->toBe(1)
            ->and($data['metrics']['approved'])->toBe(1)
            ->and($data['metrics']['rejected'])->toBe(1)
            ->and($data['streets'])->toBeArray()->not->toBeEmpty();
    });

    it('creates an account verification ticket for a resident user', function () {
        $resident = User::factory()->create([
            'name' => 'Emilio Jacinto',
            'role' => User::ROLE_RESIDENT,
            'proof_of_residency_path' => 'proofs/emilio.pdf',
        ]);

        $verification = $this->service->createForUser($resident, [
            'document_type' => 'barangay_cert',
        ]);

        expect($verification)->toBeInstanceOf(AccountVerification::class)
            ->and($verification->user_id)->toBe($resident->id)
            ->and($verification->status)->toBe(AccountVerification::STATUS_PENDING)
            ->and($verification->document_type)->toBe('barangay_cert')
            ->and($verification->document_path)->toBe('proofs/emilio.pdf');
    });

    it('approves a verification request, activates resident account, and records audit telemetry', function () {
        $resident = User::factory()->create([
            'name' => 'Gabriela Silang',
            'role' => User::ROLE_RESIDENT,
            'is_active' => false,
            'email_verified_at' => null,
        ]);

        $verification = AccountVerification::create([
            'user_id' => $resident->id,
            'status' => AccountVerification::STATUS_PENDING,
            'document_type' => 'land_title',
            'submitted_at' => now(),
        ]);

        $approved = $this->service->approveVerification($verification, 'Documents cross-checked and approved.');

        expect($approved->status)->toBe(AccountVerification::STATUS_APPROVED)
            ->and($approved->reviewed_by)->toBe($this->admin->id)
            ->and($approved->reviewed_at)->not->toBeNull()
            ->and($approved->admin_notes)->toBe('Documents cross-checked and approved.');

        $resident->refresh();
        expect($resident->is_active)->toBeTrue()
            ->and($resident->email_verified_at)->not->toBeNull();

        $auditLog = AuditLog::where('action', 'verification.approve')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->module)->toBe('Residents')
            ->and($auditLog->description)->toContain('Gabriela Silang');
    });

    it('rejects a verification request with reason, keeps account inactive, and records audit telemetry', function () {
        $resident = User::factory()->create([
            'name' => 'Diego Silang',
            'role' => User::ROLE_RESIDENT,
            'is_active' => false,
        ]);

        $verification = AccountVerification::create([
            'user_id' => $resident->id,
            'status' => AccountVerification::STATUS_PENDING,
            'document_type' => 'government_id',
            'submitted_at' => now(),
        ]);

        $rejected = $this->service->rejectVerification($verification, 'Blurred ID image.', 'Requested resubmission.');

        expect($rejected->status)->toBe(AccountVerification::STATUS_REJECTED)
            ->and($rejected->rejection_reason)->toBe('Blurred ID image.')
            ->and($rejected->admin_notes)->toBe('Requested resubmission.')
            ->and($rejected->reviewed_by)->toBe($this->admin->id)
            ->and($rejected->reviewed_at)->not->toBeNull();

        $resident->refresh();
        expect($resident->is_active)->toBeFalse();

        $auditLog = AuditLog::where('action', 'verification.reject')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->module)->toBe('Residents')
            ->and($auditLog->description)->toContain('Diego Silang');
    });

    it('deletes a verification ticket and creates deletion audit log', function () {
        $resident = User::factory()->create([
            'name' => 'Applicant To Delete',
            'role' => User::ROLE_RESIDENT,
        ]);

        $verification = AccountVerification::create([
            'user_id' => $resident->id,
            'status' => AccountVerification::STATUS_PENDING,
            'submitted_at' => now(),
        ]);

        $result = $this->service->deleteVerification($verification);
        expect($result)->toBeTrue();

        expect(AccountVerification::find($verification->id))->toBeNull();

        $auditLog = AuditLog::where('action', 'verification.delete')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->description)->toContain('Applicant To Delete');
    });
});

it('counts submissions today using Philippine midnight boundaries', function () {
    $this->travelTo(Carbon::parse('2026-10-23 16:30:00', 'UTC'));
    $resident = User::factory()->create(['role' => 'resident']);
    foreach (['2026-10-23 15:59:00', '2026-10-23 16:01:00', '2026-10-24 16:00:00'] as $submittedAt) {
        AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => $submittedAt]);
    }

    $data = app(AccountVerificationService::class)->getManagementData();

    expect($data['metrics']['today'])->toBe(1);
    $this->travelBack();
});
