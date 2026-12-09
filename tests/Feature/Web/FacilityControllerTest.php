<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

describe('FacilityController Web View Tests', function () {
    beforeEach(function () {
        $this->permission = Permission::updateOrCreate(
            ['name' => 'facilities.manage'],
            [
                'display_name' => 'Facilities & Availability Management',
                'module' => 'Facilities',
                'description' => 'Add and manage community facilities and configure date/time reservation availability.',
            ]
        );

        $adminRole = Role::updateOrCreate(
            ['name' => 'admin'],
            ['display_name' => 'Administrator', 'description' => 'Full access']
        );
        $adminRole->permissions()->sync([$this->permission->id]);

        $staffRole = Role::updateOrCreate(
            ['name' => 'staff'],
            ['display_name' => 'HOA Staff', 'description' => 'Staff access']
        );
        $staffRole->permissions()->sync([$this->permission->id]);

        $this->admin = User::factory()->create([
            'name' => 'Facilities Officer',
            'username' => 'facilities_web_admin',
            'email' => 'facilities_web_admin@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Resident Web Test',
            'username' => 'resident_facilities_web',
            'email' => 'resident_facilities_web@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated guest to login page', function () {
        get(route('admin.facilities.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('forbids unauthorized resident from viewing facilities management', function () {
        actingAs($this->resident)
            ->get(route('admin.facilities.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('renders admin facilities management view for authorized administrator', function () {
        actingAs($this->admin)
            ->get(route('admin.facilities.index'))
            ->assertOk()
            ->assertViewIs('features.facilities.index')
            ->assertSee('Facilities & Reservation Availability')
            ->assertSee('Add Facility', false)
            ->assertSee('Total facilities')
            ->assertSee('Open for reservation');
    });

    it('renders pagination even when no facilities match the current filters', function () {
        actingAs($this->admin)
            ->get(route('admin.facilities.index', ['q' => 'Nonexistent facility query', 'per_page' => 25]))
            ->assertViewHas('facilities', fn ($paginator) => $paginator->total() === 0 && $paginator->perPage() === 25)
            ->assertSee('data-pagination', false)
            ->assertSee('name="pagination_per_page"', false)
            ->assertSee('<option value="25" selected>', false);
    });
});
