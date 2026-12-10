<?php

namespace App\Providers;

use App\Mail\Transports\BrevoTransport;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.tailwind');

        Blade::anonymousComponentPath(resource_path('components'));
        View::addLocation(resource_path('components'));

        ResetPassword::toMailUsing(function (object $notifiable, string $token): MailMessage {
            $email = method_exists($notifiable, 'getEmailForPasswordReset')
                ? $notifiable->getEmailForPasswordReset()
                : ($notifiable->email ?? '');

            $resetUrl = url(route('password.reset', [
                'token' => $token,
                'email' => $email,
            ], false));

            $broker = config('auth.defaults.passwords', 'users');
            $expireMinutes = (int) config("auth.passwords.{$broker}.expire", 60);
            $recipientName = is_string($notifiable->name ?? null) && trim($notifiable->name) !== ''
                ? $notifiable->name
                : 'Homeowner';

            return (new MailMessage)
                ->subject('Reset Password — Barangay Bagong Nayon 1 HOA')
                ->view('emails.password-reset', [
                    'recipientName' => $recipientName,
                    'resetUrl' => $resetUrl,
                    'expireMinutes' => $expireMinutes,
                ]);
        });

        Gate::before(function (User $user, string $ability) {
            if ($user->role === User::ROLE_ADMIN) {
                return true;
            }

            return $user->hasPermissionTo($ability) ? true : null;
        });

        Mail::extend('brevo', function (array $config = []): BrevoTransport {
            return new BrevoTransport((string) ($config['api_key'] ?? config('mail.mailers.brevo.api_key', '')));
        });

        if (request()->server('HTTP_X_FORWARDED_PROTO') === 'https'
            || request()->header('X-Forwarded-Proto') === 'https'
            || str_contains(request()->getHost(), 'ngrok-free.app')
            || str_contains(request()->getHost(), 'ngrok.app')
            || str_contains(request()->getHost(), 'ngrok.io')) {
            URL::forceScheme('https');
        }
    }
}
