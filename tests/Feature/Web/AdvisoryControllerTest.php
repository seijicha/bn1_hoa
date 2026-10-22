<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

describe('AdvisoryController Web View Tests', function () {
    it('renders pagination even when no advisories match the current filters', function () {
        actingAs($this->admin)
            ->get(route('admin.advisories.index', ['q' => 'No matching pagination records', 'per_page' => 25]))
            ->assertViewHas('advisories', fn ($paginator) => $paginator->total() === 0 && $paginator->perPage() === 25)
            ->assertSee('data-pagination', false)
            ->assertSee('name="pagination_per_page"', false)
            ->assertSee('<option value="25" selected>', false);
    });

    beforeEach(function () {
        $this->permission = Permission::updateOrCreate(
            ['name' => 'governance.advisories'],
            [
                'display_name' => 'Public Advisories & Notices',
                'module' => 'Governance',
                'description' => 'Draft and broadcast community advisories and notices.',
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
            'username' => 'admin_web_test',
            'email' => 'admin_web_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Resident Web Test',
            'username' => 'resident_web_test',
            'email' => 'resident_web_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated guest to login page', function () {
        get(route('admin.advisories.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('forbids unauthorized resident from viewing governance advisories', function () {
        actingAs($this->resident)
            ->get(route('admin.advisories.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('renders admin advisories management view for authorized administrator', function () {
        actingAs($this->admin)
            ->get(route('admin.advisories.index'))
            ->assertOk()
            ->assertViewIs('features.advisories.index')
            ->assertSee('Public Advisories & Notices', false)
            ->assertSee('Post Advisory', false)
            ->assertSee('Total Advisories', false)
            ->assertSee('Active Published', false);
    });
});
