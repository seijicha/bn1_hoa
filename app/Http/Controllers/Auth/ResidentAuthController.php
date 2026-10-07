<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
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
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'mobile_number' => ['nullable', 'string', 'max:25'],
            'house_no' => ['required', 'string', 'max:50'],
            'street_name' => ['required', 'string', 'max:150'],
            'residency_type' => ['required', 'string', 'in:homeowner,tenant,dependent'],
            'proof_of_residency' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'password' => ['required', 'string', 'confirmed', Password::min(8)],
        ], [
            'username.unique' => 'This username is already taken by another resident.',
            'email.unique' => 'An account with this email address already exists in the system.',
            'password.confirmed' => 'The password confirmation does not match.',
            'proof_of_residency.max' => 'Proof of residency document must not exceed 5MB.',
        ]);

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
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('login')).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'login' => trans('auth.throttle', [
                    'seconds' => $seconds,
                    'minutes' => (int) ceil($seconds / 60),
                ]),
            ]);
        }

        $login = $request->input('login');
        $password = $request->input('password');
        $remember = $request->boolean('remember');

        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (! Auth::attempt([$fieldType => $login, 'password' => $password], $remember)) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'login' => __('auth.failed'),
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        // Check if account is active / approved by admin
        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'login' => 'Your account registration is pending HOA administrator approval. You will receive access once approved.',
            ]);
        }

        $request->session()->regenerate();
        RateLimiter::clear($throttleKey);

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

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
