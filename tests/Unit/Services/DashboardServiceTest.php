<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Models\AccountVerification;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\DashboardService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('provides an account metric for user managers without disclosing resident records', function () {
    $role = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
    $permission = Permission::create(['name' => 'administration.users', 'display_name' => 'Users', 'module' => 'Administration']);
    $role->permissions()->attach($permission);
    $staff = User::factory()->staff()->create();
    User::factory()->resident()->create();

    $overview = app(DashboardService::class)->getOverview($staff);

    expect($overview['metrics'])->toHaveCount(1);
    expect($overview['metrics'][0]['title'])->toBe('User accounts');
    expect($overview['metrics'][0]['value'])->toBe(2);
    expect($overview['recentResidents'])->toBeEmpty();
    expect($overview['pendingApplications'])->toBeEmpty();
    expect($overview['activity'])->toBeEmpty();
    expect($overview['draftCount'])->toBeNull();
});

it('excludes administrative applicants and completed tickets from the pending review overview', function () {
    $role = Role::create(['name' => 'staff', 'display_name' => 'Staff']);
    $permission = Permission::create(['name' => 'residents.verifications', 'display_name' => 'Verifications', 'module' => 'Residents']);
    $role->permissions()->attach($permission);
    $staff = User::factory()->staff()->create();
    $resident = User::factory()->resident()->create();
    $pending = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()]);
    AccountVerification::create(['user_id' => $staff->id, 'status' => 'pending', 'submitted_at' => now()]);
    AccountVerification::create(['user_id' => $resident->id, 'status' => 'approved', 'submitted_at' => now()]);

    $overview = app(DashboardService::class)->getOverview($staff);

    expect($overview['metrics'][0]['value'])->toBe(1);
    expect($overview['pendingApplications']->pluck('id')->all())->toBe([$pending->id]);
    expect($overview['pendingApplications']->first()->relationLoaded('user'))->toBeTrue();
});
