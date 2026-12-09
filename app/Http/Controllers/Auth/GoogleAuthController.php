<?php

declare(strict_types=1);

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthenticationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleAuthController extends Controller
{
    public function __construct(
        protected AuthenticationService $authService
    ) {}

    /**
     * Redirect resident or admin user to Google OAuth consent screen.
     */
    public function redirect(Request $request, string $portal): RedirectResponse
    {
        $portal = $portal === 'admin' ? 'admin' : 'resident';
        $fallbackRoute = $portal === 'admin' ? 'admin.login' : 'login';

        if (blank(config('services.google.client_id')) || blank(config('services.google.client_secret'))) {
            return redirect()->route($fallbackRoute)
                ->with('error', 'Google sign-in is not configured yet. Please set GOOGLE_CLIENT_ID and GOOGLE_CLIENT_SECRET in your environment.');
        }

        $request->session()->put('google_auth_portal', $portal);

        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback for residents and administrators.
     */
    public function callback(Request $request): RedirectResponse
    {
        $portal = $request->session()->pull('google_auth_portal', 'resident');
        $portal = $portal === 'admin' ? 'admin' : 'resident';
        $fallbackRoute = $portal === 'admin' ? 'admin.login' : 'login';

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return redirect()->route($fallbackRoute)
                ->with('error', 'Google sign-in was cancelled or could not be verified. Please try again.');
        }

        $result = $this->authService->authenticateWithGoogle($googleUser, $portal, $request);

        if ($result['status'] === 'authenticated') {
            $destination = $portal === 'admin' ? route('admin.dashboard') : route('portal.dashboard');

            return redirect()->intended($destination)
                ->with('success', $result['message']);
        }

        if ($result['status'] === 'not_registered') {
            return redirect()->route('register')
                ->withInput([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                ])
                ->with('info', $result['message']);
        }

        return redirect()->route($fallbackRoute)
            ->with('error', $result['message']);
    }
}
