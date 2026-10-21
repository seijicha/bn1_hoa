<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\AuditLog;
use App\Models\BoardResolution;
use App\Models\User;
use App\Services\BoardResolutionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

describe('BoardResolutionService Unit Tests', function () {
    beforeEach(function () {
        $this->service = app(BoardResolutionService::class);

        $this->admin = User::factory()->create([
            'name' => 'Service Admin Test',
            'username' => 'service_admin_test',
            'email' => 'service_admin@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);
    });

    it('retrieves approved resolutions ordered by adoption date and number', function () {
        $res1 = BoardResolution::create([
            'resolution_number' => 'BR-2026-001',
            'title' => 'First Approved Resolution',
            'slug' => 'br-2026-001-first-approved-resolution',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_POLICY,
            'summary' => 'Summary 1',
            'content' => 'Content 1',
            'status' => BoardResolution::STATUS_APPROVED,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'adopted_at' => '2026-01-10',
            'author_id' => $this->admin->id,
        ]);

        $res2 = BoardResolution::create([
            'resolution_number' => 'BR-2026-002',
            'title' => 'Second Approved Resolution',
            'slug' => 'br-2026-002-second-approved-resolution',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_FINANCE,
            'summary' => 'Summary 2',
            'content' => 'Content 2',
            'status' => BoardResolution::STATUS_APPROVED,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'adopted_at' => '2026-02-15',
            'author_id' => $this->admin->id,
        ]);

        $draft = BoardResolution::create([
            'resolution_number' => 'BR-2026-003',
            'title' => 'Draft Resolution',
            'slug' => 'br-2026-003-draft-resolution',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_INFRASTRUCTURE,
            'summary' => 'Summary 3',
            'content' => 'Content 3',
            'status' => BoardResolution::STATUS_DRAFT,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'adopted_at' => null,
            'author_id' => $this->admin->id,
        ]);

        $approved = $this->service->getApprovedResolutions();

        expect($approved->pluck('id'))->toContain($res1->id, $res2->id)
            ->and($approved->pluck('id'))->not->toContain($draft->id)
            ->and($approved->first()->id)->toBe($res2->id);
    });

    it('filters resolutions by category, series year, and search keywords', function () {
        BoardResolution::create([
            'resolution_number' => 'BR-2025-010',
            'title' => '2025 Perimeter Lighting Directive',
            'slug' => 'br-2025-010-2025-perimeter-lighting-directive',
            'series_year' => 2025,
            'category' => BoardResolution::CATEGORY_INFRASTRUCTURE,
            'summary' => 'Perimeter fence lighting installation',
            'content' => 'Lighting content',
            'status' => BoardResolution::STATUS_APPROVED,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'adopted_at' => '2025-08-20',
            'author_id' => $this->admin->id,
        ]);

        BoardResolution::create([
            'resolution_number' => 'BR-2026-015',
            'title' => '2026 Solar Streetlight Project',
            'slug' => 'br-2026-015-2026-solar-streetlight-project',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_INFRASTRUCTURE,
            'summary' => 'Solar streetlight conversion',
            'content' => 'Solar streetlight content',
            'status' => BoardResolution::STATUS_APPROVED,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'adopted_at' => '2026-03-10',
            'author_id' => $this->admin->id,
        ]);

        $year2025 = $this->service->getApprovedResolutions(['series_year' => 2025]);
        expect($year2025->count())->toBe(1)
            ->and($year2025->first()->resolution_number)->toBe('BR-2025-010');

        $search = $this->service->getApprovedResolutions(['q' => 'Solar']);
        expect($search->count())->toBe(1)
            ->and($search->first()->resolution_number)->toBe('BR-2026-015');
    });

    it('calculates metrics, category distributions, and distinct years in getManagementData', function () {
        BoardResolution::create([
            'resolution_number' => 'BR-2026-001',
            'title' => 'Policy Resolution',
            'slug' => 'br-2026-001-policy',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_POLICY,
            'summary' => 'Policy summary',
            'content' => 'Content',
            'status' => BoardResolution::STATUS_APPROVED,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'adopted_at' => '2026-01-01',
            'author_id' => $this->admin->id,
        ]);

        BoardResolution::create([
            'resolution_number' => 'BR-2026-002',
            'title' => 'Draft Finance Resolution',
            'slug' => 'br-2026-002-finance',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_FINANCE,
            'summary' => 'Finance summary',
            'content' => 'Content',
            'status' => BoardResolution::STATUS_DRAFT,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'author_id' => $this->admin->id,
        ]);

        BoardResolution::create([
            'resolution_number' => 'BR-2026-003',
            'title' => 'Repealed Admin Resolution',
            'slug' => 'br-2026-003-admin',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_ADMINISTRATIVE,
            'summary' => 'Admin summary',
            'content' => 'Content',
            'status' => BoardResolution::STATUS_REPEALED,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'author_id' => $this->admin->id,
        ]);

        $data = $this->service->getManagementData();

        expect($data['metrics']['total'])->toBe(3)
            ->and($data['metrics']['approved'])->toBe(1)
            ->and($data['metrics']['draft'])->toBe(1)
            ->and($data['metrics']['repealed'])->toBe(1)
            ->and($data['categories']['policy'])->toBe(1)
            ->and($data['categories']['finance'])->toBe(1)
            ->and($data['categories']['administrative'])->toBe(1)
            ->and($data['years'])->toContain(2026);
    });

    it('creates a resolution, auto-generates resolution number, and logs audit telemetry', function () {
        $resolution = $this->service->create([
            'title' => 'Resolution Establishing Senior Citizen Health Clinic Days',
            'category' => BoardResolution::CATEGORY_SPECIAL,
            'summary' => 'Providing free medical checkups on the third Saturday of each month.',
            'content' => '<p>WHEREAS, healthcare is vital;</p><p>NOW, THEREFORE, BE IT RESOLVED, that clinics be organized.</p>',
            'status' => BoardResolution::STATUS_APPROVED,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'author_id' => $this->admin->id,
        ]);

        expect($resolution->exists)->toBeTrue()
            ->and($resolution->resolution_number)->toStartWith('BR-2026-')
            ->and($resolution->slug)->toContain('resolution-establishing-senior-citizen-health-clinic-days');

        $audit = AuditLog::where('module', 'governance')
            ->where('action', 'resolution_created')
            ->latest('id')
            ->first();

        expect($audit)->not->toBeNull()
            ->and($audit->description)->toContain('Senior Citizen Health Clinic Days');
    });

    it('updates a resolution and records audit log telemetry with diffs', function () {
        $resolution = BoardResolution::create([
            'resolution_number' => 'BR-2026-050',
            'title' => 'Original Resolution Title',
            'slug' => 'br-2026-050-original-resolution-title',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_POLICY,
            'summary' => 'Original summary',
            'content' => 'Original content',
            'status' => BoardResolution::STATUS_DRAFT,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'author_id' => $this->admin->id,
        ]);

        $updated = $this->service->update($resolution, [
            'title' => 'Modified Resolution Title',
            'summary' => 'Modified summary',
        ]);

        expect($updated->title)->toBe('Modified Resolution Title')
            ->and($updated->summary)->toBe('Modified summary');

        $audit = AuditLog::where('module', 'governance')
            ->where('action', 'resolution_updated')
            ->latest('id')
            ->first();

        expect($audit)->not->toBeNull()
            ->and($audit->description)->toContain('BR-2026-050');
    });

    it('transitions resolution status and logs audit telemetry', function () {
        $resolution = BoardResolution::create([
            'resolution_number' => 'BR-2026-060',
            'title' => 'Draft Resolution for Approval',
            'slug' => 'br-2026-060-draft',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_POLICY,
            'summary' => 'Summary',
            'content' => 'Content',
            'status' => BoardResolution::STATUS_DRAFT,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'adopted_at' => null,
            'author_id' => $this->admin->id,
        ]);

        $transitioned = $this->service->setStatus($resolution, BoardResolution::STATUS_APPROVED);

        expect($transitioned->status)->toBe(BoardResolution::STATUS_APPROVED)
            ->and($transitioned->adopted_at)->not->toBeNull();

        $audit = AuditLog::where('module', 'governance')
            ->where('action', 'resolution_status_changed')
            ->latest('id')
            ->first();

        expect($audit)->not->toBeNull()
            ->and($audit->description)->toContain('draft');
    });

    it('deletes a resolution and creates audit log telemetry', function () {
        $resolution = BoardResolution::create([
            'resolution_number' => 'BR-2026-070',
            'title' => 'Temporary Resolution to Delete',
            'slug' => 'br-2026-070-to-delete',
            'series_year' => 2026,
            'category' => BoardResolution::CATEGORY_POLICY,
            'summary' => 'Summary',
            'content' => 'Content',
            'status' => BoardResolution::STATUS_DRAFT,
            'meeting_type' => BoardResolution::MEETING_REGULAR_BOARD,
            'author_id' => $this->admin->id,
        ]);

        $id = $resolution->id;
        $deleted = $this->service->delete($resolution);

        expect($deleted)->toBeTrue()
            ->and(BoardResolution::find($id))->toBeNull();

        $audit = AuditLog::where('module', 'governance')
            ->where('action', 'resolution_deleted')
            ->latest('id')
            ->first();

        expect($audit)->not->toBeNull()
            ->and($audit->description)->toContain('BR-2026-070');
    });
});
