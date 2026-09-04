<?php
// routes/it.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\It\DashboardController;
use App\Http\Controllers\It\UserController;
use App\Http\Controllers\It\EmployeeAccountController;
use App\Http\Controllers\It\AccountRequestController;
use App\Http\Controllers\It\RolesController;
use App\Http\Controllers\It\PermissionController;
use App\Http\Controllers\It\ModuleAccessController;
use App\Http\Controllers\It\MyTicketController;
use App\Http\Controllers\It\KnowledgeBaseController;
use App\Http\Controllers\It\ItAssetsController;
use App\Http\Controllers\It\EmailAccountsController;
use App\Http\Controllers\It\AuthLogsController;
use App\Http\Controllers\It\AuditLogsController;

/*
|--------------------------------------------------------------------------
| IT Module Routes - AUTH TEMPORARILY REMOVED
|--------------------------------------------------------------------------
*/
Route::prefix('it')->name('it.')->group(function () {

    // ============================================
    // Dashboard
    // ============================================
    Route::get('/dashboards', [DashboardController::class, 'index'])->name('dashboard');

    // ============================================
    // User & Account Management
    // ============================================
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/create', [UserController::class, 'create'])->name('create');
        Route::post('/', [UserController::class, 'store'])->name('store');
        Route::get('/{user}', [UserController::class, 'show'])->name('show');
        Route::put('/{user}', [UserController::class, 'update'])->name('update');
        Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('employees')->name('employees.')->group(function () {
        Route::get('/', [EmployeeAccountController::class, 'index'])->name('index');
        Route::get('/{employee}', [EmployeeAccountController::class, 'show'])->name('show');
        Route::put('/{employee}', [EmployeeAccountController::class, 'update'])->name('update');
    });

    Route::prefix('account-requests')->name('account-requests.')->group(function () {
        Route::get('/', [AccountRequestController::class, 'index'])->name('index');
        Route::get('/{request}', [AccountRequestController::class, 'show'])->name('show');
        Route::put('/{request}/approve', [AccountRequestController::class, 'approve'])->name('approve');
        Route::put('/{request}/reject', [AccountRequestController::class, 'reject'])->name('reject');
    });

    // ============================================
    // Access Control
    // ============================================
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RolesController::class, 'index'])->name('index');
        Route::get('/create', [RolesController::class, 'create'])->name('create');
        Route::post('/', [RolesController::class, 'store'])->name('store');
        Route::get('/{role}', [RolesController::class, 'show'])->name('show');
        Route::put('/{role}', [RolesController::class, 'update'])->name('update');
        Route::delete('/{role}', [RolesController::class, 'destroy'])->name('destroy');
        Route::get('/{role}/permissions', [RolesController::class, 'permissions'])->name('permissions');
        Route::put('/{role}/permissions', [RolesController::class, 'syncPermissions'])->name('sync-permissions');
    });

    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [PermissionController::class, 'index'])->name('index');
        Route::get('/{permission}', [PermissionController::class, 'show'])->name('show');
    });

    Route::prefix('module-access')->name('module-access.')->group(function () {
        Route::get('/', [ModuleAccessController::class, 'index'])->name('index');
        Route::put('/{user}', [ModuleAccessController::class, 'update'])->name('update');
    });

    // ============================================
    // IT Support
    // ============================================
    Route::prefix('tickets')->name('tickets.')->group(function () {
        Route::get('/', [MyTicketController::class, 'index'])->name('index');
        Route::get('/create', [MyTicketController::class, 'create'])->name('create');
        Route::post('/', [MyTicketController::class, 'store'])->name('store');
        Route::get('/{ticket}', [MyTicketController::class, 'show'])->name('show');
        Route::put('/{ticket}', [MyTicketController::class, 'update'])->name('update');
        Route::put('/{ticket}/status', [MyTicketController::class, 'updateStatus'])->name('update-status');
        Route::post('/{ticket}/assign', [MyTicketController::class, 'assign'])->name('assign');
        Route::post('/{ticket}/close', [MyTicketController::class, 'close'])->name('close');
        Route::delete('/{ticket}', [MyTicketController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('my-tickets')->name('my-tickets.')->group(function () {
        Route::get('/', [MyTicketController::class, 'index'])->name('index');
        Route::get('/{ticket}', [MyTicketController::class, 'show'])->name('show');
    });

    Route::prefix('knowledge-base')->name('knowledge-base.')->group(function () {
        Route::get('/', [KnowledgeBaseController::class, 'index'])->name('index');
        Route::get('/create', [KnowledgeBaseController::class, 'create'])->name('create');
        Route::post('/', [KnowledgeBaseController::class, 'store'])->name('store');
        Route::get('/{article}', [KnowledgeBaseController::class, 'show'])->name('show');
        Route::put('/{article}', [KnowledgeBaseController::class, 'update'])->name('update');
        Route::delete('/{article}', [KnowledgeBaseController::class, 'destroy'])->name('destroy');
        Route::get('/categories', [KnowledgeBaseController::class, 'categories'])->name('categories');
        Route::get('/search', [KnowledgeBaseController::class, 'search'])->name('search');
    });

    Route::prefix('assets')->name('assets.')->group(function () {
        Route::get('/', [ItAssetsController::class, 'index'])->name('index');
        Route::get('/create', [ItAssetsController::class, 'create'])->name('create');
        Route::post('/', [ItAssetsController::class, 'store'])->name('store');
        Route::get('/{asset}', [ItAssetsController::class, 'show'])->name('show');
        Route::put('/{asset}', [ItAssetsController::class, 'update'])->name('update');
        Route::delete('/{asset}', [ItAssetsController::class, 'destroy'])->name('destroy');
        Route::get('/export', [ItAssetsController::class, 'export'])->name('export');
    });

    // ============================================
    // Email & Communication
    // ============================================
    Route::prefix('email-accounts')->name('email-accounts.')->group(function () {
        Route::get('/', [EmailAccountsController::class, 'index'])->name('index');
        Route::get('/create', [EmailAccountsController::class, 'create'])->name('create');
        Route::post('/', [EmailAccountsController::class, 'store'])->name('store');
        Route::get('/{account}', [EmailAccountsController::class, 'show'])->name('show');
        Route::put('/{account}', [EmailAccountsController::class, 'update'])->name('update');
        Route::delete('/{account}', [EmailAccountsController::class, 'destroy'])->name('destroy');
    });

    // ============================================
    // Security & Audit
    // ============================================
    Route::prefix('auth-logs')->name('auth-logs.')->group(function () {
        Route::get('/', [AuthLogsController::class, 'index'])->name('index');
        Route::get('/export', [AuthLogsController::class, 'export'])->name('export');
        Route::get('/stats', [AuthLogsController::class, 'stats'])->name('stats');
    });

    Route::prefix('audit-logs')->name('audit-logs.')->group(function () {
        Route::get('/', [AuditLogsController::class, 'index'])->name('index');
        Route::get('/export', [AuditLogsController::class, 'export'])->name('export');
        Route::get('/stats', [AuditLogsController::class, 'stats'])->name('stats');
        Route::get('/{log}', [AuditLogsController::class, 'show'])->name('show');
    });
});