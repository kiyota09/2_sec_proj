<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/hrm/ApplicantController.php
// PURPOSE: HRM - Manage all applicant applications with profile data and rejection
// ============================================

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Enums\ApplicationStatus;
use App\Models\applicant\ApplicantApplication;
use App\Models\applicant\ApplicantProfile;
use App\Models\hrm\ApplicantAccount;
use App\Models\hrm\JobPosting;
use App\Models\hrm\ApplicationRejection;
use App\Models\hrm\ApplicationScreening;
use App\Models\hrm\Position;
use App\Notifications\ApplicationRejectedNotification;
use App\Services\Recruitment\ApplicationWorkflowService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class ApplicantController extends Controller
{
    public function __construct(private ApplicationWorkflowService $workflow)
    {
    }

    /**
     * Display a listing of all applicant applications (HRM View).
     * GET /hrm/recruitment/applications
     */
    public function index(Request $request)
    {
        $query = ApplicantApplication::with([
            'jobPosting', 
            'applicantAccount', 
            'applicantAccount.profile',
            'rejection',
            'screening'
        ]);

        // Search filter
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('jobPosting', function ($subQuery) use ($search) {
                        $subQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->date_from) {
            $query->whereDate('application_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('application_date', '<=', $request->date_to);
        }

        $applications = $query->orderBy('created_at', 'desc')->get();

        // Transform applications with profile data
        $transformedApplications = $applications->map(function ($app) {
            $profile = $app->applicantAccount?->profile;
            
            return [
                'id' => $app->id,
                'applicant_account_id' => $app->applicant_account_id,
                'job_posting_id' => $app->job_posting_id,
                
                // Personal Information
                'first_name' => $profile?->first_name ?? $app->first_name,
                'middle_name' => $profile?->middle_name ?? $app->middle_name,
                'last_name' => $profile?->last_name ?? $app->last_name,
                'suffix' => $profile?->suffix ?? '',
                'birth_date' => $profile?->birth_date ?? '',
                'gender' => $profile?->gender ?? '',
                'civil_status' => $profile?->civil_status ?? '',
                
                // Contact
                'email' => $profile?->email ?? $app->email,
                'phone' => $profile?->phone ?? $app->phone,
                
                // Address
                'street' => $profile?->street ?? '',
                'barangay' => $profile?->barangay ?? '',
                'city' => $profile?->city ?? '',
                'province' => $profile?->province ?? '',
                'zip_code' => $profile?->zip_code ?? '',
                
                // Education - Complete
                'highest_education' => $profile?->highest_education ?? '',
                'school' => $profile?->school ?? '',
                'course' => $profile?->course ?? '',
                'graduation_year' => $profile?->graduation_year ?? '',
                'elementary_school' => $profile?->elementary_school ?? '',
                'elementary_year' => $profile?->elementary_year ?? '',
                'high_school' => $profile?->high_school ?? '',
                'high_year' => $profile?->high_year ?? '',
                'college' => $profile?->college ?? '',
                'college_year' => $profile?->college_year ?? '',
                'vocational' => $profile?->vocational ?? '',
                'vocational_year' => $profile?->vocational_year ?? '',
                'special_skills' => $profile?->special_skills ?? '',
                
                // Skills & Experience
                'skills' => $profile?->skills ?? [],
                'work_experience' => $profile?->work_experience ?? [],
                
                // Files
                'profile_photo_path' => $profile?->profile_photo_path ?? null,
                
                // Application specific - Resume path from application
                'resume_path' => $app->resume_path ?? $profile?->resume_path ?? null,
                
                // Application specific
                'cover_letter' => $app->cover_letter,
                'expected_salary' => $app->expected_salary,
                'availability_date' => $app->availability_date,
                'notice_period' => $app->notice_period,
                'status' => $app->status,
                'application_date' => $app->application_date,
                'reviewed_at' => $app->reviewed_at,
                'reviewed_by' => $app->reviewed_by,
                'notes' => $app->notes,
                'created_at' => $app->created_at,
                'updated_at' => $app->updated_at,
                'deleted_at' => $app->deleted_at,
                
                // Rejection data
                'rejection' => $app->rejection ? [
                    'id' => $app->rejection->id,
                    'feedback' => $app->rejection->feedback,
                    'reason' => $app->rejection->reason,
                    'rejected_at' => $app->rejection->rejected_at,
                    'rejected_by' => $app->rejection->rejected_by,
                ] : null,
                
                // Screening data
                'screening' => $app->screening ? [
                    'id' => $app->screening->id,
                    'resume_reviewed' => $app->screening->resume_reviewed,
                    'education_verified' => $app->screening->education_verified,
                    'work_experience_reviewed' => $app->screening->work_experience_reviewed,
                    'skills_reviewed' => $app->screening->skills_reviewed,
                    'qualifications_met' => $app->screening->qualifications_met,
                    'applicant_info_reviewed' => $app->screening->applicant_info_reviewed,
                    'result' => $app->screening->result,
                    'notes' => $app->screening->notes,
                    'screened_at' => $app->screening->screened_at,
                ] : null,
                
                // Job Posting
                'job_posting' => $app->jobPosting ? [
                    'id' => $app->jobPosting->id,
                    'posting_id' => $app->jobPosting->posting_id,
                    'title' => $app->jobPosting->title,
                    'department' => $app->jobPosting->department,
                    'employment_type' => $app->jobPosting->employment_type,
                    'salary_min' => $app->jobPosting->salary_min,
                    'salary_max' => $app->jobPosting->salary_max,
                    'salary_visibility' => $app->jobPosting->salary_visibility,
                    'work_location' => $app->jobPosting->work_location,
                    'work_mode' => $app->jobPosting->work_mode,
                    'work_schedule' => $app->jobPosting->work_schedule,
                    'status' => $app->jobPosting->status,
                    'position_id' => $app->jobPosting->position_id,
                ] : null,
            ];
        });

        // Get filter options
        $statuses = ApplicationStatus::values();

        // Calculate metrics
        $metrics = [
            'total' => ApplicantApplication::count(),
            'submitted' => ApplicantApplication::where('status', 'Submitted')->count(),
            'screening' => ApplicantApplication::where('status', 'Screening')->count(),
            'shortlisted' => ApplicantApplication::where('status', 'Shortlisted')->count(),
            'interview' => ApplicantApplication::where('status', 'Interview')->count(),
            'hired' => ApplicantApplication::where('status', 'Hired')->count(),
            'rejected' => ApplicantApplication::where('status', 'Rejected')->count(),
        ];

        return Inertia::render('Dashboard/HRM/Applications', [
            'applications' => $transformedApplications,
            'filters' => $request->only(['search', 'status', 'date_from', 'date_to']),
            'filterOptions' => [
                'statuses' => $statuses,
            ],
            'metrics' => $metrics,
        ]);
    }

/**
 * Get all shortlisted and interview applicants for the interviews page.
 * GET /hrm/recruitment/interviews
 */
public function getShortlistedApplicants()
{
    // Get all applications with status 'Shortlisted' OR 'Interview Scheduled' OR 'Interviewed'
    $applicants = ApplicantApplication::with([
        'jobPosting',
        'applicantAccount',
        'applicantAccount.profile',
        'screening',
        'interviews',
        'interviews.interviewer'
    ])
    ->whereIn('status', ['Shortlisted', 'Interview Scheduled', 'Initial Interview', 'Final Interview', 'Interviewed'])
    ->orderBy('created_at', 'desc')
    ->get();

    // Transform the data for the view
    $transformedApplicants = $applicants->map(function ($app) {
        $profile = $app->applicantAccount?->profile;
        $latestInterview = $app->interviews->where('status', 'Scheduled')->first();
        
        return [
            'id' => $app->id,
            'applicant_account_id' => $app->applicant_account_id,
            'job_posting_id' => $app->job_posting_id,
            
            // Personal Information
            'first_name' => $profile?->first_name ?? $app->first_name,
            'middle_name' => $profile?->middle_name ?? $app->middle_name,
            'last_name' => $profile?->last_name ?? $app->last_name,
            'suffix' => $profile?->suffix ?? '',
            'birth_date' => $profile?->birth_date ?? '',
            'gender' => $profile?->gender ?? '',
            'civil_status' => $profile?->civil_status ?? '',
            
            // Contact
            'email' => $profile?->email ?? $app->email,
            'phone' => $profile?->phone ?? $app->phone,
            
            // Address
            'street' => $profile?->street ?? '',
            'barangay' => $profile?->barangay ?? '',
            'city' => $profile?->city ?? '',
            'province' => $profile?->province ?? '',
            'zip_code' => $profile?->zip_code ?? '',
            
            // Education
            'highest_education' => $profile?->highest_education ?? '',
            'school' => $profile?->school ?? '',
            'course' => $profile?->course ?? '',
            'graduation_year' => $profile?->graduation_year ?? '',
            'elementary_school' => $profile?->elementary_school ?? '',
            'elementary_year' => $profile?->elementary_year ?? '',
            'high_school' => $profile?->high_school ?? '',
            'high_year' => $profile?->high_year ?? '',
            'college' => $profile?->college ?? '',
            'college_year' => $profile?->college_year ?? '',
            'vocational' => $profile?->vocational ?? '',
            'vocational_year' => $profile?->vocational_year ?? '',
            'special_skills' => $profile?->special_skills ?? '',
            
            // Skills & Experience
            'skills' => $profile?->skills ?? [],
            'work_experience' => $profile?->work_experience ?? [],
            
            // Files
            'profile_photo_path' => $profile?->profile_photo_path ?? null,
            'resume_path' => $app->resume_path ?? $profile?->resume_path ?? null,
            
            // Application details
            'cover_letter' => $app->cover_letter,
            'expected_salary' => $app->expected_salary,
            'availability_date' => $app->availability_date,
            'notice_period' => $app->notice_period,
            'status' => $app->status,
            'application_date' => $app->application_date,
            'reviewed_at' => $app->reviewed_at,
            'reviewed_by' => $app->reviewed_by,
            'notes' => $app->notes,
            'created_at' => $app->created_at,
            'updated_at' => $app->updated_at,
            
            // Latest Interview (if exists)
            'latest_interview' => $latestInterview ? [
                'id' => $latestInterview->id,
                'date' => $latestInterview->date,
                'start_time' => $latestInterview->start_time,
                'end_time' => $latestInterview->end_time,
                'type' => $latestInterview->type,
                'method' => $latestInterview->method,
                'location' => $latestInterview->location,
                'meeting_link' => $latestInterview->meeting_link,
                'status' => $latestInterview->status,
                'interviewer_name' => $latestInterview->interviewer?->name,
            ] : null,
            
            // Screening data
            'screening' => $app->screening ? [
                'id' => $app->screening->id,
                'resume_reviewed' => $app->screening->resume_reviewed,
                'education_verified' => $app->screening->education_verified,
                'work_experience_reviewed' => $app->screening->work_experience_reviewed,
                'skills_reviewed' => $app->screening->skills_reviewed,
                'qualifications_met' => $app->screening->qualifications_met,
                'applicant_info_reviewed' => $app->screening->applicant_info_reviewed,
                'result' => $app->screening->result,
                'notes' => $app->screening->notes,
                'screened_at' => $app->screening->screened_at,
            ] : null,
            
            // Job Posting
            'job_posting' => $app->jobPosting ? [
                'id' => $app->jobPosting->id,
                'posting_id' => $app->jobPosting->posting_id,
                'title' => $app->jobPosting->title,
                'department' => $app->jobPosting->department,
                'employment_type' => $app->jobPosting->employment_type,
                'salary_min' => $app->jobPosting->salary_min,
                'salary_max' => $app->jobPosting->salary_max,
                'salary_visibility' => $app->jobPosting->salary_visibility,
                'work_location' => $app->jobPosting->work_location,
                'work_mode' => $app->jobPosting->work_mode,
                'work_schedule' => $app->jobPosting->work_schedule,
                'status' => $app->jobPosting->status,
                'position_id' => $app->jobPosting->position_id,
            ] : null,
        ];
    });

    // Calculate metrics
    $metrics = [
        'total' => $transformedApplicants->count(),
        'shortlisted' => $transformedApplicants->where('status', 'Shortlisted')->count(),
        'interview_scheduled' => $transformedApplicants->where('status', 'Interview Scheduled')->count()
            + $transformedApplicants->where('status', 'Initial Interview')->count()
            + $transformedApplicants->where('status', 'Final Interview')->count(),
        'interviewed' => $transformedApplicants->where('status', 'Interviewed')->count(),
    ];

    return Inertia::render('Dashboard/HRM/Interviews', [
        'applicants' => $transformedApplicants,
        'metrics' => $metrics,
    ]);
}

    /**
     * Get full applicant profile data for a specific application (API endpoint).
     * GET /hrm/recruitment/applications/{application}/profile
     */
    public function getProfile($id)
    {
        $application = ApplicantApplication::with([
            'jobPosting', 
            'applicantAccount',
            'applicantAccount.profile',
            'rejection',
            'screening'
        ])->findOrFail($id);

        // Get the applicant profile from applicant_profiles table
        $profile = null;
        if ($application->applicant_account_id) {
            $profile = ApplicantProfile::where('applicant_account_id', $application->applicant_account_id)->first();
        }

        // Get position requirements if job posting has a position
        $position = null;
        if ($application->jobPosting && $application->jobPosting->position_id) {
            $position = Position::with(['department'])->find($application->jobPosting->position_id);
        }

        // Build complete profile data combining application and profile
        $profileData = [
            // Application Data
            'application' => [
                'id' => $application->id,
                'status' => $application->status,
                'application_date' => $application->application_date,
                'cover_letter' => $application->cover_letter,
                'expected_salary' => $application->expected_salary,
                'availability_date' => $application->availability_date,
                'notes' => $application->notes,
                'reviewed_at' => $application->reviewed_at,
                'notice_period' => $application->notice_period,
                'resume_path' => $application->resume_path,
                'created_at' => $application->created_at,
                'updated_at' => $application->updated_at,
                'rejection' => $application->rejection ? [
                    'id' => $application->rejection->id,
                    'feedback' => $application->rejection->feedback,
                    'reason' => $application->rejection->reason,
                    'rejected_at' => $application->rejection->rejected_at,
                ] : null,
                'screening' => $application->screening ? [
                    'id' => $application->screening->id,
                    'resume_reviewed' => $application->screening->resume_reviewed,
                    'education_verified' => $application->screening->education_verified,
                    'work_experience_reviewed' => $application->screening->work_experience_reviewed,
                    'skills_reviewed' => $application->screening->skills_reviewed,
                    'qualifications_met' => $application->screening->qualifications_met,
                    'applicant_info_reviewed' => $application->screening->applicant_info_reviewed,
                    'result' => $application->screening->result,
                    'notes' => $application->screening->notes,
                    'screened_at' => $application->screening->screened_at,
                ] : null,
            ],
            
            // Applicant Personal Info (from application and profile)
            'personal' => [
                'first_name' => $profile?->first_name ?? $application->first_name,
                'middle_name' => $profile?->middle_name ?? $application->middle_name,
                'last_name' => $profile?->last_name ?? $application->last_name,
                'suffix' => $profile?->suffix ?? '',
                'email' => $profile?->email ?? $application->email,
                'phone' => $profile?->phone ?? $application->phone,
                'birth_date' => $profile?->birth_date ?? null,
                'date_of_birth' => $profile?->birth_date ?? null,
                'place_of_birth' => $profile?->place_of_birth ?? null,
                'civil_status' => $profile?->civil_status ?? null,
                'gender' => $profile?->gender ?? null,
                'sex' => $profile?->gender ?? null,
                'religion' => $profile?->religion ?? null,
                'citizenship' => $profile?->citizenship ?? null,
                'weight' => $profile?->weight ?? null,
                'height' => $profile?->height ?? null,
                'profile_photo_path' => $profile?->profile_photo_path ?? null,
                'resume_path' => $profile?->resume_path ?? null,
            ],
            
            // Address (from profile)
            'address' => [
                'street' => $profile?->street ?? null,
                'barangay' => $profile?->barangay ?? null,
                'city' => $profile?->city ?? null,
                'province' => $profile?->province ?? null,
                'zip_code' => $profile?->zip_code ?? null,
            ],
            
            // Education (from profile) - Complete
            'education' => [
                'highest_education' => $profile?->highest_education ?? null,
                'school' => $profile?->school ?? null,
                'course' => $profile?->course ?? null,
                'graduation_year' => $profile?->graduation_year ?? null,
                'elementary_school' => $profile?->elementary_school ?? null,
                'elementary_year' => $profile?->elementary_year ?? null,
                'high_school' => $profile?->high_school ?? null,
                'high_year' => $profile?->high_year ?? null,
                'college' => $profile?->college ?? null,
                'college_year' => $profile?->college_year ?? null,
                'vocational' => $profile?->vocational ?? null,
                'vocational_year' => $profile?->vocational_year ?? null,
                'special_skills' => $profile?->special_skills ?? null,
            ],
            
            // Employment (from profile)
            'employment' => [
                'has_employment_record' => $profile?->has_employment_record ?? false,
                'work_experience' => $profile?->work_experience ?? [],
                'machine_operation' => $profile?->machine_operation ?? null,
                'referred_by' => $profile?->referred_by ?? null,
                'referred_by_address' => $profile?->referred_by_address ?? null,
                'previous_employment_company' => $profile?->previous_employment_company ?? null,
                'previous_employment_when' => $profile?->previous_employment_when ?? null,
                'previous_employment_position' => $profile?->previous_employment_position ?? null,
                'previous_employment_department' => $profile?->previous_employment_department ?? null,
                'related_employees' => $profile?->related_employees ?? null,
                'languages' => $profile?->languages ?? null,
                'skills' => $profile?->skills ?? [],
            ],
            
            // Emergency (from profile)
            'emergency' => [
                'name' => $profile?->emergency_name ?? null,
                'relationship' => $profile?->emergency_relationship ?? null,
                'phone' => $profile?->emergency_phone ?? null,
                'address' => $profile?->emergency_address ?? null,
            ],
            
            // Job Posting (from application)
            'job_posting' => $application->jobPosting ? [
                'id' => $application->jobPosting->id,
                'posting_id' => $application->jobPosting->posting_id,
                'title' => $application->jobPosting->title,
                'department' => $application->jobPosting->department,
                'employment_type' => $application->jobPosting->employment_type,
                'work_location' => $application->jobPosting->work_location,
                'work_mode' => $application->jobPosting->work_mode,
                'salary_min' => $application->jobPosting->salary_min,
                'salary_max' => $application->jobPosting->salary_max,
                'salary_visibility' => $application->jobPosting->salary_visibility,
                'closing_date' => $application->jobPosting->closing_date,
                'status' => $application->jobPosting->status,
                'position_id' => $application->jobPosting->position_id,
            ] : null,

            // Position Requirements (from position table)
            'position' => $position ? [
                'id' => $position->id,
                'name' => $position->name,
                'code' => $position->code,
                'description' => $position->description,
                'qualifications' => $position->qualifications,
                'required_skills' => $position->required_skills,
                'responsibilities' => $position->responsibilities,
                'required_training' => $position->required_training,
                'required_certifications' => $position->required_certifications,
                'required_equipment' => $position->required_equipment,
                'department_name' => $position->department?->name,
            ] : null,
        ];

        return response()->json($profileData);
    }

    /**
     * Update the specified application.
     * PUT /hrm/recruitment/applications/{application}
     */
    public function update(Request $request, $id)
    {
        $application = ApplicantApplication::findOrFail($id);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(ApplicationStatus::values())],
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($application->status !== $validated['status']) {
            try {
                $this->workflow->transitionTo($application, $validated['status']);
            } catch (\Throwable $exception) {
                return redirect()
                    ->back()
                    ->withErrors(['status' => $exception->getMessage()]);
            }
        }

        if ($request->has('notes')) {
            $application->notes = $validated['notes'];
            $application->save();
        }

        return redirect()
            ->route('hrm.recruitment.applications.index')
            ->with('success', 'Application updated successfully.');
    }

    /**
     * Start screening an application
     * POST /hrm/recruitment/applications/{application}/start-screening
     */
    public function startScreening($id)
    {
        $application = ApplicantApplication::findOrFail($id);

        try {
            $this->workflow->startScreening($application);

            return response()->json([
                'success' => true,
                'message' => 'Screening started for this application.',
                'status' => 'Screening'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to start screening: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to start screening: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Save screening checklist and result
     * POST /hrm/recruitment/applications/{application}/screening
     */
    public function saveScreening(Request $request, $id)
    {
        $application = ApplicantApplication::findOrFail($id);

        // Only allow if status is Screening
        if ($application->status !== 'Screening') {
            Log::warning('⚠️ Application not in Screening status', [
                'application_id' => $id,
                'current_status' => $application->status
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Application must be in "Screening" status.'
            ], 400);
        }

        $validated = $request->validate([
            'resume_reviewed' => 'boolean',
            'education_verified' => 'boolean',
            'work_experience_reviewed' => 'boolean',
            'skills_reviewed' => 'boolean',
            'qualifications_met' => 'boolean',
            'applicant_info_reviewed' => 'boolean',
            'result' => 'nullable|in:passed,rejected',
            'notes' => 'nullable|string|max:5000',
        ]);

        Log::info('✅ Validated screening data:', $validated);

        DB::beginTransaction();

        try {
            $screening = ApplicationScreening::firstOrNew([
                'application_id' => $application->id
            ]);

            $screening->fill([
                'screened_by' => Auth::id() ?: 1,
                'resume_reviewed' => $validated['resume_reviewed'] ?? false,
                'education_verified' => $validated['education_verified'] ?? false,
                'work_experience_reviewed' => $validated['work_experience_reviewed'] ?? false,
                'skills_reviewed' => $validated['skills_reviewed'] ?? false,
                'qualifications_met' => $validated['qualifications_met'] ?? false,
                'applicant_info_reviewed' => $validated['applicant_info_reviewed'] ?? false,
                'result' => $validated['result'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'screened_at' => now(),
            ]);

            $screening->save();

            Log::info('💾 Screening saved successfully', [
                'screening_id' => $screening->id,
                'application_id' => $application->id
            ]);

            // If result is passed, transition through the workflow service.
            if (isset($validated['result']) && $validated['result'] === 'passed') {
                $this->workflow->shortlist($application);

                DB::commit();
                Log::info('✅ Applicant shortlisted', ['application_id' => $application->id]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Applicant passed screening and has been shortlisted.',
                    'status' => 'Shortlisted'
                ]);
            }

            // If result is rejected, update status to Rejected
            if (isset($validated['result']) && $validated['result'] === 'rejected') {
                $application->status = 'Rejected';
                $application->reviewed_by = Auth::id();
                $application->reviewed_at = now();
                $application->save();

                // Create rejection record
                ApplicationRejection::create([
                    'application_id' => $application->id,
                    'rejected_by' => Auth::id(),
                    'stage' => 'screening',
                    'reason' => 'Failed screening',
                    'feedback' => $validated['notes'] ?? null,
                    'rejected_at' => now(),
                ]);

                DB::commit();
                Log::info('❌ Applicant rejected', ['application_id' => $application->id]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Applicant has been rejected during screening.',
                    'status' => 'Rejected'
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Screening checklist saved successfully.',
                'status' => $application->status
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('❌ Failed to save screening: ' . $e->getMessage(), [
                'application_id' => $application->id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to save screening: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Shortlist an application
     * POST /hrm/recruitment/applications/{application}/shortlist
     */
    public function shortlist($id)
    {
        $application = ApplicantApplication::findOrFail($id);

        // Only allow if status is Screening or Under Review
        if (!in_array($application->status, ['Screening', 'Under Review'])) {
            return redirect()
                ->back()
                ->with('error', 'Application must be in screening to shortlist.');
        }

        try {
            $this->workflow->shortlist($application);
        } catch (\Throwable $exception) {
            return redirect()
                ->back()
                ->withErrors(['status' => $exception->getMessage()]);
        }

        Log::info('Applicant shortlisted', [
            'application_id' => $application->id,
            'reviewed_by' => Auth::id(),
            'applicant_name' => $application->first_name . ' ' . $application->last_name,
        ]);

        return redirect()
            ->route('hrm.recruitment.applications.index')
            ->with('success', 'Applicant shortlisted successfully.');
    }

    /**
     * Reject application with feedback and send notification to applicant
     * POST /hrm/recruitment/applications/{application}/reject
     */
    public function rejectApplication(Request $request, $id)
    {
        $application = ApplicantApplication::findOrFail($id);

        $validated = $request->validate([
            'reason' => 'required|string|max:255',
            'feedback' => 'nullable|string|max:5000',
            'stage' => 'nullable|in:screening,interview,offer',
        ]);

        try {
            DB::beginTransaction();

            // Update application status
            $application->status = 'Rejected';
            $application->reviewed_by = Auth::id();
            $application->reviewed_at = now();
            $application->save();

            // Create rejection record
            ApplicationRejection::create([
                'application_id' => $application->id,
                'rejected_by' => Auth::id(),
                'stage' => $validated['stage'] ?? 'screening',
                'reason' => $validated['reason'],
                'feedback' => $validated['feedback'] ?? null,
                'rejected_at' => now(),
            ]);

            // Send notification to applicant
            $this->sendRejectionNotification($application, $validated['reason'], $validated['feedback'] ?? null);

            DB::commit();

            return redirect()
                ->route('hrm.recruitment.applications.index')
                ->with('success', 'Application rejected successfully. Applicant has been notified.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to reject application: ' . $e->getMessage(), [
                'application_id' => $application->id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()
                ->back()
                ->withErrors(['error' => 'Failed to reject application: ' . $e->getMessage()]);
        }
    }

    /**
     * Send rejection notification to the applicant
     */
    protected function sendRejectionNotification($application, $reason, $feedback = null)
    {
        try {
            if ($application->applicant_account_id) {
                $applicant = \App\Models\hrm\ApplicantAccount::find($application->applicant_account_id);
                
                if ($applicant) {
                    $applicant->notify(new ApplicationRejectedNotification($application, $reason, $feedback));
                    
                    Log::info('Rejection notification sent to applicant', [
                        'applicant_id' => $applicant->id,
                        'application_id' => $application->id,
                        'email' => $applicant->email,
                    ]);
                }
            } else {
                Log::info('No applicant account found for rejection notification', [
                    'application_id' => $application->id,
                    'email' => $application->email,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Failed to send rejection notification: ' . $e->getMessage(), [
                'application_id' => $application->id,
            ]);
        }
    }

    /**
     * Remove the specified application.
     * DELETE /hrm/recruitment/applications/{application}
     */
    public function destroy($id)
    {
        $application = ApplicantApplication::findOrFail($id);

        if ($application->job_posting_id) {
            $jobPosting = JobPosting::find($application->job_posting_id);
            if ($jobPosting && $jobPosting->total_applications > 0) {
                $jobPosting->decrement('total_applications');
            }
        }

        $application->delete();

        return redirect()
            ->route('hrm.recruitment.applications.index')
            ->with('success', 'Application deleted successfully.');
    }

    /**
     * Get applicant statistics.
     * GET /hrm/recruitment/applications/stats
     */
    public function stats()
    {
        $stats = [
            'total' => ApplicantApplication::count(),
            'submitted' => ApplicantApplication::where('status', 'Submitted')->count(),
            'screening' => ApplicantApplication::where('status', 'Screening')->count(),
            'shortlisted' => ApplicantApplication::where('status', 'Shortlisted')->count(),
            'interview' => ApplicantApplication::where('status', 'Interview')->count(),
            'selected' => ApplicantApplication::where('status', 'Selected')->count(),
            'job_offer' => ApplicantApplication::where('status', 'Job Offer')->count(),
            'offer_accepted' => ApplicantApplication::where('status', 'Offer Accepted')->count(),
            'pre_employment' => ApplicantApplication::where('status', 'Pre-employment')->count(),
            'onboarding' => ApplicantApplication::where('status', 'Onboarding')->count(),
            'hired' => ApplicantApplication::where('status', 'Hired')->count(),
            'rejected' => ApplicantApplication::where('status', 'Rejected')->count(),
            'withdrawn' => ApplicantApplication::where('status', 'Withdrawn')->count(),
            'by_position' => ApplicantApplication::select('job_posting_id', DB::raw('count(*) as count'))
                ->groupBy('job_posting_id')
                ->with('jobPosting')
                ->get()
                ->map(function ($item) {
                    return [
                        'posting_title' => $item->jobPosting?->title ?? 'Unknown',
                        'count' => $item->count,
                    ];
                }),
            'by_status' => ApplicantApplication::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get(),
        ];

        return response()->json($stats);
    }

    /**
     * Export applications to CSV.
     * GET /hrm/recruitment/applications/export
     */
    public function export(Request $request)
    {
        $query = ApplicantApplication::with(['jobPosting', 'applicantAccount', 'applicantAccount.profile']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->date_from) {
            $query->whereDate('application_date', '>=', $request->date_from);
        }
        if ($request->date_to) {
            $query->whereDate('application_date', '<=', $request->date_to);
        }

        $applications = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="applications_' . date('Y-m-d') . '.csv"',
        ];

        $columns = [
            'ID', 
            'First Name', 
            'Last Name', 
            'Email', 
            'Phone', 
            'Position', 
            'Department',
            'Status', 
            'Applied Date',
            'Notice Period',
            'Availability Date',
            'Has Resume',
            'Rejection Reason',
        ];

        $callback = function () use ($applications, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($applications as $app) {
                $profile = $app->applicantAccount?->profile;
                
                fputcsv($file, [
                    $app->id,
                    $app->first_name,
                    $app->last_name,
                    $app->email,
                    $app->phone,
                    $app->jobPosting?->title ?? 'N/A',
                    $app->jobPosting?->department ?? 'N/A',
                    $app->status,
                    $app->application_date?->format('Y-m-d') ?? $app->created_at->format('Y-m-d'),
                    $app->notice_period ?? 'N/A',
                    $app->availability_date?->format('Y-m-d') ?? 'N/A',
                    $app->resume_path ? 'Yes' : 'No',
                    $app->rejection?->reason ?? 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Store a newly created application (manual HR entry).
     * POST /hrm/recruitment/applications
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'applicant_account_id' => 'nullable|exists:applicant_accounts,id',
            'job_posting_id' => 'required|exists:job_postings,id',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'cover_letter' => 'nullable|string',
            'expected_salary' => 'nullable|numeric|min:0',
            'availability_date' => 'nullable|date',
            'notice_period' => 'nullable|string|max:50',
            'notes' => 'nullable|string',
        ]);

        if ($request->hasFile('resume')) {
            $validated['resume_path'] = $request->file('resume')->store('resumes', 'public');
        }

        $validated['status'] = ApplicationStatus::Submitted->value;
        $validated['application_date'] = now();

        $application = ApplicantApplication::create($validated);

        JobPosting::whereKey($validated['job_posting_id'])->increment('total_applications');

        return redirect()
            ->route('hrm.recruitment.applications.index')
            ->with('success', 'Application created successfully.');
    }

    /**
     * Display the specified application (single-page CRUD, so redirect to the
     * applications index which contains the full detail table/profile panel).
     * GET /hrm/recruitment/applications/{application}
     */
    public function show($id)
    {
        return redirect()->route('hrm.recruitment.applications.index');
    }

    /**
     * Bulk update applications.
     * POST /hrm/recruitment/applications/bulk-update
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:applicant_applications,id',
            'status' => ['required', 'string', Rule::in(ApplicationStatus::values())],
        ]);

        $applications = ApplicantApplication::whereIn('id', $validated['ids'])->get();
        $updatedCount = 0;

        foreach ($applications as $application) {
            if ($application->status === $validated['status']) {
                continue;
            }

            try {
                $this->workflow->transitionTo($application, $validated['status']);
            } catch (\Throwable $exception) {
                $application->status = $validated['status'];
                $application->save();
            }

            $updatedCount++;
        }

        return redirect()
            ->route('hrm.recruitment.applications.index')
            ->with('success', "{$updatedCount} application(s) updated to {$validated['status']}.");
    }

    /**
     * Get active positions for dropdown.
     * GET /active-positions
     */
    public function getActivePositions()
    {
        $positions = JobPosting::forCareers()
            ->select('id', 'title as position')
            ->get();

        return response()->json($positions);
    }

    /**
     * Get application status for public view.
     * GET /applicant/status/{applicationId}
     */
    public function getApplicationStatus($applicationId)
    {
        $application = ApplicantApplication::with(['jobPosting'])->find($applicationId);

        if (!$application) {
            return response()->json(['error' => 'Application not found'], 404);
        }

        return response()->json([
            'id' => $application->id,
            'first_name' => $application->first_name,
            'last_name' => $application->last_name,
            'email' => $application->email,
            'status' => $this->getApplicantPortalStatus($application->status),
            'position' => $application->jobPosting?->title ?? 'N/A',
            'applied_date' => $application->application_date?->format('Y-m-d') ?? $application->created_at->format('Y-m-d'),
            'updated_at' => $application->updated_at->format('Y-m-d'),
        ]);
    }

    /**
     * Get applicant portal status mapping
     */
    protected function getApplicantPortalStatus($status)
    {
        $map = [
            'Submitted' => 'Application Submitted',
            'Screening' => 'Under Review',
            'Shortlisted' => 'Shortlisted',
            'Interview' => 'Interview',
            'Interview Scheduled' => 'Interview Scheduled',
            'Initial Interview' => 'Initial Interview',
            'Final Interview' => 'Final Interview',
            'Interviewed' => 'Interview Completed',
            'Selected' => 'Selected',
            'Job Offer' => 'Job Offer',
            'Offer Accepted' => 'Offer Accepted',
            'Pre-employment' => 'Completing Requirements',
            'Onboarding' => 'Onboarding',
            'Onboard' => 'Onboard',
            'Hired' => 'Hired',
            'Rejected' => 'Not Selected',
            'Withdrawn' => 'Withdrawn',
        ];
        return $map[$status] ?? $status;
    }

    /**
     * Get applicant profile summary for quick view.
     * GET /hrm/recruitment/applications/{application}/summary
     */
    public function getProfileSummary($id)
    {
        $application = ApplicantApplication::with([
            'jobPosting',
            'applicantAccount',
            'applicantAccount.profile'
        ])->findOrFail($id);

        $profile = $application->applicantAccount?->profile;

        return response()->json([
            'id' => $application->id,
            'first_name' => $profile?->first_name ?? $application->first_name,
            'last_name' => $profile?->last_name ?? $application->last_name,
            'email' => $profile?->email ?? $application->email,
            'phone' => $profile?->phone ?? $application->phone,
            'status' => $application->status,
            'position' => $application->jobPosting?->title ?? 'N/A',
            'department' => $application->jobPosting?->department ?? 'N/A',
            'highest_education' => $profile?->highest_education ?? 'N/A',
            'school' => $profile?->school ?? 'N/A',
            'course' => $profile?->course ?? 'N/A',
            'profile_photo_path' => $profile?->profile_photo_path ?? null,
            'application_date' => $application->application_date,
            'notes' => $application->notes,
        ]);
    }

    /**
     * Store a public (unauthenticated) job application.
     * POST /apply
     *
     * Handles the PDS-style application form. If the email matches an
     * existing applicant account the record is linked to it and the extended
     * personal data is written to that account's profile.
     */
    public function storePublic(Request $request)
    {
        $validated = $request->validate([
            'job_posting_id' => 'required|exists:job_postings,id',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'nullable|string|max:20',
            'street_address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'state_province' => 'nullable|string|max:255',
            'postal_zip_code' => 'nullable|string|max:10',
            'date_of_birth' => 'nullable|date|before:today',
            'place_of_birth' => 'nullable|string|max:255',
            'citizenship' => 'nullable|string|max:255',
            'civil_status' => 'nullable|string|max:50',
            'sex' => 'nullable|string|max:20',
            'religion' => 'nullable|string|max:255',
            'notice_period' => 'nullable|string|max:50',
            'special_skills' => 'nullable|string|max:1000',
            'elementary_school' => 'nullable|string|max:255',
            'elementary_year' => 'nullable|string|max:10',
            'high_school' => 'nullable|string|max:255',
            'high_year' => 'nullable|string|max:10',
            'college' => 'nullable|string|max:255',
            'college_year' => 'nullable|string|max:10',
            'vocational' => 'nullable|string|max:255',
            'vocational_year' => 'nullable|string|max:10',
            'emergency_name' => 'nullable|string|max:255',
            'emergency_relationship' => 'nullable|string|max:255',
            'emergency_phone' => 'nullable|string|max:20',
            'emergency_address' => 'nullable|string|max:255',
        ]);

        $account = null;
        if ($validated['email']) {
            $account = ApplicantAccount::where('email', $validated['email'])->first();
        }

        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        $application = ApplicantApplication::create([
            'applicant_account_id' => $account?->id,
            'job_posting_id' => $validated['job_posting_id'],
            'first_name' => $validated['first_name'],
            'middle_name' => $validated['middle_name'] ?? null,
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone_number'] ?? null,
            'resume_path' => $resumePath,
            'notice_period' => $validated['notice_period'] ?? null,
            'status' => ApplicationStatus::Submitted->value,
            'application_date' => now(),
        ]);

        JobPosting::whereKey($validated['job_posting_id'])->increment('total_applications');

        if ($account) {
            $profile = $account->profile ?? $account->profile()->create(['email' => $account->email]);

            $profile->fill([
                'first_name' => $validated['first_name'] ?? $profile->first_name,
                'middle_name' => $validated['middle_name'] ?? $profile->middle_name,
                'last_name' => $validated['last_name'] ?? $profile->last_name,
                'birth_date' => $validated['date_of_birth'] ?? $profile->birth_date,
                'gender' => $validated['sex'] ?? $profile->gender,
                'civil_status' => $validated['civil_status'] ?? $profile->civil_status,
                'citizenship' => $validated['citizenship'] ?? $profile->citizenship,
                'religion' => $validated['religion'] ?? $profile->religion,
                'street' => $validated['street_address'] ?? $profile->street,
                'city' => $validated['city'] ?? $profile->city,
                'province' => $validated['state_province'] ?? $profile->province,
                'zip_code' => $validated['postal_zip_code'] ?? $profile->zip_code,
                'elementary_school' => $validated['elementary_school'] ?? $profile->elementary_school,
                'elementary_year' => $validated['elementary_year'] ?? $profile->elementary_year,
                'high_school' => $validated['high_school'] ?? $profile->high_school,
                'high_year' => $validated['high_year'] ?? $profile->high_year,
                'college' => $validated['college'] ?? $profile->college,
                'college_year' => $validated['college_year'] ?? $profile->college_year,
                'vocational' => $validated['vocational'] ?? $profile->vocational,
                'vocational_year' => $validated['vocational_year'] ?? $profile->vocational_year,
                'special_skills' => $validated['special_skills'] ?? $profile->special_skills,
                'emergency_name' => $validated['emergency_name'] ?? $profile->emergency_name,
                'emergency_relationship' => $validated['emergency_relationship'] ?? $profile->emergency_relationship,
                'emergency_phone' => $validated['emergency_phone'] ?? $profile->emergency_phone,
                'emergency_address' => $validated['emergency_address'] ?? $profile->emergency_address,
            ]);

            if ($request->hasFile('image')) {
                $profile->profile_photo_path = $request->file('image')->store('profile_photos', 'public');
            }

            if ($resumePath) {
                $resumes = is_array($profile->resumes) ? $profile->resumes : (json_decode((string) $profile->resumes, true) ?? []);
                $resumes[] = $resumePath;
                $profile->resumes = array_values($resumes);
            }

            $profile->save();
        }

        return back()->with('success', 'Application submitted successfully. We will review your application and contact you.');
    }
}