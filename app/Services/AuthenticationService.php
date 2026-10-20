<?php

declare(strict_types=1);

namespace App\Services;

use App\Http\Requests\Api\Auth\AdminLoginRequest;
use App\Http\Requests\Auth\ResidentLoginRequest;
use App\Http\Requests\Auth\ResidentRegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthenticationService
{
    /**
     * Authenticate an administrator or staff member.
     */
    public function loginAdmin(AdminLoginRequest $request): User
    {
        $request->authenticate();
        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        AuditLogger::log(
            action: 'auth.admin_login',
            description: "Administrator '{$user->name}' ({$user->roleLabel()}) successfully logged in.",
            module: 'Authentication',
            auditable: $user,
            user: $user,
        );

        return $user;
    }

    /**
     * Destroy an authenticated administrative session and record audit trail.
     */
    public function logoutAdmin(Request $request): ?User
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user) {
            AuditLogger::log(
                action: 'auth.admin_logout',
                description: "Administrator '{$user->name}' signed out of the administrative console.",
                module: 'Authentication',
                auditable: $user,
                user: $user,
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $user;
    }

    /**
     * Handle resident registration submission.
     */
    public function registerResident(ResidentRegisterRequest $request): User
    {
        $validated = $request->validated();

        $proofPath = null;
        if ($request->hasFile('proof_of_residency')) {
            $proofPath = $request->file('proof_of_residency')->store('proofs_of_residency', 'local');
        }

        $user = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'mobile_number' => $validated['mobile_number'] ?? null,
            'house_no' => $validated['house_no'],
            'street_name' => $validated['street_name'],
            'residency_type' => $validated['residency_type'],
            'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
            'move_in_date' => $validated['move_in_date'] ?? null,
            'proof_of_residency_path' => $proofPath,
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_RESIDENT,
            'is_active' => false,
        ]);

        AuditLogger::log(
            action: 'resident.registered',
            description: "New resident '{$user->name}' submitted account registration (pending verification).",
            module: 'Authentication',
            auditable: $user,
            newValues: $user->only(['name', 'username', 'email', 'mobile_number', 'house_no', 'street_name', 'residency_type', 'emergency_contact_name', 'emergency_contact_phone', 'move_in_date']),
            user: $user,
        );

        app(AccountVerificationService::class)->createForUser($user, [
            'document_path' => $proofPath,
            'document_type' => $proofPath ? 'barangay_cert' : null,
        ]);

        return $user;
    }

    /**
     * Authenticate a resident portal user.
     */
    public function loginResident(ResidentLoginRequest $request): User
    {
        $request->authenticate();
        $request->session()->regenerate();

        /** @var User $user */
        $user = Auth::user();

        AuditLogger::log(
            action: 'auth.resident_login',
            description: "Resident '{$user->name}' logged in to resident portal.",
            module: 'Authentication',
            auditable: $user,
            user: $user,
        );

        return $user;
    }

    /**
     * Terminate an active resident portal session.
     */
    public function logoutResident(Request $request): ?User
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user) {
            AuditLogger::log(
                action: 'auth.resident_logout',
                description: "Resident '{$user->name}' signed out of the resident portal.",
                module: 'Authentication',
                auditable: $user,
                user: $user,
            );
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $user;
    }
}
