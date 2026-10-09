<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\AdminLoginRequest;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAuthController extends Controller
{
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

        return redirect()->intended(route('admin.dashboard'))
            ->with('success', "Welcome back, {$user->name} ({$user->roleLabel()})!");
    }

    /**
     * Destroy an authenticated administrative session.
     */
    public function logout(Request $request): RedirectResponse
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

        return redirect()->route('admin.login')
            ->with('info', 'You have been safely signed out of the HOA Administrative Console.');
    }
}
