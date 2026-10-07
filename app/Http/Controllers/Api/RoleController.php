<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Role\StorePermissionRequest;
use App\Http\Requests\Api\Role\StoreRoleRequest;
use App\Http\Requests\Api\Role\SyncRolePermissionsRequest;
use App\Http\Requests\Api\Role\UpdateRoleRequest;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * Display a listing of roles and the permissions assignment matrix.
     */
    public function index(Request $request): View|JsonResponse
    {
        $roles = Role::withCount(['users', 'permissions'])->get();
        $allPermissions = Permission::orderBy('id')->get();
        $groupedPermissions = $allPermissions->groupBy('module');

        $activeRoleSlug = $request->query('active_role', $roles->first()?->name);
        $activeRole = Role::with('permissions')->where('name', $activeRoleSlug)->first() ?? $roles->first();

        $metrics = [
            'total_roles' => $roles->count(),
            'total_permissions' => $allPermissions->count(),
            'assigned_users' => User::count(),
            'modules_count' => $groupedPermissions->count(),
        ];

        if ($request->wantsJson()) {
            return response()->json([
                'roles' => $roles,
                'active_role' => $activeRole,
                'permissions' => $allPermissions,
                'metrics' => $metrics,
            ]);
        }

        return view('admin.roles.index', [
            'roles' => $roles,
            'activeRole' => $activeRole,
            'permissions' => $groupedPermissions,
            'allPermissions' => $allPermissions,
            'metrics' => $metrics,
        ]);
    }

    /**
     * Store a newly created role in the database.
     */
    public function store(StoreRoleRequest $request): RedirectResponse|JsonResponse
    {
        $role = Role::create([
            'name' => $request->validated('name'),
            'display_name' => $request->validated('display_name'),
            'description' => $request->validated('description'),
        ]);

        if ($request->filled('permissions')) {
            $role->permissions()->sync($request->validated('permissions'));
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Role '{$role->display_name}' was created successfully.",
                'role' => $role->load('permissions'),
            ], 201);
        }

        return redirect()
            ->route('admin.roles.index', ['active_role' => $role->name])
            ->with('success', "Role '{$role->display_name}' was created successfully.");
    }

    /**
     * Display the specified role details.
     */
    public function show(Role $role, Request $request): JsonResponse|RedirectResponse
    {
        $role->load(['permissions', 'users']);

        if ($request->wantsJson()) {
            return response()->json([
                'role' => $role,
                'permission_ids' => $role->permissions->pluck('id')->all(),
            ]);
        }

        return redirect()->route('admin.roles.index', ['active_role' => $role->name]);
    }

    /**
     * Update the specified role in the database.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse|JsonResponse
    {
        $role->update([
            'name' => $request->validated('name'),
            'display_name' => $request->validated('display_name'),
            'description' => $request->validated('description'),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Role '{$role->display_name}' was updated successfully.",
                'role' => $role,
            ]);
        }

        return redirect()
            ->route('admin.roles.index', ['active_role' => $role->name])
            ->with('success', "Role '{$role->display_name}' was updated successfully.");
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role, Request $request): RedirectResponse|JsonResponse
    {
        $assignedCount = $role->users()->count();

        if ($assignedCount > 0) {
            $errorMsg = "Cannot delete role '{$role->display_name}' because {$assignedCount} active user account(s) are currently assigned to it.";

            if ($request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 422);
            }

            return redirect()
                ->route('admin.roles.index')
                ->with('error', $errorMsg);
        }

        $roleName = $role->display_name;
        $role->permissions()->detach();
        $role->delete();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Role '{$roleName}' was permanently removed.",
            ]);
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Role '{$roleName}' was permanently removed.");
    }

    /**
     * Synchronize permissions for a specific role.
     */
    public function syncPermissions(SyncRolePermissionsRequest $request, Role $role): RedirectResponse|JsonResponse
    {
        $permissionIds = $request->validated('permissions', []);
        $role->permissions()->sync($permissionIds);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Permissions for '{$role->display_name}' were updated successfully.",
                'role' => $role->load('permissions'),
            ]);
        }

        return redirect()
            ->route('admin.roles.index', ['active_role' => $role->name])
            ->with('success', "Permissions for '{$role->display_name}' were updated successfully.");
    }

    /**
     * Store a newly created permission in the database.
     */
    public function storePermission(StorePermissionRequest $request): RedirectResponse|JsonResponse
    {
        $permission = Permission::create([
            'name' => $request->validated('name'),
            'display_name' => $request->validated('display_name'),
            'module' => $request->validated('module'),
            'description' => $request->validated('description'),
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Permission '{$permission->display_name}' was created successfully.",
                'permission' => $permission,
            ], 201);
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', "Permission '{$permission->display_name}' was created successfully.");
    }
}
