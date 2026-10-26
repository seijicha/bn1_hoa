<?php

use App\Livewire\Admin\AuditDirectory;
use App\Models\AuditLog;
use App\Models\User;
use Livewire\Livewire;

it('combines audit filters and uses Philippine date boundaries', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    AuditLog::factory()->create(['module' => 'Administration', 'action' => 'user.create', 'description' => 'Created Maria account', 'created_at' => '2026-10-22 16:30:00']);
    AuditLog::factory()->create(['module' => 'Administration', 'action' => 'user.create', 'description' => 'Previous day account', 'created_at' => '2026-10-22 15:30:00']);
    AuditLog::factory()->create(['module' => 'Authentication', 'action' => 'auth.login', 'description' => 'Different module', 'created_at' => '2026-10-22 16:30:00']);

    Livewire::actingAs($admin)->withQueryParams(['module' => 'Administration', 'action' => 'user.create', 'date_from' => '2026-10-23', 'date_to' => '2026-10-23'])
        ->test(AuditDirectory::class)
        ->assertSee('Created Maria account')
        ->assertDontSee('Previous day account')
        ->assertDontSee('Different module')
        ->set('search', 'absent account')
        ->assertSee('No audit events found')
        ->call('clearFilters')
        ->assertSee('Previous day account');
});

it('shows invalid date errors without parsing unsafe dates', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    Livewire::actingAs($admin)->test(AuditDirectory::class)
        ->set('dateFrom', 'not-a-date')
        ->assertHasErrors('dateFrom')
        ->set('dateFrom', '2026-10-23')
        ->set('dateTo', '2026-10-22')
        ->assertHasErrors('dateTo')
        ->call('clearFilters')
        ->assertHasNoErrors();
});

it('renders validation feedback for a malformed date in the initial page URL', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    $this->actingAs($admin)->get(route('admin.audit.index', ['date_from' => 'not-a-date']))
        ->assertOk()
        ->assertSee('Choose a valid date range to apply the date filter.');
});

it('resets pagination on filters and enforces supported page sizes', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    AuditLog::factory()->count(21)->create();

    Livewire::actingAs($admin)->withQueryParams(['per_page' => 10])->test(AuditDirectory::class)
        ->assertViewHas('logs', fn ($logs) => $logs->count() === 10)
        ->call('gotoPage', 2)
        ->assertSet('paginators.page', 2)
        ->set('module', 'Administration')
        ->assertSet('paginators.page', 1)
        ->set('perPage', 999)
        ->assertSet('perPage', 15)
        ->assertSee('wire:model.live="perPage"', false);
});

it('escapes audit descriptions and reports missing IP addresses truthfully', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    AuditLog::factory()->create(['description' => '<img src=x onerror=alert(1)>', 'ip_address' => null]);

    Livewire::actingAs($admin)->test(AuditDirectory::class)
        ->assertSee('Not recorded')
        ->assertDontSee('<img src=x onerror=alert(1)>', false);
});

it('denies audit access to unauthenticated inactive and unprivileged actors', function (?string $role, bool $active) {
    if ($role) {
        Livewire::actingAs(User::factory()->create(['role' => $role, 'is_active' => $active]));
    }
    Livewire::test(AuditDirectory::class)->assertForbidden();
})->with([[null, true], ['resident', true], ['staff', true], ['admin', false]]);
