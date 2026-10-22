<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\BoardResolution;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BoardResolutionService
{
    /**
     * Retrieve approved board resolutions for public or resident inspection.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, BoardResolution>
     */
    public function getApprovedResolutions(array $filters = []): Collection
    {
        $query = BoardResolution::query()
            ->approved()
            ->with('author');

        if (! empty($filters['category']) && $filters['category'] !== 'all') {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['series_year']) && $filters['series_year'] !== 'all') {
            $query->where('series_year', (int) $filters['series_year']);
        }

        if (! empty($filters['q'])) {
            $query->search((string) $filters['q']);
        }

        return $query->orderByDesc('adopted_at')
            ->orderByDesc('resolution_number')
            ->get();
    }

    /**
     * Retrieve administrative paginated board resolutions directory, metrics, category distribution, and series years.
     *
     * @param  array<string, mixed>  $filters
     * @return array{resolutions: LengthAwarePaginator<BoardResolution>, metrics: array<string, int>, categories: array<string, int>, years: list<int>}
     */
    public function getManagementData(array $filters = []): array
    {
        $metrics = [
            'total' => BoardResolution::count(),
            'approved' => BoardResolution::where('status', BoardResolution::STATUS_APPROVED)->count(),
            'draft' => BoardResolution::where('status', BoardResolution::STATUS_DRAFT)->count(),
            'repealed' => BoardResolution::where('status', BoardResolution::STATUS_REPEALED)->count(),
            'archived' => BoardResolution::where('status', BoardResolution::STATUS_ARCHIVED)->count(),
        ];

        $categories = [
            'policy' => BoardResolution::where('category', BoardResolution::CATEGORY_POLICY)->count(),
            'finance' => BoardResolution::where('category', BoardResolution::CATEGORY_FINANCE)->count(),
            'administrative' => BoardResolution::where('category', BoardResolution::CATEGORY_ADMINISTRATIVE)->count(),
            'infrastructure' => BoardResolution::where('category', BoardResolution::CATEGORY_INFRASTRUCTURE)->count(),
            'special' => BoardResolution::where('category', BoardResolution::CATEGORY_SPECIAL)->count(),
        ];

        $years = BoardResolution::query()
            ->select('series_year')
            ->distinct()
            ->orderByDesc('series_year')
            ->pluck('series_year')
            ->all();

        if (empty($years)) {
            $years = [(int) date('Y')];
        }

        $query = BoardResolution::query()->with('author');

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['category']) && $filters['category'] !== 'all') {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['series_year']) && $filters['series_year'] !== 'all') {
            $query->where('series_year', (int) $filters['series_year']);
        }

        if (! empty($filters['meeting_type']) && $filters['meeting_type'] !== 'all') {
            $query->where('meeting_type', $filters['meeting_type']);
        }

        if (! empty($filters['q'])) {
            $query->search((string) $filters['q']);
        }

        $perPage = (isset($filters['per_page']) && in_array((int) $filters['per_page'], [10, 15, 25, 50, 100], true))
            ? (int) $filters['per_page']
            : 15;

        $resolutions = $query->orderByDesc('series_year')
            ->orderByDesc('adopted_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return [
            'resolutions' => $resolutions,
            'metrics' => $metrics,
            'categories' => $categories,
            'years' => $years,
        ];
    }

    /**
     * Create and record a new board resolution with immutable audit logging.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): BoardResolution
    {
        return DB::transaction(function () use ($data) {
            $year = ! empty($data['series_year'])
                ? (int) $data['series_year']
                : (! empty($data['adopted_at']) ? (int) Carbon::parse($data['adopted_at'])->format('Y') : (int) date('Y'));

            $resolutionNumber = ! empty($data['resolution_number'])
                ? trim((string) $data['resolution_number'])
                : $this->generateResolutionNumber($year);

            $slug = ! empty($data['slug'])
                ? Str::slug((string) $data['slug'])
                : Str::slug($resolutionNumber.' '.($data['title'] ?? 'resolution'));

            $authorId = $data['author_id'] ?? Auth::id();

            $resolution = BoardResolution::create([
                'resolution_number' => $resolutionNumber,
                'title' => trim((string) $data['title']),
                'slug' => $slug,
                'series_year' => $year,
                'category' => $data['category'] ?? BoardResolution::CATEGORY_POLICY,
                'summary' => trim((string) ($data['summary'] ?? '')),
                'content' => trim((string) ($data['content'] ?? '')),
                'status' => $data['status'] ?? BoardResolution::STATUS_APPROVED,
                'meeting_type' => $data['meeting_type'] ?? BoardResolution::MEETING_REGULAR_BOARD,
                'voting_result' => ! empty($data['voting_result']) ? trim((string) $data['voting_result']) : null,
                'signatories' => ! empty($data['signatories']) ? trim((string) $data['signatories']) : null,
                'adopted_at' => ! empty($data['adopted_at']) ? Carbon::parse($data['adopted_at'])->toDateString() : null,
                'effective_date' => ! empty($data['effective_date']) ? Carbon::parse($data['effective_date'])->toDateString() : null,
                'attachment_path' => $data['attachment_path'] ?? null,
                'author_id' => $authorId,
            ]);

            AuditLogger::log(
                module: 'governance',
                action: 'resolution_created',
                description: "Board Resolution '{$resolution->resolution_number}: {$resolution->title}' was drafted and recorded.",
                oldValues: null,
                newValues: $resolution->toArray()
            );

            return $resolution;
        });
    }

    /**
     * Update an existing board resolution with immutable audit logging.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(BoardResolution $resolution, array $data): BoardResolution
    {
        return DB::transaction(function () use ($resolution, $data) {
            $oldValues = $resolution->toArray();

            $attributes = [];

            if (isset($data['title'])) {
                $attributes['title'] = trim((string) $data['title']);
            }

            if (isset($data['resolution_number'])) {
                $attributes['resolution_number'] = trim((string) $data['resolution_number']);
            }

            if (isset($data['series_year'])) {
                $attributes['series_year'] = (int) $data['series_year'];
            }

            if (isset($data['category'])) {
                $attributes['category'] = $data['category'];
            }

            if (isset($data['summary'])) {
                $attributes['summary'] = trim((string) $data['summary']);
            }

            if (isset($data['content'])) {
                $attributes['content'] = trim((string) $data['content']);
            }

            if (isset($data['status'])) {
                $attributes['status'] = $data['status'];
            }

            if (isset($data['meeting_type'])) {
                $attributes['meeting_type'] = $data['meeting_type'];
            }

            if (array_key_exists('voting_result', $data)) {
                $attributes['voting_result'] = ! empty($data['voting_result']) ? trim((string) $data['voting_result']) : null;
            }

            if (array_key_exists('signatories', $data)) {
                $attributes['signatories'] = ! empty($data['signatories']) ? trim((string) $data['signatories']) : null;
            }

            if (array_key_exists('adopted_at', $data)) {
                $attributes['adopted_at'] = ! empty($data['adopted_at']) ? Carbon::parse($data['adopted_at'])->toDateString() : null;
            }

            if (array_key_exists('effective_date', $data)) {
                $attributes['effective_date'] = ! empty($data['effective_date']) ? Carbon::parse($data['effective_date'])->toDateString() : null;
            }

            if (array_key_exists('attachment_path', $data)) {
                $attributes['attachment_path'] = $data['attachment_path'];
            }

            if (isset($attributes['title']) || isset($attributes['resolution_number'])) {
                $num = $attributes['resolution_number'] ?? $resolution->resolution_number;
                $tit = $attributes['title'] ?? $resolution->title;
                $attributes['slug'] = Str::slug($num.' '.$tit);
            }

            $resolution->update($attributes);
            $fresh = $resolution->fresh();

            AuditLogger::log(
                module: 'governance',
                action: 'resolution_updated',
                description: "Board Resolution '{$fresh->resolution_number}' was updated.",
                oldValues: $oldValues,
                newValues: $fresh->toArray()
            );

            return $fresh;
        });
    }

    /**
     * Transition the lifecycle status of a resolution.
     */
    public function setStatus(BoardResolution $resolution, string $status): BoardResolution
    {
        return DB::transaction(function () use ($resolution, $status) {
            $oldValues = ['status' => $resolution->status];

            $updates = ['status' => $status];

            if ($status === BoardResolution::STATUS_APPROVED && empty($resolution->adopted_at)) {
                $updates['adopted_at'] = Carbon::now()->toDateString();
            }

            $resolution->update($updates);
            $fresh = $resolution->fresh();

            AuditLogger::log(
                module: 'governance',
                action: 'resolution_status_changed',
                description: "Board Resolution '{$fresh->resolution_number}' status transitioned from '{$oldValues['status']}' to '{$status}'.",
                oldValues: $oldValues,
                newValues: ['status' => $status]
            );

            return $fresh;
        });
    }

    /**
     * Remove a board resolution with audit telemetry.
     */
    public function delete(BoardResolution $resolution): bool
    {
        return DB::transaction(function () use ($resolution) {
            $oldValues = $resolution->toArray();
            $number = $resolution->resolution_number;
            $title = $resolution->title;

            $deleted = $resolution->delete();

            AuditLogger::log(
                module: 'governance',
                action: 'resolution_deleted',
                description: "Board Resolution '{$number}: {$title}' was removed from the system.",
                oldValues: $oldValues,
                newValues: null
            );

            return (bool) $deleted;
        });
    }

    /**
     * Generate next sequential resolution number for a given year (e.g. BR-2026-009).
     */
    public function generateResolutionNumber(int $year): string
    {
        $prefix = "BR-{$year}-";

        $latest = BoardResolution::query()
            ->where('series_year', $year)
            ->where('resolution_number', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('resolution_number');

        if ($latest && preg_match('/BR-\d{4}-(\d+)/', $latest, $matches)) {
            $nextSeq = (int) $matches[1] + 1;
        } else {
            $count = BoardResolution::where('series_year', $year)->count();
            $nextSeq = $count + 1;
        }

        return sprintf('%s%03d', $prefix, $nextSeq);
    }
}
