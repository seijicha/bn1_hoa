<?php

use App\Http\Controllers\Api\AccountVerificationController;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\AdvisoryController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FacilityController;
use App\Http\Controllers\Api\FacilityReservationController;
use App\Http\Controllers\Api\OfficialReceiptController;
use App\Http\Controllers\Api\ResidentController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\ResidentAuthController;
use App\Http\Controllers\Auth\ResidentPasswordResetController;
use App\Http\Controllers\PublicPortalController;
use App\Http\Controllers\Web\ResidentPortalController;
use App\Http\Controllers\Web\VerificationDocumentController;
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
    Route::post('/contact/inquiries', 'submitInquiry')
        ->middleware('throttle:5,1')
        ->name('public.contact.inquiry');
});

// Google OAuth Sign-In Routes (Residents & Administrators)
Route::controller(GoogleAuthController::class)->prefix('auth/google')->name('auth.google.')->group(function () {
    Route::get('/callback', 'callback')->name('callback');
    Route::get('/{portal}', 'redirect')->whereIn('portal', ['resident', 'admin'])->name('redirect');
});

// Resident Authentication & Registration Routes
Route::controller(ResidentAuthController::class)->group(function () {
    Route::get('/login', 'showLoginForm')->name('login');
    Route::post('/login', 'login')->name('login.submit');
    Route::get('/register', 'showRegisterForm')->name('register');
    Route::post('/register', 'register')->name('register.submit');
    Route::post('/logout', 'logout')->name('logout');
});

// Resident Password Reset Routes
Route::controller(ResidentPasswordResetController::class)->group(function () {
    Route::get('/forgot-password', 'showForgotForm')->name('password.request');
    Route::post('/forgot-password', 'sendResetLink')->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', 'showResetForm')->name('password.reset');
    Route::post('/reset-password', 'reset')->name('password.update');
});

// Protected Resident Portal Area
Route::middleware('resident')->prefix('portal')->name('portal.')->controller(ResidentPortalController::class)->group(function () {
    Route::get('/', 'dashboard');
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/receipts', 'receipts')->name('receipts.index');
    Route::get('/reservations', 'reservations')->name('reservations.index');
    Route::get('/inquiries', 'inquiries')->name('inquiries.index');
    Route::get('/profile', 'profile')->name('profile.index');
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

    Route::get('/verifications/{verification}/document', VerificationDocumentController::class)
        ->middleware('permission:residents.verifications')
        ->name('admin.verifications.document');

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

    // Online Community Inquiries Management View Page (RBAC: governance.advisories)
    Route::view('/inquiries', 'admin.inquiries.index')
        ->middleware('permission:governance.advisories')
        ->name('admin.inquiries.index');

    // Facilities & Availability Management View Page (RBAC: facilities.manage)
    Route::get('/facilities', [FacilityController::class, 'index'])
        ->middleware('permission:facilities.manage')
        ->name('admin.facilities.index');

    // Facility Reservation Calendar View Page (RBAC: facilities.calendar)
    Route::get('/facilities/calendar', [FacilityReservationController::class, 'index'])
        ->middleware('permission:facilities.calendar')
        ->name('admin.reservations.index');

    // Official Receipts (OR) View Page (RBAC: finance.receipts)
    Route::get('/finance/receipts', [OfficialReceiptController::class, 'index'])
        ->middleware('permission:finance.receipts')
        ->name('admin.receipts.index');

});
