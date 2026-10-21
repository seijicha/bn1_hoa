<?php

use App\Http\Controllers\Api\AccountVerificationController;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\AdvisoryController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\BoardResolutionController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ResidentController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\ResidentAuthController;
use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — Barangay Bagong Nayon 1 HOA Service Portal
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| Web routes are strictly used to render and view pages. All mutation
| and CRUD API operations are registered in routes/api.php.
|
*/

// Public Portal Routes (No Authentication Required)
Route::controller(PublicPortalController::class)->group(function () {
    Route::get('/', 'landing')->name('public.landing');
    Route::get('/about', 'about')->name('public.about');
    Route::get('/advisories', 'advisories')->name('public.advisories');
    Route::get('/amenities', 'amenities')->name('public.amenities');
    Route::get('/amenities/guidelines', 'amenities'); // Alias for backward compatibility
    Route::get('/contact', 'contact')->name('public.contact');
});

// Resident Authentication & Registration Routes
Route::controller(ResidentAuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.submit');
    Route::get('/register', 'showRegisterForm')->name('register');
    Route::post('/register', 'register')->name('register.submit');
    Route::post('/logout', 'logout')->name('logout');
});

// Admin Authentication Routes
Route::controller(AdminAuthController::class)->group(function () {
    Route::get('/admin/login', 'showLoginForm')->name('admin.login');
    Route::post('/admin/login', 'login')->name('admin.login.submit');
    Route::post('/admin/logout', 'logout')->name('admin.logout');
});

// Protected Administrative Area (View-Only Web Pages without /admin Prefix)
Route::middleware('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin', [DashboardController::class, 'index']);
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    // Homeowners & Tenants Directory View Page (RBAC: residents.directory)
    Route::get('/residents', [ResidentController::class, 'index'])
        ->middleware('permission:residents.directory')
        ->name('admin.residents.index');

    // Account Verifications Review View Page (RBAC: residents.verifications)
    Route::get('/verifications', [AccountVerificationController::class, 'index'])
        ->middleware('permission:residents.verifications')
        ->name('admin.verifications.index');

    // User Accounts Management View Page (RBAC: administration.users)
    Route::get('/users', [UserController::class, 'index'])
        ->middleware('permission:administration.users')
        ->name('admin.users.index');

    // Roles & Permissions Matrix View Page (RBAC: administration.roles)
    Route::get('/roles', [RoleController::class, 'index'])
        ->middleware('permission:administration.roles')
        ->name('admin.roles.index');

    // System Audit Trail View Page (RBAC: administration.audit)
    Route::get('/audit', [AuditLogController::class, 'index'])
        ->middleware('permission:administration.audit')
        ->name('admin.audit.index');
    Route::get('/audit/{auditLog}', [AuditLogController::class, 'show'])
        ->middleware('permission:administration.audit')
        ->name('admin.audit.show');

    // Public Advisories Management View Page (RBAC: governance.advisories)
    Route::get('/advisories/manage', [AdvisoryController::class, 'index'])
        ->middleware('permission:governance.advisories')
        ->name('admin.advisories.index');

    // Board Resolutions Management View Page (RBAC: governance.resolutions)
    Route::get('/resolutions', [BoardResolutionController::class, 'index'])
        ->middleware('permission:governance.resolutions')
        ->name('admin.resolutions.index');
});
