<?php

use App\Models\Permission;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Schema;

it('renders the authorized dashboard without retired governance navigation', function () {
    $this->actingAs(User::factory()->admin()->create())->get(route('admin.dashboard'))
        ->assertOk()->assertSeeLivewire('admin.dashboard-overview')->assertDontSee('Board Resolutions');
});

it('does not expose retired module web or mutation routes', function () {
    $this->actingAs(User::factory()->admin()->create())->get('/resolutions')->assertNotFound();
    $this->getJson('/api/resolutions')->assertNotFound();
    $this->postJson('/api/resolutions', [])->assertNotFound();
});

it('fresh seeds the current application without the retired schema or permissions', function () {
    $this->seed(DatabaseSeeder::class);
    expect(Schema::hasTable('board_resolutions'))->toBeFalse();
    expect(Permission::where('name', 'governance.resolutions')->exists())->toBeFalse();
    expect(User::residents()->count())->toBeGreaterThan(0);
});
