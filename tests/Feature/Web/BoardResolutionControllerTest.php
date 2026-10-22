<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

describe('BoardResolutionController Web View Tests', function () {
    beforeEach(function () {
        $this->permission = Permission::updateOrCreate(
            ['name' => 'governance.resolutions'],
            [
                'display_name' => 'Board Resolutions & Minutes',
                'module' => 'Governance',
                'description' => 'Publish official HOA board resolutions, assembly meeting minutes, and bylaws.',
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
            'name' => 'Admin Officer',
            'username' => 'admin_res_test',
            'email' => 'admin_res_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Staff Secretary',
            'username' => 'staff_res_test',
            'email' => 'staff_res_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Resident Web Test',
            'username' => 'resident_res_test',
            'email' => 'resident_res_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('renders consistent pagination even when no resolutions match the current filters', function (?string $perPage, int $expectedPageSize) {
        actingAs($this->admin)
            ->get(route('admin.resolutions.index', ['q' => 'No matching pagination records', 'per_page' => $perPage]))
            ->assertViewHas('resolutions', fn ($paginator) => $paginator->total() === 0 && $paginator->perPage() === $expectedPageSize)
            ->assertSee('data-pagination', false)
            ->assertSee('name="pagination_per_page"', false)
            ->assertSee('<option value="'.$expectedPageSize.'" selected>', false);
    })->with([
        'default' => [null, 15],
        'ten rows' => ['10', 10],
        'fifteen rows' => ['15', 15],
        'twenty-five rows' => ['25', 25],
        'fifty rows' => ['50', 50],
        'one hundred rows' => ['100', 100],
        'zero' => ['0', 15],
        'negative' => ['-1', 15],
        'unsupported' => ['999', 15],
        'non-numeric' => ['invalid', 15],
    ]);

    it('redirects unauthenticated guest to admin login page', function () {
        get(route('admin.resolutions.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('forbids unauthorized resident from viewing governance resolutions console', function () {
        actingAs($this->resident)
            ->get(route('admin.resolutions.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('renders board resolutions management view for authorized administrator', function () {
        actingAs($this->admin)
            ->get(route('admin.resolutions.index'))
            ->assertOk()
            ->assertViewIs('features.resolutions.index')
            ->assertSee('Board Resolutions &amp; Minutes', false)
            ->assertSee('Draft Resolution', false)
            ->assertSee('Total Resolutions', false)
            ->assertSee('Approved &amp; Enacted', false);
    });

    it('renders board resolutions management view for authorized staff', function () {
        actingAs($this->staff)
            ->get(route('admin.resolutions.index'))
            ->assertOk()
            ->assertViewIs('features.resolutions.index')
            ->assertSee('Board Resolutions &amp; Minutes', false);
    });
});
