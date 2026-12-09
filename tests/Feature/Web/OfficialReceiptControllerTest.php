<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Models\OfficialReceipt;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

describe('OfficialReceipt Web View & Authorization Tests', function () {
    beforeEach(function () {
        $this->permission = Permission::updateOrCreate(
            ['name' => 'finance.receipts'],
            [
                'display_name' => 'Official Receipts (OR) Issuance',
                'module' => 'Finance',
                'description' => 'Generate, print, and void official HOA payment receipts.',
            ]
        );

        $adminRole = Role::updateOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
        $adminRole->permissions()->sync([$this->permission->id]);

        $this->staffRole = Role::updateOrCreate(['name' => 'staff'], ['display_name' => 'HOA Staff']);
        $this->staffRole->permissions()->sync([$this->permission->id]);

        Role::updateOrCreate(['name' => 'resident'], ['display_name' => 'Resident']);

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated users to the admin login page', function () {
        get(route('admin.receipts.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('redirects resident users without administrative privileges to admin login', function () {
        actingAs($this->resident)
            ->get(route('admin.receipts.index'))
            ->assertRedirect(route('admin.login'));
    });

    it('blocks staff without finance.receipts permission with 403 Forbidden', function () {
        $this->staffRole->permissions()->detach();

        actingAs($this->staff)
            ->get(route('admin.receipts.index'))
            ->assertForbidden();
    });

    it('allows staff with finance.receipts permission to view the official receipts management page', function () {
        $response = actingAs($this->staff)
            ->get(route('admin.receipts.index'));

        $response->assertOk()
            ->assertSee('Official Receipts (OR)')
            ->assertSee('Issue Official Receipt');
    });

    it('allows superadmin to view the official receipts management page', function () {
        actingAs($this->admin)
            ->get(route('admin.receipts.index'))
            ->assertOk()
            ->assertSee('Official Receipts (OR)');
    });
});

test('renders unified pagination controls cleanly on empty, single-page, custom per_page, and fallback page sizes', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    $this->actingAs($admin)
        ->get(route('admin.receipts.index'))
        ->assertOk()
        ->assertSeeHtml('data-pagination')
        ->assertSeeHtml('data-livewire-pagination')
        ->assertSeeHtml('name="pagination_per_page"')
        ->assertSeeHtml('wire:model.live="perPage"');

    OfficialReceipt::factory()->count(20)->create([
        'issued_by' => $admin->id,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.receipts.index', ['per_page' => 25]))
        ->assertOk()
        ->assertSeeTextInOrder(['Showing', '1', 'to', '20', 'of', '20', 'results'])
        ->assertDontSeeHtml('gotoPage(2');

    $this->actingAs($admin)
        ->get(route('admin.receipts.index', ['per_page' => 999]))
        ->assertOk()
        ->assertSeeTextInOrder(['Showing', '1', 'to', '15', 'of', '20', 'results'])
        ->assertSeeHtml('gotoPage(2');
});
