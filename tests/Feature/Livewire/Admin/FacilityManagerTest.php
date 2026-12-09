<?php

declare(strict_types=1);

use App\Livewire\Admin\FacilityManager;
use App\Models\AuditLog;
use App\Models\Facility;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

function managedFacility(array $attributes = []): Facility
{
    static $sequence = 0;
    $sequence++;

    return Facility::create(array_replace([
        'code' => 'FAC-TEST-'.$sequence,
        'name' => 'Community Facility '.$sequence,
        'slug' => 'community-facility-'.$sequence,
        'category' => Facility::CATEGORY_COURT,
        'location' => 'Phase 1 Central Plaza',
        'description' => 'Standard community facility.',
        'capacity_seated' => 50,
        'capacity_standing' => 100,
        'amenities' => "Lighting\nBenches",
        'rules' => 'Follow HOA guidelines',
        'member_rate' => 300.00,
        'non_member_rate' => 500.00,
        'rate_unit' => Facility::RATE_PER_HOUR,
        'status' => Facility::STATUS_OPEN,
        'is_open_for_reservation' => true,
        'available_from_date' => '2026-01-01',
        'available_until_date' => '2026-12-31',
        'opening_time' => '06:00',
        'closing_time' => '22:00',
        'available_days' => ['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'],
        'unavailable_dates' => null,
        'min_booking_hours' => 1,
        'max_booking_hours' => 4,
        'advance_lead_days' => 1,
    ], $attributes));
}

it('creates and updates facilities with date/time availability and audit logs', function () {
    $admin = User::factory()->admin()->create();

    $component = Livewire::actingAs($admin)->test(FacilityManager::class)
        ->call('createFacility')
        ->set('form.fields.name', 'Phase 2 Badminton Hall')
        ->set('form.fields.category', 'court')
        ->set('form.fields.location', 'Phase 2 Narra St.')
        ->set('form.fields.description', 'Indoor badminton courts with LED lighting.')
        ->set('form.fields.capacity_seated', 30)
        ->set('form.fields.capacity_standing', 50)
        ->set('form.fields.member_rate', 250)
        ->set('form.fields.non_member_rate', 400)
        ->set('form.fields.opening_time', '07:00')
        ->set('form.fields.closing_time', '21:00')
        ->set('form.fields.available_from_date', '2026-11-01')
        ->set('form.fields.available_until_date', '2026-12-31')
        ->call('toggleWeekday', 'sun')
        ->call('saveFacility')
        ->assertHasNoErrors();

    $facility = Facility::where('name', 'Phase 2 Badminton Hall')->firstOrFail();
    expect($facility->created_by)->toBe($admin->id);
    expect($facility->opening_time)->toBe('07:00');
    expect($facility->closing_time)->toBe('21:00');
    expect($facility->available_days)->not->toContain('sun');

    $component->call('editFacility', $facility->id)
        ->set('form.fields.name', 'Phase 2 Indoor Badminton Center')
        ->call('saveFacility')
        ->assertHasNoErrors();

    expect($facility->fresh()->name)->toBe('Phase 2 Indoor Badminton Center');
    expect(AuditLog::whereIn('action', ['facility.create', 'facility.update'])->count())->toBe(2);
});

it('configures facility availability schedule and toggles open for reservation', function () {
    $admin = User::factory()->admin()->create();
    $facility = managedFacility();

    $component = Livewire::actingAs($admin)->test(FacilityManager::class)
        ->call('openAvailability', $facility->id)
        ->set('form.fields.opening_time', '08:00')
        ->set('form.fields.closing_time', '20:00')
        ->set('form.fields.available_days', ['sat', 'sun'])
        ->set('form.fields.unavailable_dates', '2026-12-25')
        ->set('form.fields.min_booking_hours', 2)
        ->set('form.fields.max_booking_hours', 5)
        ->call('saveAvailability')
        ->assertHasNoErrors();

    $facility->refresh();
    expect($facility->opening_time)->toBe('08:00');
    expect($facility->closing_time)->toBe('20:00');
    expect($facility->available_days)->toBe(['sat', 'sun']);
    expect($facility->unavailable_dates_list)->toContain('2026-12-25');

    $component->call('toggleReservation', $facility->id)->assertHasNoErrors();
    expect($facility->fresh()->is_open_for_reservation)->toBeFalse();

    $component->call('confirmDeleteFacility', $facility->id)
        ->call('deleteFacility')
        ->assertHasNoErrors();

    expect(Facility::find($facility->id))->toBeNull();
    expect(AuditLog::where('action', 'facility.update_availability')->count())->toBe(1);
    expect(AuditLog::where('action', 'facility.toggle_reservation')->count())->toBe(1);
    expect(AuditLog::where('action', 'facility.delete')->count())->toBe(1);
});

it('validates closing time after opening time and max hours gte min hours', function () {
    Livewire::actingAs(User::factory()->admin()->create())->test(FacilityManager::class)
        ->call('createFacility')
        ->set('form.fields.name', 'Invalid Hours Venue')
        ->set('form.fields.location', 'Phase 1')
        ->set('form.fields.description', 'Venue description')
        ->set('form.fields.opening_time', '18:00')
        ->set('form.fields.closing_time', '08:00')
        ->set('form.fields.min_booking_hours', 6)
        ->set('form.fields.max_booking_hours', 2)
        ->call('saveFacility')
        ->assertHasErrors(['form.fields.closing_time', 'form.fields.max_booking_hours']);

    expect(Facility::count())->toBe(0);
});

it('locks selectedFacilityId property against client tampering', function () {
    Livewire::actingAs(User::factory()->admin()->create())
        ->test(FacilityManager::class)
        ->set('selectedFacilityId', 99);
})->throws(CannotUpdateLockedPropertyException::class);

it('allows permitted staff then denies actions after permission revocation', function () {
    $role = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
    $permission = Permission::create(['name' => 'facilities.manage', 'display_name' => 'Facilities', 'module' => 'Facilities']);
    $role->permissions()->attach($permission);

    $component = Livewire::actingAs(User::factory()->staff()->create())
        ->test(FacilityManager::class)
        ->call('createFacility')
        ->assertOk();

    $role->permissions()->detach();
    $component->call('saveFacility')->assertForbidden();
});
