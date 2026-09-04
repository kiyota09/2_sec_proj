<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Interviews/InterviewsController.php
// PURPOSE: Applicant interviews management
// ============================================

namespace App\Http\Controllers\Applicant\Interviews;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InterviewsController extends Controller
{
    public function index()
    {
        return inertia('Dashboard/APPLICANTS/Interviews/index');
    }

    public function upcoming()
    {
        return inertia('Dashboard/APPLICANTS/Interviews/index', ['filter' => 'upcoming']);
    }

    public function previous()
    {
        return inertia('Dashboard/APPLICANTS/Interviews/index', ['filter' => 'previous']);
    }

    public function show($id)
    {
        return inertia('Dashboard/APPLICANTS/Interviews/show', ['interviewId' => $id]);
    }

    public function details($id)
    {
        return inertia('Dashboard/APPLICANTS/Interviews/show', ['interviewId' => $id]);
    }

    public function confirm($id)
    {
        return back()->with('success', 'Interview confirmed successfully.');
    }

    public function reschedule($id)
    {
        return back()->with('success', 'Interview rescheduled successfully.');
    }
}