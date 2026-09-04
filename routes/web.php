<?php
// ============================================
// FILE LOCATION: routes/web.php
// PURPOSE: All application routes
// ============================================

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\hrm\ApplicantController;

// Load module-specific routes
require __DIR__.'/auth.php';
require __DIR__.'/hrm.php';
require __DIR__.'/it.php';
require __DIR__.'/crm.php';
require __DIR__.'/applicant.php';  // ✅ APPLICANT ROUTES LOADED HERE

/*
|--------------------------------------------------------------------------
| Guest / Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'welcome'])->name('welcome');

/*
|--------------------------------------------------------------------------
| Guest Routes (Not Authenticated) - Employees
|--------------------------------------------------------------------------
*/
Route::middleware('guest:web')->group(function () {
    
    // ============================================
    // EMPLOYEE LOGIN ROUTES (Internal Users)
    // ============================================
    // Route::get('employee/login', function () {
    //     return inertia('Auth/Login');
    // })->name('login');
    
    // Route::post('employee/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    
    // // ============================================
    // // EMPLOYEE REGISTER ROUTES (Internal Users)
    // // ============================================
    // Route::get('employee/register', [RegisteredUserController::class, 'create'])->name('register');
    // Route::post('employee/register', [RegisteredUserController::class, 'store']);
    
    // ============================================
    // APPLICANT LOGIN ROUTES (Public - No Auth)
    // ============================================
    Route::get('applicant/login', function () {
        return inertia('Auth/Login');
    })->name('applicant.login');
    
    Route::post('applicant/login', [RegisteredUserController::class, 'applicantLogin'])->name('applicant.login.store');
    
    // ============================================
    // APPLICANT REGISTER (Public - No Auth)
    // ============================================
    Route::get('applicant/register', [RegisteredUserController::class, 'applicantCreate'])->name('applicant.register');
    Route::post('applicant/register', [RegisteredUserController::class, 'applicantStore']);
    
    // ============================================
    // APPLICANT OTP VERIFICATION (Public - No Auth)
    // ============================================
    Route::get('applicant/verify-otp', [RegisteredUserController::class, 'showOtpVerification'])->name('applicant.verify-otp');
    Route::post('applicant/verify-otp', [RegisteredUserController::class, 'verifyOtp'])->name('applicant.verify-otp.store');
    Route::post('applicant/resend-otp', [RegisteredUserController::class, 'resendOtp'])->name('applicant.resend-otp');
    
    // ============================================
    // PASSWORD RESET ROUTES (Employee only)
    // ============================================
    // Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    // Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    // Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    // Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

/*
|--------------------------------------------------------------------------
| Client Routes (Guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest:client')->prefix('client')->name('client.')->group(function () {
    Route::get('login', [App\Http\Controllers\Auth\ClientAuthController::class, 'showLogin'])->name('login');
    Route::post('login', [App\Http\Controllers\Auth\ClientAuthController::class, 'login'])->name('login.store');
    Route::get('register', [App\Http\Controllers\Auth\ClientAuthController::class, 'create'])->name('register');
    Route::post('register', [App\Http\Controllers\Auth\ClientAuthController::class, 'store'])->name('register.store');
});

/*
|--------------------------------------------------------------------------
| Client Routes (Authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('dashboard', [App\Http\Controllers\Client\DashboardController::class, 'index'])->name('dashboard');
    Route::post('logout', [App\Http\Controllers\Auth\ClientAuthController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Internal ERP Users - Employees)
|--------------------------------------------------------------------------
*/
// Route::middleware(['auth:web', 'verified'])->group(function () {
//     Route::get('/dashboard', function () {
//         return redirect()->route('hrm.dashboard');
//     })->name('dashboard');
    
//     Route::get('/email/verify', [EmailVerificationPromptController::class, '__invoke'])->name('verification.notice');
//     Route::get('/email/verify/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
//         ->middleware(['signed', 'throttle:6,1'])
//         ->name('verification.verify');
//     Route::post('/email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
//         ->middleware('throttle:6,1')
//         ->name('verification.send');
    
//     Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
//     Route::get('/profile', function () {
//         return inertia('Profile/Edit');
//     })->name('profile.edit');
// });

/*
|--------------------------------------------------------------------------
| Fallback Route (404)
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return inertia('Errors/404');
});