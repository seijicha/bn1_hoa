<?php

use App\Livewire\Admin\RoleDirectory;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

it('creates edits and deletes an unassigned custom role through audited services', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $permission = Permission::create(['name' => 'residents.directory', 'display_name' => 'Directory', 'module' => 'Residents']);
    $component = Livewire::actingAs($admin)->test(RoleDirectory::class)->call('createRole')
        ->set('form.name', 'committee')->set('form.display_name', 'Committee')
        ->set('form.permissions', [$permission->id])
        ->call('saveRole')->assertHasNoErrors()->assertSet('activeRoleSlug', 'committee');
    $role = Role::where('name', 'committee')->firstOrFail();
    expect($role->permissions()->pluck('permissions.id')->all())->toBe([$permission->id]);
    $component->call('editRole', $role->id)->set('form.display_name', 'Community Committee')->call('saveRole')->assertHasNoErrors();
    expect($role->fresh()->display_name)->toBe('Community Committee');
    $component->call('confirmDelete', $role->id)->call('deleteRole')->assertHasNoErrors()->assertSet('selectedRoleId', null);
    expect(Role::find($role->id))->toBeNull();
    expect(AuditLog::whereIn('action', ['role.create', 'role.update', 'role.delete'])->count())->toBe(3);
});

it('blocks invalid role fields and unknown initial permission identifiers', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Livewire::actingAs($admin)->test(RoleDirectory::class)->call('createRole')
        ->set('form.name', 'invalid slug')->set('form.permissions', [999999])
        ->call('saveRole')->assertHasErrors(['form.name', 'form.display_name', 'form.permissions.0']);
    expect(Role::count())->toBe(0);
});

it('preserves system and assigned role safeguards on direct actions', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $role = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
    Livewire::actingAs($admin)->test(RoleDirectory::class)
        ->call('confirmDelete', $role->id)->call('deleteRole')->assertHasErrors('roleAction')
        ->call('editRole', $role->id)->set('form.name', 'renamed_admin')->call('saveRole')->assertHasErrors('form.name');
    $assigned = Role::create(['name' => 'committee', 'display_name' => 'Committee']);
    User::factory()->create(['role' => 'committee']);
    Livewire::actingAs($admin)->test(RoleDirectory::class)
        ->call('confirmDelete', $assigned->id)->call('deleteRole')->assertHasErrors('roleAction')
        ->call('editRole', $assigned->id)->set('form.name', 'renamed_committee')->call('saveRole')->assertHasErrors('form.name');
    expect(Role::count())->toBe(2);
});

it('protects selected role identifiers from client tampering', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Livewire::actingAs($admin)->test(RoleDirectory::class)->set('selectedRoleId', 123);
})->throws(CannotUpdateLockedPropertyException::class);

it('saves individual and module permissions without dropping unrelated assignments', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $role = Role::create(['name' => 'staff', 'display_name' => 'HOA Staff']);
    $first = Permission::create(['name' => 'residents.directory', 'display_name' => 'Directory', 'module' => 'Residents']);
    $second = Permission::create(['name' => 'residents.verifications', 'display_name' => 'Verifications', 'module' => 'Residents']);
    $other = Permission::create(['name' => 'finance.receipts', 'display_name' => 'Receipts', 'module' => 'Finance']);
    $role->permissions()->attach($other);
    $component = Livewire::actingAs($admin)->withQueryParams(['active_role' => 'staff'])->test(RoleDirectory::class)
        ->call('togglePermission', $first->id, true)->assertHasNoErrors()->assertSee('Permissions saved.');
    expect($role->permissions()->pluck('permissions.id')->all())->toEqualCanonicalizing([$first->id, $other->id]);
    $component->call('toggleModule', 'Residents', true)->assertHasNoErrors();
    expect($role->permissions()->pluck('permissions.id')->all())->toEqualCanonicalizing([$first->id, $second->id, $other->id]);
    $component->call('toggleModule', 'Residents', false)->assertHasNoErrors();
    expect($role->permissions()->pluck('permissions.id')->all())->toBe([$other->id]);
    expect(AuditLog::where('action', 'role.permissions_sync')->count())->toBe(3);
});

it('always retains all administrator permissions even if disabling is requested', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $role = Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
    $permission = Permission::create(['name' => 'administration.users', 'display_name' => 'Accounts', 'module' => 'Administration']);
    Livewire::actingAs($admin)->test(RoleDirectory::class)->call('togglePermission', $permission->id, false)->assertHasNoErrors();
    expect($role->permissions()->pluck('permissions.id')->all())->toBe([$permission->id]);
});

it('validates permission creation and rejects duplicate permission keys', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Livewire::actingAs($admin)->test(RoleDirectory::class)->call('createPermission')
        ->set('permissionForm.name', 'community.reports')->set('permissionForm.display_name', 'Community reports')
        ->set('permissionForm.module', 'Governance')->call('savePermission')->assertHasNoErrors()
        ->call('createPermission')->set('permissionForm.name', 'community.reports')
        ->call('savePermission')->assertHasErrors(['permissionForm.name', 'permissionForm.display_name', 'permissionForm.module']);
    expect(Permission::where('name', 'community.reports')->count())->toBe(1);
    expect(AuditLog::where('action', 'permission.create')->count())->toBe(1);
});

it('rejects missing roles permissions and modules without changing assignments', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Livewire::actingAs($admin)->test(RoleDirectory::class)->call('selectRole', 'missing')->assertNotFound();
    Livewire::actingAs($admin)->test(RoleDirectory::class)->call('togglePermission', 999999, true)->assertNotFound();
    Livewire::actingAs($admin)->test(RoleDirectory::class)->call('toggleModule', 'missing', true)->assertNotFound();
});

it('paginates and searches roles with the shared footer', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    foreach (range(1, 12) as $number) {
        Role::create(['name' => 'committee_'.$number, 'display_name' => 'Committee '.$number]);
    }
    Livewire::actingAs($admin)->withQueryParams(['per_page' => 10])->test(RoleDirectory::class)
        ->assertViewHas('roles', fn ($roles) => $roles->count() === 10 && $roles->total() === 12)
        ->call('gotoPage', 2)->set('search', 'Committee 12')
        ->assertSet('paginators.page', 1)
        ->assertViewHas('roles', fn ($roles) => $roles->total() === 1)
        ->set('search', 'missing')->assertSee('No roles match your search');
});

it('denies role access to unauthenticated inactive and unprivileged actors', function (?string $role, bool $active) {
    if ($role) {
        Livewire::actingAs(User::factory()->create(['role' => $role, 'is_active' => $active]));
    }
    Livewire::test(RoleDirectory::class)->assertForbidden();
})->with([[null, true], ['resident', true], ['staff', true], ['admin', false]]);

it('excludes the resident role from the roles and permissions matrix', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Role::create(['name' => 'admin', 'display_name' => 'Administrator']);
    Role::create(['name' => 'staff', 'display_name' => 'HOA Staff']);
    Role::create(['name' => 'resident', 'display_name' => 'Resident / Homeowner']);

    Livewire::actingAs($admin)->test(RoleDirectory::class)
        ->assertSee('Administrator')
        ->assertSee('HOA Staff')
        ->assertDontSee('Resident / Homeowner')
        ->assertViewHas('roles', fn ($roles) => $roles->pluck('name')->doesntContain('resident'))
        ->call('selectRole', 'resident')
        ->assertNotFound();
});
