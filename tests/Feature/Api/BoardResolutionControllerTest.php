<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\BoardResolution;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\getJson;

describe('BoardResolutionController Feature & API Tests', function () {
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

        $unauthorizedRole = Role::updateOrCreate(
            ['name' => 'custom_guest'],
            ['display_name' => 'Custom Guest', 'description' => 'No governance access']
        );

        $this->admin = User::factory()->create([
            'name' => 'Board President Test',
            'username' => 'pres_test',
            'email' => 'pres_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Board Secretary Staff',
            'username' => 'sec_staff_test',
            'email' => 'sec_staff@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->unauthorizedUser = User::factory()->create([
            'name' => 'Unauthorized User',
            'username' => 'unauth_test',
            'email' => 'unauth@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => 'custom_guest',
            'is_active' => true,
        ]);

        $this->resolution = BoardResolution::create([
            'resolution_number' => 'BR-2026-999',
            'title' => 'Test Board Resolution on Gate Maintenance',
            'slug' => 'br-2026-999-test-board-resolution-on-gate-maintenance',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_POLICY,
            'summary' => 'Test summary of board resolution.',
            'content' => '<p>Test full text of resolution.</p>',
            'status' => BoardResolution::STATUS_APPROVED,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'voting_result' => 'Unanimous (7-0)',
            'signatories' => 'Test President, Test Secretary',
            'adopted_at' => '2026-03-01',
            'effective_date' => '2026-03-05',
            'author_id' => $this->admin->id,
        ]);
    });

    it('requires authentication to access resolutions api', function () {
        getJson(route('api.resolutions.index'))
            ->assertUnauthorized();
    });

    it('forbids users without governance.resolutions permission', function () {
        actingAs($this->unauthorizedUser)
            ->getJson(route('api.resolutions.index'))
            ->assertForbidden();
    });

    it('allows authorized staff to list resolutions with pagination and metrics', function () {
        actingAs($this->staff)
            ->getJson(route('api.resolutions.index'))
            ->assertOk()
            ->assertJsonStructure([
                'success',
                'resolutions' => [
                    'data' => [
                        '*' => [
                            'id',
                            'resolution_number',
                            'title',
                            'slug',
                            'series_year',
                            'category',
                            'category_label',
                            'summary',
                            'status',
                            'status_label',
                            'meeting_type',
                            'meeting_type_label',
                        ],
                    ],
                ],
                'metrics' => [
                    'total',
                    'approved',
                    'draft',
                    'repealed',
                    'archived',
                ],
                'categories',
                'years',
            ]);
    });

    it('filters resolutions by status, category, and series year', function () {
        actingAs($this->staff)
            ->getJson(route('api.resolutions.index', [
                'status' => BoardResolution::STATUS_APPROVED,
                'category' => BoardResolution::CATEGORY_POLICY,
                'series_year' => 2026,
            ]))
            ->assertOk()
            ->assertJsonFragment([
                'resolution_number' => 'BR-2026-999',
            ]);
    });

    it('validates input when creating a resolution', function () {
        actingAs($this->staff)
            ->postJson(route('api.resolutions.store'), [
                'title' => '',
                'category' => 'invalid_category',
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'category', 'summary', 'content', 'status', 'meeting_type']);
    });

    it('allows authorized staff to store a newly created board resolution', function () {
        $payload = [
            'resolution_number' => 'BR-2026-888',
            'title' => 'Resolution Authorizing Community Tree Pruning',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_INFRASTRUCTURE,
            'summary' => 'Authorizing seasonal pruning of overgrown acacia branches along main roads.',
            'content' => '<p>WHEREAS, safety of overhead powerlines requires tree trimming;</p><p>NOW, THEREFORE, BE IT RESOLVED, that pruning commence.</p>',
            'status' => BoardResolution::STATUS_APPROVED,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'voting_result' => 'Unanimous (7-0)',
            'signatories' => 'Engr. Danilo Ramos, Vicente Cruz',
            'adopted_at' => '2026-04-15',
            'effective_date' => '2026-04-20',
        ];

        actingAs($this->staff)
            ->postJson(route('api.resolutions.store'), $payload)
            ->assertCreated()
            ->assertJsonPath('data.resolution_number', 'BR-2026-888')
            ->assertJsonPath('data.category', BoardResolution::CATEGORY_INFRASTRUCTURE);

        assertDatabaseHas('board_resolutions', [
            'resolution_number' => 'BR-2026-888',
            'title' => 'Resolution Authorizing Community Tree Pruning',
        ]);

        assertDatabaseHas('audit_logs', [
            'module' => 'governance',
            'action' => 'resolution_created',
        ]);
    });

    it('auto-generates resolution number and slug if omitted', function () {
        $payload = [
            'title' => 'Resolution on Playground Swings Upkeep',
            'category' => BoardResolution::CATEGORY_INFRASTRUCTURE,
            'summary' => 'Procurement of replacement chains and swing seats for Phase 2 park.',
            'content' => '<p>WHEREAS, child safety is paramount; NOW THEREFORE BE IT RESOLVED that swings be refurbished.</p>',
            'status' => BoardResolution::STATUS_DRAFT,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
        ];

        $response = actingAs($this->admin)
            ->postJson(route('api.resolutions.store'), $payload)
            ->assertCreated();

        $generatedNumber = $response->json('data.resolution_number');
        expect($generatedNumber)->toStartWith('BR-2026-');

        assertDatabaseHas('board_resolutions', [
            'resolution_number' => $generatedNumber,
            'status' => BoardResolution::STATUS_DRAFT,
        ]);
    });

    it('allows viewing an individual board resolution', function () {
        actingAs($this->staff)
            ->getJson(route('api.resolutions.show', $this->resolution))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('resolution.resolution_number', 'BR-2026-999');
    });

    it('allows updating an existing board resolution', function () {
        actingAs($this->admin)
            ->putJson(route('api.resolutions.update', $this->resolution), [
                'title' => 'Updated Gate Maintenance & RFID Protocol',
                'summary' => 'Updated summary reflecting modern RFID gate scanners.',
            ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated Gate Maintenance & RFID Protocol');

        assertDatabaseHas('board_resolutions', [
            'id' => $this->resolution->id,
            'title' => 'Updated Gate Maintenance & RFID Protocol',
        ]);

        assertDatabaseHas('audit_logs', [
            'module' => 'governance',
            'action' => 'resolution_updated',
        ]);
    });

    it('allows transitioning status via setStatus endpoint', function () {
        actingAs($this->admin)
            ->patchJson(route('api.resolutions.set-status', $this->resolution), [
                'status' => BoardResolution::STATUS_REPEALED,
            ])
            ->assertOk()
            ->assertJsonPath('data.status', BoardResolution::STATUS_REPEALED);

        assertDatabaseHas('board_resolutions', [
            'id' => $this->resolution->id,
            'status' => BoardResolution::STATUS_REPEALED,
        ]);

        assertDatabaseHas('audit_logs', [
            'module' => 'governance',
            'action' => 'resolution_status_changed',
        ]);
    });

    it('allows deleting a board resolution', function () {
        actingAs($this->admin)
            ->deleteJson(route('api.resolutions.destroy', $this->resolution))
            ->assertOk()
            ->assertJsonPath('success', true);

        assertDatabaseMissing('board_resolutions', [
            'id' => $this->resolution->id,
        ]);

        assertDatabaseHas('audit_logs', [
            'module' => 'governance',
            'action' => 'resolution_deleted',
        ]);
    });
});
