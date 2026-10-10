<?php

declare(strict_types=1);

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;

describe('RoleController', function () {
    beforeEach(function () {
        $this->seed([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        $this->admin = User::factory()->create([
            'name' => 'System Administrator',
            'username' => 'admin_test_roles',
            'email' => 'admin_test_roles@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Secretariat Staff',
            'username' => 'staff_test_roles',
            'email' => 'staff_test_roles@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Juan Dela Cruz',
            'username' => 'resident_test_roles',
            'email' => 'resident_test_roles@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated guest visitors to admin login', function () {
        $response = get(route('admin.roles.index'));

        $response->assertRedirect(route('admin.login'));
    });

    it('blocks resident users from accessing roles & permissions', function () {
        $response = actingAs($this->resident)->get(route('admin.roles.index'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    });

    it('renders the roles and permissions matrix for authenticated admin users', function () {
        $response = actingAs($this->admin)->get(route('admin.roles.index'));

        $response->assertOk()
            ->assertViewIs('features.roles.index')
            ->assertViewHasAll(['roles', 'activeRole', 'permissions', 'allPermissions', 'metrics'])
            ->assertSeeText('Roles Directory')
            ->assertSeeText('Permissions Matrix');
    });

    it('allows an administrator to switch active role tab in permissions matrix', function () {
        $staffRole = Role::where('name', 'staff')->firstOrFail();

        $response = actingAs($this->admin)->get(route('admin.roles.index', ['active_role' => 'staff']));

        $response->assertOk()
            ->assertViewHas('activeRole', function ($activeRole) use ($staffRole) {
                return $activeRole->id === $staffRole->id;
            });
    });

    it('allows an administrator to create a new custom role', function () {
        $perm1 = Permission::firstOrFail();

        $payload = [
            'name' => 'treasury_auditor',
            'display_name' => 'Treasury Auditor',
            'description' => 'Audits financial books, cash receipts, and disbursement vouchers.',
            'permissions' => [$perm1->id],
        ];

        $response = actingAs($this->admin)->post(route('api.roles.store'), $payload);

        $response->assertRedirect(route('admin.roles.index', ['active_role' => 'treasury_auditor']))
            ->assertSessionHas('success');

        assertDatabaseHas('roles', [
            'name' => 'treasury_auditor',
            'display_name' => 'Treasury Auditor',
        ]);

        $createdRole = Role::where('name', 'treasury_auditor')->firstOrFail();
        expect($createdRole->permissions->pluck('id')->all())->toContain($perm1->id);
    });

    it('validates required fields and unique slug when creating a role', function () {
        $response = actingAs($this->admin)
            ->from(route('admin.roles.index'))
            ->post(route('api.roles.store'), [
                'name' => 'admin', // already exists in seed
                'display_name' => '',
            ]);

        $response->assertRedirect(route('admin.roles.index'))
            ->assertSessionHasErrors(['name', 'display_name']);
    });

    it('allows an administrator to update role information', function () {
        $role = Role::create([
            'name' => 'event_coordinator',
            'display_name' => 'Event Coordinator',
            'description' => 'Manages community events.',
        ]);

        $payload = [
            'name' => 'events_manager',
            'display_name' => 'Events & Amenities Manager',
            'description' => 'Coordinates community calendar and facility bookings.',
        ];

        $response = actingAs($this->admin)->put(route('api.roles.update', $role), $payload);

        $response->assertRedirect(route('admin.roles.index', ['active_role' => 'events_manager']))
            ->assertSessionHas('success');

        assertDatabaseHas('roles', [
            'id' => $role->id,
            'name' => 'events_manager',
            'display_name' => 'Events & Amenities Manager',
        ]);
    });

    it('allows an administrator to synchronize permissions for a role', function () {
        $role = Role::create([
            'name' => 'test_role_sync',
            'display_name' => 'Sync Test Role',
            'description' => 'Testing permission synchronization.',
        ]);

        $permissions = Permission::take(3)->get();
        $permIds = $permissions->pluck('id')->all();

        $response = actingAs($this->admin)->post(route('api.roles.permissions.sync', $role), [
            'permissions' => $permIds,
        ]);

        $response->assertRedirect(route('admin.roles.index', ['active_role' => $role->name]))
            ->assertSessionHas('success');

        $role->refresh();
        expect($role->permissions->pluck('id')->all())->toEqualCanonicalizing($permIds);
    });

    it('allows an administrator to delete an unassigned custom role', function () {
        $role = Role::create([
            'name' => 'temporary_committee',
            'display_name' => 'Temporary Committee',
            'description' => 'Will be removed.',
        ]);

        $response = actingAs($this->admin)->delete(route('api.roles.destroy', $role));

        $response->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('success');

        assertDatabaseMissing('roles', [
            'id' => $role->id,
        ]);
    });

    it('prevents deleting a role with assigned users', function () {
        $staffRole = Role::where('name', 'staff')->firstOrFail();

        $response = actingAs($this->admin)->delete(route('api.roles.destroy', $staffRole));

        $response->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('error');

        assertDatabaseHas('roles', [
            'id' => $staffRole->id,
            'name' => 'staff',
        ]);

        // Verify JSON response
        $jsonResponse = actingAs($this->admin)->deleteJson(route('api.roles.destroy', $staffRole));
        $jsonResponse->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    });

    it('prevents deleting the system-protected administrator role', function () {
        $adminRole = Role::where('name', 'admin')->firstOrFail();

        $response = actingAs($this->admin)->delete(route('api.roles.destroy', $adminRole));

        $response->assertRedirect(route('admin.roles.index'))
            ->assertSessionHas('error');

        assertDatabaseHas('roles', [
            'id' => $adminRole->id,
            'name' => 'admin',
        ]);

        // Verify JSON response
        $jsonResponse = actingAs($this->admin)->deleteJson(route('api.roles.destroy', $adminRole));
        $jsonResponse->assertStatus(422)
            ->assertJson([
                'success' => false,
            ]);
    });

    it('ensures administrator role always retains all system permissions when synced', function () {
        $adminRole = Role::where('name', 'admin')->firstOrFail();
        $allPermissionIds = Permission::pluck('id')->all();

        // Attempt to sync empty permissions for admin
        $response = actingAs($this->admin)->post(route('api.roles.permissions.sync', $adminRole), [
            'permissions' => [],
        ]);

        $response->assertRedirect(route('admin.roles.index', ['active_role' => $adminRole->name]))
            ->assertSessionHas('success');

        $adminRole->refresh();
        expect($adminRole->permissions->pluck('id')->all())->toEqualCanonicalizing($allPermissionIds);
    });
});
