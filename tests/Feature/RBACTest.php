<?php

declare(strict_types=1);

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

describe('Role-Based Access Control (RBAC)', function () {
    beforeEach(function () {
        $this->seed([
            PermissionSeeder::class,
            RoleSeeder::class,
        ]);

        $this->admin = User::factory()->create([
            'name' => 'Super Administrator',
            'username' => 'superadmin_rbac',
            'email' => 'superadmin_rbac@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staffRole = Role::where('name', 'staff')->firstOrFail();
        $this->guardRole = Role::where('name', 'guard')->firstOrFail();

        $this->staff = User::factory()->create([
            'name' => 'HOA Staff Officer',
            'username' => 'staff_rbac',
            'email' => 'staff_rbac@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->guard = User::factory()->create([
            'name' => 'Gate Security Guard',
            'username' => 'guard_rbac',
            'email' => 'guard_rbac@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_GUARD,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Resident Member',
            'username' => 'resident_rbac',
            'email' => 'resident_rbac@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('rejects unauthenticated requests to API endpoints with 401 Unauthorized', function () {
        getJson('/api/users')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthenticated.');

        getJson('/api/roles')
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Unauthenticated.');
    });

    it('allows superadmin to access both /api/users and /api/roles without explicit permissions', function () {
        actingAs($this->admin)
            ->getJson('/api/users')
            ->assertOk()
            ->assertJsonStructure(['users', 'metrics']);

        actingAs($this->admin)
            ->getJson('/api/roles')
            ->assertOk()
            ->assertJsonStructure(['roles', 'active_role', 'permissions']);
    });

    it('allows staff with administration.users permission to access /api/users but blocks them from /api/roles', function () {
        $usersPerm = Permission::where('name', 'administration.users')->firstOrFail();
        $this->staffRole->permissions()->sync([$usersPerm->id]);

        // Access to user management API allowed
        actingAs($this->staff)
            ->getJson('/api/users')
            ->assertOk();

        // Access to roles & permissions matrix API forbidden (403)
        actingAs($this->staff)
            ->getJson('/api/roles')
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden. You do not have the required permission: administration.roles');
    });

    it('allows staff with administration.roles permission to access /api/roles but blocks them from /api/users', function () {
        $rolesPerm = Permission::where('name', 'administration.roles')->firstOrFail();
        $this->staffRole->permissions()->sync([$rolesPerm->id]);

        // Access to roles API allowed
        actingAs($this->staff)
            ->getJson('/api/roles')
            ->assertOk();

        // Access to users API forbidden (403)
        actingAs($this->staff)
            ->getJson('/api/users')
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden. You do not have the required permission: administration.users');
    });

    it('blocks security guards and residents from accessing administrative API endpoints', function () {
        actingAs($this->guard)
            ->getJson('/api/users')
            ->assertForbidden();

        actingAs($this->guard)
            ->getJson('/api/roles')
            ->assertForbidden();

        actingAs($this->resident)
            ->getJson('/api/users')
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden. Administrative privileges required.');

        actingAs($this->resident)
            ->getJson('/api/roles')
            ->assertForbidden()
            ->assertJsonPath('message', 'Forbidden. Administrative privileges required.');
    });

    it('allows permission synchronization via API route /api/roles/{role}/permissions', function () {
        $rolesPerm = Permission::where('name', 'administration.roles')->firstOrFail();
        $financePerm = Permission::where('name', 'finance.cashier')->firstOrFail();

        $response = actingAs($this->admin)
            ->postJson("/api/roles/{$this->guardRole->id}/permissions", [
                'permissions' => [$financePerm->id],
            ]);

        $response->assertOk()
            ->assertJsonPath('success', true);

        expect($this->guardRole->fresh()->hasPermission('finance.cashier'))->toBeTrue();
    });

    it('enforces web route protection with 403 when user lacks permission', function () {
        // Staff without administration.roles visiting /admin/roles
        $this->staffRole->permissions()->detach();

        $response = actingAs($this->staff)->get(route('admin.roles.index'));
        $response->assertForbidden();
    });
});
