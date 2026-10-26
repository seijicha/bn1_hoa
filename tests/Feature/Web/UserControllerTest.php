<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Models\User;

use function Pest\Laravel\actingAs;

it('renders consistent pagination for an empty users table', function (?string $perPage, int $expectedPageSize) {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);

    $response = actingAs($admin)->get(route('admin.users.index', [
        'q' => 'No matching pagination records',
        'per_page' => $perPage,
    ]));

    $response->assertViewHas('users', fn ($paginator) => $paginator->perPage() === $expectedPageSize && $paginator->total() === 0)
        ->assertSee('data-pagination', false)
        ->assertSee('name="pagination_per_page"', false)
        ->assertDontSee('/dist/notify.js', false)
        ->assertSee('window.livewireScriptConfig', false)
        ->assertSee('aria-label="Select number of records per page"', false)
        ->assertSee('<option value="'.$expectedPageSize.'" selected>', false);
})->with([
    'default page size' => [null, 15],
    'custom page size' => ['25', 25],
    'unsupported page size' => ['999', 15],
]);

it('preserves active user filters and page size in pagination links', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);
    User::factory()->count(16)->create([
        'name' => 'Pagination Resident',
        'role' => User::ROLE_RESIDENT,
        'is_active' => true,
    ]);

    $response = actingAs($admin)->get(route('admin.users.index', [
        'q' => 'Pagination Resident',
        'role' => User::ROLE_RESIDENT,
        'status' => 'active',
        'per_page' => 10,
    ]));

    $response->assertViewHas('users', fn ($paginator) => $paginator->total() === 16 && $paginator->count() === 10);
    parse_str(parse_url($response->viewData('users')->nextPageUrl(), PHP_URL_QUERY), $query);
    expect($query)->toMatchArray([
        'q' => 'Pagination Resident',
        'role' => User::ROLE_RESIDENT,
        'status' => 'active',
        'per_page' => '10',
        'page' => '2',
    ]);
});
