<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

describe('ResidentPortalController & EnsureUserIsResident Middleware', function () {
    beforeEach(function () {
        $this->resident = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        $this->inactiveResident = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'is_active' => false,
        ]);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    });

    it('redirects guests to resident login for all portal routes', function (string $routeName) {
        get(route($routeName))->assertRedirect(route('login'));
    })->with([
        'portal.dashboard',
        'portal.receipts.index',
        'portal.reservations.index',
        'portal.profile.index',
    ]);

    it('redirects administrators away from the resident portal to resident login instead of the admin dashboard', function (string $routeName) {
        actingAs($this->admin)
            ->get(route($routeName))
            ->assertRedirect(route('login'))
            ->assertSessionHas('info');
    })->with([
        'portal.dashboard',
        'portal.receipts.index',
        'portal.reservations.index',
        'portal.profile.index',
    ]);

    it('allows signed-in administrators to view the resident login page directly', function () {
        actingAs($this->admin)
            ->get(route('login'))
            ->assertOk()
            ->assertViewIs('public.auth.login.index');
    });

    it('logs out deactivated residents and redirects them to login', function () {
        actingAs($this->inactiveResident)
            ->get(route('portal.dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');

        expect(Auth::check())->toBeFalse();
    });

    it('renders all four Tier 1 resident portal modules for active residents', function () {
        actingAs($this->resident)
            ->get(route('portal.dashboard'))
            ->assertOk()
            ->assertViewIs('portal.dashboard.index')
            ->assertSee("Welcome back, {$this->resident->name}");

        actingAs($this->resident)
            ->get(route('portal.receipts.index'))
            ->assertOk()
            ->assertViewIs('portal.receipts.index')
            ->assertSee('My Official Receipts');

        actingAs($this->resident)
            ->get(route('portal.reservations.index'))
            ->assertOk()
            ->assertViewIs('portal.reservations.index')
            ->assertSee('Facility Reservations');

        actingAs($this->resident)
            ->get(route('portal.profile.index'))
            ->assertOk()
            ->assertViewIs('portal.profile.index')
            ->assertSee('My Profile &amp; Residency Verification', false);
    });
});
