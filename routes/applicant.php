<?php
// ============================================
// FILE LOCATION: routes/applicant.php
// PURPOSE: Applicant Portal Routes (All routes require authentication)
// ============================================

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Applicant\DashboardController;
use App\Http\Controllers\Applicant\Profile\ProfileController;
use App\Http\Controllers\Applicant\Jobs\JobsController;
use App\Http\Controllers\Applicant\Applications\ApplicationController;
use App\Http\Controllers\Applicant\Interviews\InterviewsController;
use App\Http\Controllers\Applicant\Offers\OffersController;
use App\Http\Controllers\Applicant\Notifications\NotificationsController;
use App\Http\Controllers\Applicant\Account\AccountController;

/*
|--------------------------------------------------------------------------
| Applicant Portal Routes (ALL ROUTES REQUIRE AUTHENTICATION)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:applicant'])->prefix('applicant')->name('applicant.')->group(function () {
    
    // ============================================
    // ✅ APPLICANT DASHBOARD
    // ============================================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ============================================
    // ✅ APPLICANT PROFILE
    // ============================================
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::get('/personal', [ProfileController::class, 'personal'])->name('personal');
        Route::get('/contact', [ProfileController::class, 'contact'])->name('contact');
        Route::get('/address', [ProfileController::class, 'address'])->name('address');
        Route::get('/education', [ProfileController::class, 'education'])->name('education');
        Route::get('/skills', [ProfileController::class, 'skills'])->name('skills');
        Route::get('/resume', [ProfileController::class, 'resume'])->name('resume');
        Route::get('/completion', [ProfileController::class, 'completionStatus'])->name('completion');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
        Route::post('/upload-resume', [ProfileController::class, 'uploadResume'])->name('upload-resume');
        Route::delete('/delete-resume', [ProfileController::class, 'deleteResume'])->name('delete-resume');
    });

    // ============================================
    // ✅ APPLICANT JOB OPPORTUNITIES
    // ============================================
    Route::prefix('jobs')->name('jobs.')->group(function () {
        Route::get('/', [JobsController::class, 'index'])->name('index');
        Route::get('/search', [JobsController::class, 'search'])->name('search');
        Route::get('/filters', [JobsController::class, 'filters'])->name('filters');
        Route::get('/list', [JobsController::class, 'list'])->name('list');
        Route::get('/resumes', [JobsController::class, 'getResumes'])->name('resumes');
        Route::get('/{id}', [JobsController::class, 'show'])->name('show');
        Route::get('/{id}/apply', [JobsController::class, 'apply'])->name('apply');
        Route::post('/{id}/apply', [JobsController::class, 'storeApplication'])->name('storeApplication');
        Route::get('/{id}/details', [JobsController::class, 'details'])->name('details');
        Route::post('/{id}/save', [JobsController::class, 'saveJob'])->name('save');
        Route::delete('/{id}/unsave', [JobsController::class, 'unsaveJob'])->name('unsave');
    });

    // ============================================
    // ✅ APPLICANT APPLICATIONS - FIXED DUPLICATE STATUS
    // ============================================
    Route::prefix('applications')->name('applications.')->group(function () {
        Route::get('/', [ApplicationController::class, 'index'])->name('index');
        Route::get('/list', [ApplicationController::class, 'list'])->name('list');
        Route::get('/status', [ApplicationController::class, 'status'])->name('status');
        Route::get('/timeline', [ApplicationController::class, 'timeline'])->name('timeline');
        Route::get('/history', [ApplicationController::class, 'history'])->name('history');
        Route::get('/{id}', [ApplicationController::class, 'show'])->name('show');
        Route::get('/{id}/details', [ApplicationController::class, 'details'])->name('details');
        Route::post('/{id}/withdraw', [ApplicationController::class, 'withdraw'])->name('withdraw');
        // FIXED: Changed from 'status' to 'application-status' to avoid duplicate
        Route::get('/{id}/application-status', [ApplicationController::class, 'applicationStatus'])->name('application-status');
    });

    // ============================================
    // ✅ APPLICANT INTERVIEWS
    // ============================================
    Route::prefix('interviews')->name('interviews.')->group(function () {
        Route::get('/', [InterviewsController::class, 'index'])->name('index');
        Route::get('/upcoming', [InterviewsController::class, 'upcoming'])->name('upcoming');
        Route::get('/previous', [InterviewsController::class, 'previous'])->name('previous');
        Route::get('/calendar', [InterviewsController::class, 'calendar'])->name('calendar');
        Route::get('/{id}', [InterviewsController::class, 'show'])->name('show');
        Route::get('/{id}/details', [InterviewsController::class, 'details'])->name('details');
        Route::post('/{id}/confirm', [InterviewsController::class, 'confirm'])->name('confirm');
        Route::post('/{id}/reschedule', [InterviewsController::class, 'reschedule'])->name('reschedule');
        Route::post('/{id}/cancel', [InterviewsController::class, 'cancel'])->name('cancel');
    });

    // ============================================
    // ✅ APPLICANT JOB OFFERS
    // ============================================
    Route::prefix('offers')->name('offers.')->group(function () {
        Route::get('/', [OffersController::class, 'index'])->name('index');
        Route::get('/pending', [OffersController::class, 'pending'])->name('pending');
        Route::get('/accepted', [OffersController::class, 'accepted'])->name('accepted');
        Route::get('/declined', [OffersController::class, 'declined'])->name('declined');
        Route::get('/expired', [OffersController::class, 'expired'])->name('expired');
        Route::get('/{id}', [OffersController::class, 'show'])->name('show');
        Route::get('/{id}/details', [OffersController::class, 'details'])->name('details');
        Route::get('/{id}/contract', [OffersController::class, 'viewContract'])->name('contract');
        Route::post('/{id}/accept', [OffersController::class, 'accept'])->name('accept');
        Route::post('/{id}/decline', [OffersController::class, 'decline'])->name('decline');
        Route::post('/{id}/sign-contract', [OffersController::class, 'signContract'])->name('sign-contract');
    });

    // ============================================
    // ✅ APPLICANT NOTIFICATIONS - FIXED DUPLICATE READ
    // ============================================
    Route::prefix('notifications')->name('notifications.')->group(function () {
        // Main views
        Route::get('/', [NotificationsController::class, 'index'])->name('index');
        Route::get('/all', [NotificationsController::class, 'all'])->name('all');
        Route::get('/unread', [NotificationsController::class, 'unread'])->name('unread');
        Route::get('/read', [NotificationsController::class, 'read'])->name('read');
        
        // API endpoints
        Route::get('/count', [NotificationsController::class, 'count'])->name('count');
        
        // Single notification actions
        Route::get('/{id}', [NotificationsController::class, 'show'])->name('show');
        Route::get('/{id}/details', [NotificationsController::class, 'details'])->name('details');
        // FIXED: Changed from 'read' to 'mark-read' to avoid duplicate
        Route::post('/{id}/mark-read', [NotificationsController::class, 'markAsRead'])->name('mark-read');
        
        // Bulk actions
        // FIXED: Changed from 'readAll' to 'mark-all-read' for clarity
        Route::post('/mark-all-read', [NotificationsController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('/{id}', [NotificationsController::class, 'destroy'])->name('destroy');
        Route::delete('/delete-all', [NotificationsController::class, 'deleteAll'])->name('delete-all');
    });

    // ============================================
    // ✅ APPLICANT ACCOUNT
    // ============================================
    Route::prefix('account')->name('account.')->group(function () {
        Route::get('/', [AccountController::class, 'index'])->name('index');
        Route::get('/information', [AccountController::class, 'information'])->name('information');
        Route::get('/verify', [AccountController::class, 'verify'])->name('verify');
        Route::get('/password', [AccountController::class, 'password'])->name('password');
        Route::get('/security', [AccountController::class, 'security'])->name('security');
        Route::get('/activity', [AccountController::class, 'activity'])->name('activity');
        Route::post('/update', [AccountController::class, 'update'])->name('update');
        Route::post('/password/update', [AccountController::class, 'updatePassword'])->name('password.update');
        Route::post('/email/verify', [AccountController::class, 'sendVerification'])->name('email.verify');
        Route::post('/deactivate', [AccountController::class, 'deactivate'])->name('deactivate');
        Route::post('/reactivate', [AccountController::class, 'reactivate'])->name('reactivate');
    });

    // ============================================
    // ✅ APPLICANT LOGOUT
    // ============================================
    Route::post('/logout', [App\Http\Controllers\Auth\RegisteredUserController::class, 'applicantLogout'])
        ->name('logout');
});