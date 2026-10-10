<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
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
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');

        Blade::anonymousComponentPath(resource_path('components'));
        View::addLocation(resource_path('components'));

        Gate::before(function (User $user, string $ability) {
            if ($user->role === User::ROLE_ADMIN) {
                return true;
            }

            return $user->hasPermissionTo($ability) ? true : null;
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
