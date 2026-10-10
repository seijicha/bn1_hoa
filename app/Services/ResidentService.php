<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class ResidentService
{
    /**
     * Predefined Bagong Nayon 1 residential street names.
     *
     * @var list<string>
     */
    protected const STREETS = [
        'Sampaguita St.',
        'Rosal St.',
        'Ilang-Ilang St.',
        'Camia St.',
        'Gumamela St.',
        'Santan St.',
        'Jasmine St.',
        'Dahlia St.',
    ];

    /**
     * Retrieve paginated resident directory, metrics, and street options.
     *
     * @param  array<string, mixed>  $filters
     * @return array{residents: LengthAwarePaginator<User>, metrics: array<string, int>, streets: list<string>}
     */
    public function getManagementData(array $filters = []): array
    {
        $metrics = [
            'total' => User::residents()->count(),
            'homeowners' => User::homeowners()->count(),
            'tenants' => User::tenants()->count(),
            'dependents' => User::dependents()->count(),
            'active' => User::residents()->where('is_active', true)->count(),
            'inactive' => User::residents()->where('is_active', false)->count(),
            'verified' => User::residents()->whereNotNull('email_verified_at')->count(),
            'unverified' => User::residents()->whereNull('email_verified_at')->count(),
        ];

        $query = User::residents();

        if (! empty($filters['q'])) {
            $search = trim((string) $filters['q']);
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('house_no', 'like', "%{$search}%")
                    ->orWhere('street_name', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['residency_type']) && $filters['residency_type'] !== 'all') {
            $query->where('residency_type', $filters['residency_type']);
        }

        if (! empty($filters['street']) && $filters['street'] !== 'all') {
            $query->where('street_name', $filters['street']);
        }

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $isActive = $filters['status'] === 'active';
            $query->where('is_active', $isActive);
        }

        if (! empty($filters['verification']) && $filters['verification'] !== 'all') {
            if ($filters['verification'] === 'verified') {
                $query->whereNotNull('email_verified_at');
            } elseif ($filters['verification'] === 'unverified') {
                $query->whereNull('email_verified_at');
            }
        }

        $perPage = (isset($filters['per_page']) && in_array((int) $filters['per_page'], [10, 15, 25, 50, 100], true))
            ? (int) $filters['per_page']
            : 15;

        $residents = $query->orderByDesc('id')->paginate($perPage)->withQueryString();

        return [
            'residents' => $residents,
            'metrics' => $metrics,
            'streets' => $this->getStreetOptions(),
        ];
    }

    /**
     * Create a new resident in the directory and record audit telemetry.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createResident(array $attributes): User
    {
        $attributes['role'] = User::ROLE_RESIDENT;
        $attributes['is_active'] = (bool) ($attributes['is_active'] ?? true);
        $attributes['residency_type'] = $attributes['residency_type'] ?? 'homeowner';

        if (empty($attributes['password'])) {
            $attributes['password'] = Hash::make('Password123!');
        } else {
            $attributes['password'] = Hash::make($attributes['password']);
        }

        if (! empty($attributes['is_verified'])) {
            $attributes['email_verified_at'] = now();
        }
        unset($attributes['is_verified'], $attributes['password_confirmation']);

        $resident = User::create($attributes);

        AuditLogger::log(
            action: 'resident.create',
            description: "Registered new resident '{$resident->name}' ({$resident->residencyTypeLabel()}) at {$resident->formattedAddress()}.",
            module: 'Residents',
            auditable: $resident,
            newValues: $resident->only([
                'name',
                'username',
                'email',
                'mobile_number',
                'residency_type',
                'house_no',
                'street_name',
                'is_active',
                'emergency_contact_name',
                'emergency_contact_phone',
                'move_in_date',
            ]),
        );

        return $resident;
    }

    /**
     * Update an existing resident profile and record audit telemetry.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateResident(User $resident, array $attributes): User
    {
        $trackedKeys = [
            'name',
            'username',
            'email',
            'mobile_number',
            'residency_type',
            'house_no',
            'street_name',
            'is_active',
            'emergency_contact_name',
            'emergency_contact_phone',
            'move_in_date',
        ];

        $oldValues = $resident->only($trackedKeys);

        $attributes['is_active'] = (bool) ($attributes['is_active'] ?? false);

        if (! empty($attributes['password'])) {
            $attributes['password'] = Hash::make($attributes['password']);
        } else {
            unset($attributes['password']);
        }

        $isVerified = (bool) ($attributes['is_verified'] ?? false);
        $attributes['email_verified_at'] = $isVerified ? ($resident->email_verified_at ?? now()) : null;
        unset($attributes['is_verified']);

        $resident->update($attributes);

        $newValues = $resident->fresh()->only($trackedKeys);

        AuditLogger::log(
            action: 'resident.update',
            description: "Updated profile details for resident '{$resident->name}'.",
            module: 'Residents',
            auditable: $resident,
            oldValues: $oldValues,
            newValues: $newValues,
        );

        return $resident;
    }

    /**
     * Toggle active status of a resident.
     */
    public function toggleStatus(User $resident): User
    {
        $oldStatus = $resident->is_active;
        $newStatus = ! $oldStatus;

        $resident->update(['is_active' => $newStatus]);

        AuditLogger::log(
            action: 'resident.toggle_status',
            description: "Toggled status of resident '{$resident->name}' from ".($oldStatus ? 'Active' : 'Inactive').' to '.($newStatus ? 'Active' : 'Inactive').'.',
            module: 'Residents',
            auditable: $resident,
            oldValues: ['is_active' => $oldStatus],
            newValues: ['is_active' => $newStatus],
        );

        return $resident;
    }

    /**
     * Delete a resident from the directory.
     */
    public function deleteResident(User $resident): bool
    {
        $residentName = $resident->name;

        AuditLogger::log(
            action: 'resident.delete',
            description: "Removed resident profile for '{$residentName}' ({$resident->residencyTypeLabel()}).",
            module: 'Residents',
            auditable: $resident,
            oldValues: $resident->only(['id', 'name', 'email', 'residency_type', 'house_no', 'street_name']),
        );

        return (bool) $resident->delete();
    }

    /**
     * Return list of Bagong Nayon 1 streets.
     *
     * @return list<string>
     */
    public function getStreetOptions(): array
    {
        return self::STREETS;
    }
}
