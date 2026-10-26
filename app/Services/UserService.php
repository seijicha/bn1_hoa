<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserService
{
    /**
     * Retrieve paginated users, calculated role/status metrics, and all system roles.
     *
     * @param  array<string, mixed>  $filters
     * @return array{users: LengthAwarePaginator<User>, metrics: array<string, int>, roles: Collection<int, Role>}
     */
    public function getManagementData(array $filters = []): array
    {
        $roles = Role::all();

        $roleMetrics = [];
        foreach ($roles as $role) {
            $roleMetrics[$role->name] = User::where('role', $role->name)->count();
        }

        $staffTotal = User::whereIn('role', ['admin', 'staff', 'guard'])->count();
        $metrics = array_merge([
            'total' => User::count(),
            'all' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'staff' => $staffTotal,
            'residents' => User::where('role', 'resident')->count(),
        ], $roleMetrics);
        $metrics['staff_total'] = $staffTotal;

        $query = User::query();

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

        if (! empty($filters['role']) && $filters['role'] !== 'all') {
            $query->where('role', $filters['role']);
        }

        if (! empty($filters['status']) && $filters['status'] !== 'all') {
            $isActive = $filters['status'] === 'active';
            $query->where('is_active', $isActive);
        }

        $perPage = (isset($filters['per_page']) && in_array((int) $filters['per_page'], [10, 15, 25, 50, 100], true))
            ? (int) $filters['per_page']
            : 15;

        $users = $query->orderByDesc('id')->paginate($perPage)->withQueryString();

        return [
            'users' => $users,
            'metrics' => $metrics,
            'roles' => $roles,
        ];
    }

    /**
     * Create a new user account and record audit telemetry.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createUser(array $attributes): User
    {
        $attributes['password'] = Hash::make($attributes['password']);
        $attributes['is_active'] = (bool) ($attributes['is_active'] ?? true);

        if ($attributes['role'] !== User::ROLE_RESIDENT) {
            $attributes['residency_type'] = null;
        }

        $user = User::create($attributes);

        AuditLogger::log(
            action: 'user.create',
            description: "Created new user account '{$user->name}' with role '{$user->roleLabel()}'.",
            module: 'Administration',
            auditable: $user,
            newValues: $user->only(['name', 'username', 'email', 'mobile_number', 'role', 'is_active', 'house_no', 'street_name', 'residency_type']),
        );

        return $user;
    }

    /**
     * Update an existing user account and record state diff in audit telemetry.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateUser(User $user, array $attributes): User
    {
        if (! empty($attributes['password'])) {
            $attributes['password'] = Hash::make($attributes['password']);
        } else {
            unset($attributes['password']);
        }

        $attributes['is_active'] = (bool) ($attributes['is_active'] ?? false);

        if ($attributes['role'] !== User::ROLE_RESIDENT) {
            $attributes['residency_type'] = null;
        }

        $trackedKeys = [
            'name',
            'username',
            'email',
            'mobile_number',
            'role',
            'is_active',
            'house_no',
            'street_name',
            'residency_type',
            'emergency_contact_name',
            'emergency_contact_phone',
            'move_in_date',
        ];
        $oldValues = $user->only($trackedKeys);

        $user->update($attributes);

        $newValues = $user->fresh()->only($trackedKeys);

        AuditLogger::log(
            action: 'user.update',
            description: "Updated user account details for '{$user->name}'.",
            module: 'Administration',
            auditable: $user,
            oldValues: $oldValues,
            newValues: $newValues,
        );

        return $user;
    }

    /**
     * Permanently remove a user with self-deletion protection.
     *
     * @return array{success: bool, message: string, code?: int}
     */
    public function deleteUser(User $user, ?User $actor = null): array
    {
        if ($actor && $user->id === $actor->id) {
            return [
                'success' => false,
                'message' => 'Action blocked: You cannot delete your own active administrator account.',
                'code' => 403,
            ];
        }

        $userName = $user->name;
        $oldValues = $user->only(['id', 'name', 'username', 'email', 'role', 'is_active']);

        $user->delete();

        AuditLogger::log(
            action: 'user.delete',
            description: "Permanently deleted user account '{$userName}'.",
            module: 'Administration',
            auditable: null,
            oldValues: $oldValues,
        );

        return [
            'success' => true,
            'message' => "User account '{$userName}' was permanently removed.",
        ];
    }

    /**
     * Toggle active/suspended status with self-suspension protection.
     *
     * @return array{success: bool, is_active?: bool, message: string, code?: int}
     */
    public function toggleUserStatus(User $user, ?User $actor = null): array
    {
        if ($actor && $user->id === $actor->id) {
            return [
                'success' => false,
                'message' => 'Action blocked: You cannot deactivate your own active administrator account.',
                'code' => 403,
            ];
        }

        $oldStatus = $user->is_active;
        $user->is_active = ! $user->is_active;
        $user->save();

        AuditLogger::log(
            action: 'user.status_toggle',
            description: "Changed status of user '{$user->name}' from ".($oldStatus ? 'Active' : 'Suspended').' to '.($user->is_active ? 'Active' : 'Suspended').'.',
            module: 'Administration',
            auditable: $user,
            oldValues: ['is_active' => $oldStatus],
            newValues: ['is_active' => $user->is_active],
        );

        $message = $user->is_active
            ? "User '{$user->name}' has been activated."
            : "User '{$user->name}' has been deactivated/suspended.";

        return [
            'success' => true,
            'is_active' => $user->is_active,
            'message' => $message,
        ];
    }

    /**
     * Reset user password to a specified or generated temporary secret.
     *
     * @return array{user: User, temporary_password: string, message: string}
     */
    public function resetUserPassword(User $user, ?string $specifiedPassword = null): array
    {
        $temporaryPassword = ! empty($specifiedPassword)
            ? $specifiedPassword
            : 'Pass'.Str::random(6).'!'.rand(10, 99);

        $user->password = Hash::make($temporaryPassword);
        $user->save();

        AuditLogger::log(
            action: 'user.password_reset',
            description: "Reset security password for user '{$user->name}'.",
            module: 'Administration',
            auditable: $user,
        );

        return [
            'user' => $user,
            'temporary_password' => $temporaryPassword,
            'message' => "Password for '{$user->name}' has been reset to: {$temporaryPassword}",
        ];
    }
}
