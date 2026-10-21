<?php

use App\Http\Controllers\Api\AccountVerificationController;
use App\Http\Controllers\Api\AdvisoryController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\BoardResolutionController;
use App\Http\Controllers\Api\ResidentController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Barangay Bagong Nayon 1 HOA
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group (without /admin prefix).
|
*/

// Protected API Routes with RBAC Middleware (Session/Web or Sanctum Auth)
Route::middleware(['web', 'admin'])->group(function () {
    // Homeowners & Tenants Directory (RBAC: residents.directory)
    Route::middleware('permission:residents.directory')->group(function () {
        Route::patch('residents/{resident}/toggle-status', [ResidentController::class, 'toggleStatus'])->name('api.residents.toggle-status');
        Route::apiResource('residents', ResidentController::class)->names([
            'index' => 'api.residents.index',
            'store' => 'api.residents.store',
            'show' => 'api.residents.show',
            'update' => 'api.residents.update',
            'destroy' => 'api.residents.destroy',
        ]);
    });

    // Account Verifications Review (RBAC: residents.verifications)
    Route::middleware('permission:residents.verifications')->group(function () {
        Route::post('verifications/{verification}/approve', [AccountVerificationController::class, 'approve'])->name('api.verifications.approve');
        Route::post('verifications/{verification}/reject', [AccountVerificationController::class, 'reject'])->name('api.verifications.reject');
        Route::apiResource('verifications', AccountVerificationController::class)->only(['index', 'show', 'destroy'])->names([
            'index' => 'api.verifications.index',
            'show' => 'api.verifications.show',
            'destroy' => 'api.verifications.destroy',
        ]);
    });

    // User Accounts Management (RBAC: administration.users)
    Route::middleware('permission:administration.users')->group(function () {
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('api.users.toggle-status');
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('api.users.reset-password');
        Route::apiResource('users', UserController::class)->names([
            'index' => 'api.users.index',
            'store' => 'api.users.store',
            'show' => 'api.users.show',
            'update' => 'api.users.update',
            'destroy' => 'api.users.destroy',
        ]);
    });

    // Roles & Permissions Matrix (RBAC: administration.roles)
    Route::middleware('permission:administration.roles')->group(function () {
        Route::post('permissions', [RoleController::class, 'storePermission'])->name('api.permissions.store');
        Route::post('roles/{role}/permissions', [RoleController::class, 'syncPermissions'])->name('api.roles.permissions.sync');
        Route::apiResource('roles', RoleController::class)->names([
            'index' => 'api.roles.index',
            'store' => 'api.roles.store',
            'show' => 'api.roles.show',
            'update' => 'api.roles.update',
            'destroy' => 'api.roles.destroy',
        ]);
    });

    // System Audit Trail (RBAC: administration.audit)
    Route::middleware('permission:administration.audit')->group(function () {
        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('api.audit-logs.index');
        Route::get('audit-logs/{auditLog}', [AuditLogController::class, 'show'])->name('api.audit-logs.show');
    });

    // Public Advisories & Notices (RBAC: governance.advisories)
    Route::middleware('permission:governance.advisories')->group(function () {
        Route::patch('advisories/{advisory}/toggle-pin', [AdvisoryController::class, 'togglePin'])->name('api.advisories.toggle-pin');
        Route::patch('advisories/{advisory}/status', [AdvisoryController::class, 'setStatus'])->name('api.advisories.set-status');
        Route::apiResource('advisories', AdvisoryController::class)->names([
            'index' => 'api.advisories.index',
            'store' => 'api.advisories.store',
            'show' => 'api.advisories.show',
            'update' => 'api.advisories.update',
            'destroy' => 'api.advisories.destroy',
        ]);
    });

    // Board Resolutions & Minutes (RBAC: governance.resolutions)
    Route::middleware('permission:governance.resolutions')->group(function () {
        Route::patch('resolutions/{resolution}/status', [BoardResolutionController::class, 'setStatus'])->name('api.resolutions.set-status');
        Route::apiResource('resolutions', BoardResolutionController::class)->names([
            'index' => 'api.resolutions.index',
            'store' => 'api.resolutions.store',
            'show' => 'api.resolutions.show',
            'update' => 'api.resolutions.update',
            'destroy' => 'api.resolutions.destroy',
        ]);
    });
});
