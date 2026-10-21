<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Advisory;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\getJson;

describe('AdvisoryController Feature & API Tests', function () {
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

        $residentRole = Role::updateOrCreate(
            ['name' => 'resident'],
            ['display_name' => 'Resident', 'description' => 'Resident access']
        );

        $this->admin = User::factory()->create([
            'name' => 'Board Secretary',
            'username' => 'secretary_test',
            'email' => 'secretary_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Governance Staff',
            'username' => 'gov_staff_test',
            'email' => 'gov_staff@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Homeowner Test',
            'username' => 'homeowner_test',
            'email' => 'homeowner_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
        ]);

        $this->advisory = Advisory::create([
            'reference_code' => 'adv-2026-999',
            'title' => 'Test Community Advisory Notice',
            'slug' => 'test-community-advisory-notice',
            'category' => Advisory::CATEGORY_EMERGENCY,
            'summary' => 'This is a test emergency notice summary.',
            'content' => '<p>Detailed test emergency instructions.</p>',
            'affected_areas' => 'Phase 1 and 2',
            'issuing_office' => 'HOA Emergency Response Desk',
            'schedule_details' => 'Tomorrow, 8:00 AM – 12:00 PM',
            'is_pinned' => false,
            'is_urgent' => true,
            'status' => Advisory::STATUS_PUBLISHED,
            'published_at' => now(),
            'author_id' => $this->admin->id,
        ]);
    });

    it('requires authentication to access advisories api', function () {
        getJson(route('api.advisories.index'))
            ->assertUnauthorized();
    });

    it('forbids residents without governance.advisories permission', function () {
        actingAs($this->resident)
            ->getJson(route('api.advisories.index'))
            ->assertForbidden();
    });

    it('allows authorized staff to list advisories with pagination & metrics', function () {
        actingAs($this->staff)
            ->getJson(route('api.advisories.index'))
            ->assertOk()
            ->assertJsonStructure([
                'success',
                'advisories' => [
                    'data' => [
                        '*' => [
                            'id',
                            'reference_code',
                            'title',
                            'category',
                            'category_label',
                            'summary',
                            'is_pinned',
                            'is_urgent',
                            'status',
                        ],
                    ],
                ],
                'metrics' => ['total', 'published', 'pinned', 'draft'],
                'categories',
            ]);
    });

    it('filters advisories by keyword search', function () {
        actingAs($this->admin)
            ->getJson(route('api.advisories.index', ['q' => 'Test Community Advisory Notice']))
            ->assertOk()
            ->assertJsonFragment(['title' => 'Test Community Advisory Notice']);
    });

    it('validates required fields when creating an advisory', function () {
        actingAs($this->admin)
            ->postJson(route('api.advisories.store'), [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'category', 'summary', 'content', 'affected_areas', 'issuing_office', 'status']);
    });

    it('creates an advisory notice successfully and persists to database', function () {
        $payload = [
            'title' => 'Power Interruption Advisory for Streetlighting',
            'category' => 'maintenance',
            'summary' => 'Scheduled Meralco line maintenance affecting street lamps.',
            'content' => '<p>Please take note of brief power interruptions along Narra Avenue.</p>',
            'affected_areas' => 'Narra Avenue Block 3-5',
            'issuing_office' => 'HOA Maintenance Committee',
            'schedule_details' => 'Friday, 1:00 PM – 4:00 PM',
            'is_pinned' => true,
            'is_urgent' => false,
            'status' => 'published',
        ];

        actingAs($this->admin)
            ->postJson(route('api.advisories.store'), $payload)
            ->assertCreated()
            ->assertJsonPath('data.title', 'Power Interruption Advisory for Streetlighting')
            ->assertJsonPath('data.is_pinned', true);

        assertDatabaseHas('advisories', [
            'title' => 'Power Interruption Advisory for Streetlighting',
            'category' => 'maintenance',
            'is_pinned' => true,
        ]);
    });

    it('displays single advisory details via api show route', function () {
        actingAs($this->staff)
            ->getJson(route('api.advisories.show', $this->advisory))
            ->assertOk()
            ->assertJsonPath('advisory.id', $this->advisory->id)
            ->assertJsonPath('advisory.reference_code', 'adv-2026-999');
    });

    it('updates an advisory successfully', function () {
        $payload = [
            'title' => 'Updated Test Advisory Title',
            'summary' => 'Updated summary text for testing.',
            'content' => '<p>Updated content body.</p>',
            'affected_areas' => 'All Village Sectors',
            'issuing_office' => 'HOA Board Office',
            'category' => 'general',
            'status' => 'published',
            'is_pinned' => true,
        ];

        actingAs($this->admin)
            ->patchJson(route('api.advisories.update', $this->advisory), $payload)
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated Test Advisory Title')
            ->assertJsonPath('data.is_pinned', true);

        assertDatabaseHas('advisories', [
            'id' => $this->advisory->id,
            'title' => 'Updated Test Advisory Title',
            'affected_areas' => 'All Village Sectors',
        ]);
    });

    it('toggles the pinned status of an advisory', function () {
        expect($this->advisory->is_pinned)->toBeFalse();

        actingAs($this->admin)
            ->patchJson(route('api.advisories.toggle-pin', $this->advisory))
            ->assertOk()
            ->assertJsonPath('data.is_pinned', true);

        $this->advisory->refresh();
        expect($this->advisory->is_pinned)->toBeTrue();

        // Toggle back
        actingAs($this->admin)
            ->patchJson(route('api.advisories.toggle-pin', $this->advisory))
            ->assertOk()
            ->assertJsonPath('data.is_pinned', false);

        $this->advisory->refresh();
        expect($this->advisory->is_pinned)->toBeFalse();
    });

    it('updates the status of an advisory', function () {
        expect($this->advisory->status)->toBe(Advisory::STATUS_PUBLISHED);

        actingAs($this->admin)
            ->patchJson(route('api.advisories.set-status', $this->advisory), ['status' => 'archived'])
            ->assertOk()
            ->assertJsonPath('data.status', 'archived');

        $this->advisory->refresh();
        expect($this->advisory->status)->toBe('archived');
    });

    it('deletes an advisory from database', function () {
        actingAs($this->admin)
            ->deleteJson(route('api.advisories.destroy', $this->advisory))
            ->assertOk()
            ->assertJsonPath('success', true);

        assertDatabaseMissing('advisories', [
            'id' => $this->advisory->id,
        ]);
    });
});
