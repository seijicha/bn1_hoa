<?php

use App\Livewire\Admin\ResidentDirectory;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

it('registers and edits residents with shared validation and audit records', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $component = Livewire::actingAs($admin)->test(ResidentDirectory::class)->call('createResident')
        ->set('form.fields.name', 'Maria Santos')->set('form.fields.email', 'maria@example.test')
        ->set('form.fields.house_no', 'Blk 12 Lot 3')->set('form.fields.street_name', 'Camia St.')
        ->set('form.fields.password', 'StrongPassword123!')->set('form.fields.password_confirmation', 'StrongPassword123!')
        ->set('form.fields.role', 'admin')->call('saveResident')
        ->assertHasNoErrors()->assertDispatched('ui-modal-close', id: 'create-resident-modal')
        ->assertSet('form.fields.password', '');
    $resident = User::where('email', 'maria@example.test')->firstOrFail();

    expect($resident->role)->toBe('resident');
    expect($resident->email_verified_at)->not->toBeNull();
    expect(Hash::check('StrongPassword123!', $resident->password))->toBeTrue();
    $component->call('editResident', $resident->id)->set('form.fields.name', 'Maria Reyes')
        ->set('form.fields.is_verified', false)->call('saveResident')->assertHasNoErrors();
    expect($resident->fresh()->name)->toBe('Maria Reyes');
    expect($resident->fresh()->email_verified_at)->toBeNull();
    expect(Hash::check('StrongPassword123!', $resident->fresh()->password))->toBeTrue();
    expect(AuditLog::whereIn('action', ['resident.create', 'resident.update'])->count())->toBe(2);
});

it('retains invalid input and blocks duplicate contact and missing residence details', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Livewire::actingAs($admin)->test(ResidentDirectory::class)->call('createResident')
        ->set('form.fields.name', 'Maria Santos')->set('form.fields.email', $admin->email)
        ->set('form.fields.mobile_number', '123')->set('form.fields.password', 'StrongPassword123!')
        ->set('form.fields.password_confirmation', 'DifferentPassword123!')->call('saveResident')
        ->assertHasErrors(['form.fields.email', 'form.fields.mobile_number', 'form.fields.house_no', 'form.fields.street_name', 'form.fields.password'])
        ->assertSet('form.fields.name', 'Maria Santos')->assertSee('valid Philippine number');
    expect(User::count())->toBe(1);
});

it('combines URL filters resets pages and preserves filters in fallback links', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    User::factory()->count(21)->unverified()->create(['role' => 'resident', 'name' => 'Matching Resident', 'residency_type' => 'tenant', 'street_name' => 'Camia St.', 'is_active' => false]);
    User::factory()->create(['role' => 'resident', 'residency_type' => 'homeowner', 'is_active' => true]);

    Livewire::actingAs($admin)->withQueryParams(['q' => 'Matching', 'residency_type' => 'tenant', 'street' => 'Camia St.', 'status' => 'inactive', 'verification' => 'unverified', 'per_page' => 10])
        ->test(ResidentDirectory::class)
        ->assertViewHas('residents', fn ($residents) => $residents->total() === 21 && $residents->count() === 10)
        ->call('gotoPage', 2)->set('search', 'Matching Resident')
        ->assertSet('paginators.page', 1)
        ->assertViewHas('residents', function ($residents) {
            parse_str(parse_url($residents->nextPageUrl(), PHP_URL_QUERY), $query);

            return $query['residency_type'] === 'tenant' && $query['street'] === 'Camia St.' && $query['status'] === 'inactive' && $query['verification'] === 'unverified' && $query['per_page'] === '10';
        })
        ->set('perPage', 999)->assertSet('perPage', 15)
        ->call('clearFilters')->assertSet('residencyType', 'all')->assertSet('street', 'all')
        ->set('search', 'No match')->assertSee('No residents match your filters');
});

it('loads escaped resident details then toggles status and deletes through services', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident', 'is_active' => true, 'emergency_contact_name' => '<script>alert(1)</script>']);
    $component = Livewire::actingAs($admin)->test(ResidentDirectory::class)->call('showResident', $resident->id)
        ->assertDispatched('ui-modal-open', id: 'view-resident-modal')->assertDontSee('<script>alert(1)</script>', false)
        ->call('confirmResidentAction', $resident->id, 'status')->call('toggleStatus')->assertHasNoErrors();
    expect($resident->fresh()->is_active)->toBeFalse();
    $component->call('confirmResidentAction', $resident->id, 'delete')->call('deleteResident')->assertSet('selectedResidentId', null);
    expect(User::find($resident->id))->toBeNull();
    expect(AuditLog::where('action', 'resident.toggle_status')->exists())->toBeTrue();
    expect(AuditLog::where('action', 'resident.delete')->exists())->toBeTrue();
});

it('rejects attempts to load or mutate nonresident accounts', function (string $action) {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $component = Livewire::actingAs($admin)->test(ResidentDirectory::class);
    if ($action === 'confirmResidentAction') {
        $component->call($action, $admin->id, 'delete')->assertNotFound();
    } else {
        $component->call($action, $admin->id)->assertNotFound();
    }
    expect($admin->fresh()->role)->toBe('admin');
})->with(['showResident', 'editResident', 'confirmResidentAction']);

it('locks the selected resident against direct client updates', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Livewire::actingAs($admin)->test(ResidentDirectory::class)->set('selectedResidentId', $admin->id);
})->throws(CannotUpdateLockedPropertyException::class);

it('blocks later actions when directory permission has been revoked', function () {
    $role = Role::create(['name' => 'staff', 'display_name' => 'HOA Staff']);
    $permission = Permission::create(['name' => 'residents.directory', 'display_name' => 'Directory', 'module' => 'Residents']);
    $role->permissions()->attach($permission);
    $staff = User::factory()->create(['role' => 'staff', 'is_active' => true]);
    $component = Livewire::actingAs($staff)->test(ResidentDirectory::class);
    $role->permissions()->detach();
    $component->call('createResident')->assertForbidden();
});

it('denies guest inactive and unprivileged directory access', function (?string $role, bool $active) {
    if ($role) {
        Livewire::actingAs(User::factory()->create(['role' => $role, 'is_active' => $active]));
    }
    Livewire::test(ResidentDirectory::class)->assertForbidden();
})->with([[null, true], ['resident', true], ['staff', true], ['admin', false]]);
