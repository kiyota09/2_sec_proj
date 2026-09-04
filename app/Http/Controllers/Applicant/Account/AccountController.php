<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Account/AccountController.php
// PURPOSE: Applicant account settings
// ============================================

namespace App\Http\Controllers\Applicant\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        return inertia('Dashboard/APPLICANTS/Account/index');
    }

    public function information()
    {
        return inertia('Dashboard/APPLICANTS/Account/index', ['section' => 'information']);
    }

    public function verify()
    {
        return inertia('Dashboard/APPLICANTS/Account/index', ['section' => 'verify']);
    }

    public function password()
    {
        return inertia('Dashboard/APPLICANTS/Account/index', ['section' => 'password']);
    }

    public function security()
    {
        return inertia('Dashboard/APPLICANTS/Account/index', ['section' => 'security']);
    }

    public function updatePassword(Request $request)
    {
        return back()->with('success', 'Password updated successfully.');
    }

    public function sendVerification(Request $request)
    {
        return back()->with('success', 'Verification email sent.');
    }
}