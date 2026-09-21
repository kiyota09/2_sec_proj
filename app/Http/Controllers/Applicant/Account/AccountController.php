<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Account/AccountController.php
// PURPOSE: Applicant account settings
// ============================================

namespace App\Http\Controllers\Applicant\Account;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\ApplicantAccount;
use App\Models\hrm\Interview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AccountController extends Controller
{
    /**
     * Build the shared account page data (applicant + stats).
     */
    private function accountData(): array
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return ['applicant' => null, 'stats' => []];
        }

        $profile = $applicant->profile;

        $applicationIds = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->pluck('id');

        return [
            'applicant' => [
                'id' => $applicant->id,
                'email' => $applicant->email,
                'first_name' => $profile?->first_name ?? '',
                'last_name' => $profile?->last_name ?? '',
                'email_verified_at' => $applicant->email_verified_at?->toISOString(),
                'created_at' => $applicant->created_at?->toISOString(),
                'updated_at' => $applicant->updated_at?->toISOString(),
            ],
            'stats' => [
                'applications_count' => ApplicantApplication::where('applicant_account_id', $applicant->id)->count(),
                'interviews_count' => Interview::whereIn('application_id', $applicationIds)->count(),
            ],
        ];
    }

    public function index()
    {
        return inertia('Dashboard/APPLICANTS/Account/index', $this->accountData());
    }

    public function information()
    {
        return inertia('Dashboard/APPLICANTS/Account/index', array_merge(
            $this->accountData(),
            ['section' => 'information']
        ));
    }

    public function verify()
    {
        return inertia('Dashboard/APPLICANTS/Account/index', array_merge(
            $this->accountData(),
            ['section' => 'verify']
        ));
    }

    public function password()
    {
        return inertia('Dashboard/APPLICANTS/Account/index', array_merge(
            $this->accountData(),
            ['section' => 'password']
        ));
    }

    public function security()
    {
        return inertia('Dashboard/APPLICANTS/Account/index', array_merge(
            $this->accountData(),
            ['section' => 'security']
        ));
    }

    public function updatePassword(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return back()->withErrors(['error' => 'Unauthorized.']);
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $applicant->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $applicant->password = Hash::make($validated['password']);
        $applicant->save();

        return back()->with('success', 'Password updated successfully.');
    }

    public function sendVerification(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return back()->withErrors(['error' => 'Unauthorized.']);
        }

        if ($applicant->isVerified()) {
            return back()->with('success', 'Your email is already verified.');
        }

        $otp = ApplicantAccount::generateOtp();
        $otpHash = ApplicantAccount::hashOtp($otp);

        $applicant->setOtp($otpHash, 10);

        try {
            Mail::to($applicant->email)->send(new OtpMail($otp, $applicant->email));
        } catch (\Exception $e) {
            \Log::error('Failed to send verification code: ' . $e->getMessage(), [
                'applicant_id' => $applicant->id,
            ]);

            return back()->withErrors([
                'error' => 'Failed to send verification code. Please try again.',
            ]);
        }

        return back()->with('success', 'Verification code sent! Check your inbox to verify your email.');
    }

    public function activity()
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $applicationIds = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->pluck('id');

        $interviews = Interview::whereIn('application_id', $applicationIds)
            ->orderBy('date', 'desc')
            ->limit(20)
            ->get()
            ->map(fn (Interview $interview) => [
                'id' => $interview->id,
                'type' => 'interview',
                'title' => ($interview->position ?? 'Interview') . ' - ' . ($interview->type ?? 'Interview'),
                'status' => $interview->status,
                'date' => $interview->date?->toDateString(),
                'created_at' => $interview->created_at?->toISOString(),
            ]);

        $applications = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(fn ($application) => [
                'id' => $application->id,
                'type' => 'application',
                'title' => $application->jobPosting->title ?? 'Job Application',
                'status' => $application->status,
                'date' => $application->application_date?->toDateString(),
                'created_at' => $application->created_at?->toISOString(),
            ]);

        $activity = collect($interviews)
            ->concat($applications)
            ->sortByDesc('created_at')
            ->values()
            ->take(50);

        return response()->json([
            'activity' => $activity,
            'account' => [
                'email' => $applicant->email,
                'member_since' => $applicant->created_at?->toISOString(),
                'last_login_at' => $applicant->last_login_at?->toISOString(),
                'email_verified_at' => $applicant->email_verified_at?->toISOString(),
                'is_active' => (bool) $applicant->is_active,
            ],
        ]);
    }

    public function update(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return back()->withErrors(['error' => 'Unauthorized.']);
        }

        $validated = $request->validate([
            'email' => 'nullable|email|max:255',
        ]);

        if (!empty($validated['email']) && $validated['email'] !== $applicant->email) {
            $exists = ApplicantAccount::where('email', $validated['email'])
                ->where('id', '!=', $applicant->id)
                ->exists();

            if ($exists) {
                return back()->withErrors(['email' => 'That email address is already in use.']);
            }

            $applicant->email = $validated['email'];
            $applicant->email_verified_at = null;
            $applicant->save();
        }

        return back()->with('success', 'Account updated successfully.');
    }

    public function deactivate()
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return back()->withErrors(['error' => 'Unauthorized.']);
        }

        $applicant->deactivate();
        Auth::guard('applicant')->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('applicant.login')
            ->with('success', 'Account deactivated successfully.');
    }

    public function reactivate(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:applicant_accounts,email',
        ]);

        $account = ApplicantAccount::where('email', $validated['email'])->first();

        if (!$account) {
            return back()->withErrors(['email' => 'Account not found.']);
        }

        if ($account->is_active) {
            return back()->with('success', 'This account is already active.');
        }

        $account->activate();

        return redirect()->route('applicant.login')
            ->with('success', 'Account reactivated. You can log in now.');
    }
}