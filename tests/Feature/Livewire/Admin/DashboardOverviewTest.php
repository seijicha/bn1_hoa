<?php

use App\Livewire\Admin\DashboardOverview;
use App\Models\AccountVerification;
use App\Models\Advisory;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Livewire\Livewire;

function dashboardNotice(array $attributes = []): Advisory
{
    static $sequence = 0;
    $sequence++;

    return Advisory::create(array_replace([
        'reference_code' => 'DASH-'.$sequence, 'slug' => 'dashboard-'.$sequence,
        'title' => 'Published community notice', 'category' => 'general',
        'summary' => 'Community maintenance schedule', 'content' => 'Read the public notice.',
        'affected_areas' => 'Sampaguita St.', 'issuing_office' => 'HOA Administration',
        'status' => 'published', 'published_at' => now(),
    ], $attributes));
}

it('renders actual administrative counts queues notices and audit activity', function () {
    $admin = User::factory()->admin()->create();
    $resident = User::factory()->resident()->create(['name' => 'Resident Queue']);
    User::factory()->resident()->inactive()->create();
    AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()]);
    dashboardNotice();
    dashboardNotice(['status' => 'draft', 'title' => 'Unpublished private notice']);
    AuditLog::factory()->create(['user_id' => $admin->id, 'description' => 'Verified current database activity']);

    Livewire::actingAs($admin)->test(DashboardOverview::class)
        ->assertViewHas('metrics', fn ($items) => array_column($items, 'value') === [2, 1, 1, 1])
        ->assertSee('Resident Queue')->assertSee('Published community notice')->assertSee('Verified current database activity')
        ->assertDontSee('Unpublished private notice')->assertDontSee('₱18,500')->assertDontSee('Record Payment')
        ->assertSee('not available in this workspace yet');
});

it('never sends restricted counts queues or audit activity to an unprivileged staff dashboard', function () {
    $staff = User::factory()->staff()->create(['name' => 'Workspace Staff']);
    User::factory()->resident()->create(['name' => 'Private Resident Identity']);
    AuditLog::factory()->create(['description' => 'Restricted audit description']);
    dashboardNotice();
    dashboardNotice(['status' => 'draft', 'title' => 'Private draft title']);

    Livewire::actingAs($staff)->test(DashboardOverview::class)->assertSee('Staff workspace')
        ->assertViewHas('metrics', fn ($items) => $items === [])
        ->assertViewHas('recentResidents', fn ($items) => $items->isEmpty())
        ->assertViewHas('activity', fn ($items) => $items->isEmpty())
        ->assertSee('Published community notice')->assertDontSee('Private Resident Identity')
        ->assertDontSee('Private draft title')->assertDontSee('Restricted audit description')
        ->assertDontSee('Review applications')->assertDontSee('Open audit trail');
});

it('updates staff panels when permissions are granted and revoked', function () {
    $role = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
    $permission = Permission::create(['name' => 'residents.directory', 'display_name' => 'Residents', 'module' => 'Residents']);
    $role->permissions()->attach($permission);
    $staff = User::factory()->staff()->create();
    User::factory()->resident()->create(['name' => 'Permission-scoped Resident']);
    $component = Livewire::actingAs($staff)->test(DashboardOverview::class)->assertSee('Permission-scoped Resident')->assertSee('Open directory');
    $role->permissions()->detach();
    $component->call('$refresh')->assertDontSee('Permission-scoped Resident')->assertDontSee('Open directory');
});

it('refreshes counts without stale static dashboard figures', function () {
    $component = Livewire::actingAs(User::factory()->admin()->create())->test(DashboardOverview::class)
        ->assertViewHas('metrics', fn ($items) => $items[0]['value'] === 0);
    User::factory()->resident()->create();
    $component->call('$refresh')->assertViewHas('metrics', fn ($items) => $items[0]['value'] === 1);
});

it('bounds queues and activity and escapes stored content', function () {
    $resident = User::factory()->resident()->create(['name' => '<script>resident()</script>']);
    foreach (range(1, 7) as $number) {
        AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()->subDays($number)]);
        AuditLog::factory()->create(['description' => '<script>activity()</script>']);
    }
    $oldest = AccountVerification::orderBy('submitted_at')->first();
    Livewire::actingAs(User::factory()->admin()->create())->test(DashboardOverview::class)
        ->assertViewHas('pendingApplications', fn ($items) => $items->count() === 5 && $items->first()->id === $oldest->id)
        ->assertViewHas('activity', fn ($items) => $items->count() === 5)
        ->assertSee('&lt;script&gt;resident()&lt;/script&gt;', false)->assertDontSee('<script>resident()</script>', false)
        ->assertDontSee('<script>activity()</script>', false);
});

it('shows useful dashboard empty states', function () {
    Livewire::actingAs(User::factory()->admin()->create())->test(DashboardOverview::class)
        ->assertSee('No applications are awaiting review.')->assertSee('No resident accounts have been registered.')
        ->assertSee('No community advisories are published yet.')->assertSee('No system activity has been recorded yet.');
});

it('denies dashboard refresh after account deactivation', function () {
    $admin = User::factory()->admin()->create();
    $component = Livewire::actingAs($admin)->test(DashboardOverview::class);
    $admin->update(['is_active' => false]);
    $component->call('$refresh')->assertForbidden();
});

it('denies guests residents guards and inactive administrative accounts', function (?string $role, bool $active) {
    if ($role) {
        Livewire::actingAs(User::factory()->create(['role' => $role, 'is_active' => $active]));
    }
    Livewire::test(DashboardOverview::class)->assertForbidden();
})->with([[null, true], ['resident', true], ['guard', true], ['admin', false]]);

it('orders recent activity by its recorded time rather than insertion order', function () {
    $admin = User::factory()->admin()->create();
    $recent = AuditLog::factory()->create(['user_id' => $admin->id, 'description' => 'Newest recorded event', 'created_at' => '2026-10-24 01:00:00']);
    AuditLog::factory()->create(['user_id' => $admin->id, 'description' => 'Older inserted event', 'created_at' => '2026-10-20 01:00:00']);
    Livewire::actingAs($admin)->test(DashboardOverview::class)
        ->assertViewHas('activity', fn ($items) => $items->first()->id === $recent->id);
});
