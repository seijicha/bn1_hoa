<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\OfficialReceipt;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\getJson;
use function Pest\Laravel\postJson;

describe('OfficialReceiptController Feature & API Tests', function () {
    beforeEach(function () {
        $this->permission = Permission::updateOrCreate(
            ['name' => 'finance.receipts'],
            [
                'display_name' => 'Official Receipts (OR) Issuance',
                'module' => 'Finance',
                'description' => 'Generate, print, and void official HOA payment receipts.',
            ]
        );

        $adminRole = Role::updateOrCreate(
            ['name' => 'admin'],
            ['display_name' => 'Administrator', 'description' => 'Full administrative access']
        );
        $adminRole->permissions()->sync([$this->permission->id]);

        $staffRole = Role::updateOrCreate(
            ['name' => 'staff'],
            ['display_name' => 'HOA Staff', 'description' => 'Staff access']
        );
        $staffRole->permissions()->sync([$this->permission->id]);

        Role::updateOrCreate(
            ['name' => 'resident'],
            ['display_name' => 'Resident', 'description' => 'Resident access']
        );

        $this->admin = User::factory()->create([
            'name' => 'Finance Admin',
            'username' => 'finance_admin_test',
            'email' => 'finance_admin@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Finance Staff',
            'username' => 'finance_staff_test',
            'email' => 'finance_staff@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Homeowner Payor',
            'username' => 'homeowner_payor_test',
            'email' => 'payor@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'house_no' => 'Blk 4 Lot 10',
            'street_name' => 'Sampaguita St.',
            'is_active' => true,
        ]);
    });

    it('rejects unauthenticated requests to official receipt endpoints with 401', function () {
        getJson('/api/official-receipts')->assertUnauthorized();
        postJson('/api/official-receipts', [])->assertUnauthorized();
    });

    it('denies access to residents without finance.receipts permission with 403', function () {
        actingAs($this->resident)
            ->getJson('/api/official-receipts')
            ->assertForbidden();

        actingAs($this->resident)
            ->postJson('/api/official-receipts', [
                'payor_name' => 'Illegal Attempt',
                'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
                'amount' => 500.00,
                'payment_method' => OfficialReceipt::METHOD_CASH,
                'payment_date' => now()->toDateString(),
            ])
            ->assertForbidden();
    });

    it('allows staff with finance.receipts permission to retrieve paginated official receipts', function () {
        OfficialReceipt::factory()->count(3)->create([
            'issued_by' => $this->staff->id,
        ]);

        $response = actingAs($this->staff)
            ->getJson('/api/official-receipts');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'success',
                'receipts' => ['data', 'links'],
                'metrics' => [
                    'total_collections',
                    'today_collections',
                    'dues_collections',
                    'facility_collections',
                    'issued_count',
                    'voided_count',
                ],
                'categories',
                'payment_methods',
                'next_or_number',
            ]);
    });

    it('allows staff to issue an official receipt with auto-generated OR number', function () {
        $payload = [
            'payor_name' => 'Juan Dela Cruz',
            'user_id' => $this->resident->id,
            'house_no' => 'Blk 4 Lot 10',
            'street_name' => 'Sampaguita St.',
            'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
            'amount' => 1200.00,
            'payment_method' => OfficialReceipt::METHOD_GCASH,
            'reference_number' => 'GC-991203847',
            'payment_date' => now()->toDateString(),
            'notes' => 'Clubhouse rental payment.',
        ];

        $response = actingAs($this->staff)
            ->postJson('/api/official-receipts', $payload);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.payor_name', 'Juan Dela Cruz')
            ->assertJsonPath('data.payment_method', 'gcash')
            ->assertJsonPath('data.status', 'issued');

        expect((float) $response->json('data.amount'))->toBe(1200.0);

        $orNumber = $response->json('data.or_number');
        expect($orNumber)->toStartWith('OR-');

        assertDatabaseHas('official_receipts', [
            'or_number' => $orNumber,
            'payor_name' => 'Juan Dela Cruz',
            'amount' => 1200.00,
            'status' => 'issued',
            'issued_by' => $this->staff->id,
        ]);

        assertDatabaseHas('audit_logs', [
            'action' => 'finance.receipt_issue',
            'module' => 'Finance',
        ]);
    });

    it('synchronizes facility reservation payment status upon receipt issuance', function () {
        $facility = Facility::create([
            'code' => 'TEST-FAC-OR',
            'name' => 'Test Court for OR',
            'slug' => 'test-court-for-or',
            'category' => Facility::CATEGORY_COURT,
            'location' => 'Main Grounds',
            'description' => 'Test facility description',
            'capacity_seated' => 50,
            'capacity_standing' => 100,
            'member_rate' => 300.00,
            'non_member_rate' => 500.00,
            'status' => 'operational',
            'opening_time' => '08:00',
            'closing_time' => '22:00',
        ]);

        $reservation = FacilityReservation::create([
            'reference_code' => 'RES-2026-9999',
            'facility_id' => $facility->id,
            'user_id' => $this->resident->id,
            'booker_type' => 'resident',
            'booked_by_name' => $this->resident->name,
            'booked_by_phone' => '09171234567',
            'event_title' => 'Inter-Color Basketball',
            'purpose' => 'sports',
            'reservation_date' => Carbon::tomorrow()->toDateString(),
            'start_time' => '14:00',
            'end_time' => '17:00',
            'duration_hours' => 3,
            'attendees_count' => 20,
            'total_amount' => 900.00,
            'payment_status' => FacilityReservation::PAYMENT_UNPAID,
            'status' => FacilityReservation::STATUS_PENDING,
        ]);

        $response = actingAs($this->staff)
            ->postJson('/api/official-receipts', [
                'payor_name' => $this->resident->name,
                'facility_reservation_id' => $reservation->id,
                'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
                'amount' => 900.00,
                'payment_method' => OfficialReceipt::METHOD_CASH,
                'payment_date' => now()->toDateString(),
            ]);

        $response->assertCreated();

        $freshReservation = $reservation->fresh();
        expect($freshReservation->payment_status)->toBe(FacilityReservation::PAYMENT_PAID);
        expect($freshReservation->or_number)->toBe($response->json('data.or_number'));
    });

    it('allows voiding an official receipt with a mandatory explanation', function () {
        $receipt = OfficialReceipt::factory()->create([
            'amount' => 1500.00,
            'status' => OfficialReceipt::STATUS_ISSUED,
            'issued_by' => $this->staff->id,
        ]);

        $response = actingAs($this->admin)
            ->postJson("/api/official-receipts/{$receipt->id}/void", [
                'reason' => 'Customer bounced check and requested re-issuance under Cash.',
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'voided')
            ->assertJsonPath('data.void_reason', 'Customer bounced check and requested re-issuance under Cash.');

        assertDatabaseHas('official_receipts', [
            'id' => $receipt->id,
            'status' => 'voided',
            'voided_by' => $this->admin->id,
        ]);

        assertDatabaseHas('audit_logs', [
            'action' => 'finance.receipt_void',
            'module' => 'Finance',
        ]);
    });

    it('rejects voiding with a short or empty reason', function () {
        $receipt = OfficialReceipt::factory()->create([
            'issued_by' => $this->staff->id,
        ]);

        actingAs($this->admin)
            ->postJson("/api/official-receipts/{$receipt->id}/void", [
                'reason' => 'Bad', // Less than 5 characters
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['reason']);
    });
});
