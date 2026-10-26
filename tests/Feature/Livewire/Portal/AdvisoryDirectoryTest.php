<?php

use App\Livewire\Portal\AdvisoryDirectory;
use App\Models\Advisory;
use Database\Seeders\AdvisorySeeder;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

beforeEach(function () {
    $this->seed(AdvisorySeeder::class);
    $this->water = Advisory::where('reference_code', 'adv-2026-041')->firstOrFail();
    $this->security = Advisory::where('reference_code', 'adv-2026-040')->firstOrFail();
});

it('combines keyword and category filters over published notices', function () {
    Livewire::test(AdvisoryDirectory::class)
        ->set('search', 'water')
        ->assertSee($this->water->title)
        ->assertDontSee($this->security->title)
        ->set('category', 'security')
        ->assertSee('No advisories match your search')
        ->set('search', '')
        ->assertSee($this->security->title)
        ->assertDontSee($this->water->title);
});

it('loads keyword and category from shareable query parameters', function () {
    Livewire::withQueryParams(['q' => 'water', 'category' => 'emergency'])
        ->test(AdvisoryDirectory::class)
        ->assertSet('search', 'water')
        ->assertSet('category', 'emergency')
        ->assertSee($this->water->title)
        ->assertDontSee($this->security->title);
});

it('falls back to all notices for an unknown category', function () {
    Livewire::test(AdvisoryDirectory::class)
        ->set('category', 'unknown-category')
        ->assertSee($this->water->title)
        ->assertSee($this->security->title);
});

it('opens published advisory details with readable escaped content', function () {
    $this->water->update(['content' => '<p>First &amp; second</p><p>Details &lt;img src=x onerror=alert(1)&gt;</p>']);

    Livewire::test(AdvisoryDirectory::class)
        ->call('showAdvisory', $this->water->id)
        ->assertSet('selectedAdvisoryId', $this->water->id)
        ->assertDispatched('ui-modal-open', id: 'advisoryDetailsModal')
        ->assertSee('First & second')
        ->assertSee('Details <img src=x onerror=alert(1)>')
        ->assertDontSee('<img src=x onerror=alert(1)>', false);
});

it('rejects details for notices outside the published scope', function ($status, $publishedAt) {
    $this->water->update(['status' => $status, 'published_at' => $publishedAt]);

    Livewire::test(AdvisoryDirectory::class)
        ->assertDontSee($this->water->title)
        ->call('showAdvisory', $this->water->id)
        ->assertNotFound();
})->with([
    'draft' => ['draft', now()],
    'archived' => ['archived', now()],
    'missing publication date' => ['published', null],
]);

it('does not allow direct client updates to the selected notice identifier', function () {
    Livewire::test(AdvisoryDirectory::class)->set('selectedAdvisoryId', $this->water->id);
})->throws(CannotUpdateLockedPropertyException::class);
