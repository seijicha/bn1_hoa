<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

describe('ResidentAuthController', function () {
    beforeEach(function () {
        // Create an approved resident user
        $this->approvedResident = User::factory()->create([
            'name' => 'Approved Resident',
            'username' => 'approved_resident',
            'email' => 'approved@bagongnayon1hoa.org',
            'password' => Hash::make('ResidentSecret123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        // Create a pending/inactive resident user
        $this->pendingResident = User::factory()->create([
            'name' => 'Pending Resident',
            'username' => 'pending_resident',
            'email' => 'pending@bagongnayon1hoa.org',
            'password' => Hash::make('ResidentSecret123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => false,
        ]);
    });

    it('renders the resident login page for guests with no initial prefilled values', function () {
        $response = get(route('login'));

        $response->assertOk()
            ->assertViewIs('public.auth.login.index')
            ->assertSee('Resident Sign In')
            ->assertSee('Username or Email Address')
            ->assertSee('Password')
            ->assertSee('Sign In')
            ->assertSee('Online password reset is not available.')
            ->assertSee('Show password')
            ->assertSee(route('login.submit'))
            ->assertSee(route('register'))
            ->assertDontSee('admin.login')
            ->assertDontSee('Admin Sign In')
            ->assertDontSee('value="admin"', false)
            ->assertDontSee('value="Password123!"', false);
    });

    it('renders the resident registration page for guests', function () {
        $response = get(route('register'));

        $response->assertOk()
            ->assertViewIs('public.auth.register.index')
            ->assertSee('Resident Registration')
            ->assertSee('Access becomes available after your residency details are approved.')
            ->assertSee('House no. / Block and lot')
            ->assertSee('Street name')
            ->assertSee('Residency type')
            ->assertSee('Submit Registration')
            ->assertDontSee('admin.login')
            ->assertDontSee('Admin Sign In');
    });

    it('registers a new resident user as inactive pending admin approval', function () {
        $response = post(route('register.submit'), [
            'name' => 'Maria Santos',
            'username' => 'mariasantos',
            'email' => 'maria@example.com',
            'mobile_number' => '09171234567',
            'house_no' => '85',
            'street_name' => 'Ilang-Ilang St.',
            'residency_type' => 'homeowner',
            'emergency_contact_name' => 'Pedro Santos',
            'emergency_contact_phone' => '09171112233',
            'move_in_date' => '2023-01-15',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHas('success');

        assertDatabaseHas('users', [
            'username' => 'mariasantos',
            'email' => 'maria@example.com',
            'house_no' => '85',
            'street_name' => 'Ilang-Ilang St.',
            'residency_type' => 'homeowner',
            'role' => User::ROLE_RESIDENT,
            'is_active' => false,
        ]);
    });

    it('denies login to unapproved/inactive resident accounts', function () {
        $response = post(route('login.submit'), [
            'login' => 'pending_resident',
            'password' => 'ResidentSecret123!',
        ]);

        $response->assertSessionHasErrors(['login']);
        expect(Auth::check())->toBeFalse();
    });

    it('authenticates active approved resident with valid credentials', function () {
        $response = post(route('login.submit'), [
            'login' => 'approved_resident',
            'password' => 'ResidentSecret123!',
        ]);

        $response->assertRedirect(route('public.landing'));
        expect(Auth::check())->toBeTrue()
            ->and(Auth::user()->id)->toBe($this->approvedResident->id);
    });

    it('allows resident to log out', function () {
        $response = actingAs($this->approvedResident)->post(route('logout'));

        $response->assertRedirect(route('login'))
            ->assertSessionHas('info');
        expect(Auth::check())->toBeFalse();
    });
});
