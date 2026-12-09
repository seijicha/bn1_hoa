<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Laravel\Socialite\Facades\Socialite;

use function Pest\Laravel\get;

function mockGoogleUser(string $id, string $email, string $name = 'Google Member', ?string $avatar = null): void
{
    $socialiteUser = Mockery::mock(SocialiteUserContract::class);
    $socialiteUser->shouldReceive('getId')->andReturn($id);
    $socialiteUser->shouldReceive('getEmail')->andReturn($email);
    $socialiteUser->shouldReceive('getName')->andReturn($name);
    $socialiteUser->shouldReceive('getAvatar')->andReturn($avatar);

    Socialite::shouldReceive('driver')
        ->with('google')
        ->andReturnSelf();
    Socialite::shouldReceive('user')
        ->andReturn($socialiteUser);
}

describe('GoogleAuthController', function () {
    beforeEach(function () {
        config([
            'services.google.client_id' => 'test-google-client-id',
            'services.google.client_secret' => 'test-google-client-secret',
            'services.google.redirect' => 'http://localhost:8000/auth/google/callback',
        ]);
    });

    it('renders Continue with Google buttons on resident and admin sign-in pages', function () {
        get(route('login'))
            ->assertOk()
            ->assertSee('Continue with Google')
            ->assertSee(route('auth.google.redirect', ['portal' => 'resident']));

        get(route('admin.login'))
            ->assertOk()
            ->assertSee('Continue with Google')
            ->assertSee(route('auth.google.redirect', ['portal' => 'admin']));
    });

    it('gracefully redirects back with an error when Google OAuth credentials are not configured', function () {
        config(['services.google.client_id' => null, 'services.google.client_secret' => null]);

        get(route('auth.google.redirect', ['portal' => 'resident']))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        get(route('auth.google.redirect', ['portal' => 'admin']))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    });

    it('authenticates an active resident with their personal Gmail and links google_id', function () {
        $resident = User::factory()->create([
            'name' => 'Ana Reyes',
            'email' => 'ana.reyes@gmail.com',
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        mockGoogleUser('google-sub-101', 'ana.reyes@gmail.com', 'Ana Reyes', 'https://example.test/avatar.jpg');

        $response = $this->withSession(['google_auth_portal' => 'resident'])
            ->get(route('auth.google.callback'));

        $response->assertRedirect(route('portal.dashboard'))
            ->assertSessionHas('success');

        expect(Auth::check())->toBeTrue()
            ->and(Auth::id())->toBe($resident->id)
            ->and($resident->fresh()->google_id)->toBe('google-sub-101');
    });

    it('blocks an inactive resident signing in with Google', function () {
        User::factory()->create([
            'email' => 'pending.resident@gmail.com',
            'role' => User::ROLE_RESIDENT,
            'is_active' => false,
        ]);

        mockGoogleUser('google-sub-102', 'pending.resident@gmail.com', 'Pending Resident');

        $response = $this->withSession(['google_auth_portal' => 'resident'])
            ->get(route('auth.google.callback'));

        $response->assertRedirect(route('login'))
            ->assertSessionHas('error');

        expect(Auth::check())->toBeFalse();
    });

    it('redirects an unregistered Gmail on resident sign-in to registration with prefilled input', function () {
        mockGoogleUser('google-sub-103', 'new.neighbor@gmail.com', 'New Neighbor');

        $response = $this->withSession(['google_auth_portal' => 'resident'])
            ->get(route('auth.google.callback'));

        $response->assertRedirect(route('register'))
            ->assertSessionHas('info')
            ->assertSessionHasInput('email', 'new.neighbor@gmail.com')
            ->assertSessionHasInput('name', 'New Neighbor');

        expect(Auth::check())->toBeFalse();
    });

    it('authenticates an active administrator with their personal Gmail', function () {
        $admin = User::factory()->create([
            'name' => 'Board Admin',
            'email' => 'board.admin@gmail.com',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        mockGoogleUser('google-sub-201', 'board.admin@gmail.com', 'Board Admin');

        $this->withSession(['google_auth_portal' => 'admin'])
            ->get(route('auth.google.callback'))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success');

        expect(Auth::id())->toBe($admin->id)
            ->and($admin->fresh()->google_id)->toBe('google-sub-201');
    });

    it('rejects a resident Gmail account attempting admin Google sign-in', function () {
        User::factory()->create([
            'email' => 'regular.resident@gmail.com',
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        mockGoogleUser('google-sub-202', 'regular.resident@gmail.com', 'Regular Resident');

        $this->withSession(['google_auth_portal' => 'admin'])
            ->get(route('auth.google.callback'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');

        expect(Auth::check())->toBeFalse();
    });
});
