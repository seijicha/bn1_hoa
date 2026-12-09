<?php

declare(strict_types=1);

use App\Livewire\Admin\ReservationCalendarManager;
use App\Models\AuditLog;
use App\Models\Facility;
use App\Models\FacilityReservation;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

function reservableTestFacility(array $attributes = []): Facility
{
    static $seq = 0;
    $seq++;

    return Facility::create(array_replace([
        'code' => 'FAC-CAL-'.$seq,
        'name' => 'Calendar Test Facility '.$seq,
        'slug' => 'calendar-test-facility-'.$seq,
        'category' => Facility::CATEGORY_COURT,
        'location' => 'Phase 1 Central Plaza',
        'description' => 'Community sports court.',
        'capacity_seated' => 100,
        'capacity_standing' => 200,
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
        'advance_lead_days' => 1,
        'available_from_date' => '2026-01-01',
        'available_until_date' => '2026-12-31',
        'available_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
        'unavailable_dates' => '2026-11-25',
    ], $attributes));
}

it('schedules updates approves and deletes facility reservations via Livewire calendar manager', function () {
    $admin = User::factory()->admin()->create();
    $facility = reservableTestFacility();

    $component = Livewire::actingAs($admin)->test(ReservationCalendarManager::class)
        ->call('createReservation', '2026-11-18')
        ->set('form.fields.facility_id', (string) $facility->id)
        ->set('form.fields.booker_type', 'resident')
        ->set('form.fields.booked_by_name', 'Juan Dela Cruz')
        ->set('form.fields.booked_by_phone', '09171234567')
        ->set('form.fields.house_no', 'Blk 2 Lot 5')
        ->set('form.fields.street_name', 'Sampaguita St.')
        ->set('form.fields.event_title', 'Basketball League Practice')
        ->set('form.fields.purpose', 'sports')
        ->set('form.fields.start_time', '08:00')
        ->set('form.fields.end_time', '12:00')
        ->set('form.fields.attendees_count', 30)
        ->set('form.fields.with_lighting', true)
        ->call('saveReservation')
        ->assertHasNoErrors();

    $reservation = FacilityReservation::where('event_title', 'Basketball League Practice')->firstOrFail();
    expect((float) $reservation->total_amount)->toBe(3800.00);
    expect($reservation->reservation_date->toDateString())->toBe('2026-11-18');

    $component->call('editReservation', $reservation->id)
        ->set('form.fields.event_title', 'Updated League Practice')
        ->call('saveReservation')
        ->assertHasNoErrors();

    expect($reservation->fresh()->event_title)->toBe('Updated League Practice');

    $component->call('confirmReservationAction', $reservation->id, 'approved')
        ->call('applyReservationAction')
        ->assertHasNoErrors();

    expect($reservation->fresh()->status)->toBe('approved');

    $component->call('confirmReservationAction', $reservation->id, 'delete')
        ->call('applyReservationAction')
        ->assertHasNoErrors();

    expect(FacilityReservation::find($reservation->id))->toBeNull();
    expect(AuditLog::whereIn('action', [
        'facility_reservation.create',
        'facility_reservation.update',
        'facility_reservation.set_status',
        'facility_reservation.delete',
    ])->count())->toBe(4);
});

it('prevents scheduling on closed facilities or overlapping time slots', function () {
    $admin = User::factory()->admin()->create();
    $facility = reservableTestFacility();

    FacilityReservation::create([
        'reference_code' => 'RES-2026-900',
        'facility_id' => $facility->id,
        'booker_type' => 'resident',
        'booked_by_name' => 'Existing Booker',
        'booked_by_phone' => '09170001111',
        'event_title' => 'Morning Slot',
        'purpose' => 'sports',
        'reservation_date' => '2026-11-20',
        'start_time' => '08:00',
        'end_time' => '12:00',
        'duration_hours' => 4,
        'attendees_count' => 20,
        'payment_status' => 'paid',
        'status' => 'approved',
    ]);

    Livewire::actingAs($admin)->test(ReservationCalendarManager::class)
        ->call('createReservation', '2026-11-20')
        ->set('form.fields.facility_id', (string) $facility->id)
        ->set('form.fields.booked_by_name', 'Second Booker')
        ->set('form.fields.booked_by_phone', '09172223333')
        ->set('form.fields.event_title', 'Conflicting Slot')
        ->set('form.fields.start_time', '10:00')
        ->set('form.fields.end_time', '14:00')
        ->call('saveReservation')
        ->assertHasErrors(['form.fields.start_time']);
});

it('navigates calendar months and selects dates cleanly', function () {
    $admin = User::factory()->admin()->create();
    reservableTestFacility();

    Livewire::actingAs($admin)->withQueryParams(['month' => '2026-10'])
        ->test(ReservationCalendarManager::class)
        ->assertSet('month', '2026-10')
        ->call('nextMonth')
        ->assertSet('month', '2026-11')
        ->call('previousMonth')
        ->assertSet('month', '2026-10')
        ->call('selectCalendarDate', '2026-10-15')
        ->assertSet('dateFilter', '2026-10-15')
        ->call('selectCalendarDate', '2026-10-15')
        ->assertSet('dateFilter', '');
});

it('locks selectedReservationId and pendingAction against client tampering', function (string $property, mixed $value) {
    Livewire::actingAs(User::factory()->admin()->create())
        ->test(ReservationCalendarManager::class)
        ->set($property, $value);
})->with([
    ['selectedReservationId', 55],
    ['pendingAction', 'delete'],
])->throws(CannotUpdateLockedPropertyException::class);

it('allows permitted staff then denies actions after permission revocation', function () {
    $role = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
    $permission = Permission::create(['name' => 'facilities.calendar', 'display_name' => 'Calendar', 'module' => 'Facilities']);
    $role->permissions()->attach($permission);

    reservableTestFacility();

    $component = Livewire::actingAs(User::factory()->staff()->create())
        ->test(ReservationCalendarManager::class)
        ->call('createReservation')
        ->assertOk();

    $role->permissions()->detach();
    $component->call('saveReservation')->assertForbidden();
});
