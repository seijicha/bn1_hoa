<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;
use function Pest\Laravel\post;

describe('AdminAuthController', function () {
    beforeEach(function () {
        // Create an active admin user
        $this->admin = User::factory()->create([
            'name' => 'System Admin',
            'username' => 'superadmin',
            'email' => 'admin@bagongnayon1hoa.org',
            'password' => Hash::make('SecretAdmin123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        // Create an active staff user
        $this->staff = User::factory()->create([
            'name' => 'Secretariat Staff',
            'username' => 'staff1',
            'email' => 'staff@bagongnayon1hoa.org',
            'password' => Hash::make('SecretStaff123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        // Create a regular resident user
        $this->resident = User::factory()->create([
            'name' => 'Juan Resident',
            'username' => 'juanresident',
            'email' => 'resident@bagongnayon1hoa.org',
            'password' => Hash::make('ResidentPass123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('renders the dedicated executive admin login page for guests without shell components', function () {
        $response = get(route('admin.login'));

        $response->assertOk()
            ->assertViewIs('features.auth.login.index')
            ->assertSee('Welcome!')
            ->assertSee('Username or Official Email')
            ->assertSee('Password')
            ->assertSee('Remember me')
            ->assertSee('Sign In')
            ->assertDontSee('data-public-navbar', false)
            ->assertDontSee('data-public-footer', false)
            ->assertDontSee('data-admin-topbar', false)
            ->assertDontSee('data-admin-sidebar', false)
            ->assertDontSee('aria-label="Main Navigation"', false);
    });

    it('redirects already authenticated admin from login to dashboard', function () {
        $response = actingAs($this->admin)->get(route('admin.login'));

        $response->assertRedirect(route('admin.dashboard'));
    });

    it('authenticates admin with valid email credentials and redirects to dashboard', function () {
        $response = post(route('admin.login.submit'), [
            'login' => 'admin@bagongnayon1hoa.org',
            'password' => 'SecretAdmin123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        expect(Auth::check())->toBeTrue()
            ->and(Auth::user()->id)->toBe($this->admin->id);
    });

    it('authenticates admin with valid username credentials', function () {
        $response = post(route('admin.login.submit'), [
            'login' => 'superadmin',
            'password' => 'SecretAdmin123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        expect(Auth::check())->toBeTrue()
            ->and(Auth::user()->id)->toBe($this->admin->id);
    });

    it('authenticates staff user and allows access to admin dashboard', function () {
        $response = post(route('admin.login.submit'), [
            'login' => 'staff1',
            'password' => 'SecretStaff123!',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        expect(Auth::check())->toBeTrue()
            ->and(Auth::user()->id)->toBe($this->staff->id);
    });

    it('denies login and shows validation error on invalid password', function () {
        $response = post(route('admin.login.submit'), [
            'login' => 'admin@bagongnayon1hoa.org',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertSessionHasErrors(['login']);
        expect(Auth::check())->toBeFalse();
    });

    it('denies login to resident accounts attempting to use admin login', function () {
        $response = post(route('admin.login.submit'), [
            'login' => 'resident@bagongnayon1hoa.org',
            'password' => 'ResidentPass123!',
        ]);

        $response->assertSessionHasErrors(['login']);
        expect(Auth::check())->toBeFalse();
    });

    it('denies login to inactive admin accounts', function () {
        $inactiveAdmin = User::factory()->create([
            'email' => 'inactive@bagongnayon1hoa.org',
            'password' => Hash::make('SecretAdmin123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => false,
        ]);

        $response = post(route('admin.login.submit'), [
            'login' => 'inactive@bagongnayon1hoa.org',
            'password' => 'SecretAdmin123!',
        ]);

        $response->assertSessionHasErrors(['login']);
        expect(Auth::check())->toBeFalse();
    });

    it('redirects unauthenticated guest from admin dashboard to admin login', function () {
        $response = get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    });

    it('blocks authenticated resident from accessing admin dashboard and redirects to admin login', function () {
        $response = actingAs($this->resident)->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    });

    it('allows authenticated admin to view dashboard', function () {
        $response = actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewIs('features.dashboard.index');
    });

    it('logs out the admin user and redirects to admin login', function () {
        $response = actingAs($this->admin)->post(route('admin.logout'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('info');
        expect(Auth::check())->toBeFalse();
    });
});

it('renders retained sign-in input safely with field errors and the shared runtime', function () {
    $errors = (new ViewErrorBag)->put('default', new MessageBag(['login' => 'Check your username or email.']));
    $response = $this->withSession(['errors' => $errors, '_old_input' => ['login' => '<script>identifier()</script>', 'remember' => '1']])
        ->get(route('admin.login'));
    $response->assertOk()->assertSee('Check your username or email.')->assertSee('&lt;script&gt;identifier()&lt;/script&gt;', false)
        ->assertDontSee('<script>identifier()</script>', false)->assertSee('window.livewireScriptConfig', false)
        ->assertSee('data-ui-modal', false)->assertSee('autocomplete="current-password"', false);
});
