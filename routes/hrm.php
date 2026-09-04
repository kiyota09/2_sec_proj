<?php
// ============================================
// FILE LOCATION: routes/hrm.php
// PURPOSE: Complete HRM Module Routes
// ============================================

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\hrm\DashboardController;
use App\Http\Controllers\hrm\DepartmentController;
use App\Http\Controllers\hrm\EmployeeController;
use App\Http\Controllers\hrm\PositionController;
use App\Http\Controllers\hrm\EmploymentTypesController;
use App\Http\Controllers\hrm\JobRequisitionsController;
use App\Http\Controllers\hrm\JobPostingController;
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
use App\Http\Controllers\hrm\ApplicantController;
use App\Http\Controllers\hrm\InterviewController;


/*
|--------------------------------------------------------------------------
| HRM Dashboard
|--------------------------------------------------------------------------
|
| TEMPORARILY NO AUTH / ROLE MIDDLEWARE
| Restore middleware before production.
|
*/

Route::get('/hrm/dashboards', [DashboardController::class, 'index'])
    ->name('hrm.dashboard');


/*
|--------------------------------------------------------------------------
| HRM Routes
|--------------------------------------------------------------------------
|
| TEMPORARILY OPEN FOR DEVELOPMENT
|
*/

Route::prefix('hrm')->name('hrm.')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Workforce Management
    |--------------------------------------------------------------------------
    */

    Route::prefix('workforce')->name('workforce.')->group(function () {

        /*
        |----------------------------------------------------------------------
        | Departments
        |----------------------------------------------------------------------
        */

        Route::prefix('departments')->name('departments.')->group(function () {

            Route::get('/', [DepartmentController::class, 'index'])
                ->name('index');

            Route::post('/', [DepartmentController::class, 'store'])
                ->name('store');

            Route::get('/export', [DepartmentController::class, 'export'])
                ->name('export');

            Route::get('/stats', [DepartmentController::class, 'stats'])
                ->name('stats');

            Route::get('/{department}', [DepartmentController::class, 'show'])
                ->name('show');

            Route::put('/{department}', [DepartmentController::class, 'update'])
                ->name('update');

            Route::delete('/{department}', [DepartmentController::class, 'destroy'])
                ->name('destroy');

            Route::post('/{department}/archive', [DepartmentController::class, 'archive'])
                ->name('archive');

            Route::post('/{department}/reactivate', [DepartmentController::class, 'reactivate'])
                ->name('reactivate');

            Route::post('/merge', [DepartmentController::class, 'merge'])
                ->name('merge');

            Route::post('/split', [DepartmentController::class, 'split'])
                ->name('split');
        });


        /*
        |----------------------------------------------------------------------
        | Positions
        |----------------------------------------------------------------------
        */

        Route::prefix('positions')->name('positions.')->group(function () {

            Route::get('/', [PositionController::class, 'index'])
                ->name('index');

            Route::get('/create', [PositionController::class, 'create'])
                ->name('create');

            Route::post('/', [PositionController::class, 'store'])
                ->name('store');

            Route::get('/export', [PositionController::class, 'export'])
                ->name('export');

            Route::get('/{position}', [PositionController::class, 'show'])
                ->name('show');

            Route::get('/{position}/edit', [PositionController::class, 'edit'])
                ->name('edit');

            Route::put('/{position}', [PositionController::class, 'update'])
                ->name('update');

            Route::delete('/{position}', [PositionController::class, 'destroy'])
                ->name('destroy');

            Route::post('/{position}/archive', [PositionController::class, 'archive'])
                ->name('archive');

            Route::post('/{position}/reactivate', [PositionController::class, 'reactivate'])
                ->name('reactivate');

            Route::post('/{position}/duplicate', [PositionController::class, 'duplicate'])
                ->name('duplicate');

            Route::get('/{position}/employees', [PositionController::class, 'employees'])
                ->name('employees');
        });


        /*
        |----------------------------------------------------------------------
        | Employees
        |----------------------------------------------------------------------
        */

        Route::get('/employees', [EmployeeController::class, 'index'])
            ->name('employees.index');

        Route::get('/employment-types', [EmploymentTypesController::class, 'index'])
            ->name('employment-types.index');
    });


    /*
    |--------------------------------------------------------------------------
    | Recruitment Management
    |--------------------------------------------------------------------------
    */

    Route::prefix('recruitment')->name('recruitment.')->group(function () {

        /*
        |----------------------------------------------------------------------
        | Job Postings
        |----------------------------------------------------------------------
        */

        Route::prefix('job-postings')->name('job-postings.')->group(function () {

            Route::get('/', [JobPostingController::class, 'index'])
                ->name('index');

            Route::get('/create', [JobPostingController::class, 'create'])
                ->name('create');

            Route::post('/', [JobPostingController::class, 'store'])
                ->name('store');

            Route::get('/export', [JobPostingController::class, 'export'])
                ->name('export');

            Route::get('/get-position-details', [JobPostingController::class, 'getPositionDetails'])
                ->name('get-position-details');

            Route::get('/{job_posting}', [JobPostingController::class, 'show'])
                ->name('show');

            Route::get('/{job_posting}/edit', [JobPostingController::class, 'edit'])
                ->name('edit');

            Route::put('/{job_posting}', [JobPostingController::class, 'update'])
                ->name('update');

            Route::delete('/{job_posting}', [JobPostingController::class, 'destroy'])
                ->name('destroy');

            Route::post('/{job_posting}/publish', [JobPostingController::class, 'publish'])
                ->name('publish');

            Route::post('/{job_posting}/unpublish', [JobPostingController::class, 'unpublish'])
                ->name('unpublish');

            Route::post('/{job_posting}/close', [JobPostingController::class, 'close'])
                ->name('close');

            Route::post('/{job_posting}/reopen', [JobPostingController::class, 'reopen'])
                ->name('reopen');

            Route::post('/{job_posting}/duplicate', [JobPostingController::class, 'duplicate'])
                ->name('duplicate');

            Route::post('/{job_posting}/archive', [JobPostingController::class, 'archive'])
                ->name('archive');

            Route::post('/{job_posting}/reactivate', [JobPostingController::class, 'reactivate'])
                ->name('reactivate');
        });


        /*
        |----------------------------------------------------------------------
        | ✅ HRM APPLICANT APPLICATIONS ROUTES
        |----------------------------------------------------------------------
        */

        // Main applications index
        Route::get('/applications', [ApplicantController::class, 'index'])
            ->name('applications.index');

        // Get application stats (API)
        Route::get('/applications/stats', [ApplicantController::class, 'stats'])
            ->name('applications.stats');

        // Export applications to CSV
        Route::get('/applications/export', [ApplicantController::class, 'export'])
            ->name('applications.export');

        // Create new application
        Route::post('/applications', [ApplicantController::class, 'store'])
            ->name('applications.store');

        // ✅ Get full applicant profile (API)
        Route::get('/applications/{application}/profile', [ApplicantController::class, 'getProfile'])
            ->name('applications.profile');

        // ✅ Start screening an application
        Route::post('/applications/{application}/start-screening', [ApplicantController::class, 'startScreening'])
            ->name('applications.start-screening');

        // ✅ Save screening checklist and result
        Route::post('/applications/{application}/screening', [ApplicantController::class, 'saveScreening'])
            ->name('applications.screening');

        // ✅ Reject application with feedback
        Route::post('/applications/{application}/reject', [ApplicantController::class, 'rejectApplication'])
            ->name('applications.reject');

        // Bulk update applications
        Route::post('/applications/bulk-update', [ApplicantController::class, 'bulkUpdate'])
            ->name('applications.bulk-update');

        // Single application CRUD
        Route::get('/applications/{application}', [ApplicantController::class, 'show'])
            ->name('applications.show');

        Route::put('/applications/{application}', [ApplicantController::class, 'update'])
            ->name('applications.update');

        Route::delete('/applications/{application}', [ApplicantController::class, 'destroy'])
            ->name('applications.destroy');


        /*
        |----------------------------------------------------------------------
        | ✅ INTERVIEWS ROUTES
        |----------------------------------------------------------------------
        */

        // Interviews page - displays all applicants with status "Shortlisted" or "Interview Scheduled"
        Route::get('/interviews', [ApplicantController::class, 'getShortlistedApplicants'])
            ->name('interviews.index');

        // Schedule a new interview (POST)
        Route::post('/interviews', [InterviewController::class, 'store'])
            ->name('interviews.store');

        // Get all interviews list (API)
        Route::get('/interviews/list', [InterviewController::class, 'index'])
            ->name('interviews.list');

        // Get upcoming interviews
        Route::get('/interviews/upcoming', [InterviewController::class, 'upcoming'])
            ->name('interviews.upcoming');

        // Get single interview
        Route::get('/interviews/{interview}', [InterviewController::class, 'show'])
            ->name('interviews.show');

        // Update interview
        Route::put('/interviews/{interview}', [InterviewController::class, 'update'])
            ->name('interviews.update');

        // Complete interview (mark as completed with result)
        Route::post('/interviews/{interview}/complete', [InterviewController::class, 'complete'])
            ->name('interviews.complete');

        // Cancel interview
        Route::post('/interviews/{interview}/cancel', [InterviewController::class, 'cancel'])
            ->name('interviews.cancel');

        // Reschedule interview
        Route::post('/interviews/{interview}/reschedule', [InterviewController::class, 'reschedule'])
            ->name('interviews.reschedule');

        // Get available interviewers (users)
        Route::get('/interviewers', [InterviewController::class, 'getInterviewers'])
            ->name('interviews.interviewers');


        /*
        |----------------------------------------------------------------------
        | Other Recruitment Pages
        |----------------------------------------------------------------------
        */

        Route::get('/job-requisitions', [JobRequisitionsController::class, 'index'])
            ->name('requisitions.index');

        Route::get('/job-offers', [JobOffersController::class, 'index'])
            ->name('offers.index');
    });


    /*
    |--------------------------------------------------------------------------
    | Onboarding Management
    |--------------------------------------------------------------------------
    */

    Route::prefix('onboarding')->name('onboarding.')->group(function () {

        Route::get('/', [OnboardingController::class, 'index'])
            ->name('status.index');

        Route::get('/trainees', [TraineesController::class, 'index'])
            ->name('trainees.index');
    });


    /*
    |--------------------------------------------------------------------------
    | Operations
    |--------------------------------------------------------------------------
    */

    Route::get('/attendance', [AttendanceController::class, 'index'])
        ->name('attendance.index');

    Route::get('/leave-management', [LeaveManagementController::class, 'index'])
        ->name('leave.index');

    Route::get('/payroll', [PayrollController::class, 'index'])
        ->name('payroll.index');

    Route::get('/performance', [PerformanceController::class, 'index'])
        ->name('performance.index');

    Route::get('/training', [TrainingController::class, 'index'])
        ->name('training.index');


    /*
    |--------------------------------------------------------------------------
    | Analytics & Reports
    |--------------------------------------------------------------------------
    */

    Route::prefix('analytics')->name('analytics.')->group(function () {

        Route::get('/', [AnalyticsController::class, 'index'])
            ->name('index');

        Route::get('/archive', [ArchiveController::class, 'index'])
            ->name('archive.index');
    });
});


/*
|--------------------------------------------------------------------------
| Public Applicant Routes
|--------------------------------------------------------------------------
|
| These routes intentionally do NOT require authentication.
|
*/

// Get active job positions (for public application form)
Route::get('/active-positions', [ApplicantController::class, 'getActivePositions'])
    ->name('active.positions');

// Public application form
Route::get('/apply', function () {
    return inertia('Auth/apply');
})->name('apply');