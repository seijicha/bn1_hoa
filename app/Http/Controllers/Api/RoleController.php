<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Role\StorePermissionRequest;
use App\Http\Requests\Api\Role\StoreRoleRequest;
use App\Http\Requests\Api\Role\SyncRolePermissionsRequest;
use App\Http\Requests\Api\Role\UpdateRoleRequest;
use App\Http\Resources\Api\Role\RoleResource;
use App\Models\Role;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoleController extends Controller
{
    public function __construct(
        protected RoleService $roleService
    ) {}

    /**
     * Display a listing of roles and the permissions assignment matrix.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->roleService->getRoleManagementData($request->query('active_role'));

        if ($request->wantsJson()) {
            return response()->json([
                'roles' => $data['roles'],
                'active_role' => $data['activeRole'],
                'permissions' => $data['allPermissions'],
                'metrics' => $data['metrics'],
            ]);
        }

        return view('features.roles.index', $data);
    }

    /**
     * Store a newly created role in the database.
     */
    public function store(StoreRoleRequest $request): RedirectResponse|JsonResponse
    {
        $role = $this->roleService->createRole(
            $request->validated(),
            $request->validated('permissions', [])
        );

        $message = "Role '{$role->display_name}' was created successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'role' => new RoleResource($role->load('permissions')),
            ], 201);
        }

        return redirect()
            ->route('admin.roles.index', ['active_role' => $role->name])
            ->with('success', $message);
    }

    /**
     * Display the specified role details.
     */
    public function show(Role $role, Request $request): JsonResponse|RedirectResponse
    {
        $role->load(['permissions', 'users']);

        if ($request->wantsJson()) {
            return response()->json([
                'role' => new RoleResource($role),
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
        $updatedRole = $this->roleService->updateRole($role, $request->validated());
        $message = "Role '{$updatedRole->display_name}' was updated successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'role' => new RoleResource($updatedRole),
            ]);
        }

        return redirect()
            ->route('admin.roles.index', ['active_role' => $updatedRole->name])
            ->with('success', $message);
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role, Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->roleService->deleteRole($role);

        if (! $result['success']) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], $result['code'] ?? 422);
            }

            return redirect()
                ->route('admin.roles.index')
                ->with('error', $result['message']);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
            ]);
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', $result['message']);
    }

    /**
     * Synchronize permissions for a specific role.
     */
    public function syncPermissions(SyncRolePermissionsRequest $request, Role $role): RedirectResponse|JsonResponse
    {
        $updatedRole = $this->roleService->syncRolePermissions(
            $role,
            $request->validated('permissions', [])
        );

        $message = "Permissions for '{$updatedRole->display_name}' were updated successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'role' => new RoleResource($updatedRole->load('permissions')),
            ]);
        }

        return redirect()
            ->route('admin.roles.index', ['active_role' => $updatedRole->name])
            ->with('success', $message);
    }

    /**
     * Store a newly created permission in the database.
     */
    public function storePermission(StorePermissionRequest $request): RedirectResponse|JsonResponse
    {
        $permission = $this->roleService->createPermission($request->validated());
        $message = "Permission '{$permission->display_name}' was created successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'permission' => $permission,
            ], 201);
        }

        return redirect()
            ->route('admin.roles.index')
            ->with('success', $message);
    }
}
