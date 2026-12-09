<?php

declare(strict_types=1);

namespace App\Services;

use App\Mail\CommunityAdvisoryMail;
use App\Models\Advisory;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AdvisoryService
{
    /**
     * Retrieve published advisories for the public portal with search & category filtering.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Advisory>
     */
    public function getPublicAdvisories(array $filters = []): Collection
    {
        $query = Advisory::query()
            ->published()
            ->with('author');

        if (! empty($filters['category']) && $filters['category'] !== 'all') {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['q'])) {
            $query->search((string) $filters['q']);
        }

        return $query->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->get();
    }

    public function getPublicAdvisory(int $advisoryId): Advisory
    {
        return Advisory::query()->published()->findOrFail($advisoryId);
    }

    /**
     * Retrieve featured advisories for the homepage magazine split grid.
     *
     * @return Collection<int, Advisory>
     */
    public function getFeaturedAdvisories(int $limit = 4): Collection
    {
        return Advisory::query()
            ->published()
            ->orderByDesc('is_pinned')
            ->orderByDesc('is_urgent')
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }

    /**
     * Retrieve administrative paginated advisories directory, summary metrics, and category statistics.
     *
     * @param  array<string, mixed>  $filters
     * @return array{advisories: LengthAwarePaginator<Advisory>, metrics: array<string, int>, categories: array<string, int>}
     */
    public function getManagementData(array $filters = []): array
    {
        $metrics = [
            'total' => Advisory::count(),
            'published' => Advisory::where('status', Advisory::STATUS_PUBLISHED)->count(),
            'pinned' => Advisory::where('is_pinned', true)->count(),
            'draft' => Advisory::where('status', Advisory::STATUS_DRAFT)->count(),
        ];

        $categories = [
            'emergency' => Advisory::where('category', Advisory::CATEGORY_EMERGENCY)->count(),
            'security' => Advisory::where('category', Advisory::CATEGORY_SECURITY)->count(),
            'maintenance' => Advisory::where('category', Advisory::CATEGORY_MAINTENANCE)->count(),
            'events' => Advisory::where('category', Advisory::CATEGORY_EVENTS)->count(),
            'general' => Advisory::where('category', Advisory::CATEGORY_GENERAL)->count(),
        ];

        $query = Advisory::query()->with('author');

        if (! empty($filters['q'])) {
            $query->search((string) $filters['q']);
        }

        if (! empty($filters['category']) && $filters['category'] !== 'all') {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['is_pinned']) && $filters['is_pinned'] !== '' && $filters['is_pinned'] !== 'all') {
            $query->where('is_pinned', filter_var($filters['is_pinned'], FILTER_VALIDATE_BOOLEAN));
        }

        $perPage = (isset($filters['per_page']) && in_array((int) $filters['per_page'], [10, 15, 25, 50, 100], true))
            ? (int) $filters['per_page']
            : 15;

        $advisories = $query->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return [
            'advisories' => $advisories,
            'metrics' => $metrics,
            'categories' => $categories,
        ];
    }

    /**
     * Create a new advisory notice.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?int $authorId = null): Advisory
    {
        $authorId = $authorId ?? Auth::id();

        if (empty($data['reference_code'])) {
            $year = now()->format('Y');
            $counter = (int) (Advisory::max('id') ?? 0) + 1;
            $code = sprintf('adv-%s-%03d', $year, $counter);
            while (Advisory::where('reference_code', $code)->exists()) {
                $counter++;
                $code = sprintf('adv-%s-%03d', $year, $counter);
            }
            $data['reference_code'] = $code;
        }

        if (empty($data['slug'])) {
            $baseSlug = Str::slug($data['title']);
            $slug = $baseSlug;
            $counter = 1;
            while (Advisory::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $data['slug'] = $slug;
        }

        $status = $data['status'] ?? Advisory::STATUS_PUBLISHED;
        if ($status === Advisory::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $data['author_id'] = $authorId;
        $data['is_pinned'] = ! empty($data['is_pinned']);
        $data['is_urgent'] = ! empty($data['is_urgent']);

        $advisory = Advisory::create($data);

        AuditLogger::log(
            action: 'advisory.create',
            description: "Created community advisory '{$advisory->title}' [{$advisory->reference_code}].",
            module: 'Governance',
            auditable: $advisory,
            newValues: $advisory->only([
                'reference_code', 'title', 'category', 'status', 'is_pinned', 'is_urgent', 'issuing_office',
            ]),
        );

        if ($advisory->status === Advisory::STATUS_PUBLISHED) {
            $this->notifyActiveResidents($advisory);
        }

        return $advisory;
    }

    /**
     * Update an existing advisory notice.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Advisory $advisory, array $data): Advisory
    {
        $wasPublished = $advisory->status === Advisory::STATUS_PUBLISHED;
        $oldValues = $advisory->only([
            'reference_code', 'title', 'category', 'status', 'is_pinned', 'is_urgent', 'summary', 'issuing_office',
        ]);

        if (! empty($data['title']) && $data['title'] !== $advisory->title && empty($data['slug'])) {
            $baseSlug = Str::slug($data['title']);
            $slug = $baseSlug;
            $counter = 1;
            while (Advisory::where('slug', $slug)->where('id', '!=', $advisory->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $data['slug'] = $slug;
        }

        if (($data['status'] ?? $advisory->status) === Advisory::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = $advisory->published_at ?? now();
        }

        if (isset($data['is_pinned'])) {
            $data['is_pinned'] = (bool) $data['is_pinned'];
        }

        if (isset($data['is_urgent'])) {
            $data['is_urgent'] = (bool) $data['is_urgent'];
        }

        $advisory->update($data);

        $newValues = $advisory->only([
            'reference_code', 'title', 'category', 'status', 'is_pinned', 'is_urgent', 'summary', 'issuing_office',
        ]);

        AuditLogger::log(
            action: 'advisory.update',
            description: "Updated community advisory '{$advisory->title}' [{$advisory->reference_code}].",
            module: 'Governance',
            auditable: $advisory,
            oldValues: $oldValues,
            newValues: $newValues,
        );

        if (! $wasPublished && $advisory->status === Advisory::STATUS_PUBLISHED) {
            $this->notifyActiveResidents($advisory);
        }

        return $advisory;
    }

    /**
     * Delete an advisory record.
     */
    public function delete(Advisory $advisory): bool
    {
        $oldValues = $advisory->only([
            'reference_code', 'title', 'category', 'status', 'is_pinned', 'is_urgent', 'issuing_office',
        ]);

        $title = $advisory->title;
        $ref = $advisory->reference_code;

        $deleted = (bool) $advisory->delete();

        AuditLogger::log(
            action: 'advisory.delete',
            description: "Deleted community advisory '{$title}' [{$ref}].",
            module: 'Governance',
            auditable: $advisory,
            oldValues: $oldValues,
        );

        return $deleted;
    }

    /**
     * Toggle the pinned status of an advisory.
     */
    public function togglePin(Advisory $advisory): Advisory
    {
        $oldPinned = $advisory->is_pinned;
        $newPinned = ! $oldPinned;

        $advisory->update(['is_pinned' => $newPinned]);

        AuditLogger::log(
            action: 'advisory.toggle_pin',
            description: ($newPinned ? 'Pinned' : 'Unpinned')." community advisory '{$advisory->title}' [{$advisory->reference_code}].",
            module: 'Governance',
            auditable: $advisory,
            oldValues: ['is_pinned' => $oldPinned],
            newValues: ['is_pinned' => $newPinned],
        );

        return $advisory;
    }

    /**
     * Toggle or update the publishing status of an advisory.
     */
    public function setStatus(Advisory $advisory, string $status): Advisory
    {
        $oldStatus = $advisory->status;
        $publishedAt = $advisory->published_at;

        if ($status === Advisory::STATUS_PUBLISHED && ! $publishedAt) {
            $publishedAt = now();
        }

        $advisory->update([
            'status' => $status,
            'published_at' => $publishedAt,
        ]);

        AuditLogger::log(
            action: 'advisory.set_status',
            description: "Changed status of community advisory '{$advisory->title}' [{$advisory->reference_code}] to '{$status}'.",
            module: 'Governance',
            auditable: $advisory,
            oldValues: ['status' => $oldStatus],
            newValues: ['status' => $status],
        );

        if ($oldStatus !== Advisory::STATUS_PUBLISHED && $status === Advisory::STATUS_PUBLISHED) {
            $this->notifyActiveResidents($advisory);
        }

        return $advisory;
    }

    /**
     * Queue community advisory emails to all active residents with an email address in BCC batches.
     */
    protected function notifyActiveResidents(Advisory $advisory): void
    {
        User::query()
            ->residents()
            ->where('is_active', true)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->select(['id', 'email'])
            ->chunkById(50, function ($residents) use ($advisory): void {
                $emails = $residents->pluck('email')
                    ->filter(fn (?string $email): bool => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false)
                    ->unique()
                    ->values()
                    ->all();

                if ($emails === []) {
                    return;
                }

                Mail::bcc($emails)->queue(new CommunityAdvisoryMail(
                    advisory: $advisory,
                    recipientName: 'BN1 HOA Resident',
                ));
            });
    }
}
