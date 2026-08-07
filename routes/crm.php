<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\crm\CrmDashboardController;
use App\Http\Controllers\crm\LeadController;
use App\Http\Controllers\crm\InterviewController;
use App\Http\Controllers\crm\TraineeController;
use App\Http\Controllers\crm\ApprovalController;
use App\Http\Controllers\crm\CustomerProfileController;
use App\Http\Controllers\crm\InvestigationController;
use App\Http\Controllers\crm\AccessController;

Route::get('/crm/dashboard', [CrmDashboardController::class, 'index'])
    ->name('crm.dashboard')
    ->middleware('role:CRM');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::prefix('crm')->name('crm.')->middleware('role:CRM')->group(function () {

        // Leads
        Route::prefix('leads')->name('lead.')->group(function () {
            Route::get('/', [LeadController::class, 'index'])->name('index');
            Route::post('/', [LeadController::class, 'store'])->name('store');
            Route::put('/{id}/status', [LeadController::class, 'updateStatus'])->name('update-status');
            Route::post('/convert', [LeadController::class, 'convertToClient'])->name('convert');
            Route::post('/{id}/note', [LeadController::class, 'addNote'])->name('add-note');
            Route::post('/{id}/interview', [LeadController::class, 'scheduleInterview'])->name('schedule-interview');
            Route::post('/{id}/approval-file', [LeadController::class, 'uploadApprovalFile'])->name('upload-approval-file');
            Route::post('/{id}/accept', [LeadController::class, 'acceptLead'])->name('accept');
            Route::post('/{id}/reject', [LeadController::class, 'rejectLead'])->name('reject');
        });

        // Interviews
        Route::prefix('interviews')->name('interview.')->group(function () {
            Route::get('/', [InterviewController::class, 'index'])->name('index');
            Route::post('/{id}/schedule', [InterviewController::class, 'schedule'])->name('schedule');
            Route::post('/{id}/pass', [InterviewController::class, 'pass'])->name('pass');
            Route::post('/{id}/fail', [InterviewController::class, 'fail'])->name('fail');
            Route::post('/{id}/pass-to-module', [InterviewController::class, 'passToOtherModule'])->name('pass-to-module');
        });

        // Trainees
        Route::prefix('trainees')->name('trainee.')->group(function () {
            Route::get('/', [TraineeController::class, 'index'])->name('index');
            Route::post('/{id}/grade', [TraineeController::class, 'grade'])->name('grade');
            Route::post('/{id}/pass', [TraineeController::class, 'pass'])->name('pass');
            Route::post('/{id}/fail', [TraineeController::class, 'fail'])->name('fail');
        });

        // Approvals
        Route::prefix('approvals')->name('approval.')->group(function () {
            Route::get('/', [ApprovalController::class, 'index'])->name('index');
            Route::post('/{id}/note', [ApprovalController::class, 'addNote'])->name('add-note');
            Route::post('/{id}/meeting', [ApprovalController::class, 'scheduleMeeting'])->name('schedule-meeting');
            Route::put('/meetings/{meetingId}/status', [ApprovalController::class, 'updateMeetingStatus'])->name('update-meeting-status');
            Route::post('/{id}/accept', [ApprovalController::class, 'accept'])->name('accept');
            Route::post('/{id}/reject', [ApprovalController::class, 'reject'])->name('reject');
        });

        // Customer Profiles
        Route::prefix('customer-profiles')->name('customerprofile.')->group(function () {
            Route::get('/', [CustomerProfileController::class, 'index'])->name('index');
            Route::get('/{id}', [CustomerProfileController::class, 'show'])->name('show');
        });

        // Investigation
        Route::prefix('investigation')->name('investigation.')->group(function () {
            Route::get('/', [InvestigationController::class, 'index'])->name('index');
            Route::post('/assign', [InvestigationController::class, 'assignStaff'])->name('assign-staff');
            Route::post('/feedback', [InvestigationController::class, 'storeFeedback'])->name('store-feedback');
            Route::put('/feedback/{id}/status', [InvestigationController::class, 'updateFeedbackStatus'])->name('update-feedback-status');
        });

        // Access Control
        Route::prefix('access')->name('access.')->group(function () {
            Route::get('/', [AccessController::class, 'index'])->name('index');
            Route::post('/', [AccessController::class, 'update'])->name('update');
        });

    });
});