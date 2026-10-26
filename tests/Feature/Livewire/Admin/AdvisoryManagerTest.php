<?php

use App\Livewire\Admin\AdvisoryManager;
use App\Models\Advisory;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

function managedAdvisory(array $attributes = []): Advisory
{
    static $sequence = 0;
    $sequence++;

    return Advisory::create(array_replace([
        'reference_code' => 'TEST-'.$sequence, 'slug' => 'test-'.$sequence,
        'title' => 'Water service notice', 'category' => 'maintenance',
        'summary' => 'Water supply maintenance in Bagong Nayon 1.', 'content' => 'Use the alternative supply point.',
        'affected_areas' => 'Camia St.', 'issuing_office' => 'HOA Utilities',
        'status' => 'draft', 'is_pinned' => false, 'is_urgent' => false,
    ], $attributes));
}

it('creates and updates advisories with validated fields Philippine dates and audit events', function () {
    $admin = User::factory()->admin()->create();
    $component = Livewire::actingAs($admin)->test(AdvisoryManager::class)->call('createAdvisory')
        ->set('form.fields.title', 'New community notice')->set('form.fields.summary', 'Water service update')
        ->set('form.fields.content', 'Instructions for residents')->set('form.fields.published_at', '2026-10-24T08:30')
        ->set('form.fields.is_pinned', true)->set('form.fields.is_urgent', true)
        ->set('form.fields.author_id', 999)->call('saveAdvisory')->assertHasNoErrors();
    $notice = Advisory::where('title', 'New community notice')->firstOrFail();
    expect($notice->author_id)->toBe($admin->id);
    expect($notice->published_at->format('Y-m-d H:i'))->toBe('2026-10-24 00:30');
    expect($notice->is_pinned)->toBeTrue();
    expect($notice->is_urgent)->toBeTrue();
    $component->call('editAdvisory', $notice->id)->assertSet('form.fields.published_at', '2026-10-24T08:30')
        ->set('form.fields.title', 'Updated notice')->set('form.fields.status', 'draft')
        ->call('saveAdvisory')->assertHasNoErrors();
    expect($notice->fresh()->title)->toBe('Updated notice');
    expect($notice->fresh()->status)->toBe('draft');
    expect(AuditLog::whereIn('action', ['advisory.create', 'advisory.update'])->count())->toBe(2);
});

it('retains invalid advisory inputs and prevents writes', function () {
    Livewire::actingAs(User::factory()->admin()->create())->test(AdvisoryManager::class)->call('createAdvisory')
        ->set('form.fields.title', 'Incomplete notice')->set('form.fields.category', 'unknown')
        ->set('form.fields.summary', str_repeat('a', 1001))->set('form.fields.published_at', 'not-a-date')
        ->call('saveAdvisory')->assertHasErrors(['form.fields.content', 'form.fields.category', 'form.fields.summary', 'form.fields.published_at'])
        ->assertSet('form.fields.title', 'Incomplete notice');
    expect(Advisory::count())->toBe(0);
});

it('loads current escaped details including drafts without exposing executable HTML', function () {
    $notice = managedAdvisory(['content' => '<script>alert(1)</script>']);
    $notice->update(['title' => 'Fresh title <script>unsafeTitle()</script>']);
    Livewire::actingAs(User::factory()->admin()->create())->test(AdvisoryManager::class)
        ->call('showAdvisory', $notice->id)->assertSee('Fresh title')->assertSee('&lt;script&gt;unsafeTitle()&lt;/script&gt;', false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

it('pins publishes archives drafts and deletes through the audited service', function () {
    $notice = managedAdvisory();
    $component = Livewire::actingAs(User::factory()->admin()->create())->test(AdvisoryManager::class)
        ->call('togglePin', $notice->id)->assertHasNoErrors();
    expect($notice->fresh()->is_pinned)->toBeTrue();
    foreach (['published', 'archived', 'draft'] as $status) {
        $component->call('confirmAdvisoryAction', $notice->id, $status)->call('applyAdvisoryAction')->assertHasNoErrors();
        expect($notice->fresh()->status)->toBe($status);
    }
    expect($notice->fresh()->published_at)->not->toBeNull();
    $component->call('confirmAdvisoryAction', $notice->id, 'delete')->call('applyAdvisoryAction');
    expect(Advisory::find($notice->id))->toBeNull();
    expect(AuditLog::where('action', 'advisory.toggle_pin')->count())->toBe(1);
    expect(AuditLog::where('action', 'advisory.set_status')->count())->toBe(3);
    expect(AuditLog::where('action', 'advisory.delete')->count())->toBe(1);
});

it('combines URL filters and keeps pagination state shareable', function () {
    foreach (range(1, 21) as $number) {
        managedAdvisory(['title' => 'Matching '.$number, 'is_pinned' => true]);
    }
    managedAdvisory(['category' => 'general']);
    Livewire::actingAs(User::factory()->admin()->create())->withQueryParams(['q' => 'Matching', 'status' => 'draft', 'category' => 'maintenance', 'is_pinned' => '1', 'per_page' => 10])
        ->test(AdvisoryManager::class)->assertViewHas('advisories', fn ($items) => $items->total() === 21 && $items->count() === 10)
        ->assertViewHas('advisories', function ($items) {
            parse_str(parse_url($items->nextPageUrl(), PHP_URL_QUERY), $query);

            return $query['q'] === 'Matching' && $query['status'] === 'draft' && $query['category'] === 'maintenance' && $query['is_pinned'] === '1';
        })
        ->call('gotoPage', 2)->set('search', 'Missing records')->assertSet('paginators.page', 1)
        ->assertSee('No advisories match your filters')->call('clearFilters')->assertSet('status', 'all')
        ->set('perPage', 500)->assertSet('perPage', 15);
});

it('rejects unknown advisory actions and missing records', function (string $method, array $parameters) {
    Livewire::actingAs(User::factory()->admin()->create())->test(AdvisoryManager::class)->call($method, ...$parameters)->assertNotFound();
})->with([['showAdvisory', [999]], ['editAdvisory', [999]], ['togglePin', [999]], ['confirmAdvisoryAction', [999, 'unknown']]]);

it('locks selected advisory identifiers and operation intent', function (string $property, mixed $value) {
    Livewire::actingAs(User::factory()->admin()->create())->test(AdvisoryManager::class)->set($property, $value);
})->with([['selectedAdvisoryId', 12], ['pendingAction', 'delete']])->throws(CannotUpdateLockedPropertyException::class);

it('allows permitted staff then denies every action after permission revocation', function () {
    $role = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
    $permission = Permission::create(['name' => 'governance.advisories', 'display_name' => 'Advisories', 'module' => 'Governance']);
    $role->permissions()->attach($permission);
    $component = Livewire::actingAs(User::factory()->staff()->create())->test(AdvisoryManager::class)->call('createAdvisory')->assertOk();
    $role->permissions()->detach();
    $component->call('saveAdvisory')->assertForbidden();
});

it('denies unauthenticated inactive and unauthorized advisory management', function (?string $role, bool $active) {
    if ($role) {
        Livewire::actingAs(User::factory()->create(['role' => $role, 'is_active' => $active]));
    }
    Livewire::test(AdvisoryManager::class)->assertForbidden();
})->with([[null, true], ['resident', true], ['guard', true], ['staff', true], ['admin', false]]);

it('edits legacy advisory HTML as readable paragraphs without changing the record on open', function () {
    $notice = managedAdvisory(['content' => '<p>First &amp; second</p><p>Follow the instructions.</p>']);
    Livewire::actingAs(User::factory()->admin()->create())->test(AdvisoryManager::class)
        ->call('editAdvisory', $notice->id)->assertSet('form.fields.content', "First & second\n\nFollow the instructions.\n\n")
        ->call('showAdvisory', $notice->id)->assertSee('Follow the instructions.');
    expect($notice->fresh()->content)->toBe('<p>First &amp; second</p><p>Follow the instructions.</p>');
});

it('keeps a published advisory visible when its optional date is cleared during editing', function () {
    $notice = managedAdvisory(['status' => 'published', 'published_at' => '2026-10-20 01:00:00']);
    Livewire::actingAs(User::factory()->admin()->create())->test(AdvisoryManager::class)
        ->call('editAdvisory', $notice->id)->set('form.fields.published_at', '')
        ->call('saveAdvisory')->assertHasNoErrors();
    expect($notice->fresh()->published_at->format('Y-m-d H:i'))->toBe('2026-10-20 01:00');
    expect(Advisory::published()->whereKey($notice->id)->exists())->toBeTrue();
});
