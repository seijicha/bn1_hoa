<?php

use App\Http\Controllers\Api\AuditLogController;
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
});
