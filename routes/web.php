<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PageController;

require __DIR__.'/auth.php';
require __DIR__.'/hrm.php';
require __DIR__.'/it.php';

/*
|--------------------------------------------------------------------------
| Guest / Public Routes
|--------------------------------------------------------------------------
*/

// Welcome page with job postings - using PageController
Route::get('/', [PageController::class, 'welcome'])->name('welcome');

/*
|--------------------------------------------------------------------------
| Guest Routes (Not Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('login', function () {
        return inertia('Auth/Login');
    })->name('login');
    
    // POST route for login
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    
    // Register routes
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    
    // Password reset routes
    Route::get('forgot-password', function () {
        return inertia('Auth/ForgotPassword');
    })->name('password.request');
    
    Route::post('forgot-password', [AuthenticatedSessionController::class, 'store'])
        ->name('password.email');
    
    // Application page (public form)
    Route::get('/apply', function () {
        return inertia('Auth/apply');
    })->name('apply');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Logout route
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

});