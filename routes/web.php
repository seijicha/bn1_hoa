<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\ResidentAuthController;
use App\Http\Controllers\PublicPortalController;
/*
|--------------------------------------------------------------------------
| Web Routes — Barangay Bagong Nayon 1 HOA Service Portal
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
| These routes are loaded by the RouteServiceProvider and all of them
| will be assigned to the "web" middleware group.
|
*/

use Illuminate\Support\Facades\Route;

// Public Portal Routes (No Authentication Required)
Route::controller(PublicPortalController::class)->group(function () {
    Route::get('/', 'landing')->name('public.landing');
    Route::get('/about', 'about')->name('public.about');
    Route::get('/advisories', 'advisories')->name('public.advisories');
    Route::get('/amenities', 'amenities')->name('public.amenities');
    Route::get('/amenities/guidelines', 'amenities'); // Alias for backward compatibility
    Route::get('/gate-pass', 'guestGatePass')->name('public.guest-gate-pass');
    Route::get('/gate-pass/request', 'guestGatePass'); // Alias for backward compatibility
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

// Admin Authentication & Console Routes (Isolated from Resident Auth)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Administrative Area
    Route::middleware('admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);

        // User Management Module
        Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::post('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::resource('users', UserController::class);
    });
});
