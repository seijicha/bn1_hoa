<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Facility;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FacilityService
{
    /**
     * Retrieve facilities open for reservation on the public portal or booking selectors.
     *
     * @return Collection<int, Facility>
     */
    public function getReservableFacilities(): Collection
    {
        return Facility::query()
            ->openForReservation()
            ->orderBy('name')
            ->get();
    }

    /**
     * Retrieve administrative paginated facilities directory, summary metrics, and category counts.
     *
     * @param  array<string, mixed>  $filters
     * @return array{facilities: LengthAwarePaginator<Facility>, metrics: array<string, int>, categories: array<string, int>}
     */
    public function getManagementData(array $filters = []): array
    {
        $metrics = [
            'total' => Facility::count(),
            'open_for_reservation' => Facility::where('is_open_for_reservation', true)->where('status', Facility::STATUS_OPEN)->count(),
            'maintenance' => Facility::where('status', Facility::STATUS_MAINTENANCE)->count(),
            'closed' => Facility::where('status', Facility::STATUS_CLOSED)->orWhere('is_open_for_reservation', false)->count(),
        ];

        $categories = [
            Facility::CATEGORY_COURT => Facility::where('category', Facility::CATEGORY_COURT)->count(),
            Facility::CATEGORY_CLUBHOUSE => Facility::where('category', Facility::CATEGORY_CLUBHOUSE)->count(),
            Facility::CATEGORY_HALL => Facility::where('category', Facility::CATEGORY_HALL)->count(),
            Facility::CATEGORY_PARK => Facility::where('category', Facility::CATEGORY_PARK)->count(),
            Facility::CATEGORY_POOL => Facility::where('category', Facility::CATEGORY_POOL)->count(),
            Facility::CATEGORY_OTHER => Facility::where('category', Facility::CATEGORY_OTHER)->count(),
        ];

        $query = Facility::query()->with('creator');

        if (! empty($filters['q'])) {
            $query->search((string) $filters['q']);
        }

        if (! empty($filters['category']) && $filters['category'] !== 'all') {
            $query->where('category', (string) $filters['category']);
        }

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $query->where('status', (string) $filters['status']);
        }

        if (isset($filters['is_open_for_reservation']) && $filters['is_open_for_reservation'] !== '' && $filters['is_open_for_reservation'] !== 'all') {
            $query->where('is_open_for_reservation', filter_var($filters['is_open_for_reservation'], FILTER_VALIDATE_BOOLEAN));
        }

        $perPage = (isset($filters['per_page']) && in_array((int) $filters['per_page'], [10, 15, 25, 50, 100], true))
            ? (int) $filters['per_page']
            : 15;

        $facilities = $query->orderByDesc('is_open_for_reservation')
            ->orderBy('name')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        return [
            'facilities' => $facilities,
            'metrics' => $metrics,
            'categories' => $categories,
        ];
    }

    /**
     * Determine whether a facility is available for reservation on a given date and time window.
     */
    public function isAvailableForSlot(Facility $facility, string $date, string $startTime, string $endTime): bool
    {
        if (! $facility->is_open_for_reservation || $facility->status !== Facility::STATUS_OPEN) {
            return false;
        }

        $targetDate = Carbon::parse($date)->startOfDay();
        $dateString = $targetDate->toDateString();

        if ($facility->available_from_date && $targetDate->lt($facility->available_from_date->copy()->startOfDay())) {
            return false;
        }

        if ($facility->available_until_date && $targetDate->gt($facility->available_until_date->copy()->startOfDay())) {
            return false;
        }

        if (in_array($dateString, $facility->unavailable_dates_list, true)) {
            return false;
        }

        $dayKey = strtolower($targetDate->format('D'));
        $allowedDays = is_array($facility->available_days) ? $facility->available_days : [];
        if (! empty($allowedDays) && ! in_array($dayKey, $allowedDays, true)) {
            return false;
        }

        $start = substr($startTime, 0, 5);
        $end = substr($endTime, 0, 5);
        $open = substr((string) $facility->opening_time, 0, 5);
        $close = substr((string) $facility->closing_time, 0, 5);

        if ($end <= $start || $start < $open || $end > $close) {
            return false;
        }

        return true;
    }

    /**
     * Create a new community facility and its reservation availability schedule.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?int $actorId = null): Facility
    {
        $actorId = $actorId ?? Auth::id();

        if (empty($data['code'])) {
            $latestId = (int) (Facility::max('id') ?? 0);
            $code = sprintf('FAC-%03d', $latestId + 1);
            $counter = $latestId + 2;
            while (Facility::where('code', $code)->exists()) {
                $code = sprintf('FAC-%03d', $counter);
                $counter++;
            }
            $data['code'] = $code;
        }

        if (empty($data['slug'])) {
            $baseSlug = Str::slug((string) $data['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Facility::where('slug', $slug)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $data['slug'] = $slug;
        }

        $data = $this->normalizeFacilityAttributes($data);
        $data['created_by'] = $actorId;

        $facility = Facility::create($data);

        AuditLogger::log(
            action: 'facility.create',
            description: "Added community facility '{$facility->name}' [{$facility->code}].",
            module: 'Facilities',
            auditable: $facility,
            newValues: $facility->only([
                'code', 'name', 'category', 'location', 'member_rate', 'non_member_rate',
                'is_open_for_reservation', 'status', 'opening_time', 'closing_time',
                'available_from_date', 'available_until_date', 'available_days',
            ]),
        );

        return $facility;
    }

    /**
     * Update an existing community facility and its availability settings.
     *
     * @param  array<string, mixed>  $data
     */
    public function update(Facility $facility, array $data): Facility
    {
        $oldValues = $facility->only([
            'code', 'name', 'category', 'location', 'member_rate', 'non_member_rate',
            'is_open_for_reservation', 'status', 'opening_time', 'closing_time',
            'available_from_date', 'available_until_date', 'available_days',
        ]);

        if (! empty($data['name']) && $data['name'] !== $facility->name && empty($data['slug'])) {
            $baseSlug = Str::slug((string) $data['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Facility::where('slug', $slug)->where('id', '!=', $facility->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $data['slug'] = $slug;
        }

        $data = $this->normalizeFacilityAttributes($data, $facility);
        $facility->update($data);

        $newValues = $facility->only([
            'code', 'name', 'category', 'location', 'member_rate', 'non_member_rate',
            'is_open_for_reservation', 'status', 'opening_time', 'closing_time',
            'available_from_date', 'available_until_date', 'available_days',
        ]);

        AuditLogger::log(
            action: 'facility.update',
            description: "Updated community facility '{$facility->name}' [{$facility->code}].",
            module: 'Facilities',
            auditable: $facility,
            oldValues: $oldValues,
            newValues: $newValues,
        );

        return $facility;
    }

    /**
     * Update a facility's date and time reservation availability schedule.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateAvailability(Facility $facility, array $data): Facility
    {
        $trackedKeys = [
            'is_open_for_reservation', 'status', 'opening_time', 'closing_time',
            'min_booking_hours', 'max_booking_hours', 'advance_lead_days',
            'available_from_date', 'available_until_date', 'available_days',
            'unavailable_dates', 'availability_notes',
        ];

        $oldValues = $facility->only($trackedKeys);
        $normalized = $this->normalizeFacilityAttributes($data, $facility);
        $facility->update(array_intersect_key($normalized, array_flip($trackedKeys)));

        AuditLogger::log(
            action: 'facility.update_availability',
            description: "Updated date/time reservation availability for '{$facility->name}' [{$facility->code}].",
            module: 'Facilities',
            auditable: $facility,
            oldValues: $oldValues,
            newValues: $facility->only($trackedKeys),
        );

        return $facility;
    }

    /**
     * Toggle whether a facility is open for reservation.
     */
    public function toggleReservationOpen(Facility $facility): Facility
    {
        $oldOpen = (bool) $facility->is_open_for_reservation;
        $oldStatus = $facility->status;
        $newOpen = ! $oldOpen;
        $newStatus = $newOpen ? Facility::STATUS_OPEN : $oldStatus;

        $facility->update([
            'is_open_for_reservation' => $newOpen,
            'status' => $newStatus,
        ]);

        AuditLogger::log(
            action: 'facility.toggle_reservation',
            description: ($newOpen ? 'Opened' : 'Closed')." facility '{$facility->name}' [{$facility->code}] for reservations.",
            module: 'Facilities',
            auditable: $facility,
            oldValues: ['is_open_for_reservation' => $oldOpen, 'status' => $oldStatus],
            newValues: ['is_open_for_reservation' => $newOpen, 'status' => $newStatus],
        );

        return $facility;
    }

    /**
     * Delete a facility record.
     */
    public function delete(Facility $facility): bool
    {
        $oldValues = $facility->only([
            'code', 'name', 'category', 'location', 'member_rate', 'non_member_rate',
            'is_open_for_reservation', 'status',
        ]);

        $name = $facility->name;
        $code = $facility->code;
        $deleted = (bool) $facility->delete();

        AuditLogger::log(
            action: 'facility.delete',
            description: "Deleted community facility '{$name}' [{$code}].",
            module: 'Facilities',
            auditable: $facility,
            oldValues: $oldValues,
        );

        return $deleted;
    }

    /**
     * Normalize boolean, time, and weekday array attributes.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function normalizeFacilityAttributes(array $data, ?Facility $existing = null): array
    {
        if (isset($data['opening_time'])) {
            $data['opening_time'] = substr((string) $data['opening_time'], 0, 5);
        }

        if (isset($data['closing_time'])) {
            $data['closing_time'] = substr((string) $data['closing_time'], 0, 5);
        }

        if (array_key_exists('available_days', $data)) {
            $days = is_array($data['available_days']) ? $data['available_days'] : [];
            $validDays = array_values(array_intersect(array_keys(Facility::WEEKDAYS), $days));
            $data['available_days'] = ! empty($validDays) ? $validDays : array_keys(Facility::WEEKDAYS);
        } elseif (! $existing) {
            $data['available_days'] = array_keys(Facility::WEEKDAYS);
        }

        $status = (string) ($data['status'] ?? $existing?->status ?? Facility::STATUS_OPEN);
        $isOpen = array_key_exists('is_open_for_reservation', $data)
            ? (bool) $data['is_open_for_reservation']
            : ($existing ? (bool) $existing->is_open_for_reservation : true);

        if ($status !== Facility::STATUS_OPEN) {
            $isOpen = false;
        }

        $data['status'] = $status;
        $data['is_open_for_reservation'] = $isOpen;

        return $data;
    }
}
