<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/Jobs/JobsController.php
// PURPOSE: Job opportunities management with notice period, availability date, cover letter, and resume
// ============================================

namespace App\Http\Controllers\Applicant\Jobs;

use App\Http\Controllers\Controller;
use App\Models\hrm\JobPosting;
use App\Models\applicant\ApplicantProfile;
use App\Models\applicant\ApplicantApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class JobsController extends Controller
{
    /**
     * Display list of available job opportunities
     * GET /applicant/jobs
     */
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();

        $jobPostings = JobPosting::forCareers()
            ->with(['position']) // Eager load position for description fields
            ->orderBy('published_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get applicant's applications to check status
        $applications = [];
        $applicantResumes = [];
        
        if ($applicant) {
            $applications = ApplicantApplication::where('applicant_account_id', $applicant->id)
                ->get()
                ->keyBy('job_posting_id');

            // Fetch applicant resumes from profile
            $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
            if ($profile) {
                $resumes = $profile->resumes ?? [];
                if (is_string($resumes)) {
                    $resumes = json_decode($resumes, true) ?? [];
                }
                $applicantResumes = $resumes;
            }
        }

        // Add application status and position details to each job posting
        $jobPostingsWithStatus = $jobPostings->map(function ($job) use ($applications) {
            $jobData = $job->toArray();
            
            // ✅ Get description fields from position table
            if ($job->position) {
                $jobData['description'] = $job->position->description;
                $jobData['responsibilities'] = $job->position->responsibilities;
                $jobData['qualifications'] = $job->position->qualifications;
                $jobData['required_skills'] = $job->position->required_skills;
            } else {
                $jobData['description'] = null;
                $jobData['responsibilities'] = null;
                $jobData['qualifications'] = null;
                $jobData['required_skills'] = null;
            }
            
            if ($applications && isset($applications[$job->id])) {
                $app = $applications[$job->id];
                $jobData['has_applied'] = true;
                $jobData['application_status'] = $app->status;
                $jobData['application_id'] = $app->id;
                $jobData['application_date'] = $app->application_date;
                $jobData['is_withdrawn'] = $app->status === 'Withdrawn';
            } else {
                $jobData['has_applied'] = false;
                $jobData['application_status'] = null;
                $jobData['application_id'] = null;
                $jobData['application_date'] = null;
                $jobData['is_withdrawn'] = false;
            }
            
            return $jobData;
        });

        $filters = [
            'departments' => JobPosting::forCareers()
                ->distinct()
                ->pluck('department')
                ->filter()
                ->values()
                ->toArray(),
            'employment_types' => JobPosting::forCareers()
                ->distinct()
                ->pluck('employment_type')
                ->filter()
                ->values()
                ->toArray(),
            'work_locations' => JobPosting::forCareers()
                ->distinct()
                ->pluck('work_location')
                ->filter()
                ->values()
                ->toArray(),
            'work_modes' => JobPosting::forCareers()
                ->distinct()
                ->pluck('work_mode')
                ->filter()
                ->values()
                ->toArray(),
        ];

        $profileCompletion = $this->getProfileCompletionStatus($applicant);

        return Inertia::render('Dashboard/APPLICANTS/Jobs/index', [
            'jobPostings' => $jobPostingsWithStatus,
            'filters' => $filters,
            'profileCompletion' => $profileCompletion,
            'applicantResumes' => $applicantResumes,
        ]);
    }

    /**
     * Search job postings
     * GET /applicant/jobs/search
     */
    public function search(Request $request)
    {
        $applicant = Auth::guard('applicant')->user();
        
        $query = $request->input('q');
        $department = $request->input('department');
        $employmentType = $request->input('employment_type');
        $workLocation = $request->input('work_location');
        $workMode = $request->input('work_mode');

        $jobPostings = JobPosting::forCareers()
            ->with(['position']); // Eager load position

        if ($query) {
            $jobPostings->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                    ->orWhere('posting_id', 'LIKE', "%{$query}%")
                    ->orWhere('department', 'LIKE', "%{$query}%");
            });
        }

        if ($department && $department !== 'All') {
            $jobPostings->where('department', $department);
        }

        if ($employmentType && $employmentType !== 'All') {
            $jobPostings->where('employment_type', $employmentType);
        }

        if ($workLocation && $workLocation !== 'All') {
            $jobPostings->where('work_location', $workLocation);
        }

        if ($workMode && $workMode !== 'All') {
            $jobPostings->where('work_mode', $workMode);
        }

        $jobPostings = $jobPostings
            ->orderBy('published_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get applicant's applications
        $applications = [];
        $applicantResumes = [];
        
        if ($applicant) {
            $applications = ApplicantApplication::where('applicant_account_id', $applicant->id)
                ->get()
                ->keyBy('job_posting_id');

            $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
            if ($profile) {
                $resumes = $profile->resumes ?? [];
                if (is_string($resumes)) {
                    $resumes = json_decode($resumes, true) ?? [];
                }
                $applicantResumes = $resumes;
            }
        }

        // Add application status to each job posting
        $jobPostingsWithStatus = $jobPostings->map(function ($job) use ($applications) {
            $jobData = $job->toArray();
            
            // ✅ Get description fields from position table
            if ($job->position) {
                $jobData['description'] = $job->position->description;
                $jobData['responsibilities'] = $job->position->responsibilities;
                $jobData['qualifications'] = $job->position->qualifications;
                $jobData['required_skills'] = $job->position->required_skills;
            } else {
                $jobData['description'] = null;
                $jobData['responsibilities'] = null;
                $jobData['qualifications'] = null;
                $jobData['required_skills'] = null;
            }
            
            if ($applications && isset($applications[$job->id])) {
                $app = $applications[$job->id];
                $jobData['has_applied'] = true;
                $jobData['application_status'] = $app->status;
                $jobData['application_id'] = $app->id;
                $jobData['application_date'] = $app->application_date;
                $jobData['is_withdrawn'] = $app->status === 'Withdrawn';
            } else {
                $jobData['has_applied'] = false;
                $jobData['application_status'] = null;
                $jobData['application_id'] = null;
                $jobData['application_date'] = null;
                $jobData['is_withdrawn'] = false;
            }
            
            return $jobData;
        });

        $filters = [
            'departments' => JobPosting::forCareers()
                ->distinct()
                ->pluck('department')
                ->filter()
                ->values()
                ->toArray(),
            'employment_types' => JobPosting::forCareers()
                ->distinct()
                ->pluck('employment_type')
                ->filter()
                ->values()
                ->toArray(),
            'work_locations' => JobPosting::forCareers()
                ->distinct()
                ->pluck('work_location')
                ->filter()
                ->values()
                ->toArray(),
            'work_modes' => JobPosting::forCareers()
                ->distinct()
                ->pluck('work_mode')
                ->filter()
                ->values()
                ->toArray(),
        ];

        $profileCompletion = $this->getProfileCompletionStatus($applicant);

        return Inertia::render('Dashboard/APPLICANTS/Jobs/index', [
            'jobPostings' => $jobPostingsWithStatus,
            'filters' => $filters,
            'searchParams' => [
                'q' => $query,
                'department' => $department,
                'employment_type' => $employmentType,
                'work_location' => $workLocation,
                'work_mode' => $workMode,
            ],
            'profileCompletion' => $profileCompletion,
            'applicantResumes' => $applicantResumes,
        ]);
    }

    /**
     * Store job application with notice period, availability date, cover letter, and resume
     * POST /applicant/jobs/{id}/apply
     */
    public function storeApplication(Request $request, $id)
    {
        $applicant = Auth::guard('applicant')->user();

        if (!$applicant) {
            return response()->json(['error' => 'Please login to apply.'], 401);
        }

        $job = JobPosting::forCareers()->findOrFail($id);

        // Validate request
        $validated = $request->validate([
            'notice_period' => 'required|string|in:Immediate,15_Days,30_Days,60_Days',
            'availability_date' => 'required|date|after_or_equal:today',
            'cover_letter' => 'nullable|string|max:5000',
            'resume_path' => 'nullable|string',
            'resume_file' => 'nullable|file|max:5120|mimes:pdf,doc,docx',
        ]);

        // Check if profile is complete
        $profileCompletion = $this->getProfileCompletionStatus($applicant);
        
        if (!$profileCompletion['is_complete']) {
            return response()->json(['error' => 'Please complete your profile first.'], 422);
        }

        // Check if already applied (including withdrawn applications)
        $existingApplication = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->where('job_posting_id', $id)
            ->first();

        // If application exists and is NOT withdrawn, prevent re-application
        if ($existingApplication && $existingApplication->status !== 'Withdrawn') {
            return response()->json(['error' => 'You have already applied for this position.'], 422);
        }

        try {
            DB::beginTransaction();

            $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

            // Handle resume - store for this specific application
            $resumePath = null;
            
            // If resume_file is uploaded, store it
            if ($request->hasFile('resume_file')) {
                $file = $request->file('resume_file');
                $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
                $resumePath = $file->storeAs('resumes', $filename, 'public');
                
                // Also add to profile resumes for future use
                if ($profile) {
                    $currentResumes = $profile->resumes ?? [];
                    if (is_string($currentResumes)) {
                        $currentResumes = json_decode($currentResumes, true) ?? [];
                    }
                    // Check if file already exists in profile
                    if (!in_array($resumePath, $currentResumes)) {
                        $currentResumes[] = $resumePath;
                        $profile->resumes = array_values($currentResumes);
                        $profile->save();
                    }
                }
            } 
            // Otherwise use selected resume path from profile
            elseif ($request->has('resume_path') && $request->resume_path) {
                $resumePath = $request->resume_path;
            }

            // Prepare application data
            $applicationData = [
                'first_name' => $profile->first_name ?? '',
                'middle_name' => $profile->middle_name ?? '',
                'last_name' => $profile->last_name ?? '',
                'email' => $profile->email ?? $applicant->email,
                'phone' => $profile->phone ?? '',
                'cover_letter' => $validated['cover_letter'] ?? null,
                'availability_date' => $validated['availability_date'],
                'notice_period' => $validated['notice_period'],
                'resume_path' => $resumePath,
                'status' => 'Submitted',
                'application_date' => now(),
            ];

            if ($existingApplication && $existingApplication->status === 'Withdrawn') {
                // Update existing withdrawn application
                $existingApplication->update($applicationData);
                
                // Increment total applications count (since it was decremented on withdrawal)
                $job->increment('total_applications');
                
                DB::commit();

                return redirect()->route('applicant.applications.index')
                    ->with('success', 'Your application has been resubmitted successfully!');
            } else {
                // Create new application
                $applicationData['applicant_account_id'] = $applicant->id;
                $applicationData['job_posting_id'] = $id;
                
                ApplicantApplication::create($applicationData);

                $job->increment('total_applications');

                DB::commit();

                return redirect()->route('applicant.applications.index')
                    ->with('success', 'Your application has been submitted successfully!');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Application submission failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to submit application. Please try again.'], 500);
        }
    }

    /**
     * Get profile completion status
     */
    protected function getProfileCompletionStatus($applicant)
    {
        if (!$applicant) {
            return [
                'percentage' => 0,
                'is_complete' => false,
                'missing_fields' => ['Please login to view profile status'],
            ];
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

        if (!$profile) {
            return [
                'percentage' => 0,
                'is_complete' => false,
                'missing_fields' => ['Profile not found. Please create your profile.'],
            ];
        }

        return [
            'percentage' => $profile->getCompletionPercentage(),
            'is_complete' => $profile->isComplete(),
            'missing_fields' => $profile->getMissingFields(),
        ];
    }

    /**
     * Get applicant resumes (API endpoint)
     * GET /applicant/jobs/resumes
     */
    public function getResumes()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
        
        if (!$profile) {
            return response()->json(['resumes' => []]);
        }

        $resumes = $profile->resumes ?? [];
        if (is_string($resumes)) {
            $resumes = json_decode($resumes, true) ?? [];
        }

        return response()->json(['resumes' => $resumes]);
    }

    /**
     * Display job details
     * GET /applicant/jobs/{id}
     */
    public function show($id)
    {
        $applicant = Auth::guard('applicant')->user();
        $job = JobPosting::forCareers()->with(['position'])->findOrFail($id);

        $hasApplied = false;
        $isWithdrawn = false;
        $application = null;
        
        if ($applicant) {
            $application = ApplicantApplication::where('applicant_account_id', $applicant->id)
                ->where('job_posting_id', $id)
                ->first();
            $hasApplied = $application !== null;
            $isWithdrawn = $application && $application->status === 'Withdrawn';
        }

        $jobData = $job->toArray();
        
        // ✅ Get description fields from position table
        if ($job->position) {
            $jobData['description'] = $job->position->description;
            $jobData['responsibilities'] = $job->position->responsibilities;
            $jobData['qualifications'] = $job->position->qualifications;
            $jobData['required_skills'] = $job->position->required_skills;
        } else {
            $jobData['description'] = null;
            $jobData['responsibilities'] = null;
            $jobData['qualifications'] = null;
            $jobData['required_skills'] = null;
        }
        
        $jobData['has_applied'] = $hasApplied && !$isWithdrawn;
        $jobData['is_withdrawn'] = $isWithdrawn;
        $jobData['application_status'] = $application ? $application->status : null;
        $jobData['application_id'] = $application ? $application->id : null;
        $jobData['application_date'] = $application ? $application->application_date : null;

        return Inertia::render('Dashboard/APPLICANTS/Jobs/show', [
            'job' => $jobData,
            'hasApplied' => $hasApplied && !$isWithdrawn,
            'isWithdrawn' => $isWithdrawn,
        ]);
    }

    /**
     * Show application form
     * GET /applicant/jobs/{id}/apply
     */
    public function apply($id)
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return redirect()->route('applicant.login')
                ->with('error', 'Please login to apply for this position.');
        }

        $profileCompletion = $this->getProfileCompletionStatus($applicant);
        
        if (!$profileCompletion['is_complete']) {
            return redirect()->route('applicant.profile.index')
                ->with('warning', 'Please complete your profile before applying for jobs.');
        }

        $job = JobPosting::forCareers()->with(['position'])->findOrFail($id);
        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();

        // Check if already applied (not withdrawn)
        $existingApplication = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->where('job_posting_id', $id)
            ->first();

        $hasApplied = $existingApplication && $existingApplication->status !== 'Withdrawn';
        $isWithdrawn = $existingApplication && $existingApplication->status === 'Withdrawn';

        if ($hasApplied) {
            return redirect()->route('applicant.applications.index')
                ->with('warning', 'You have already applied for this position.');
        }

        // Get applicant resumes
        $applicantResumes = [];
        if ($profile) {
            $resumes = $profile->resumes ?? [];
            if (is_string($resumes)) {
                $resumes = json_decode($resumes, true) ?? [];
            }
            $applicantResumes = $resumes;
        }

        return Inertia::render('Dashboard/APPLICANTS/Jobs/apply', [
            'job' => $job,
            'applicant' => $profile,
            'isWithdrawn' => $isWithdrawn,
            'applicantResumes' => $applicantResumes,
        ]);
    }

    /**
     * Get filter options
     * GET /applicant/jobs/filters
     */
    public function filters(Request $request)
    {
        $filters = [
            'departments' => JobPosting::forCareers()
                ->distinct()
                ->pluck('department')
                ->filter()
                ->values()
                ->toArray(),
            'employment_types' => JobPosting::forCareers()
                ->distinct()
                ->pluck('employment_type')
                ->filter()
                ->values()
                ->toArray(),
            'work_locations' => JobPosting::forCareers()
                ->distinct()
                ->pluck('work_location')
                ->filter()
                ->values()
                ->toArray(),
            'work_modes' => JobPosting::forCareers()
                ->distinct()
                ->pluck('work_mode')
                ->filter()
                ->values()
                ->toArray(),
        ];

        return response()->json($filters);
    }

    /**
     * Get list of jobs (API endpoint)
     * GET /applicant/jobs/list
     */
    public function list(Request $request)
    {
        $jobPostings = JobPosting::forCareers()
            ->with(['position'])
            ->orderBy('published_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($jobPostings);
    }

    /**
     * Get job details as JSON (API endpoint)
     * GET /applicant/jobs/{id}/details
     */
    public function details($id)
    {
        $job = JobPosting::forCareers()->with(['position'])->findOrFail($id);
        return response()->json($job);
    }

    /**
     * Save job for later
     * POST /applicant/jobs/{id}/save
     */
    public function saveJob($id)
    {
        return back()->with('success', 'Job saved successfully.');
    }

    /**
     * Unsave job
     * DELETE /applicant/jobs/{id}/unsave
     */
    public function unsaveJob($id)
    {
        return back()->with('success', 'Job removed from saved list.');
    }
}