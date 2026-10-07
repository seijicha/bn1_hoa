<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;

describe('UserController', function () {
    beforeEach(function () {
        $this->admin = User::factory()->create([
            'name' => 'System Administrator',
            'username' => 'admin_test',
            'email' => 'admin_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Secretariat Staff',
            'username' => 'staff_test',
            'email' => 'staff_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Juan Dela Cruz',
            'username' => 'resident_test',
            'email' => 'resident_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated guest visitors to admin login', function () {
        $response = get(route('admin.users.index'));

        $response->assertRedirect(route('admin.login'));
    });

    it('blocks resident users from accessing user management', function () {
        $response = actingAs($this->resident)->get(route('admin.users.index'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    });

    it('renders the user management list for authenticated admin users', function () {
        $response = actingAs($this->admin)->get(route('admin.users.index'));

        $response->assertOk()
            ->assertViewIs('admin.users.index')
            ->assertViewHas('users')
            ->assertViewHas('metrics')
            ->assertSee('System Administrator')
            ->assertSee('Juan Dela Cruz');
    });

    it('filters users by search query, role, and active status', function () {
        $response = actingAs($this->admin)->get(route('admin.users.index', [
            'q' => 'Juan',
            'role' => User::ROLE_RESIDENT,
            'status' => 'active',
        ]));

        $response->assertOk()
            ->assertSee('Juan Dela Cruz')
            ->assertDontSee('Secretariat Staff');
    });

    it('supports custom per-page pagination parameter', function () {
        User::factory()->count(25)->create(['role' => User::ROLE_RESIDENT]);

        $response = actingAs($this->admin)->get(route('admin.users.index', [
            'per_page' => 25,
        ]));

        $response->assertOk();
        expect($response->viewData('users')->perPage())->toBe(25);
    });

    it('allows an administrator to create a new user account', function () {
        $userData = [
            'name' => 'New Officer',
            'username' => 'new_officer',
            'email' => 'officer@bagongnayon1hoa.org',
            'mobile_number' => '09171239999',
            'role' => User::ROLE_GUARD,
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'is_active' => '1',
        ];

        $response = actingAs($this->admin)->post(route('admin.users.store'), $userData);

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        assertDatabaseHas('users', [
            'email' => 'officer@bagongnayon1hoa.org',
            'username' => 'new_officer',
            'role' => User::ROLE_GUARD,
            'is_active' => true,
        ]);
    });

    it('validates required fields, password confirmation, and phone format on user creation', function () {
        $response = actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'mobile_number' => 'invalid-phone-format',
            'role' => 'invalid-role',
            'password' => 'Secret1234!',
            'password_confirmation' => 'Different1234!',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'mobile_number', 'role', 'password']);
    });

    it('returns single user details via json or redirects to index', function () {
        $jsonResponse = actingAs($this->admin)->getJson(route('admin.users.show', $this->resident));
        $jsonResponse->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.name', 'Juan Dela Cruz')
            ->assertJsonPath('user.email', 'resident_test@bagongnayon1hoa.org');

        $webResponse = actingAs($this->admin)->get(route('admin.users.show', $this->resident));
        $webResponse->assertRedirect(route('admin.users.index'));
    });

    it('allows an administrator to update user information', function () {
        $response = actingAs($this->admin)->put(route('admin.users.update', $this->resident), [
            'name' => 'Juan Dela Cruz Updated',
            'username' => 'jdelacruz_mod',
            'email' => 'resident_mod@bagongnayon1hoa.org',
            'mobile_number' => '09181112233',
            'role' => User::ROLE_RESIDENT,
            'residency_type' => 'tenant',
            'house_no' => '555',
            'street_name' => 'Ilang-Ilang St.',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        assertDatabaseHas('users', [
            'id' => $this->resident->id,
            'name' => 'Juan Dela Cruz Updated',
            'username' => 'jdelacruz_mod',
            'email' => 'resident_mod@bagongnayon1hoa.org',
            'residency_type' => 'tenant',
            'house_no' => '555',
        ]);
    });

    it('allows an administrator to toggle active status of another user', function () {
        expect($this->resident->is_active)->toBeTrue();

        $response = actingAs($this->admin)->patch(route('admin.users.toggle-status', $this->resident));

        $response->assertSessionHas('success');
        expect($this->resident->fresh()->is_active)->toBeFalse();

        // Toggle back to active
        $response2 = actingAs($this->admin)->patch(route('admin.users.toggle-status', $this->resident));

        $response2->assertSessionHas('success');
        expect($this->resident->fresh()->is_active)->toBeTrue();
    });

    it('prevents an administrator from deactivating their own account', function () {
        $response = actingAs($this->admin)->patch(route('admin.users.toggle-status', $this->admin));

        $response->assertSessionHas('error');
        expect($this->admin->fresh()->is_active)->toBeTrue();
    });

    it('allows an administrator to reset a user password', function () {
        $response = actingAs($this->admin)->post(route('admin.users.reset-password', $this->resident), [
            'password' => 'NewCustomPass123!',
        ]);

        $response->assertSessionHas('success');

        $updatedResident = $this->resident->fresh();
        expect(Hash::check('NewCustomPass123!', $updatedResident->password))->toBeTrue();
    });

    it('allows an administrator to delete another user account', function () {
        $targetUser = User::factory()->create([
            'name' => 'Temporary Account',
            'email' => 'temp_del@bagongnayon1hoa.org',
            'role' => User::ROLE_RESIDENT,
        ]);

        $response = actingAs($this->admin)->delete(route('admin.users.destroy', $targetUser));

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success');

        assertDatabaseMissing('users', [
            'id' => $targetUser->id,
        ]);
    });

    it('prevents an administrator from deleting their own account', function () {
        $response = actingAs($this->admin)->delete(route('admin.users.destroy', $this->admin));

        $response->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('error');

        assertDatabaseHas('users', [
            'id' => $this->admin->id,
        ]);
    });
});
