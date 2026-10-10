<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\ResetUserPasswordRequest;
use App\Http\Requests\Api\User\StoreUserRequest;
use App\Http\Requests\Api\User\UpdateUserRequest;
use App\Http\Resources\Api\User\UserResource;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        protected UserService $userService
    ) {}

    /**
     * Display a paginated listing of users with search and filter metrics.
     */
    public function index(Request $request): View|JsonResponse
    {
        $data = $this->userService->getManagementData($request->query());

        if ($request->wantsJson()) {
            return response()->json([
                'users' => $data['users'],
                'metrics' => $data['metrics'],
                'roles' => $data['roles'],
            ]);
        }

        return view('features.users.index', $data);
    }

    /**
     * Store a newly created user in the database.
     */
    public function store(StoreUserRequest $request): RedirectResponse|JsonResponse
    {
        $user = $this->userService->createUser($request->validated());
        $message = "User '{$user->name}' created successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'user' => new UserResource($user),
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
                'user' => new UserResource($user),
            ]);
        }

        return redirect()->route('admin.users.index');
    }

    /**
     * Update the specified user in storage.
     */
    public function update(UpdateUserRequest $request, User $user): RedirectResponse|JsonResponse
    {
        $updatedUser = $this->userService->updateUser($user, $request->validated());
        $message = "User '{$updatedUser->name}' updated successfully.";

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'user' => new UserResource($updatedUser),
            ], 200);
        }

        return redirect()->route('admin.users.index')->with('success', $message);
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $result = $this->userService->deleteUser($user, $request->user());

        if (! $result['success']) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], $result['code'] ?? 403);
            }

            return redirect()->route('admin.users.index')->with('error', $result['message']);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
            ]);
        }

        return redirect()->route('admin.users.index')->with('success', $result['message']);
    }

    /**
     * Toggle active/suspended status for a user.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse|JsonResponse
    {
        $result = $this->userService->toggleUserStatus($user, $request->user());

        if (! $result['success']) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'],
                ], $result['code'] ?? 403);
            }

            return redirect()->route('admin.users.index')->with('error', $result['message']);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'is_active' => $result['is_active'],
                'message' => $result['message'],
            ]);
        }

        return redirect()->back()->with('success', $result['message']);
    }

    /**
     * Reset password for the specified user.
     */
    public function resetPassword(ResetUserPasswordRequest $request, User $user): RedirectResponse|JsonResponse
    {
        $result = $this->userService->resetUserPassword(
            $user,
            $request->filled('password') ? (string) $request->input('password') : null
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'temporary_password' => $result['temporary_password'],
            ]);
        }

        return redirect()->back()->with('success', $result['message']);
    }
}
