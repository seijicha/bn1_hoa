<?php

use App\Livewire\Admin\UserDirectory;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

it('keeps aggregate staff counts separate from role tab counts', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Role::create(['name' => 'staff', 'display_name' => 'HOA Staff']);
    User::factory()->create(['role' => 'staff']);
    User::factory()->create(['role' => 'guard']);

    Livewire::actingAs($admin)->test(UserDirectory::class)
        ->assertViewHas('metrics', fn ($metrics) => $metrics['staff'] === 1 && $metrics['staff_total'] === 3);
});

it('creates and updates accounts through shared validation and audited services', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $component = Livewire::actingAs($admin)->test(UserDirectory::class)
        ->call('createUser')
        ->set('form.fields.name', 'Maria Santos')
        ->set('form.fields.email', 'maria@example.test')
        ->set('form.fields.mobile_number', '09171234567')
        ->set('form.fields.password', 'StrongPassword123!')
        ->set('form.fields.password_confirmation', 'StrongPassword123!')
        ->call('saveUser')
        ->assertHasNoErrors()
        ->assertDispatched('ui-modal-close', id: 'create-user-modal')
        ->assertSet('form.fields.password', '');

    $user = User::where('email', 'maria@example.test')->firstOrFail();
    expect(Hash::check('StrongPassword123!', $user->password))->toBeTrue();
    $component->call('editUser', $user->id)
        ->set('form.fields.name', 'Maria Reyes')
        ->call('saveUser')
        ->assertHasNoErrors()
        ->assertSee('Maria Reyes');

    expect($user->fresh()->name)->toBe('Maria Reyes');
    expect(Hash::check('StrongPassword123!', $user->fresh()->password))->toBeTrue();
    expect(AuditLog::whereIn('action', ['user.create', 'user.update'])->count())->toBe(2);
});

it('retains form input and blocks invalid mobile duplicate email and mismatched passwords', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Livewire::actingAs($admin)->test(UserDirectory::class)->call('createUser')
        ->set('form.fields.name', 'Maria Santos')
        ->set('form.fields.email', $admin->email)
        ->set('form.fields.mobile_number', '123')
        ->set('form.fields.password', 'StrongPassword123!')
        ->set('form.fields.password_confirmation', 'OtherPassword123!')
        ->call('saveUser')
        ->assertHasErrors(['form.fields.email', 'form.fields.mobile_number', 'form.fields.password'])
        ->assertSet('form.fields.name', 'Maria Santos')
        ->assertSee('valid Philippine number');
    expect(User::count())->toBe(1);
});

it('loads details from the server and returns 404 for missing accounts', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $user = User::factory()->create(['emergency_contact_name' => 'Contact Maria']);
    Livewire::actingAs($admin)->test(UserDirectory::class)->call('showUser', $user->id)
        ->assertDispatched('ui-modal-open', id: 'view-user-modal')
        ->assertSee('Contact Maria')
        ->call('showUser', 999999)->assertNotFound();
});

it('protects selected account identifiers from client tampering', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Livewire::actingAs($admin)->test(UserDirectory::class)->set('selectedUserId', $admin->id);
})->throws(CannotUpdateLockedPropertyException::class);

it('toggles status and deletes a selected account with audit records', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $user = User::factory()->create(['role' => 'resident', 'is_active' => true]);
    $component = Livewire::actingAs($admin)->test(UserDirectory::class)
        ->call('confirmUserAction', $user->id, 'status')->call('toggleStatus')->assertHasNoErrors();
    expect($user->fresh()->is_active)->toBeFalse();
    $component->call('confirmUserAction', $user->id, 'delete')->call('deleteUser')->assertHasNoErrors();
    expect(User::find($user->id))->toBeNull();
    expect(AuditLog::where('action', 'user.status_toggle')->exists())->toBeTrue();
    expect(AuditLog::where('action', 'user.delete')->exists())->toBeTrue();
});

it('prevents self deletion suspension and role changes even through direct actions', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true, 'username' => 'self-admin']);
    $component = Livewire::actingAs($admin)->test(UserDirectory::class)
        ->call('confirmUserAction', $admin->id, 'status')->call('toggleStatus')->assertHasErrors('userAction')
        ->call('confirmUserAction', $admin->id, 'delete')->call('deleteUser')->assertHasErrors('userAction')
        ->call('editUser', $admin->id)->set('form.fields.is_active', false)->call('saveUser')->assertHasErrors('form.fields.is_active')
        ->set('form.fields.is_active', true)->set('form.fields.role', 'resident')->call('saveUser')->assertHasErrors('form.fields.is_active');
    expect($admin->fresh()->is_active)->toBeTrue();
    expect($admin->fresh()->role)->toBe('admin');
});

it('resets a password and returns the generated secret only in the dialog event', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $user = User::factory()->create();
    Livewire::actingAs($admin)->test(UserDirectory::class)
        ->call('confirmUserAction', $user->id, 'password')->call('resetPassword')
        ->assertDispatched('user-password-generated', fn ($event, $params) => Hash::check($params['password'], $user->fresh()->password))
        ->assertSet('form.fields.password', '');
    $audit = AuditLog::where('action', 'user.password_reset')->firstOrFail();
    expect($audit->new_values)->toBeNull();
    expect($audit->description)->not->toContain('Pass');
});

it('restores URL filters and resets pages when search or page size changes', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    User::factory()->count(21)->create(['role' => 'resident', 'is_active' => false, 'name' => 'Matching Resident']);
    Livewire::actingAs($admin)->withQueryParams(['q' => 'Matching', 'role' => 'resident', 'status' => 'inactive', 'per_page' => 10])
        ->test(UserDirectory::class)
        ->assertViewHas('users', fn ($users) => $users->total() === 21 && $users->count() === 10)
        ->call('gotoPage', 2)
        ->set('search', 'No matching accounts')
        ->assertSet('paginators.page', 1)
        ->assertSee('No accounts match your search')
        ->set('perPage', 25)->assertSet('paginators.page', 1)
        ->call('clearFilters')->assertSet('perPage', 25)->assertSet('role', 'all')
        ->set('perPage', 10)->set('search', 'Matching')->set('role', 'resident')->set('status', 'inactive')
        ->assertViewHas('users', function ($users) {
            parse_str(parse_url($users->nextPageUrl(), PHP_URL_QUERY), $query);

            return $query['q'] === 'Matching' && $query['role'] === 'resident' && $query['status'] === 'inactive' && (int) $query['per_page'] === 10;
        });
});

it('denies actions after the actors permission is revoked', function () {
    $role = Role::create(['name' => 'staff', 'display_name' => 'HOA Staff']);
    $permission = Permission::create(['name' => 'administration.users', 'display_name' => 'Accounts', 'module' => 'Administration']);
    $role->permissions()->attach($permission);
    $staff = User::factory()->create(['role' => 'staff', 'is_active' => true]);
    $component = Livewire::actingAs($staff)->test(UserDirectory::class);
    $role->permissions()->detach();
    $component->call('createUser')->assertForbidden();
});

it('denies account access to unauthenticated inactive and unprivileged actors', function (?string $role, bool $active) {
    if ($role) {
        Livewire::actingAs(User::factory()->create(['role' => $role, 'is_active' => $active]));
    }
    Livewire::test(UserDirectory::class)->assertForbidden();
})->with([[null, true], ['resident', true], ['staff', true], ['admin', false]]);
