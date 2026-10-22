<?php

declare(strict_types=1);

namespace Tests\Feature\Web;

use App\Models\User;

use function Pest\Laravel\actingAs;

it('renders consistent pagination for an empty verifications table', function (?string $perPage, int $expectedPageSize) {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);

    $response = actingAs($admin)->get(route('admin.verifications.index', [
        'q' => 'No matching pagination records',
        'per_page' => $perPage,
    ]));

    $response->assertViewHas('verifications', fn ($paginator) => $paginator->perPage() === $expectedPageSize && $paginator->total() === 0)
        ->assertSee('data-pagination', false)
        ->assertSee('name="pagination_per_page"', false)
        ->assertSee('aria-label="Select number of records per page"', false)
        ->assertSee('<option value="'.$expectedPageSize.'" selected>', false);
})->with([
    'default page size' => [null, 15],
    'custom page size' => ['25', 25],
    'unsupported page size' => ['999', 15],
]);
