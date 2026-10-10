<?php

declare(strict_types=1);

use App\Models\AuditLog;
use App\Models\User;
use App\Services\ResidentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

describe('ResidentService Unit Tests', function () {
    beforeEach(function () {
        $this->service = new ResidentService;

        $this->admin = User::factory()->create([
            'name' => 'Admin Officer',
            'role' => User::ROLE_ADMIN,
        ]);
        $this->actingAs($this->admin);
    });

    it('calculates directory metrics and returns paginated data', function () {
        User::factory()->count(3)->homeowner()->create(['role' => User::ROLE_RESIDENT]);
        User::factory()->count(2)->tenant()->create(['role' => User::ROLE_RESIDENT]);
        User::factory()->count(1)->dependent()->create(['role' => User::ROLE_RESIDENT]);

        $data = $this->service->getManagementData();

        expect($data)->toHaveKeys(['residents', 'metrics', 'streets'])
            ->and($data['metrics']['homeowners'])->toBeGreaterThanOrEqual(3)
            ->and($data['metrics']['tenants'])->toBeGreaterThanOrEqual(2)
            ->and($data['metrics']['dependents'])->toBeGreaterThanOrEqual(1)
            ->and($data['streets'])->toBeArray()->not->toBeEmpty();
    });

    it('creates a resident and records audit log telemetry', function () {
        $attributes = [
            'name' => 'Apolinario Mabini',
            'username' => 'amabini',
            'email' => 'amabini@bagongnayon1hoa.org',
            'mobile_number' => '09171234567',
            'residency_type' => 'homeowner',
            'house_no' => 'Blk 15 Lot 8',
            'street_name' => 'Ilang-Ilang St.',
            'emergency_contact_name' => 'Inocencio Mabini',
            'emergency_contact_phone' => '09170001122',
            'move_in_date' => '2020-02-14',
            'password' => 'SecurePass123!',
            'is_active' => true,
        ];

        $resident = $this->service->createResident($attributes);

        expect($resident)->toBeInstanceOf(User::class)
            ->and($resident->name)->toBe('Apolinario Mabini')
            ->and($resident->role)->toBe(User::ROLE_RESIDENT)
            ->and($resident->residency_type)->toBe('homeowner')
            ->and(Hash::check('SecurePass123!', $resident->password))->toBeTrue();

        $auditLog = AuditLog::where('action', 'resident.create')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->module)->toBe('Residents')
            ->and($auditLog->description)->toContain('Apolinario Mabini');
    });

    it('updates a resident and captures state diffs in audit logs', function () {
        $resident = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'name' => 'Melchora Aquino',
            'residency_type' => 'homeowner',
            'house_no' => 'Blk 1 Lot 1',
            'street_name' => 'Sampaguita St.',
        ]);

        $updated = $this->service->updateResident($resident, [
            'name' => 'Tandang Sora Aquino',
            'residency_type' => 'tenant',
            'house_no' => 'Blk 1 Lot 2',
            'street_name' => 'Rosal St.',
        ]);

        expect($updated->name)->toBe('Tandang Sora Aquino')
            ->and($updated->residency_type)->toBe('tenant')
            ->and($updated->house_no)->toBe('Blk 1 Lot 2');

        $auditLog = AuditLog::where('action', 'resident.update')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->module)->toBe('Residents')
            ->and($auditLog->old_values['name'])->toBe('Melchora Aquino')
            ->and($auditLog->new_values['name'])->toBe('Tandang Sora Aquino');
    });

    it('toggles resident active status and logs state change', function () {
        $resident = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        $toggled = $this->service->toggleStatus($resident);
        expect($toggled->is_active)->toBeFalse();

        $auditLog = AuditLog::where('action', 'resident.toggle_status')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->old_values['is_active'])->toBeTrue()
            ->and($auditLog->new_values['is_active'])->toBeFalse();
    });

    it('deletes a resident and creates deletion audit log', function () {
        $resident = User::factory()->create([
            'name' => 'Resident To Delete',
            'role' => User::ROLE_RESIDENT,
            'email' => 'delete_service@bagongnayon1hoa.org',
        ]);

        $result = $this->service->deleteResident($resident);
        expect($result)->toBeTrue();

        $auditLog = AuditLog::where('action', 'resident.delete')->latest()->first();
        expect($auditLog)->not->toBeNull()
            ->and($auditLog->description)->toContain('Resident To Delete');
    });

    it('provides standard Bagong Nayon 1 streets list', function () {
        $streets = $this->service->getStreetOptions();

        expect($streets)->toContain('Sampaguita St.', 'Rosal St.', 'Camia St.', 'Ilang-Ilang St.');
    });
});
