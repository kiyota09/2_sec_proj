<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/DashboardController.php
// PURPOSE: Applicant dashboard controller
// ============================================

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        return inertia('Dashboard/APPLICANTS/Dashboard');
    }
}