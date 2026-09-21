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

use App\Http\Controllers\hrm\JobPostingController;
use App\Http\Controllers\hrm\OnboardingController;
use App\Http\Controllers\hrm\OnboardingTemplateController;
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

        Route::get('/employment-types/get-active', [EmploymentTypesController::class, 'getActive'])
            ->name('employment-types.get-active');

        Route::post('/employment-types', [EmploymentTypesController::class, 'store'])
            ->name('employment-types.store');

        Route::patch('/employment-types/{employmentType}', [EmploymentTypesController::class, 'update'])
            ->name('employment-types.update');

        Route::delete('/employment-types/{employmentType}', [EmploymentTypesController::class, 'destroy'])
            ->name('employment-types.destroy');

        Route::post('/employment-types/{employmentType}/restore', [EmploymentTypesController::class, 'restore'])
            ->name('employment-types.restore');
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

        // Advance a successful final-interview applicant to Onboarding
        Route::post('/interviews/{interview}/advance-to-onboarding', [InterviewController::class, 'advanceToOnboarding'])
            ->name('interviews.advance-to-onboarding');

        // Cancel interview
        Route::post('/interviews/{interview}/cancel', [InterviewController::class, 'cancel'])
            ->name('interviews.cancel');

        // Reschedule interview
        Route::post('/interviews/{interview}/reschedule', [InterviewController::class, 'reschedule'])
            ->name('interviews.reschedule');

        // Mark interview as No Show
        Route::post('/interviews/{interview}/no-show', [InterviewController::class, 'noShow'])
            ->name('interviews.no-show');

        // Select candidate after passed interview
        Route::post('/interviews/{interview}/select', [InterviewController::class, 'selectCandidate'])
            ->name('interviews.select');

        // Get available interviewers (users)
        Route::get('/interviewers', [InterviewController::class, 'getInterviewers'])
            ->name('interviews.interviewers');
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

        /*
        |----------------------------------------------------------------------
        | Templates (MUST be registered before the /{onboarding} wildcard)
        |----------------------------------------------------------------------
        */

        Route::prefix('templates')->name('templates.')->group(function () {

            Route::get('/', [OnboardingTemplateController::class, 'index'])
                ->name('index');

            Route::post('/', [OnboardingTemplateController::class, 'store'])
                ->name('store');

            Route::get('/{template}', [OnboardingTemplateController::class, 'show'])
                ->name('show');

            Route::put('/{template}', [OnboardingTemplateController::class, 'update'])
                ->name('update');

            Route::post('/{template}/duplicate', [OnboardingTemplateController::class, 'duplicate'])
                ->name('duplicate');

            Route::post('/{template}/set-status', [OnboardingTemplateController::class, 'setStatus'])
                ->name('set-status');

            Route::delete('/{template}', [OnboardingTemplateController::class, 'destroy'])
                ->name('destroy');

            Route::post('/{template}/items', [OnboardingTemplateController::class, 'storeItem'])
                ->name('items.store');

            Route::put('/{template}/items/{item}', [OnboardingTemplateController::class, 'updateItem'])
                ->name('items.update');

            Route::delete('/{template}/items/{item}', [OnboardingTemplateController::class, 'destroyItem'])
                ->name('items.destroy');

            Route::patch('/{template}/reorder', [OnboardingTemplateController::class, 'reorder'])
                ->name('reorder');

            Route::post('/{template}/activities', [OnboardingTemplateController::class, 'storeActivity'])
                ->name('activities.store');

            Route::put('/{template}/activities/{activity}', [OnboardingTemplateController::class, 'updateActivity'])
                ->name('activities.update');

            Route::delete('/{template}/activities/{activity}', [OnboardingTemplateController::class, 'destroyActivity'])
                ->name('activities.destroy');

            Route::patch('/{template}/activities/reorder', [OnboardingTemplateController::class, 'reorderActivities'])
                ->name('activities.reorder');
        });

        // Detail + actions (registered after templates so the wildcard never
        // captures the templates segment)
        Route::get('/{onboarding}', [OnboardingController::class, 'show'])
            ->name('show');

        Route::patch('/{onboarding}', [OnboardingController::class, 'update'])
            ->name('update');

        Route::post('/{onboarding}/items/{item}/review', [OnboardingController::class, 'reviewItem'])
            ->name('items.review');

        Route::patch('/{onboarding}/items/{item}/status', [OnboardingController::class, 'updateItemStatus'])
            ->name('items.status');

        Route::post('/{onboarding}/notes', [OnboardingController::class, 'storeNote'])
            ->name('notes.store');

        Route::delete('/{onboarding}/notes/{note}', [OnboardingController::class, 'destroyNote'])
            ->name('notes.destroy');

        Route::post('/{onboarding}/activities', [OnboardingController::class, 'storeActivity'])
            ->name('activities.store');

        Route::patch('/{onboarding}/activities/{activity}', [OnboardingController::class, 'updateActivity'])
            ->name('activities.update');

        Route::delete('/{onboarding}/activities/{activity}', [OnboardingController::class, 'destroyActivity'])
            ->name('activities.destroy');

        Route::post('/{onboarding}/complete', [OnboardingController::class, 'complete'])
            ->name('complete');

        Route::post('/{onboarding}/create-employee', [OnboardingController::class, 'createEmployee'])
            ->name('create-employee');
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

// Public application form submission
Route::post('/apply', [ApplicantController::class, 'storePublic'])
    ->name('applicants.public.store');