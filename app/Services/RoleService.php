<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class RoleService
{
    /**
     * Retrieve role management data including metrics, permissions, and active role.
     *
     * @return array{
     *     roles: Collection<int, Role>,
     *     activeRole: ?Role,
     *     permissions: \Illuminate\Support\Collection<string, Collection<int, Permission>>,
     *     allPermissions: Collection<int, Permission>,
     *     metrics: array{total_roles: int, total_permissions: int, assigned_users: int, modules_count: int}
     * }
     */
    public function getRoleManagementData(?string $activeRoleSlug = null): array
    {
        $roles = Role::withCount(['users', 'permissions'])
            ->where('name', '!=', User::ROLE_RESIDENT)
            ->get();
        $allPermissions = Permission::orderBy('id')->get();
        $groupedPermissions = $allPermissions->groupBy('module');

        $activeRole = null;
        if ($activeRoleSlug && $activeRoleSlug !== User::ROLE_RESIDENT) {
            $activeRole = Role::with('permissions')->where('name', $activeRoleSlug)->first();
        }

        if (! $activeRole) {
            $activeRole = $roles->first() ? Role::with('permissions')->find($roles->first()->id) : null;
        }

        $metrics = [
            'total_roles' => $roles->count(),
            'total_permissions' => $allPermissions->count(),
            'assigned_users' => User::where('role', '!=', User::ROLE_RESIDENT)->count(),
            'modules_count' => $groupedPermissions->count(),
        ];

        return [
            'roles' => $roles,
            'activeRole' => $activeRole,
            'permissions' => $groupedPermissions,
            'allPermissions' => $allPermissions,
            'metrics' => $metrics,
        ];
    }

    /**
     * Create a new security role and optionally synchronize its initial permissions.
     *
     * @param  array<string, mixed>  $attributes
     * @param  array<int, int>  $permissionIds
     */
    public function createRole(array $attributes, array $permissionIds = []): Role
    {
        $role = Role::create([
            'name' => $attributes['name'],
            'display_name' => $attributes['display_name'],
            'description' => $attributes['description'] ?? null,
        ]);

        if (! empty($permissionIds)) {
            $role->permissions()->sync($permissionIds);
        }

        AuditLogger::log(
            action: 'role.create',
            description: "Created new security role '{$role->display_name}'.",
            module: 'Administration',
            auditable: $role,
            newValues: [
                'name' => $role->name,
                'display_name' => $role->display_name,
                'description' => $role->description,
                'permissions_count' => count($permissionIds),
            ],
        );

        return $role;
    }

    /**
     * Update an existing security role details.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function updateRole(Role $role, array $attributes): Role
    {
        $oldValues = $role->only(['name', 'display_name', 'description']);

        $role->update([
            'name' => $attributes['name'],
            'display_name' => $attributes['display_name'],
            'description' => $attributes['description'] ?? null,
        ]);

        $newValues = $role->only(['name', 'display_name', 'description']);

        AuditLogger::log(
            action: 'role.update',
            description: "Updated security role '{$role->display_name}'.",
            module: 'Administration',
            auditable: $role,
            oldValues: $oldValues,
            newValues: $newValues,
        );

        return $role;
    }

    /**
     * Remove an existing security role ensuring no active users are currently assigned.
     *
     * @return array{success: bool, message: string, code?: int}
     */
    public function deleteRole(Role $role): array
    {
        if ($role->isSystem()) {
            return [
                'success' => false,
                'message' => "The '{$role->display_name}' role is a protected system default role and cannot be deleted.",
                'code' => 422,
            ];
        }

        $assignedCount = User::where('role', $role->name)->count();

        if ($assignedCount > 0) {
            return [
                'success' => false,
                'message' => "Cannot delete role '{$role->display_name}' because {$assignedCount} active user account(s) are currently assigned to it.",
                'code' => 422,
            ];
        }

        $roleName = $role->display_name;
        $oldValues = $role->only(['id', 'name', 'display_name', 'description']);

        $role->permissions()->detach();
        $role->delete();

        AuditLogger::log(
            action: 'role.delete',
            description: "Permanently removed security role '{$roleName}'.",
            module: 'Administration',
            auditable: null,
            oldValues: $oldValues,
        );

        return [
            'success' => true,
            'message' => "Role '{$roleName}' was permanently removed.",
        ];
    }

    /**
     * Synchronize permissions assigned to a role.
     *
     * @param  array<int, int>  $permissionIds
     */
    public function syncRolePermissions(Role $role, array $permissionIds): Role
    {
        // System protected admin role always retains all system permissions
        if ($role->name === 'admin') {
            $permissionIds = Permission::pluck('id')->all();
        }

        $previousPermissions = $role->permissions()->pluck('name')->all();
        $role->permissions()->sync($permissionIds);
        $updatedPermissions = $role->permissions()->pluck('name')->all();

        AuditLogger::log(
            action: 'role.permissions_sync',
            description: "Synchronized permissions for role '{$role->display_name}' (".count($updatedPermissions).' permissions assigned).',
            module: 'Administration',
            auditable: $role,
            oldValues: ['permissions' => $previousPermissions],
            newValues: ['permissions' => $updatedPermissions],
        );

        return $role;
    }

    /**
     * Create a new granular permission in the system.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createPermission(array $attributes): Permission
    {
        $permission = Permission::create([
            'name' => $attributes['name'],
            'display_name' => $attributes['display_name'],
            'module' => $attributes['module'],
            'description' => $attributes['description'] ?? null,
        ]);

        AuditLogger::log(
            action: 'permission.create',
            description: "Created new system permission '{$permission->display_name}' ({$permission->name}) in '{$permission->module}' module.",
            module: 'Administration',
            auditable: $permission,
            newValues: [
                'name' => $permission->name,
                'display_name' => $permission->display_name,
                'module' => $permission->module,
                'description' => $permission->description,
            ],
        );

        return $permission;
    }
}
