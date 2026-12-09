<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

describe('FacilityReservationController Web View Tests', function () {
    beforeEach(function () {
        $this->permission = Permission::updateOrCreate(
            ['name' => 'facilities.calendar'],
            [
                'display_name' => 'Reservation Calendar',
                'module' => 'Facilities',
                'description' => 'View and manage the community facility reservation calendar and bookings.',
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
            'name' => 'Calendar Officer',
            'username' => 'calendar_web_admin',
            'email' => 'calendar_web_admin@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Resident Web Test',
            'username' => 'resident_calendar_web',
            'email' => 'resident_calendar_web@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated guest to login page', function () {
        get(route('admin.reservations.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('forbids unauthorized resident from viewing admin reservation calendar', function () {
        actingAs($this->resident)
            ->get(route('admin.reservations.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('renders admin reservation calendar view for authorized administrator', function () {
        actingAs($this->admin)
            ->get(route('admin.reservations.index'))
            ->assertOk()
            ->assertViewIs('features.reservations.index')
            ->assertSee('Facility Reservation Calendar')
            ->assertSee('Schedule Reservation', false)
            ->assertSee('Total reservations')
            ->assertSee('Upcoming schedules');
    });

    it('renders pagination even when no reservations match the current filters', function () {
        actingAs($this->admin)
            ->get(route('admin.reservations.index', ['q' => 'Nonexistent reservation query', 'per_page' => 25]))
            ->assertViewHas('reservations', fn ($paginator) => $paginator->total() === 0 && $paginator->perPage() === 25)
            ->assertSee('data-pagination', false)
            ->assertSee('name="pagination_per_page"', false)
            ->assertSee('<option value="25" selected>', false);
    });
});
