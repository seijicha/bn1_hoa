<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\Advisory;
use App\Models\AuditLog;
use App\Models\User;
use App\Services\AdvisoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

describe('AdvisoryService Unit Tests', function () {
    beforeEach(function () {
        $this->service = app(AdvisoryService::class);

        $this->admin = User::factory()->create([
            'name' => 'Service Admin Test',
            'username' => 'service_admin_test',
            'email' => 'service_admin@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    });

    it('retrieves published advisories ordered by pinned priority then date', function () {
        $older = Advisory::create([
            'reference_code' => 'adv-2026-101',
            'title' => 'Older Notice',
            'slug' => 'older-notice',
            'category' => 'general',
            'summary' => 'Summary older',
            'content' => 'Content',
            'affected_areas' => 'Phase 1',
            'issuing_office' => 'Office',
            'status' => Advisory::STATUS_PUBLISHED,
            'published_at' => now()->subDays(5),
            'is_pinned' => false,
        ]);

        $pinned = Advisory::create([
            'reference_code' => 'adv-2026-102',
            'title' => 'Pinned Notice',
            'slug' => 'pinned-notice',
            'category' => 'emergency',
            'summary' => 'Summary pinned',
            'content' => 'Content',
            'affected_areas' => 'Phase 2',
            'issuing_office' => 'Office',
            'status' => Advisory::STATUS_PUBLISHED,
            'published_at' => now()->subDays(10),
            'is_pinned' => true,
        ]);

        $draft = Advisory::create([
            'reference_code' => 'adv-2026-103',
            'title' => 'Draft Notice',
            'slug' => 'draft-notice',
            'category' => 'security',
            'summary' => 'Summary draft',
            'content' => 'Content',
            'affected_areas' => 'Phase 3',
            'issuing_office' => 'Office',
            'status' => Advisory::STATUS_DRAFT,
            'published_at' => null,
            'is_pinned' => false,
        ]);

        $results = $this->service->getPublicAdvisories();

        expect($results->pluck('id'))->toContain($pinned->id, $older->id)
            ->and($results->pluck('id'))->not->toContain($draft->id)
            ->and($results->first()->id)->toBe($pinned->id);
    });

    it('filters public advisories by category and search keyword', function () {
        Advisory::create([
            'reference_code' => 'adv-2026-201',
            'title' => 'Water Service Outage Notice',
            'slug' => 'water-service-outage-notice',
            'category' => Advisory::CATEGORY_EMERGENCY,
            'summary' => 'Main pipeline pipe burst',
            'content' => 'Content',
            'affected_areas' => 'Phase 3',
            'issuing_office' => 'Office',
            'status' => Advisory::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        Advisory::create([
            'reference_code' => 'adv-2026-202',
            'title' => 'Security Night Protocol',
            'slug' => 'security-night-protocol',
            'category' => Advisory::CATEGORY_SECURITY,
            'summary' => 'Gate 2 night patrol',
            'content' => 'Content',
            'affected_areas' => 'Phase 4',
            'issuing_office' => 'Office',
            'status' => Advisory::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $emergencyResults = $this->service->getPublicAdvisories(['category' => 'emergency']);
        expect($emergencyResults->every(fn ($a) => $a->category === 'emergency'))->toBeTrue();

        $searchResults = $this->service->getPublicAdvisories(['q' => 'pipeline']);
        expect($searchResults->count())->toBe(1)
            ->and($searchResults->first()->title)->toBe('Water Service Outage Notice');
    });

    it('creates an advisory and creates an audit log entry', function () {
        $advisory = $this->service->create([
            'title' => 'New Drainage Project Advisory',
            'category' => 'maintenance',
            'summary' => 'Drainage work on Dahlia street',
            'content' => '<p>Excavation starting next week.</p>',
            'affected_areas' => 'Dahlia Street',
            'issuing_office' => 'Infrastructure Desk',
            'status' => 'published',
            'is_pinned' => false,
            'is_urgent' => false,
        ], $this->admin->id);

        expect($advisory->exists)->toBeTrue()
            ->and($advisory->slug)->toBe('new-drainage-project-advisory')
            ->and($advisory->reference_code)->not->toBeEmpty();

        $audit = AuditLog::where('module', 'Governance')
            ->where('action', 'advisory.create')
            ->latest('id')
            ->first();

        expect($audit)->not->toBeNull()
            ->and($audit->description)->toContain('New Drainage Project Advisory');
    });

    it('generates a unique reference_code when max(id) + 1 already exists', function () {
        $year = now()->format('Y');
        $existing = Advisory::create([
            'reference_code' => sprintf('adv-%s-%03d', $year, 2),
            'title' => 'Seeded High Ref Notice',
            'slug' => 'seeded-high-ref-notice',
            'category' => 'general',
            'summary' => 'Existing notice occupying the next sequential code.',
            'content' => 'Content',
            'affected_areas' => 'General',
            'issuing_office' => 'HOA Office',
            'status' => Advisory::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        $created = $this->service->create([
            'title' => 'Next Advisory Without Collision',
            'category' => 'general',
            'summary' => 'Should skip already-taken reference code.',
            'content' => 'Details',
            'affected_areas' => 'General Community',
            'issuing_office' => 'HOA Administration Office',
            'status' => Advisory::STATUS_PUBLISHED,
        ], $this->admin->id);

        expect($created->reference_code)->not->toBe($existing->reference_code)
            ->and($created->reference_code)->toBe(sprintf('adv-%s-%03d', $year, 3));
    });

    it('toggles pin priority on an advisory and creates audit log', function () {
        $advisory = Advisory::create([
            'reference_code' => 'adv-2026-301',
            'title' => 'Pin Toggle Test',
            'slug' => 'pin-toggle-test',
            'category' => 'general',
            'summary' => 'Summary',
            'content' => 'Content',
            'affected_areas' => 'General',
            'issuing_office' => 'Office',
            'status' => 'published',
            'is_pinned' => false,
        ]);

        $toggled = $this->service->togglePin($advisory);
        expect($toggled->is_pinned)->toBeTrue();

        $audit = AuditLog::where('module', 'Governance')
            ->where('action', 'advisory.toggle_pin')
            ->latest('id')
            ->first();

        expect($audit)->not->toBeNull()
            ->and($audit->description)->toContain('Pinned community advisory');
    });

    it('deletes an advisory and creates audit log', function () {
        $advisory = Advisory::create([
            'reference_code' => 'adv-2026-401',
            'title' => 'To Be Deleted Notice',
            'slug' => 'to-be-deleted-notice',
            'category' => 'general',
            'summary' => 'Summary',
            'content' => 'Content',
            'affected_areas' => 'General',
            'issuing_office' => 'Office',
            'status' => 'published',
        ]);

        $id = $advisory->id;
        $deleted = $this->service->delete($advisory);

        expect($deleted)->toBeTrue()
            ->and(Advisory::find($id))->toBeNull();

        $audit = AuditLog::where('module', 'Governance')
            ->where('action', 'advisory.delete')
            ->latest('id')
            ->first();

        expect($audit)->not->toBeNull()
            ->and($audit->description)->toContain('To Be Deleted Notice');
    });
});
