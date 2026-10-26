<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AccountVerification;
use App\Models\Advisory;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DashboardService
{
    /** @return array<string, mixed> */
    public function getOverview(User $actor): array
    {
        $can = [
            'residents' => $actor->hasPermissionTo('residents.directory'),
            'verifications' => $actor->hasPermissionTo('residents.verifications'),
            'advisories' => $actor->hasPermissionTo('governance.advisories'),
            'audit' => $actor->hasPermissionTo('administration.audit'),
            'users' => $actor->hasPermissionTo('administration.users'),
        ];
        $metrics = [];
        if ($can['residents']) {
            $metrics[] = ['title' => 'Resident accounts', 'value' => User::residents()->count(), 'context' => 'Homeowners, tenants and dependents', 'icon' => 'users', 'variant' => 'brand'];
            $metrics[] = ['title' => 'Active residents', 'value' => User::residents()->where('is_active', true)->count(), 'context' => 'Accounts with portal access', 'icon' => 'user-check', 'variant' => 'success'];
        }
        if ($can['verifications']) {
            $metrics[] = ['title' => 'Pending applications', 'value' => AccountVerification::whereHas('user', fn (Builder $query) => $query->residents())->where('status', 'pending')->count(), 'context' => 'Awaiting a residency review', 'icon' => 'clipboard-list', 'variant' => 'warning'];
        }
        if ($can['advisories']) {
            $metrics[] = ['title' => 'Published advisories', 'value' => Advisory::published()->count(), 'context' => 'Available on the public portal', 'icon' => 'megaphone', 'variant' => 'brand'];
        }
        if ($can['users'] && ! $can['residents']) {
            $metrics[] = ['title' => 'User accounts', 'value' => User::count(), 'context' => 'Registered system accounts', 'icon' => 'users', 'variant' => 'brand'];
        }

        return [
            'actor' => $actor,
            'capabilities' => $can,
            'metrics' => $metrics,
            'pendingApplications' => $can['verifications'] ? AccountVerification::with('user')->whereHas('user', fn (Builder $query) => $query->residents())->where('status', 'pending')->orderBy('submitted_at')->orderBy('id')->limit(5)->get() : collect(),
            'recentResidents' => $can['residents'] ? User::residents()->latest('created_at')->latest('id')->limit(5)->get() : collect(),
            'advisories' => app(AdvisoryService::class)->getFeaturedAdvisories(3),
            'draftCount' => $can['advisories'] ? Advisory::where('status', 'draft')->count() : null,
            'activity' => $can['audit'] ? AuditLog::with('user')->latest('created_at')->latest('id')->limit(5)->get() : collect(),
        ];
    }
}
