<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

describe('AdminDashboardController', function () {
    beforeEach(function () {
        $this->admin = User::factory()->create([
            'name' => 'System Administrator',
            'username' => 'admin',
            'email' => 'admin@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Secretariat Staff',
            'username' => 'staff',
            'email' => 'staff@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Juan Dela Cruz',
            'username' => 'resident',
            'email' => 'resident@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated guest visitors to admin login', function () {
        $response = get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    });

    it('blocks resident users from accessing the admin dashboard', function () {
        $response = actingAs($this->resident)->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    });

    it('renders the dashboard for authenticated admin users', function () {
        $response = actingAs($this->admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewIs('features.dashboard.index');
    });

    it('allows staff members to access the dashboard', function () {
        $response = actingAs($this->staff)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewIs('features.dashboard.index');
    });
});
