<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\AccountVerification;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;

describe('AccountVerificationController Feature & API Tests', function () {
    beforeEach(function () {
        // Create permissions
        $this->permission = Permission::updateOrCreate(
            ['name' => 'residents.verifications'],
            [
                'display_name' => 'Account Verifications',
                'module' => 'Residents',
                'description' => 'Review proofs of residency and approve pending registrations.',
            ]
        );

        $adminRole = Role::updateOrCreate(
            ['name' => 'admin'],
            ['display_name' => 'Administrator', 'description' => 'Full access']
        );
        $adminRole->permissions()->sync([$this->permission->id]);

        $staffRole = Role::updateOrCreate(
            ['name' => 'staff'],
            ['display_name' => 'HOA Staff', 'description' => 'Staff access']
        );
        $staffRole->permissions()->sync([$this->permission->id]);

        $residentRole = Role::updateOrCreate(
            ['name' => 'resident'],
            ['display_name' => 'Resident', 'description' => 'Resident access']
        );

        $this->admin = User::factory()->create([
            'name' => 'HOA President',
            'username' => 'president_test',
            'email' => 'president_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Verification Officer',
            'username' => 'officer_test',
            'email' => 'officer_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Regular Resident',
            'username' => 'regular_resident',
            'email' => 'regular@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        $this->applicant = User::factory()->create([
            'name' => 'Applicant Juan',
            'username' => 'applicant_juan',
            'email' => 'applicant_juan@bagongnayon1hoa.org',
            'mobile_number' => '09179998877',
            'house_no' => 'Blk 10 Lot 5',
            'street_name' => 'Sampaguita St.',
            'residency_type' => 'homeowner',
            'is_active' => false,
            'email_verified_at' => null,
            'proof_of_residency_path' => 'proofs/juan_id.jpg',
        ]);

        $this->verification = AccountVerification::create([
            'user_id' => $this->applicant->id,
            'status' => AccountVerification::STATUS_PENDING,
            'document_type' => 'government_id',
            'document_path' => 'proofs/juan_id.jpg',
            'submitted_at' => now(),
        ]);
    });

    it('redirects unauthenticated guests to admin login', function () {
        $response = get(route('admin.verifications.index'));

        $response->assertRedirect(route('admin.login'));
    });

    it('blocks regular resident accounts from accessing verifications', function () {
        $response = actingAs($this->resident)->get(route('admin.verifications.index'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    });

    it('allows admin and staff with residents.verifications to view verifications page', function () {
        $responseAdmin = actingAs($this->admin)->get(route('admin.verifications.index'));
        $responseAdmin->assertOk()
            ->assertViewIs('features.verifications.index')
            ->assertViewHasAll(['verifications', 'metrics', 'streets']);

        $responseStaff = actingAs($this->staff)->get(route('admin.verifications.index'));
        $responseStaff->assertOk()
            ->assertViewIs('features.verifications.index');
    });

    it('returns JSON payload with verifications schema when requested', function () {
        $response = actingAs($this->admin)->getJson(route('admin.verifications.index'));

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'verifications' => [
                    'data' => [
                        '*' => [
                            'id',
                            'user_id',
                            'status',
                            'status_label',
                            'status_badge_variant',
                            'document_type',
                            'document_type_label',
                            'has_document',
                            'submitted_at',
                            'applicant' => [
                                'id',
                                'name',
                                'username',
                                'email',
                                'residency_type',
                                'house_no',
                                'street_name',
                            ],
                        ],
                    ],
                    'links',
                    'meta',
                ],
                'metrics' => [
                    'total',
                    'pending',
                    'approved',
                    'rejected',
                    'today',
                ],
                'streets',
            ]);
    });

    it('shows single verification details in JSON', function () {
        $response = actingAs($this->admin)->getJson(route('api.verifications.show', $this->verification));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'verification' => [
                    'id' => $this->verification->id,
                    'status' => 'pending',
                    'applicant' => [
                        'name' => 'Applicant Juan',
                    ],
                ],
            ]);
    });

    it('filters verifications by status', function () {
        $approvedUser = User::factory()->create(['role' => User::ROLE_RESIDENT]);
        AccountVerification::create([
            'user_id' => $approvedUser->id,
            'status' => AccountVerification::STATUS_APPROVED,
            'document_type' => 'land_title',
            'submitted_at' => now(),
        ]);

        $response = actingAs($this->admin)->getJson(route('admin.verifications.index', ['status' => 'pending']));

        $response->assertOk();
        $data = $response->json('verifications.data');
        expect(collect($data)->every(fn ($item) => $item['status'] === 'pending'))->toBeTrue();
    });

    it('filters verifications by residency classification', function () {
        $tenantUser = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'residency_type' => 'tenant',
        ]);
        AccountVerification::create([
            'user_id' => $tenantUser->id,
            'status' => AccountVerification::STATUS_PENDING,
            'document_type' => 'lease_contract',
            'submitted_at' => now(),
        ]);

        $response = actingAs($this->admin)->getJson(route('admin.verifications.index', ['residency_type' => 'tenant']));

        $response->assertOk();
        $data = $response->json('verifications.data');
        expect(collect($data)->every(fn ($item) => $item['applicant']['residency_type'] === 'tenant'))->toBeTrue();
    });

    it('approves an account verification ticket and activates the resident user', function () {
        $response = actingAs($this->admin)->postJson(route('api.verifications.approve', $this->verification), [
            'admin_notes' => 'Valid PhilSys ID and Meralco bill verified.',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'verification' => [
                    'id' => $this->verification->id,
                    'status' => 'approved',
                    'status_label' => 'Verified',
                ],
            ]);

        assertDatabaseHas('account_verifications', [
            'id' => $this->verification->id,
            'status' => AccountVerification::STATUS_APPROVED,
            'reviewed_by' => $this->admin->id,
            'admin_notes' => 'Valid PhilSys ID and Meralco bill verified.',
        ]);

        assertDatabaseHas('users', [
            'id' => $this->applicant->id,
            'is_active' => true,
        ]);

        $auditLog = AuditLog::where('action', 'verification.approve')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->module)->toBe('Residents')
            ->and($auditLog->description)->toContain('Applicant Juan');
    });

    it('validates rejection requires a rejection_reason', function () {
        $response = actingAs($this->admin)->postJson(route('api.verifications.reject', $this->verification), [
            'rejection_reason' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['rejection_reason']);
    });

    it('rejects an account verification ticket and keeps resident inactive', function () {
        $response = actingAs($this->admin)->postJson(route('api.verifications.reject', $this->verification), [
            'rejection_reason' => 'The uploaded ID is blurry and cannot verify address.',
            'admin_notes' => 'Informed applicant via SMS.',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'verification' => [
                    'id' => $this->verification->id,
                    'status' => 'rejected',
                    'status_label' => 'Rejected',
                ],
            ]);

        assertDatabaseHas('account_verifications', [
            'id' => $this->verification->id,
            'status' => AccountVerification::STATUS_REJECTED,
            'rejection_reason' => 'The uploaded ID is blurry and cannot verify address.',
            'reviewed_by' => $this->admin->id,
        ]);

        assertDatabaseHas('users', [
            'id' => $this->applicant->id,
            'is_active' => false,
        ]);

        $auditLog = AuditLog::where('action', 'verification.reject')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->module)->toBe('Residents')
            ->and($auditLog->description)->toContain('Applicant Juan');
    });

    it('deletes an account verification ticket', function () {
        $response = actingAs($this->admin)->deleteJson(route('api.verifications.destroy', $this->verification));

        $response->assertOk()
            ->assertJson([
                'success' => true,
            ]);

        assertDatabaseMissing('account_verifications', [
            'id' => $this->verification->id,
        ]);

        $auditLog = AuditLog::where('action', 'verification.delete')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->description)->toContain('Applicant Juan');
    });

    it('denies user without residents.verifications permission', function () {
        $unauthorizedStaff = User::factory()->create([
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        // Revoke all permissions from this role
        $staffRole = Role::where('name', 'staff')->first();
        $staffRole->permissions()->detach();

        $response = actingAs($unauthorizedStaff)->get(route('admin.verifications.index'));
        $response->assertForbidden();
    });
});

it('cannot activate or deactivate administrative accounts through verification reviews', function (string $action) {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $staff = User::factory()->create(['role' => 'staff', 'is_active' => false]);
    $ticket = AccountVerification::create(['user_id' => $staff->id, 'status' => 'pending', 'submitted_at' => now()]);

    $this->actingAs($admin)->postJson(route('api.verifications.'.$action, $ticket), ['rejection_reason' => 'The target is no longer a resident.'])
        ->assertNotFound();
    expect($staff->fresh()->is_active)->toBeFalse();
    expect($ticket->fresh()->status)->toBe('pending');
})->with(['approve', 'reject']);
