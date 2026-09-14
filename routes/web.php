<?php

use App\Http\Controllers\PublicPortalController;
use Illuminate\Support\Facades\Route;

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
    Route::get('/login', 'login')->name('login');
});
