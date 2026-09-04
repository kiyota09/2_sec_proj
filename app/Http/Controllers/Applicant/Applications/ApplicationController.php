<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Applications/ApplicationController.php
// PURPOSE: Applicant applications management
// ============================================

namespace App\Http\Controllers\Applicant\Applications;

use App\Http\Controllers\Controller;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ApplicationController extends Controller
{
    /**
     * Display list of applicant's applications
     * GET /applicant/applications
     */
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        // Get all applications for this applicant with job details
        $applications = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->with(['jobPosting'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($application) {
                return [
                    'id' => $application->id,
                    'job_posting_id' => $application->job_posting_id,
                    'job_title' => $application->jobPosting->title ?? 'Position',
                    'department' => $application->jobPosting->department ?? 'N/A',
                    'employment_type' => $application->jobPosting->employment_type ?? 'N/A',
                    'work_location' => $application->jobPosting->work_location ?? 'On-site',
                    'work_mode' => $application->jobPosting->work_mode ?? 'On-site',
                    'status' => $application->status,
                    'application_date' => $application->application_date,
                    'created_at' => $application->created_at,
                    'updated_at' => $application->updated_at,
                ];
            });

        return Inertia::render('Dashboard/APPLICANTS/Application/index', [
            'applications' => $applications,
        ]);
    }

    /**
     * Get list of applications (API endpoint)
     * GET /applicant/applications/list
     */
    public function list(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $applications = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->with(['jobPosting'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($applications);
    }

    /**
     * Get application status filter
     * GET /applicant/applications/status
     */
    public function status(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $status = $request->input('status', 'all');
        
        $query = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->with(['jobPosting']);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $applications = $query->orderBy('created_at', 'desc')->get();

        return response()->json($applications);
    }

    /**
     * Get application timeline
     * GET /applicant/applications/timeline
     */
    public function timeline(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $applicationId = $request->input('application_id');
        
        $application = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->with(['jobPosting'])
            ->findOrFail($applicationId);

        // Build timeline based on application status and dates
        $timeline = [
            [
                'stage' => 'Application Submitted',
                'status' => 'completed',
                'date' => $application->application_date ?? $application->created_at,
                'description' => 'Your application was submitted successfully.',
            ],
        ];

        if ($application->status === 'Under Review' || $application->status === 'Shortlisted' || 
            $application->status === 'Interview' || $application->status === 'Hired') {
            $timeline[] = [
                'stage' => 'Under Review',
                'status' => $application->status === 'Under Review' ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => 'Your application is being reviewed by the hiring team.',
            ];
        }

        if ($application->status === 'Shortlisted' || $application->status === 'Interview' || 
            $application->status === 'Hired') {
            $timeline[] = [
                'stage' => 'Shortlisted',
                'status' => $application->status === 'Shortlisted' ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => 'You have been shortlisted for this position.',
            ];
        }

        if ($application->status === 'Interview' || $application->status === 'Hired') {
            $timeline[] = [
                'stage' => 'Interview',
                'status' => $application->status === 'Interview' ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => 'You have been scheduled for an interview.',
            ];
        }

        if ($application->status === 'Hired') {
            $timeline[] = [
                'stage' => 'Hired',
                'status' => 'completed',
                'date' => $application->updated_at,
                'description' => 'Congratulations! You have been hired for this position.',
            ];
        }

        if ($application->status === 'Rejected') {
            $timeline[] = [
                'stage' => 'Not Selected',
                'status' => 'rejected',
                'date' => $application->updated_at,
                'description' => 'We regret to inform you that you were not selected for this position.',
            ];
        }

        if ($application->status === 'Withdrawn') {
            $timeline[] = [
                'stage' => 'Withdrawn',
                'status' => 'withdrawn',
                'date' => $application->updated_at,
                'description' => 'You have withdrawn your application for this position.',
            ];
        }

        return response()->json($timeline);
    }

    /**
     * Show specific application details
     * GET /applicant/applications/{id}
     */
    public function show($id)
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        $application = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->with(['jobPosting'])
            ->findOrFail($id);

        return Inertia::render('Dashboard/APPLICANTS/Application/show', [
            'application' => [
                'id' => $application->id,
                'job_posting_id' => $application->job_posting_id,
                'job_title' => $application->jobPosting->title ?? 'Position',
                'department' => $application->jobPosting->department ?? 'N/A',
                'employment_type' => $application->jobPosting->employment_type ?? 'N/A',
                'work_location' => $application->jobPosting->work_location ?? 'On-site',
                'work_mode' => $application->jobPosting->work_mode ?? 'On-site',
                'salary_min' => $application->jobPosting->salary_min ?? null,
                'salary_max' => $application->jobPosting->salary_max ?? null,
                'salary_visibility' => $application->jobPosting->salary_visibility ?? 'Show Range',
                'status' => $application->status,
                'application_date' => $application->application_date,
                'cover_letter' => $application->cover_letter,
                'expected_salary' => $application->expected_salary,
                'availability_date' => $application->availability_date,
                'first_name' => $application->first_name,
                'middle_name' => $application->middle_name,
                'last_name' => $application->last_name,
                'email' => $application->email,
                'phone' => $application->phone,
                'notes' => $application->notes,
                'reviewed_at' => $application->reviewed_at,
                'created_at' => $application->created_at,
                'updated_at' => $application->updated_at,
            ],
        ]);
    }

    /**
     * Get application details as JSON (API endpoint)
     * GET /applicant/applications/{id}/details
     */
    public function details($id)
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $application = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->with(['jobPosting'])
            ->findOrFail($id);

        return response()->json($application);
    }

    /**
     * Withdraw application
     * POST /applicant/applications/{id}/withdraw
     */
    public function withdraw($id)
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $application = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->findOrFail($id);

        // Only allow withdrawal for pending or under review applications
        if (!in_array($application->status, ['Pending', 'Under Review'])) {
            return back()->with('error', 'Application cannot be withdrawn at this stage.');
        }

        $application->update([
            'status' => 'Withdrawn',
        ]);

        return back()->with('success', 'Application withdrawn successfully.');
    }

    /**
     * Get application history
     * GET /applicant/applications/history
     */
    public function history()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        $applications = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->with(['jobPosting'])
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Dashboard/APPLICANTS/Application/history', [
            'applications' => $applications,
        ]);
    }

    /**
     * Get application status (alias for status method)
     * GET /applicant/applications/{id}/status
     */
    public function applicationStatus($id)
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $application = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->findOrFail($id);

        return response()->json([
            'id' => $application->id,
            'status' => $application->status,
            'application_date' => $application->application_date,
            'reviewed_at' => $application->reviewed_at,
            'notes' => $application->notes,
        ]);
    }

    /**
     * Get application count by status (for metrics)
     * GET /applicant/applications/count
     */
    public function count()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $counts = [
            'total' => ApplicantApplication::where('applicant_account_id', $applicant->id)->count(),
            'pending' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', 'Pending')->count(),
            'under_review' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', 'Under Review')->count(),
            'shortlisted' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', 'Shortlisted')->count(),
            'interview' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', 'Interview')->count(),
            'hired' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', 'Hired')->count(),
            'rejected' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', 'Rejected')->count(),
            'withdrawn' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', 'Withdrawn')->count(),
        ];

        return response()->json($counts);
    }
}