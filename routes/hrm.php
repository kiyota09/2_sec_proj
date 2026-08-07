<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\hrm\DashboardController;
use App\Http\Controllers\hrm\DepartmentController;
use App\Http\Controllers\hrm\EmployeeController;
use App\Http\Controllers\hrm\PositionController;
use App\Http\Controllers\hrm\EmploymentTypesController;
use App\Http\Controllers\hrm\JobRequisitionsController;
use App\Http\Controllers\hrm\JobPostingController;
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
use App\Http\Controllers\hrm\Temp_ApplicationFormController;

<<<<<<< HEAD
/*
|--------------------------------------------------------------------------
| HRM Dashboard Route
|--------------------------------------------------------------------------
*/
=======
>>>>>>> master
Route::get('/hrm/dashboards', [DashboardController::class, 'index'])
    ->name('hrm.dashboard')
    ->middleware('role:HRM');

<<<<<<< HEAD
/*
|--------------------------------------------------------------------------
| HRM Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('hrm')->name('hrm.')->middleware('role:HRM')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Workforce Management
        |--------------------------------------------------------------------------
        */
=======
Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('hrm')->name('hrm.')->middleware('role:HRM')->group(function () {

        // Workforce Management
>>>>>>> master
        Route::prefix('workforce')->name('workforce.')->group(function () {

            // Departments - Full CRUD with additional actions
            Route::prefix('departments')->name('departments.')->group(function () {
                Route::get('/', [DepartmentController::class, 'index'])->name('index');
                Route::post('/', [DepartmentController::class, 'store'])->name('store');
                Route::get('/export', [DepartmentController::class, 'export'])->name('export');
                Route::get('/stats', [DepartmentController::class, 'stats'])->name('stats');
                Route::get('/{department}', [DepartmentController::class, 'show'])->name('show');
                Route::put('/{department}', [DepartmentController::class, 'update'])->name('update');
                Route::delete('/{department}', [DepartmentController::class, 'destroy'])->name('destroy');
                Route::post('/{department}/archive', [DepartmentController::class, 'archive'])->name('archive');
                Route::post('/{department}/reactivate', [DepartmentController::class, 'reactivate'])->name('reactivate');
                Route::post('/merge', [DepartmentController::class, 'merge'])->name('merge');
                Route::post('/split', [DepartmentController::class, 'split'])->name('split');
            });

            // Positions - Full CRUD with additional actions
            Route::prefix('positions')->name('positions.')->group(function () {
                Route::get('/', [PositionController::class, 'index'])->name('index');
                Route::get('/create', [PositionController::class, 'create'])->name('create');
                Route::post('/', [PositionController::class, 'store'])->name('store');
                Route::get('/export', [PositionController::class, 'export'])->name('export');
                Route::get('/{position}', [PositionController::class, 'show'])->name('show');
                Route::get('/{position}/edit', [PositionController::class, 'edit'])->name('edit');
                Route::put('/{position}', [PositionController::class, 'update'])->name('update');
                Route::delete('/{position}', [PositionController::class, 'destroy'])->name('destroy');
                Route::post('/{position}/archive', [PositionController::class, 'archive'])->name('archive');
                Route::post('/{position}/reactivate', [PositionController::class, 'reactivate'])->name('reactivate');
                Route::post('/{position}/duplicate', [PositionController::class, 'duplicate'])->name('duplicate');
                Route::get('/{position}/employees', [PositionController::class, 'employees'])->name('employees');
            });

            Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
            Route::get('/employment-types', [EmploymentTypesController::class, 'index'])->name('employment-types.index');
        });

<<<<<<< HEAD
        /*
        |--------------------------------------------------------------------------
        | Recruitment Management
        |--------------------------------------------------------------------------
        */
        Route::prefix('recruitment')->name('recruitment.')->group(function () {

            // Job Postings - Full CRUD with additional actions
=======
        // Recruitment Management
        Route::prefix('recruitment')->name('recruitment.')->group(function () {
            // Job Postings
>>>>>>> master
            Route::prefix('job-postings')->name('job-postings.')->group(function () {
                Route::get('/', [JobPostingController::class, 'index'])->name('index');
                Route::get('/create', [JobPostingController::class, 'create'])->name('create');
                Route::post('/', [JobPostingController::class, 'store'])->name('store');
                Route::get('/export', [JobPostingController::class, 'export'])->name('export');
<<<<<<< HEAD
                Route::get('/get-position-details', [JobPostingController::class, 'getPositionDetails'])->name('get-position-details');
=======
>>>>>>> master
                Route::get('/{job_posting}', [JobPostingController::class, 'show'])->name('show');
                Route::get('/{job_posting}/edit', [JobPostingController::class, 'edit'])->name('edit');
                Route::put('/{job_posting}', [JobPostingController::class, 'update'])->name('update');
                Route::delete('/{job_posting}', [JobPostingController::class, 'destroy'])->name('destroy');
                Route::post('/{job_posting}/publish', [JobPostingController::class, 'publish'])->name('publish');
                Route::post('/{job_posting}/unpublish', [JobPostingController::class, 'unpublish'])->name('unpublish');
                Route::post('/{job_posting}/close', [JobPostingController::class, 'close'])->name('close');
                Route::post('/{job_posting}/reopen', [JobPostingController::class, 'reopen'])->name('reopen');
                Route::post('/{job_posting}/duplicate', [JobPostingController::class, 'duplicate'])->name('duplicate');
                Route::post('/{job_posting}/archive', [JobPostingController::class, 'archive'])->name('archive');
<<<<<<< HEAD
                Route::post('/{job_posting}/reactivate', [JobPostingController::class, 'reactivate'])->name('reactivate');
=======
>>>>>>> master
            });

            Route::get('/job-requisitions', [JobRequisitionsController::class, 'index'])->name('requisitions.index');
            Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
            Route::get('/interviews', [InterviewsController::class, 'index'])->name('interviews.index');
            Route::get('/job-offers', [JobOffersController::class, 'index'])->name('offers.index');
        });

<<<<<<< HEAD
        /*
        |--------------------------------------------------------------------------
        | Application Forms
        |--------------------------------------------------------------------------
        */
=======
        // Application Forms (Builder + CRUD)
>>>>>>> master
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

<<<<<<< HEAD
        /*
        |--------------------------------------------------------------------------
        | Form Submissions
        |--------------------------------------------------------------------------
        */
=======
        // Form Submissions
>>>>>>> master
        Route::prefix('form-submissions')->name('form-submissions.')->group(function () {
            Route::get('/', [FormSubmissionController::class, 'index'])->name('index');
            Route::get('/{form_submission}', [FormSubmissionController::class, 'show'])->name('show');
            Route::put('/{form_submission}', [FormSubmissionController::class, 'update'])->name('update');
            Route::delete('/{form_submission}', [FormSubmissionController::class, 'destroy'])->name('destroy');
            Route::post('/{form_template}/submit', [FormSubmissionController::class, 'submit'])->name('submit');
            Route::get('/{form_template}/export', [FormSubmissionController::class, 'export'])->name('export');
            Route::get('/{form_template}/stats', [FormSubmissionController::class, 'stats'])->name('stats');
        });

<<<<<<< HEAD
        /*
        |--------------------------------------------------------------------------
        | Onboarding Management
        |--------------------------------------------------------------------------
        */
=======
        // Onboarding Management
>>>>>>> master
        Route::prefix('onboarding')->name('onboarding.')->group(function () {
            Route::get('/', [OnboardingController::class, 'index'])->name('status.index');
            Route::get('/trainees', [TraineesController::class, 'index'])->name('trainees.index');
        });

<<<<<<< HEAD
        /*
        |--------------------------------------------------------------------------
        | Operations - Direct routes
        |--------------------------------------------------------------------------
        */
=======
        // Operations - Direct routes
>>>>>>> master
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/leave-management', [LeaveManagementController::class, 'index'])->name('leave.index');
        Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
        Route::get('/performance', [PerformanceController::class, 'index'])->name('performance.index');
        Route::get('/training', [TrainingController::class, 'index'])->name('training.index');

<<<<<<< HEAD
        /*
        |--------------------------------------------------------------------------
        | Analytics & Reports
        |--------------------------------------------------------------------------
        */
=======
        // Analytics & Reports
>>>>>>> master
        Route::prefix('analytics')->name('analytics.')->group(function () {
            Route::get('/', [AnalyticsController::class, 'index'])->name('index');
            Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
        });
    });
<<<<<<< HEAD
});

/*
|--------------------------------------------------------------------------
| Public Routes (No Auth Required)
|--------------------------------------------------------------------------
*/
Route::get('/active-positions', [Temp_ApplicationFormController::class, 'getActivePositions'])->name('active.positions');
Route::get('/apply', function () {
    return inertia('Auth/apply');
})->name('apply');
=======
});
>>>>>>> master
