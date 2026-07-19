<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\hrm\DashboardController;
use App\Http\Controllers\hrm\DepartmentController;
use App\Http\Controllers\hrm\EmployeeController;
use App\Http\Controllers\hrm\PositionController;
use App\Http\Controllers\hrm\EmploymentTypesController;
use App\Http\Controllers\hrm\JobRequisitionsController;
use App\Http\Controllers\hrm\ApplicationController;
use App\Http\Controllers\hrm\InterviewsController;
use App\Http\Controllers\hrm\JobOffersController;
use App\Http\Controllers\hrm\OnboardingController;
use App\Http\Controllers\hrm\TraineesController;
use App\Http\Controllers\hrm\AttendanceController;
use App\Http\Controllers\hrm\LeaveManagementController;
use App\Http\Controllers\hrm\PayrollController;
use App\Http\Controllers\hrm\PerformanceController;
use App\Http\Controllers\hrm\TrainingController;
use App\Http\Controllers\hrm\AnalyticsController;
use App\Http\Controllers\hrm\ArchiveController;
use App\Http\Controllers\it\DashboardController as ITDashboardController;
use App\Http\Controllers\it\RoleController;
use App\Http\Controllers\it\UsersController;
use App\Http\Controllers\it\PermissionsController;
use App\Http\Controllers\it\AccessManagementController;
use App\Http\Controllers\it\AuthenticationController;
use App\Http\Controllers\it\SessionManagementController;
use App\Http\Controllers\it\SecurityPoliciesController;

/*
| Guest / Public Routes
*/

Route::get('/', function () {
    return inertia('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => app()->version(),
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/login', function () {
    return inertia('Auth/Login');
})->name('login');

Route::get('/apply', function () {
    return inertia('Auth/apply');
})->name('apply');


// Route::middleware(['auth', 'verified'])->group(function () {

// HRM MODULE ROUTES (Grouped & Prefixed)

Route::prefix('hrm')->name('hrm.')->group(function () {

    Route::get('/dashboards', [DashboardController::class, 'index'])->name('dashboard');

    // Workforce
    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/positions', [PositionController::class, 'index'])->name('positions.index');
    Route::get('/employment-types', [EmploymentTypesController::class, 'index'])->name('employment-types.index');

    // Recruitment
    Route::get('/job-requisitions', [JobRequisitionsController::class, 'index'])->name('recruitment.requisitions.index');
    Route::get('/applications', [ApplicationController::class, 'index'])->name('recruitment.applications.index');
    Route::get('/interviews', [InterviewsController::class, 'index'])->name('recruitment.interviews.index');
    Route::get('/job-offers', [JobOffersController::class, 'index'])->name('recruitment.offers.index');

    // Onboarding
    Route::get('/onboarding', [OnboardingController::class, 'index'])->name('onboarding.status.index');
    Route::get('/trainees', [TraineesController::class, 'index'])->name('onboarding.trainees.index');

    // Operations & Features
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::get('/leave-management', [LeaveManagementController::class, 'index'])->name('leave.index');
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/performance', [PerformanceController::class, 'index'])->name('performance.index');
    Route::get('/training', [TrainingController::class, 'index'])->name('training.index');
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');
    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
});

// IT ADMINISTRATION MODULE ROUTES (Grouped & Prefixed)

Route::prefix('it')->name('it.')->group(function () {

    Route::get('/dashboards', [ITDashboardController::class, 'index'])->name('dashboard');
    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
    Route::get('/users', [UsersController::class, 'index'])->name('users.index');
    Route::get('/permissions', [PermissionsController::class, 'index'])->name('permissions.index');
    Route::get('/access', [AccessManagementController::class, 'index'])->name('access-management.index');
    Route::get('/authentication', [AuthenticationController::class, 'index'])->name('authentication.index');
    Route::get('/sessions', [SessionManagementController::class, 'index'])->name('session-management.index');
    Route::get('/security-policies', [SecurityPoliciesController::class, 'index'])->name('security-policies.index');
});
        


// });