<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResidentLoginRequest;
use App\Http\Requests\Auth\ResidentRegisterRequest;
use App\Models\User;
use App\Services\AuthenticationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ResidentAuthController extends Controller
{
    public function __construct(
        protected AuthenticationService $authService
    ) {}

    /**
     * Display the resident login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            if ($user->isResident()) {
                return redirect()->route('portal.dashboard');
            }
        }

        return view('public.auth.login.index');
    }

    /**
     * Display the resident registration form.
     */
    public function showRegisterForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            if ($user->isResident()) {
                return redirect()->route('portal.dashboard');
            }
        }

        return view('public.auth.register.index');
    }

    /**
     * Handle resident registration submission.
     * Note: Registered accounts start as inactive and require admin approval.
     */
    public function register(ResidentRegisterRequest $request): RedirectResponse
    {
        $this->authService->registerResident($request);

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
        $user = $this->authService->loginResident($request);

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))
                ->with('success', "Welcome back, {$user->name}!");
        }

        return redirect()->intended(route('portal.dashboard'))
            ->with('success', "Welcome back, {$user->name}!");
    }

    /**
     * Destroy resident authenticated session.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logoutResident($request);

        return redirect()->route('login')
            ->with('info', 'You have been signed out successfully.');
    }
}
