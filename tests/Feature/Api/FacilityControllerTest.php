<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Facility;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\getJson;

describe('FacilityController Feature & API Tests', function () {
    beforeEach(function () {
        $this->permission = Permission::updateOrCreate(
            ['name' => 'facilities.manage'],
            [
                'display_name' => 'Facilities & Availability Management',
                'module' => 'Facilities',
                'description' => 'Add and manage community facilities and configure date/time reservation availability.',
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

        Role::updateOrCreate(
            ['name' => 'resident'],
            ['display_name' => 'Resident', 'description' => 'Resident access']
        );

        $this->admin = User::factory()->create([
            'name' => 'Facilities Admin',
            'username' => 'facilities_admin_test',
            'email' => 'facilities_admin@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Facilities Staff',
            'username' => 'facilities_staff_test',
            'email' => 'facilities_staff@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Resident Homeowner',
            'username' => 'resident_facility_test',
            'email' => 'resident_facility@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        $this->facility = Facility::create([
            'code' => 'FAC-001',
            'name' => 'Bagong Nayon 1 Covered Court',
            'slug' => 'bagong-nayon-1-covered-court',
            'category' => Facility::CATEGORY_COURT,
            'location' => 'Phase 1 Central Plaza, Narra Street',
            'description' => 'Full-sized indoor basketball and volleyball court.',
            'capacity_seated' => 150,
            'capacity_standing' => 250,
            'amenities' => "Electronic Scoreboard\nLED Floodlights",
            'rules' => "Non-marking court shoes required\nClean as you go",
            'member_rate' => 300.00,
            'non_member_rate' => 500.00,
            'rate_unit' => Facility::RATE_PER_HOUR,
            'lighting_fee' => 150.00,
            'security_deposit' => 500.00,
            'status' => Facility::STATUS_OPEN,
            'is_open_for_reservation' => true,
            'available_from_date' => '2026-01-01',
            'available_until_date' => '2026-12-31',
            'opening_time' => '06:00',
            'closing_time' => '22:00',
            'available_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
            'unavailable_dates' => '2026-12-25',
            'min_booking_hours' => 1,
            'max_booking_hours' => 4,
            'advance_lead_days' => 1,
            'created_by' => $this->admin->id,
        ]);
    });

    it('requires authentication to access facilities api', function () {
        getJson(route('api.facilities.index'))
            ->assertUnauthorized();
    });

    it('forbids residents without facilities.manage permission', function () {
        actingAs($this->resident)
            ->getJson(route('api.facilities.index'))
            ->assertForbidden();
    });

    it('allows authorized staff to list facilities with pagination & metrics', function () {
        actingAs($this->staff)
            ->getJson(route('api.facilities.index'))
            ->assertOk()
            ->assertJsonStructure([
                'success',
                'facilities' => [
                    'data' => [
                        '*' => [
                            'id',
                            'code',
                            'name',
                            'category',
                            'category_label',
                            'location',
                            'capacity_seated',
                            'capacity_standing',
                            'status',
                            'is_open_for_reservation',
                            'opening_time',
                            'closing_time',
                            'available_days',
                        ],
                    ],
                ],
                'metrics' => ['total', 'open_for_reservation', 'maintenance', 'closed'],
                'categories',
            ]);
    });

    it('filters facilities by keyword search and category', function () {
        actingAs($this->admin)
            ->getJson(route('api.facilities.index', ['q' => 'Covered Court', 'category' => 'court']))
            ->assertOk()
            ->assertJsonFragment(['name' => 'Bagong Nayon 1 Covered Court']);
    });

    it('validates required fields when adding a new facility', function () {
        actingAs($this->admin)
            ->postJson(route('api.facilities.store'), [])
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'name',
                'category',
                'location',
                'description',
                'capacity_seated',
                'capacity_standing',
                'member_rate',
                'non_member_rate',
                'rate_unit',
                'status',
                'opening_time',
                'closing_time',
                'available_days',
            ]);
    });

    it('creates a new facility with custom date/time reservation availability', function () {
        $payload = [
            'name' => 'Phase 3 Community Tennis Court',
            'category' => 'court',
            'location' => 'Phase 3 Kamagong Street',
            'description' => 'Outdoor hardcourt tennis facility with floodlights.',
            'capacity_seated' => 20,
            'capacity_standing' => 40,
            'amenities' => "Regulation Net\nPlayer Benches",
            'rules' => 'Proper tennis shoes required',
            'member_rate' => 200.00,
            'non_member_rate' => 350.00,
            'rate_unit' => 'per_hour',
            'status' => 'open',
            'is_open_for_reservation' => true,
            'available_from_date' => '2026-11-01',
            'available_until_date' => '2026-12-31',
            'opening_time' => '07:00',
            'closing_time' => '20:00',
            'available_days' => ['mon', 'wed', 'fri', 'sat', 'sun'],
            'unavailable_dates' => '2026-11-30',
            'min_booking_hours' => 1,
            'max_booking_hours' => 3,
            'advance_lead_days' => 2,
        ];

        actingAs($this->admin)
            ->postJson(route('api.facilities.store'), $payload)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Phase 3 Community Tennis Court')
            ->assertJsonPath('data.is_open_for_reservation', true)
            ->assertJsonPath('data.opening_time', '07:00')
            ->assertJsonPath('data.closing_time', '20:00');

        assertDatabaseHas('facilities', [
            'name' => 'Phase 3 Community Tennis Court',
            'category' => 'court',
            'is_open_for_reservation' => true,
        ]);
    });

    it('displays single facility details via api show route', function () {
        actingAs($this->staff)
            ->getJson(route('api.facilities.show', $this->facility))
            ->assertOk()
            ->assertJsonPath('facility.id', $this->facility->id)
            ->assertJsonPath('facility.code', 'FAC-001');
    });

    it('updates a facility profile and availability schedule', function () {
        $payload = [
            'name' => 'Bagong Nayon 1 Renovated Covered Court',
            'location' => 'Phase 1 Central Plaza, Narra Street',
            'capacity_seated' => 200,
            'capacity_standing' => 300,
            'member_rate' => 350.00,
            'non_member_rate' => 550.00,
        ];

        actingAs($this->admin)
            ->patchJson(route('api.facilities.update', $this->facility), $payload)
            ->assertOk()
            ->assertJsonPath('data.name', 'Bagong Nayon 1 Renovated Covered Court')
            ->assertJsonPath('data.capacity_seated', 200);

        assertDatabaseHas('facilities', [
            'id' => $this->facility->id,
            'name' => 'Bagong Nayon 1 Renovated Covered Court',
            'capacity_seated' => 200,
        ]);
    });

    it('updates only the date and time availability configuration of a facility', function () {
        $payload = [
            'status' => 'open',
            'is_open_for_reservation' => true,
            'available_from_date' => '2026-11-01',
            'available_until_date' => '2026-11-30',
            'opening_time' => '08:00',
            'closing_time' => '21:00',
            'available_days' => ['sat', 'sun'],
            'unavailable_dates' => "2026-11-15\n2026-11-22",
            'min_booking_hours' => 2,
            'max_booking_hours' => 6,
            'advance_lead_days' => 3,
        ];

        actingAs($this->admin)
            ->patchJson(route('api.facilities.availability', $this->facility), $payload)
            ->assertOk()
            ->assertJsonPath('data.opening_time', '08:00')
            ->assertJsonPath('data.closing_time', '21:00')
            ->assertJsonPath('data.available_days', ['sat', 'sun'])
            ->assertJsonPath('data.min_booking_hours', 2)
            ->assertJsonPath('data.max_booking_hours', 6);
    });

    it('toggles whether a facility is open for reservation', function () {
        expect($this->facility->is_open_for_reservation)->toBeTrue();

        actingAs($this->admin)
            ->patchJson(route('api.facilities.toggle-reservation', $this->facility))
            ->assertOk()
            ->assertJsonPath('data.is_open_for_reservation', false);

        expect($this->facility->fresh()->is_open_for_reservation)->toBeFalse();
    });

    it('deletes a facility from the database', function () {
        actingAs($this->admin)
            ->deleteJson(route('api.facilities.destroy', $this->facility))
            ->assertOk()
            ->assertJsonPath('success', true);

        assertDatabaseMissing('facilities', [
            'id' => $this->facility->id,
        ]);
    });
});
