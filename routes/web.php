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
use App\Http\Controllers\hrm\ApplicationFormController;
use App\Http\Controllers\hrm\FormSubmissionController;
use App\Http\Controllers\it\DashboardController as ITDashboardController;
use App\Http\Controllers\it\RoleController;
use App\Http\Controllers\it\UsersController;
use App\Http\Controllers\it\PermissionsController;
use App\Http\Controllers\it\AccessManagementController;
use App\Http\Controllers\it\AuthenticationController;
use App\Http\Controllers\it\AuditsController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Guest / Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return inertia('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => app()->version(),
        'phpVersion' => PHP_VERSION,
    ]);
});

/*
|--------------------------------------------------------------------------
| Guest Routes (Not Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('login', function () {
        return inertia('Auth/Login');
    })->name('login');
    
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    
    Route::get('forgot-password', function () {
        return inertia('Auth/ForgotPassword');
    })->name('password.request');
    
    Route::post('forgot-password', [AuthenticatedSessionController::class, 'store'])
        ->name('password.email');
    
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
    
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    /*
    |--------------------------------------------------------------------------
    | ALL MODULE DASHBOARD ROUTES
    |--------------------------------------------------------------------------
    */
    
    Route::get('/ceo/dashboard', function () {
        return inertia('Dashboard/CEO/Dashboard');
    })->name('ceo.dashboard')->middleware('role:CEO');

    Route::get('/it/dashboards', [ITDashboardController::class, 'index'])
        ->name('it.dashboard')
        ->middleware('role:IT');

    Route::get('/hrm/dashboards', [DashboardController::class, 'index'])
        ->name('hrm.dashboard')
        ->middleware('role:HRM');

    Route::get('/scm/dashboard', function () {
        return inertia('Dashboard/SCM/Dashboard');
    })->name('scm.dashboard')->middleware('role:SCM');

    Route::get('/fin/dashboard', function () {
        return inertia('Dashboard/FIN/Dashboard');
    })->name('fin.dashboard')->middleware('role:FIN');

    Route::get('/man/dashboard', function () {
        return inertia('Dashboard/MAN/Dashboard');
    })->name('man.dashboard')->middleware('role:MAN');

    Route::get('/inv/dashboard', function () {
        return inertia('Dashboard/INV/Dashboard');
    })->name('inv.dashboard')->middleware('role:INV');

    Route::get('/ord/dashboard', function () {
        return inertia('Dashboard/ORD/Dashboard');
    })->name('ord.dashboard')->middleware('role:ORD');

    Route::get('/war/dashboard', function () {
        return inertia('Dashboard/WAR/Dashboard');
    })->name('war.dashboard')->middleware('role:WAR');

    Route::get('/crm/dashboard', function () {
        return inertia('Dashboard/CRM/Dashboard');
    })->name('crm.dashboard')->middleware('role:CRM');

    Route::get('/eco/dashboard', function () {
        return inertia('Dashboard/ECO/Dashboard');
    })->name('eco.dashboard')->middleware('role:ECO');

    Route::get('/pro/dashboard', function () {
        return inertia('Dashboard/PRO/Dashboard');
    })->name('pro.dashboard')->middleware('role:PRO');

    Route::get('/proj/dashboard', function () {
        return inertia('Dashboard/PROJ/Dashboard');
    })->name('proj.dashboard')->middleware('role:PROJ');

    /*
    |--------------------------------------------------------------------------
    | HRM MODULE ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('hrm')->name('hrm.')->middleware('role:HRM')->group(function () {

        Route::prefix('workforce')->name('workforce.')->group(function () {
            Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
            Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
            Route::get('/positions', [PositionController::class, 'index'])->name('positions.index');
            Route::get('/employment-types', [EmploymentTypesController::class, 'index'])->name('employment-types.index');
        });

        Route::prefix('recruitment')->name('recruitment.')->group(function () {
            Route::get('/job-requisitions', [JobRequisitionsController::class, 'index'])->name('requisitions.index');
            Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
            Route::get('/interviews', [InterviewsController::class, 'index'])->name('interviews.index');
            Route::get('/job-offers', [JobOffersController::class, 'index'])->name('offers.index');
        });

        // Application Forms (Builder + CRUD)
        Route::prefix('application-forms')->name('application-forms.')->group(function () {
            Route::get('/', [ApplicationFormController::class, 'index'])->name('index');
            Route::get('/builder', [ApplicationFormController::class, 'builder'])->name('builder');
            Route::get('/create', [ApplicationFormController::class, 'create'])->name('create');
            Route::post('/', [ApplicationFormController::class, 'store'])->name('store');
            Route::get('/{form_template}', [ApplicationFormController::class, 'show'])->name('show');
            Route::get('/{form_template}/edit', [ApplicationFormController::class, 'edit'])->name('edit');
            Route::put('/{form_template}', [ApplicationFormController::class, 'update'])->name('update');
            Route::delete('/{form_template}', [ApplicationFormController::class, 'destroy'])->name('destroy');
            Route::post('/{form_template}/publish', [ApplicationFormController::class, 'publish'])->name('publish');
            Route::post('/{form_template}/duplicate', [ApplicationFormController::class, 'duplicate'])->name('duplicate');
            Route::get('/{form_template}/export', [ApplicationFormController::class, 'export'])->name('export');
            Route::post('/import', [ApplicationFormController::class, 'import'])->name('import');
            Route::get('/{form_template}/preview', [ApplicationFormController::class, 'preview'])->name('preview');
        });

        // Form Submissions
        Route::prefix('form-submissions')->name('form-submissions.')->group(function () {
            Route::get('/', [FormSubmissionController::class, 'index'])->name('index');
            Route::get('/{form_submission}', [FormSubmissionController::class, 'show'])->name('show');
            Route::put('/{form_submission}', [FormSubmissionController::class, 'update'])->name('update');
            Route::delete('/{form_submission}', [FormSubmissionController::class, 'destroy'])->name('destroy');
            Route::post('/{form_template}/submit', [FormSubmissionController::class, 'submit'])->name('submit');
            Route::get('/{form_template}/export', [FormSubmissionController::class, 'export'])->name('export');
            Route::get('/{form_template}/stats', [FormSubmissionController::class, 'stats'])->name('stats');
        });

        Route::prefix('onboarding')->name('onboarding.')->group(function () {
            Route::get('/', [OnboardingController::class, 'index'])->name('status.index');
            Route::get('/trainees', [TraineesController::class, 'index'])->name('trainees.index');
        });

        Route::prefix('operations')->name('operations.')->group(function () {
            Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
            Route::get('/leave-management', [LeaveManagementController::class, 'index'])->name('leave.index');
            Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
            Route::get('/performance', [PerformanceController::class, 'index'])->name('performance.index');
            Route::get('/training', [TrainingController::class, 'index'])->name('training.index');
        });

        Route::prefix('analytics')->name('analytics.')->group(function () {
            Route::get('/', [AnalyticsController::class, 'index'])->name('index');
            Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | IT ADMINISTRATION MODULE ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('it')->name('it.')->middleware('role:IT')->group(function () {

        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UsersController::class, 'index'])->name('index');
        });

        Route::prefix('roles')->name('roles.')->group(function () {
            Route::get('/', [RoleController::class, 'index'])->name('index');
        });

        Route::prefix('permissions')->name('permissions.')->group(function () {
            Route::get('/', [PermissionsController::class, 'index'])->name('index');
        });

        Route::prefix('access')->name('access.')->group(function () {
            Route::get('/', [AccessManagementController::class, 'index'])->name('index');
        });

        Route::prefix('authentication')->name('authentication.')->group(function () {
            Route::get('/', [AuthenticationController::class, 'index'])->name('index');
        });

        Route::prefix('security')->name('security.')->group(function () {
            Route::get('/audits', [AuditsController::class, 'index'])->name('audits.index');
        });
    });

});