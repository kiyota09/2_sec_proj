<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\it\DashboardController as ITDashboardController;
use App\Http\Controllers\it\RoleController;
use App\Http\Controllers\it\UsersController;
use App\Http\Controllers\it\PermissionsController;
use App\Http\Controllers\it\AccessManagementController;
use App\Http\Controllers\it\AuthenticationController;
use App\Http\Controllers\it\AuditsController;

//temp
use App\Http\Controllers\hrm\Temp_ApplicationFormController;

    Route::get('/it/dashboards', [ITDashboardController::class, 'index'])
        ->name('it.dashboard')
        ->middleware('role:IT');

Route::middleware(['auth', 'verified'])->group(function () {


    Route::prefix('it')->name('it.')->middleware('role:IT')->group(function () {

        // User Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UsersController::class, 'index'])->name('index');
        });

        // Role Management
        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
        });

        // Permission Management
        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::get('/', [PermissionsController::class, 'index'])->name('index');
        });

        // Access Management
        Route::prefix('access')->name('access.')->group(function () {
            Route::get('/', [AccessManagementController::class, 'index'])->name('index');
        });

        // Authentication Management
        Route::prefix('authentication')->name('authentication.')->group(function () {
            Route::get('/', [AuthenticationController::class, 'index'])->name('index');
        });

        // Security & Audits
        Route::prefix('security')->name('security.')->group(function () {
            Route::get('/audits', [AuditsController::class, 'index'])->name('audits.index');
        });
    });

});
