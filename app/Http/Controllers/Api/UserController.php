<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\ResetUserPasswordRequest;
use App\Http\Requests\Api\User\StoreUserRequest;
use App\Http\Requests\Api\User\UpdateUserRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Display a paginated listing of users with search and filter metrics.
     */
    public function index(Request $request): View|JsonResponse
    {
        $roles = Role::all();

        $roleMetrics = [];
        foreach ($roles as $role) {
            $roleMetrics[$role->name] = User::where('role', $role->name)->count();
        }

        $metrics = array_merge([
            'total' => User::count(),
            'all' => User::count(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
            'staff' => User::whereIn('role', ['admin', 'staff', 'guard'])->count(),
            'residents' => User::where('role', 'resident')->count(),
        ], $roleMetrics);

        $query = User::query();

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('mobile_number', 'like', "%{$search}%")
                    ->orWhere('house_no', 'like', "%{$search}%")
                    ->orWhere('street_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->input('role') !== 'all') {
            $query->where('role', $request->input('role'));
        }

        if ($request->filled('status') && $request->input('status') !== 'all') {
            $isActive = $request->input('status') === 'active';
            $query->where('is_active', $isActive);
        }

        $perPage = in_array($request->integer('per_page'), [10, 15, 25, 50, 100], true)
            ? $request->integer('per_page')
            : 15;

        $users = $query->orderByDesc('id')->paginate($perPage)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json([
                'users' => $users,
                'metrics' => $metrics,
                'roles' => $roles,
            ]);
        }

        return view('features.users.index', compact('users', 'metrics', 'roles'));
    }

    /**
     * Store a newly created user in the database.
     */
    public function store(StoreUserRequest $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        $validated['password'] = Hash::make($validated['password']);
        $validated['is_active'] = $request->boolean('is_active', true);

        if ($validated['role'] !== User::ROLE_RESIDENT) {
            $validated['residency_type'] = null;
        }

        $user = User::create($validated);

        AuditLogger::log(
            action: 'user.create',
            description: "Created new user account '{$user->name}' with role '{$user->roleLabel()}'.",
            module: 'Administration',
            auditable: $user,
            newValues: $user->only(['name', 'username', 'email', 'mobile_number', 'role', 'is_active', 'house_no', 'street_name', 'residency_type']),
        );

        $message = "User '{$user->name}' created successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'user' => $user,
            ], 201);
        }

        return redirect()->route('admin.users.index')->with('success', $message);
    }

    /**
     * Display the specified user details.
     */
    public function show(Request $request, User $user): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'user' => $user,
            ]);
        }

        return redirect()->route('admin.users.index');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse|JsonResponse
    {
        $validated = $request->validated();

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['role'] !== User::ROLE_RESIDENT) {
            $validated['residency_type'] = null;
        }

        $oldValues = $user->only(['name', 'username', 'email', 'mobile_number', 'role', 'is_active', 'house_no', 'street_name', 'residency_type']);

        $user->update($validated);

        $newValues = $user->only(['name', 'username', 'email', 'mobile_number', 'role', 'is_active', 'house_no', 'street_name', 'residency_type']);

        AuditLogger::log(
            action: 'user.update',
            description: "Updated user account details for '{$user->name}'.",
            module: 'Administration',
            auditable: $user,
            oldValues: $oldValues,
            newValues: $newValues,
        );

        $message = "User '{$user->name}' updated successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'user' => $user,
            ], 200);
        }

        return redirect()->route('admin.users.index')->with('success', $message);
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse|JsonResponse
    {
        if ($user->id === $request->user()?->id) {
            $errorMessage = 'Action blocked: You cannot delete your own active administrator account.';

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                ], 403);
            }

            return redirect()->route('admin.users.index')->with('error', $errorMessage);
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

        $message = "User account '{$userName}' was permanently removed.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', $message);
    }

    /**
     * Toggle active/suspended status for a user.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse|JsonResponse
    {
        if ($user->id === $request->user()?->id) {
            $errorMessage = 'Action blocked: You cannot deactivate your own active administrator account.';

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage,
                ], 403);
            }

            return redirect()->route('admin.users.index')->with('error', $errorMessage);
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

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $user->is_active,
                'message' => $message,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /**
     * Reset password for the specified user.
     */
    public function resetPassword(ResetUserPasswordRequest $request, User $user): RedirectResponse|JsonResponse
    {
        $temporaryPassword = $request->filled('password')
            ? (string) $request->input('password')
            : 'Pass'.Str::random(6).'!'.rand(10, 99);

        $user->password = Hash::make($temporaryPassword);
        $user->save();

        AuditLogger::log(
            action: 'user.password_reset',
            description: "Reset security password for user '{$user->name}'.",
            module: 'Administration',
            auditable: $user,
        );

        $message = "Password for '{$user->name}' has been reset to: {$temporaryPassword}";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'temporary_password' => $temporaryPassword,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }
}
