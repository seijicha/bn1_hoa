<?php

declare(strict_types=1);

use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

describe('AuditTrail', function () {
    beforeEach(function () {
        $this->admin = User::factory()->create([
            'name' => 'Super Administrator',
            'username' => 'admin_audit',
            'email' => 'admin_audit@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Resident Maria',
            'username' => 'resident_audit',
            'email' => 'resident_audit@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated visitors to admin login', function () {
        $response = get(route('admin.audit.index'));

        $response->assertRedirect(route('admin.login'));
    });

    it('blocks resident users without audit permission from accessing the audit trail', function () {
        $response = actingAs($this->resident)->get(route('admin.audit.index'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    });

    it('renders the audit trail view for authorized admin users', function () {
        AuditLog::factory()->count(3)->create();

        $response = actingAs($this->admin)->get(route('admin.audit.index'));

        $response->assertOk()
            ->assertViewIs('features.audit.index')
            ->assertViewHas(['logs', 'metrics', 'modules', 'actions']);
    });

    it('returns json payload for api requests with filters', function () {
        AuditLog::factory()->create([
            'action' => 'user.create',
            'module' => 'Administration',
            'description' => 'Test event user creation',
        ]);

        AuditLog::factory()->create([
            'action' => 'auth.admin_login',
            'module' => 'Authentication',
            'description' => 'Test login event',
        ]);

        $response = actingAs($this->admin)->getJson(route('api.audit-logs.index', ['module' => 'Administration']));

        $response->assertOk()
            ->assertJsonPath('success', true);

        expect($response->json('logs.data'))->toHaveCount(1)
            ->and($response->json('logs.data.0.module'))->toBe('Administration');
    });

    it('creates an audit log when an admin creates a new user', function () {
        $payload = [
            'name' => 'Carlos Mendoza',
            'username' => 'carlos_m',
            'email' => 'carlos@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => User::ROLE_STAFF,
            'mobile_number' => '09171234567',
            'house_no' => 'Blk 1 Lot 5',
            'street_name' => 'Nayon Road',
            'is_active' => true,
        ];

        actingAs($this->admin)->postJson(route('api.users.store'), $payload)
            ->assertCreated();

        assertDatabaseHas('audit_logs', [
            'action' => 'user.create',
            'module' => 'Administration',
            'user_id' => $this->admin->id,
        ]);

        $log = AuditLog::where('action', 'user.create')->latest('id')->first();
        expect($log)->not->toBeNull()
            ->and($log->new_values)->toHaveKey('email', 'carlos@example.com')
            ->and($log->new_values)->not->toHaveKey('password');
    });

    it('creates an audit log when an admin updates a user', function () {
        $targetUser = User::factory()->create([
            'name' => 'Initial Name',
            'username' => 'initial_user',
            'role' => User::ROLE_RESIDENT,
            'house_no' => 'Blk 2 Lot 1',
            'street_name' => 'Sampaguita St',
            'residency_type' => 'homeowner',
            'is_active' => true,
        ]);

        $payload = [
            'name' => 'Updated Name',
            'username' => 'initial_user',
            'email' => $targetUser->email,
            'role' => User::ROLE_RESIDENT,
            'house_no' => 'Blk 2 Lot 1',
            'street_name' => 'Sampaguita St',
            'residency_type' => 'homeowner',
            'is_active' => true,
        ];

        actingAs($this->admin)->putJson(route('api.users.update', $targetUser), $payload)
            ->assertOk();

        assertDatabaseHas('audit_logs', [
            'action' => 'user.update',
            'module' => 'Administration',
            'auditable_id' => $targetUser->id,
        ]);

        $log = AuditLog::where('action', 'user.update')->latest('id')->first();
        expect($log->old_values['name'])->toBe('Initial Name')
            ->and($log->new_values['name'])->toBe('Updated Name');
    });

    it('creates an audit log when an admin toggles a user status', function () {
        $targetUser = User::factory()->create([
            'is_active' => true,
        ]);

        actingAs($this->admin)->patchJson(route('api.users.toggle-status', $targetUser))
            ->assertOk();

        assertDatabaseHas('audit_logs', [
            'action' => 'user.status_toggle',
            'auditable_id' => $targetUser->id,
        ]);
    });

    it('creates an audit log when an admin deletes a user', function () {
        $targetUser = User::factory()->create([
            'name' => 'To Be Removed',
        ]);

        actingAs($this->admin)->deleteJson(route('api.users.destroy', $targetUser))
            ->assertOk();

        assertDatabaseHas('audit_logs', [
            'action' => 'user.delete',
            'module' => 'Administration',
        ]);
    });

    it('creates an audit log when a role is created and permissions synced', function () {
        $perm1 = Permission::create([
            'name' => 'test.permission_one',
            'display_name' => 'Permission One',
            'module' => 'Testing',
        ]);

        $response = actingAs($this->admin)->postJson(route('api.roles.store'), [
            'name' => 'inspector',
            'display_name' => 'Quality Inspector',
            'description' => 'Inspects community assets.',
            'permissions' => [$perm1->id],
        ]);

        $response->assertCreated();

        assertDatabaseHas('audit_logs', [
            'action' => 'role.create',
            'module' => 'Administration',
        ]);

        $role = Role::where('name', 'inspector')->firstOrFail();

        actingAs($this->admin)->postJson(route('api.roles.permissions.sync', $role), [
            'permissions' => [],
        ])->assertOk();

        assertDatabaseHas('audit_logs', [
            'action' => 'role.permissions_sync',
            'auditable_id' => $role->id,
        ]);
    });

    it('creates an audit log when an admin logs in and logs out', function () {
        $response = post(route('admin.login.submit'), [
            'login' => $this->admin->username,
            'password' => 'Password123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        assertDatabaseHas('audit_logs', [
            'action' => 'auth.admin_login',
            'module' => 'Authentication',
            'user_id' => $this->admin->id,
        ]);

        actingAs($this->admin)->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        assertDatabaseHas('audit_logs', [
            'action' => 'auth.admin_logout',
            'module' => 'Authentication',
            'user_id' => $this->admin->id,
        ]);
    });

    it('filters audit logs accurately across local calendar date ranges', function () {
        // Create an audit log simulating Manila daytime (stored in UTC as previous day or current day)
        $log = AuditLog::factory()->create([
            'action' => 'auth.admin_login',
            'module' => 'Authentication',
            'created_at' => Carbon::parse('2026-10-10 07:50:00', 'Asia/Manila')->setTimezone('UTC'),
        ]);

        $response = actingAs($this->admin)->getJson(route('api.audit-logs.index', [
            'date_from' => '2026-10-10',
            'date_to' => '2026-10-10',
        ]));

        $response->assertOk()
            ->assertJsonPath('success', true);

        $logIds = collect($response->json('logs.data'))->pluck('id')->all();
        expect($logIds)->toContain($log->id);
    });
});
