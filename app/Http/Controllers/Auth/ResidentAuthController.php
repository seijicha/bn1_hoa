<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResidentLoginRequest;
use App\Http\Requests\Auth\ResidentRegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ResidentAuthController extends Controller
{
    /**
     * Display the resident login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('public.landing');
        }

        return view('auth.login');
    }

    /**
     * Display the resident registration form.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('public.landing');
        }

        return view('auth.register');
    }

    /**
     * Handle resident registration submission.
     * Note: Registered accounts start as inactive and require admin approval.
     */
    public function register(ResidentRegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $proofPath = null;
        if ($request->hasFile('proof_of_residency')) {
            $proofPath = $request->file('proof_of_residency')->store('proofs_of_residency', 'local');
        }

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'mobile_number' => $validated['mobile_number'] ?? null,
            'house_no' => $validated['house_no'],
            'street_name' => $validated['street_name'],
            'residency_type' => $validated['residency_type'],
            'proof_of_residency_path' => $proofPath,
            'password' => Hash::make($validated['password']),
            'role' => User::ROLE_RESIDENT,
            'is_active' => false, // Requires admin approval before activation
        ]);

        return redirect()->route('login')->with(
            'success',
            'Your registration request has been submitted successfully! Please allow 1-2 business days for HOA administration to verify your residency details and activate your account.'
        );
    }

    /**
     * Handle resident authentication.
     */
    public function login(ResidentLoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        /** @var User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', "Welcome back, {$user->name}!");
        }

        return redirect()->intended(route('public.landing'))
            ->with('success', "Welcome back, {$user->name}!");
    }

    /**
     * Destroy resident authenticated session.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('info', 'You have been signed out successfully.');
    }
}
