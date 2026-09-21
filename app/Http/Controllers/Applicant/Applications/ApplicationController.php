<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Applications/ApplicationController.php
// PURPOSE: Applicant applications management
// ============================================

namespace App\Http\Controllers\Applicant\Applications;

use App\Http\Controllers\Controller;
use App\Enums\ApplicationStatus;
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

        if ($application->status === ApplicationStatus::Screening->value ||
            $application->status === ApplicationStatus::Shortlisted->value ||
            $application->status === ApplicationStatus::InterviewScheduled->value ||
            $application->status === ApplicationStatus::InitialInterview->value ||
            $application->status === ApplicationStatus::FinalInterview->value ||
            $application->status === ApplicationStatus::Interviewed->value ||
            $application->status === ApplicationStatus::Selected->value ||
            $application->status === ApplicationStatus::JobOffer->value ||
            $application->status === ApplicationStatus::OfferAccepted->value ||
            $application->status === ApplicationStatus::PreEmployment->value ||
            $application->status === ApplicationStatus::Onboard->value ||
            $application->status === ApplicationStatus::Onboarding->value ||
            $application->status === ApplicationStatus::Hired->value) {
            $timeline[] = [
                'stage' => 'Screening',
                'status' => in_array($application->status, [
                    ApplicationStatus::Screening->value,
                    ApplicationStatus::Shortlisted->value,
                    ApplicationStatus::InterviewScheduled->value,
                    ApplicationStatus::InitialInterview->value,
                    ApplicationStatus::FinalInterview->value,
                    ApplicationStatus::Interviewed->value,
                    ApplicationStatus::Selected->value,
                    ApplicationStatus::JobOffer->value,
                    ApplicationStatus::OfferAccepted->value,
                    ApplicationStatus::PreEmployment->value,
                    ApplicationStatus::Onboard->value,
                    ApplicationStatus::Onboarding->value,
                    ApplicationStatus::Hired->value,
                ], true) ? 'completed' : 'in_progress',
                'date' => $application->updated_at,
                'description' => 'Your application is being screened by the hiring team.',
            ];
        }

        if ($application->status === ApplicationStatus::Shortlisted->value ||
            $application->status === ApplicationStatus::InterviewScheduled->value ||
            $application->status === ApplicationStatus::InitialInterview->value ||
            $application->status === ApplicationStatus::FinalInterview->value ||
            $application->status === ApplicationStatus::Interviewed->value ||
            $application->status === ApplicationStatus::Selected->value ||
            $application->status === ApplicationStatus::JobOffer->value ||
            $application->status === ApplicationStatus::OfferAccepted->value ||
            $application->status === ApplicationStatus::PreEmployment->value ||
            $application->status === ApplicationStatus::Onboard->value ||
            $application->status === ApplicationStatus::Onboarding->value ||
            $application->status === ApplicationStatus::Hired->value) {
            $timeline[] = [
                'stage' => 'Shortlisted',
                'status' => $application->status === ApplicationStatus::Shortlisted->value ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => 'You have been shortlisted for this position.',
            ];
        }

        if ($application->status === ApplicationStatus::InterviewScheduled->value ||
            $application->status === ApplicationStatus::InitialInterview->value ||
            $application->status === ApplicationStatus::FinalInterview->value ||
            $application->status === ApplicationStatus::Interviewed->value ||
            $application->status === ApplicationStatus::Selected->value ||
            $application->status === ApplicationStatus::JobOffer->value ||
            $application->status === ApplicationStatus::OfferAccepted->value ||
            $application->status === ApplicationStatus::PreEmployment->value ||
            $application->status === ApplicationStatus::Onboard->value ||
            $application->status === ApplicationStatus::Onboarding->value ||
            $application->status === ApplicationStatus::Hired->value) {
            $timeline[] = [
                'stage' => 'Interview',
                'status' => $application->status === ApplicationStatus::InterviewScheduled->value
                    || $application->status === ApplicationStatus::InitialInterview->value
                    || $application->status === ApplicationStatus::FinalInterview->value
                    || $application->status === ApplicationStatus::Interviewed->value ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => $application->status === ApplicationStatus::Interviewed->value
                    ? 'Your interview has been completed and is under evaluation.'
                    : 'You have been scheduled for an interview.',
            ];
        }

        if ($application->status === ApplicationStatus::Selected->value ||
            $application->status === ApplicationStatus::JobOffer->value ||
            $application->status === ApplicationStatus::OfferAccepted->value ||
            $application->status === ApplicationStatus::PreEmployment->value ||
            $application->status === ApplicationStatus::Onboard->value ||
            $application->status === ApplicationStatus::Onboarding->value ||
            $application->status === ApplicationStatus::Hired->value) {
            $timeline[] = [
                'stage' => 'Selected',
                'status' => $application->status === ApplicationStatus::Selected->value ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => 'You have been selected for this position.',
            ];
        }

        if ($application->status === ApplicationStatus::JobOffer->value ||
            $application->status === ApplicationStatus::OfferAccepted->value ||
            $application->status === ApplicationStatus::PreEmployment->value ||
            $application->status === ApplicationStatus::Onboard->value ||
            $application->status === ApplicationStatus::Onboarding->value ||
            $application->status === ApplicationStatus::Hired->value) {
            $timeline[] = [
                'stage' => 'Job Offer',
                'status' => $application->status === ApplicationStatus::JobOffer->value ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => 'You have received a job offer for this position.',
            ];
        }

        if ($application->status === ApplicationStatus::OfferAccepted->value ||
            $application->status === ApplicationStatus::PreEmployment->value ||
            $application->status === ApplicationStatus::Onboard->value ||
            $application->status === ApplicationStatus::Onboarding->value ||
            $application->status === ApplicationStatus::Hired->value) {
            $timeline[] = [
                'stage' => 'Offer Accepted',
                'status' => $application->status === ApplicationStatus::OfferAccepted->value ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => 'You have accepted the job offer.',
            ];
        }

        if ($application->status === ApplicationStatus::PreEmployment->value ||
            $application->status === ApplicationStatus::Onboard->value ||
            $application->status === ApplicationStatus::Onboarding->value ||
            $application->status === ApplicationStatus::Hired->value) {
            $timeline[] = [
                'stage' => 'Pre-employment',
                'status' => $application->status === ApplicationStatus::PreEmployment->value ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => 'Pre-employment requirements are being processed.',
            ];
        }

        if ($application->status === ApplicationStatus::Onboard->value ||
            $application->status === ApplicationStatus::Onboarding->value ||
            $application->status === ApplicationStatus::Hired->value) {
            $timeline[] = [
                'stage' => 'Onboarding',
                'status' => $application->status === ApplicationStatus::Onboard->value
                    || $application->status === ApplicationStatus::Onboarding->value ? 'in_progress' : 'completed',
                'date' => $application->updated_at,
                'description' => 'You are now onboarding with the company.',
            ];
        }

        if ($application->status === ApplicationStatus::Hired->value) {
            $timeline[] = [
                'stage' => 'Hired',
                'status' => 'completed',
                'date' => $application->updated_at,
                'description' => 'Congratulations! You have been hired for this position.',
            ];
        }

        if ($application->status === ApplicationStatus::Rejected->value) {
            $timeline[] = [
                'stage' => 'Not Selected',
                'status' => 'rejected',
                'date' => $application->updated_at,
                'description' => 'We regret to inform you that you were not selected for this position.',
            ];
        }

        if ($application->status === ApplicationStatus::Withdrawn->value) {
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

        // Allow withdrawal while the application is still in the pipeline,
        // including during pre-employment / onboarding. Once Hired the
        // withdrawal is performed by HR instead.
        $withdrawable = [
            ApplicationStatus::Submitted->value,
            ApplicationStatus::Screening->value,
            ApplicationStatus::Shortlisted->value,
            ApplicationStatus::InterviewScheduled->value,
            ApplicationStatus::InitialInterview->value,
            ApplicationStatus::FinalInterview->value,
            ApplicationStatus::Interviewed->value,
            ApplicationStatus::Onboard->value,
            ApplicationStatus::Onboarding->value,
        ];

        if (!in_array($application->status, $withdrawable, true)) {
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
            'submitted' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::Submitted->value)->count(),
            'screening' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::Screening->value)->count(),
            'shortlisted' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::Shortlisted->value)->count(),
            'interview_scheduled' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::InterviewScheduled->value)->count(),
            'initial_interview' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::InitialInterview->value)->count(),
            'final_interview' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::FinalInterview->value)->count(),
            'interviewed' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::Interviewed->value)->count(),
            'selected' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::Selected->value)->count(),
            'job_offer' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::JobOffer->value)->count(),
            'hired' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::Hired->value)->count(),
            'rejected' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::Rejected->value)->count(),
            'withdrawn' => ApplicantApplication::where('applicant_account_id', $applicant->id)->where('status', ApplicationStatus::Withdrawn->value)->count(),
        ];

        return response()->json($counts);
    }
}