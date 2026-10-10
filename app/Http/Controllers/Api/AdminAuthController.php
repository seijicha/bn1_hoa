<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\AdminLoginRequest;
use App\Services\AuthenticationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
    public function __construct(
        protected AuthenticationService $authService
    ) {}

    /**
     * Display the dedicated administrative login form.
     */
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('features.auth.login.index');
    }

    /**
     * Handle an incoming administrative authentication request.
     */
    public function login(AdminLoginRequest $request): RedirectResponse
    {
        $user = $this->authService->loginAdmin($request);

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', "Welcome back, {$user->name} ({$user->roleLabel()})!");
    }

    /**
     * Destroy an authenticated administrative session.
     */
    public function logout(Request $request): RedirectResponse
    {
        $this->authService->logoutAdmin($request);

        return redirect()->route('admin.login')
            ->with('info', 'You have been safely signed out of the HOA Administrative Console.');
    }
}
