<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\getJson;

describe('FacilityReservationController Feature & API Tests', function () {
    beforeEach(function () {
        $this->permission = Permission::updateOrCreate(
            ['name' => 'facilities.calendar'],
            [
                'display_name' => 'Reservation Calendar',
                'module' => 'Facilities',
                'description' => 'View and manage the community facility reservation calendar and bookings.',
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
            'name' => 'Calendar Admin',
            'username' => 'calendar_admin_test',
            'email' => 'calendar_admin@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Calendar Staff',
            'username' => 'calendar_staff_test',
            'email' => 'calendar_staff@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Resident Homeowner',
            'username' => 'resident_calendar_test',
            'email' => 'resident_calendar@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        $this->facility = Facility::create([
            'code' => 'FAC-001',
            'name' => 'Covered Court',
            'slug' => 'covered-court',
            'category' => Facility::CATEGORY_COURT,
            'location' => 'Phase 1 Main Sports Complex',
            'description' => 'Full-sized indoor basketball court.',
            'capacity_seated' => 400,
            'capacity_standing' => 600,
            'member_rate' => 2500.00,
            'non_member_rate' => 4000.00,
            'rate_unit' => Facility::RATE_PER_4_HOURS,
            'lighting_fee' => 300.00,
            'security_deposit' => 1000.00,
            'is_open_for_reservation' => true,
            'status' => Facility::STATUS_OPEN,
            'opening_time' => '06:00',
            'closing_time' => '22:00',
            'min_booking_hours' => 2,
            'max_booking_hours' => 8,
            'advance_lead_days' => 2,
            'available_from_date' => '2026-01-01',
            'available_until_date' => '2026-12-31',
            'available_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
            'unavailable_dates' => '2026-12-25',
            'created_by' => $this->admin->id,
        ]);

        $this->reservation = FacilityReservation::create([
            'reference_code' => 'RES-2026-001',
            'facility_id' => $this->facility->id,
            'user_id' => $this->resident->id,
            'booker_type' => FacilityReservation::BOOKER_RESIDENT,
            'booked_by_name' => 'Ricardo Dalisay',
            'booked_by_phone' => '09171234567',
            'house_no' => 'Blk 3 Lot 14',
            'street_name' => 'Sampaguita St.',
            'event_title' => 'Phase 1 Basketball Scrimmage',
            'purpose' => FacilityReservation::PURPOSE_SPORTS,
            'reservation_date' => '2026-11-10',
            'start_time' => '08:00',
            'end_time' => '12:00',
            'duration_hours' => 4.00,
            'attendees_count' => 30,
            'with_lighting' => false,
            'base_fee' => 2500.00,
            'lighting_fee' => 0.00,
            'security_deposit' => 1000.00,
            'total_amount' => 3500.00,
            'payment_status' => FacilityReservation::PAYMENT_UNPAID,
            'status' => FacilityReservation::STATUS_PENDING,
            'created_by' => $this->admin->id,
        ]);
    });

    it('requires authentication to access facility reservations api', function () {
        getJson(route('api.facility-reservations.index'))
            ->assertUnauthorized();
    });

    it('forbids non-admin residents from accessing administrative reservation calendar api', function () {
        actingAs($this->resident)
            ->getJson(route('api.facility-reservations.index'))
            ->assertForbidden();
    });

    it('allows authorized staff to list reservations with calendar days and metrics', function () {
        actingAs($this->staff)
            ->getJson(route('api.facility-reservations.index', ['month' => '2026-11']))
            ->assertOk()
            ->assertJsonStructure([
                'success',
                'reservations' => [
                    'data' => [
                        '*' => [
                            'id',
                            'reference_code',
                            'facility_id',
                            'booked_by_name',
                            'event_title',
                            'reservation_date',
                            'start_time',
                            'end_time',
                            'total_amount',
                            'status',
                        ],
                    ],
                ],
                'metrics' => ['total', 'upcoming', 'pending', 'approved'],
                'calendar_days',
                'current_month',
            ]);
    });

    it('creates a new facility reservation and calculates fees automatically', function () {
        $payload = [
            'facility_id' => $this->facility->id,
            'booker_type' => 'resident',
            'booked_by_name' => 'Elena Santos',
            'booked_by_phone' => '09182345678',
            'house_no' => 'Blk 7 Lot 8',
            'street_name' => 'Narra Ave.',
            'event_title' => 'Afternoon Volleyball Friendly',
            'purpose' => 'sports',
            'reservation_date' => '2026-11-12',
            'start_time' => '14:00',
            'end_time' => '18:00',
            'attendees_count' => 25,
            'with_lighting' => true,
            'payment_status' => 'paid',
            'or_number' => 'OR-2026-1099',
            'status' => 'approved',
        ];

        actingAs($this->admin)
            ->postJson(route('api.facility-reservations.store'), $payload)
            ->assertCreated()
            ->assertJsonPath('data.event_title', 'Afternoon Volleyball Friendly')
            ->assertJsonPath('data.base_fee', 2500)
            ->assertJsonPath('data.lighting_fee', 300)
            ->assertJsonPath('data.security_deposit', 1000)
            ->assertJsonPath('data.total_amount', 3800);

        assertDatabaseHas('facility_reservations', [
            'event_title' => 'Afternoon Volleyball Friendly',
            'facility_id' => $this->facility->id,
            'status' => 'approved',
        ]);
    });

    it('rejects overlapping double-bookings on the same facility and date', function () {
        $payload = [
            'facility_id' => $this->facility->id,
            'booker_type' => 'resident',
            'booked_by_name' => 'Conflicting Booker',
            'booked_by_phone' => '09191112233',
            'event_title' => 'Overlapping Game',
            'purpose' => 'sports',
            'reservation_date' => '2026-11-10',
            'start_time' => '10:00',
            'end_time' => '14:00',
            'attendees_count' => 20,
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ];

        actingAs($this->admin)
            ->postJson(route('api.facility-reservations.store'), $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['start_time']);
    });

    it('rejects bookings on facility blackout dates or outside operating hours', function () {
        $payload = [
            'facility_id' => $this->facility->id,
            'booker_type' => 'resident',
            'booked_by_name' => 'Holiday Booker',
            'booked_by_phone' => '09191112233',
            'event_title' => 'Christmas Day Event',
            'purpose' => 'private_event',
            'reservation_date' => '2026-12-25',
            'start_time' => '08:00',
            'end_time' => '12:00',
            'attendees_count' => 40,
            'payment_status' => 'unpaid',
            'status' => 'pending',
        ];

        actingAs($this->admin)
            ->postJson(route('api.facility-reservations.store'), $payload)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['reservation_date']);
    });

    it('transitions reservation status via set-status endpoint', function () {
        actingAs($this->admin)
            ->patchJson(route('api.facility-reservations.set-status', $this->reservation), [
                'status' => 'approved',
                'payment_status' => 'paid',
                'or_number' => 'OR-2026-2001',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'approved')
            ->assertJsonPath('data.payment_status', 'paid');

        expect($this->reservation->fresh()->status)->toBe('approved');
    });

    it('deletes a facility reservation', function () {
        actingAs($this->admin)
            ->deleteJson(route('api.facility-reservations.destroy', $this->reservation))
            ->assertOk()
            ->assertJsonPath('success', true);

        assertDatabaseMissing('facility_reservations', [
            'id' => $this->reservation->id,
        ]);
    });
});
