<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Auth/RegisteredUserController.php
// PURPOSE: Handles applicant registration, OTP verification, and login
// ============================================

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\hrm\ApplicantAccount;
use App\Mail\OtpMail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Maximum OTP attempts before lockout (per cycle).
     */
    protected const MAX_OTP_ATTEMPTS = 5;

    /**
     * Progressive lockout durations in minutes.
     */
    protected const LOCKOUT_DURATIONS = [
        1 => 5,   // 5 minutes
        2 => 15,  // 15 minutes
        3 => 30,  // 30 minutes
        4 => 60,  // 60 minutes (1 hour)
        5 => 120, // 120 minutes (2 hours)
    ];

    /**
     * ✅ Maximum number of lockout cycles before permanent block.
     */
    protected const MAX_LOCKOUT_CYCLES = 5;  // ← ADD THIS LINE

    /**
     * OTP expiration in minutes.
     */
    protected const OTP_EXPIRY_MINUTES = 10;

    /**
     * Resend cooldown in seconds.
     */
    protected const RESEND_COOLDOWN_SECONDS = 60;

    // ============================================
    // USER REGISTRATION (For employees/admins)
    // ============================================

    public function create()
    {
        return inertia('Auth/Register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => false,
        ]);

        event(new Registered($user));

        return redirect()->route('login')->with('success', 'Registration successful. Please wait for admin approval.');
    }

    // ============================================
    // APPLICANT REGISTRATION
    // ============================================

    public function applicantCreate()
    {
        return inertia('Auth/Register');
    }

    /**
     * Handle applicant registration with unverified account detection
     * Route: POST /applicant/register
     */
    public function applicantStore(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Check if email already exists
        $existingAccount = ApplicantAccount::where('email', $request->email)->first();

        if ($existingAccount) {
            // If account is already verified → Block registration
            if ($existingAccount->isVerified()) {
                return back()->withErrors([
                    'email' => 'This email is already registered and verified. Please login.',
                ]);
            }

            // If account exists but NOT verified → Check lockout status
            if ($existingAccount->isOtpLocked()) {
                $remainingSeconds = $existingAccount->getLockRemainingSeconds();
                $minutes = floor($remainingSeconds / 60);
                $seconds = $remainingSeconds % 60;
                $lockoutCycle = $existingAccount->lockout_cycle;
                $lockoutMinutes = $this->getLockoutDuration($lockoutCycle);
                
                return back()->withErrors([
                    'email' => "Account is temporarily locked. Lock #{$lockoutCycle}: Please wait {$minutes}m {$seconds}s before trying again.",
                ])->with([
                    'lockout_seconds' => $remainingSeconds,
                    'is_locked' => true,
                    'lockout_cycle' => $lockoutCycle,
                    'lockout_minutes' => $lockoutMinutes,
                ]);
            }

            // Check if maximum lockout cycles reached
            if ($existingAccount->lockout_cycle >= self::MAX_LOCKOUT_CYCLES) {
                return back()->withErrors([
                    'email' => 'This account has been permanently locked due to repeated failed attempts. Please contact support.',
                ]);
            }

            // Generate new OTP for existing unverified account
            $otp = ApplicantAccount::generateOtp();
            $otpHash = ApplicantAccount::hashOtp($otp);

            // Update existing account with new OTP
            $existingAccount->setOtp($otpHash, self::OTP_EXPIRY_MINUTES);
            
            // Update password if changed
            if ($request->password) {
                $existingAccount->password = Hash::make($request->password);
                $existingAccount->save();
            }

            // Send new OTP email
            try {
                Mail::to($existingAccount->email)->send(new OtpMail($otp, $existingAccount->email));
                \Log::info('OTP resent to existing unverified applicant: ' . $existingAccount->email);
            } catch (\Exception $e) {
                \Log::error('Failed to send OTP: ' . $e->getMessage());
                return back()->withErrors([
                    'email' => 'Failed to send verification code. Please try again.',
                ]);
            }

            // Store email in session
            session(['applicant_verification_email' => $existingAccount->email]);

            return redirect()->route('applicant.verify-otp')
                ->with('info', 'An unverified account already exists. A new verification code has been sent to your email.');
        }

        // ✅ NEW REGISTRATION - Create new account
        $otp = ApplicantAccount::generateOtp();
        $otpHash = ApplicantAccount::hashOtp($otp);

        $account = ApplicantAccount::create([
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_active' => true,
            'lockout_cycle' => 0,
        ]);

        $account->setOtp($otpHash, self::OTP_EXPIRY_MINUTES);

        try {
            Mail::to($account->email)->send(new OtpMail($otp, $account->email));
            \Log::info('OTP sent to new applicant: ' . $account->email);
        } catch (\Exception $e) {
            \Log::error('Failed to send OTP: ' . $e->getMessage());
            $account->delete();
            return back()->withErrors([
                'email' => 'Failed to send verification code. Please try again.',
            ]);
        }

        event(new Registered($account));
        session(['applicant_verification_email' => $account->email]);

        return redirect()->route('applicant.verify-otp')
            ->with('success', 'Verification code sent to your email.');
    }

    /**
     * Get lockout duration based on lockout cycle.
     */
    protected function getLockoutDuration(int $cycle): int
    {
        return self::LOCKOUT_DURATIONS[$cycle] ?? self::LOCKOUT_DURATIONS[self::MAX_LOCKOUT_CYCLES];
    }

    /**
     * Show OTP verification page.
     * Route: GET /applicant/verify-otp
     */
    public function showOtpVerification(Request $request)
    {
        $email = session('applicant_verification_email') ?? $request->query('email');
        
        if (!$email) {
            return redirect()->route('applicant.register')
                ->withErrors(['email' => 'Please register first.']);
        }

        // Get account details for lockout status
        $account = ApplicantAccount::where('email', $email)->first();
        
        $lockoutSeconds = 0;
        $isLocked = false;
        $otpAttempts = 0;
        $maxAttempts = self::MAX_OTP_ATTEMPTS;
        $lockoutCycle = 0;
        $lockoutMinutes = 5;

        if ($account) {
            $isLocked = $account->isOtpLocked();
            if ($isLocked) {
                $lockoutSeconds = $account->getLockRemainingSeconds();
                $lockoutCycle = $account->lockout_cycle;
                $lockoutMinutes = $this->getLockoutDuration($lockoutCycle);
            }
            $otpAttempts = $account->otp_attempts;
            
            // Store lockout data in session for persistence
            session([
                'lockout_seconds' => $lockoutSeconds,
                'is_locked' => $isLocked,
                'lockout_cycle' => $lockoutCycle,
                'lockout_minutes' => $lockoutMinutes,
            ]);
        }

        // Pass all data to the view
        return inertia('Auth/VerifyOtp', [
            'email' => $email,
            'lockout_seconds' => $lockoutSeconds,
            'is_locked' => $isLocked,
            'otp_attempts' => $otpAttempts,
            'max_attempts' => $maxAttempts,
            'lockout_cycle' => $lockoutCycle,
            'lockout_minutes' => $lockoutMinutes,
            'show_success_modal' => session('show_success_modal', false),
        ]);
    }

    /**
     * ✅ FIXED: Verify OTP - Redirects to Applicant Dashboard on success
     * Route: POST /applicant/verify-otp
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:applicant_accounts,email',
            'otp' => 'required|string|size:6',
        ]);

        $account = ApplicantAccount::where('email', $request->email)->first();

        if (!$account) {
            return back()->withErrors([
                'otp' => 'Account not found.',
            ]);
        }

        // Check if already verified
        if ($account->isVerified()) {
            // ✅ Log the applicant in and redirect to dashboard
            Auth::guard('applicant')->login($account);
            session()->forget('applicant_verification_email');
            return redirect()->route('applicant.dashboard')
                ->with('success', 'Welcome back!');
        }

        // ✅ Check if maximum lockout cycles reached
        if ($account->lockout_cycle >= self::MAX_LOCKOUT_CYCLES) {
            return back()->withErrors([
                'otp' => 'This account has been permanently locked. Please contact support.',
            ]);
        }

        // Check if OTP is locked
        if ($account->isOtpLocked()) {
            $remaining = $account->getLockRemainingSeconds();
            $minutes = floor($remaining / 60);
            $seconds = $remaining % 60;
            $lockoutCycle = $account->lockout_cycle;
            
            return back()->withErrors([
                'otp' => "Lock #{$lockoutCycle}: Too many incorrect attempts. Please wait {$minutes}m {$seconds}s.",
            ])->with([
                'lockout_seconds' => $remaining,
                'is_locked' => true,
                'lockout_cycle' => $lockoutCycle,
                'otp_attempts' => $account->otp_attempts,
            ]);
        }

        // Verify OTP
        $isValid = $account->verifyOtp($request->otp);

        if (!$isValid) {
            $attempts = $account->otp_attempts;
            $remaining = self::MAX_OTP_ATTEMPTS - $attempts;
            
            $message = "Invalid verification code. {$remaining} attempt(s) remaining.";
            
            // Check if now locked (progressive lockout)
            if ($account->isOtpLocked()) {
                $lockoutSeconds = $account->getLockRemainingSeconds();
                $minutes = floor($lockoutSeconds / 60);
                $seconds = $lockoutSeconds % 60;
                $lockoutCycle = $account->lockout_cycle;
                $lockoutMinutes = $this->getLockoutDuration($lockoutCycle);
                
                $message = "⚠️ Lock #{$lockoutCycle}: Too many incorrect attempts. Account locked for {$lockoutMinutes} minutes. Please wait {$minutes}m {$seconds}s.";
                
                return back()->withErrors([
                    'otp' => $message,
                ])->with([
                    'lockout_seconds' => $lockoutSeconds,
                    'is_locked' => true,
                    'lockout_cycle' => $lockoutCycle,
                    'lockout_minutes' => $lockoutMinutes,
                    'otp_attempts' => $account->otp_attempts,
                ]);
            }
            
            return back()->withErrors([
                'otp' => $message,
            ])->with([
                'otp_attempts' => $account->otp_attempts,
            ]);
        }

        // ✅ SUCCESS - OTP is correct
        // Reset lockout cycle on success
        $account->lockout_cycle = 0;
        $account->save();

        // ✅ Log the applicant in
        Auth::guard('applicant')->login($account);
        session()->forget('applicant_verification_email');

        \Log::info('OTP verified successfully for: ' . $account->email);

        // ✅ Redirect to applicant dashboard
        return redirect()->route('applicant.dashboard')
            ->with('success', 'Email verified successfully! Welcome to Monti ERP.');
    }

    /**
     * Resend OTP - Check lockout before resending.
     * Route: POST /applicant/resend-otp
     */
    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:applicant_accounts,email',
        ]);

        $account = ApplicantAccount::where('email', $request->email)->first();

        if (!$account) {
            return back()->withErrors([
                'email' => 'Account not found.',
            ]);
        }

        // Check if already verified
        if ($account->isVerified()) {
            Auth::guard('applicant')->login($account);
            return redirect()->route('applicant.dashboard')
                ->with('success', 'This email is already verified.');
        }

        // ✅ Check if maximum lockout cycles reached
        if ($account->lockout_cycle >= self::MAX_LOCKOUT_CYCLES) {
            return back()->withErrors([
                'email' => 'This account has been permanently locked. Please contact support.',
            ]);
        }

        // Check if OTP is locked - Prevent resend during lockout
        if ($account->isOtpLocked()) {
            $remaining = $account->getLockRemainingSeconds();
            $minutes = floor($remaining / 60);
            $seconds = $remaining % 60;
            $lockoutCycle = $account->lockout_cycle;
            
            return back()->withErrors([
                'email' => "Lock #{$lockoutCycle}: Account is locked. Please wait {$minutes}m {$seconds}s.",
            ])->with([
                'lockout_seconds' => $remaining,
                'is_locked' => true,
                'lockout_cycle' => $lockoutCycle,
            ]);
        }

        // Check cooldown (60 seconds between resends)
        if (!$account->canResendOtp()) {
            $remaining = self::RESEND_COOLDOWN_SECONDS - now()->diffInSeconds($account->otp_last_sent_at);
            return back()->withErrors([
                'email' => "Please wait {$remaining} seconds before requesting another code.",
            ]);
        }

        // Generate new OTP
        $otp = ApplicantAccount::generateOtp();
        $otpHash = ApplicantAccount::hashOtp($otp);

        // Update account with new OTP and reset attempts
        $account->setOtp($otpHash, self::OTP_EXPIRY_MINUTES);

        // Send new OTP
        try {
            Mail::to($account->email)->send(new OtpMail($otp, $account->email));
            \Log::info('OTP resent to applicant: ' . $account->email);
            
            return back()->with([
                'success' => 'New verification code sent to your email.',
                'otp_resent' => true,
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to resend OTP: ' . $e->getMessage());
            return back()->withErrors([
                'email' => 'Failed to send verification code. Please try again.',
            ]);
        }
    }

    // ============================================
    // APPLICANT LOGIN
    // ============================================

    public function applicantLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('applicant')->attempt($credentials, $request->boolean('remember'))) {
            $account = Auth::guard('applicant')->user();

            if (!$account->isVerified()) {
                Auth::guard('applicant')->logout();
                session(['applicant_verification_email' => $account->email]);
                return redirect()->route('applicant.verify-otp')
                    ->withErrors(['email' => 'Please verify your email address first.']);
            }

            $account->updateLastLogin();
            $request->session()->regenerate();

            return redirect()->intended('/applicant/dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function applicantLogout(Request $request)
    {
        Auth::guard('applicant')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('applicant.login');
    }
}