<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/Applicant/DashboardController.php
// PURPOSE: Applicant dashboard controller - connects real data to the dashboard
// ============================================

namespace App\Http\Controllers\Applicant;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\applicant\ApplicantApplication;
use App\Models\applicant\ApplicantProfile;
use App\Models\hrm\Interview;
use App\Models\hrm\JobPosting;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $applicant = Auth::guard('applicant')->user();
        
        if (!$applicant) {
            return redirect()->route('applicant.login');
        }

        // Application ids belonging to this applicant (shared FK with interviews)
        $applicationIds = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->pluck('id');

        // ============================================
        // KPI / QUICK STATS
        // ============================================
        $stats = [
            'applications_count' => ApplicantApplication::where('applicant_account_id', $applicant->id)->count(),
            'interviews_count' => Interview::whereIn('application_id', $applicationIds)->count(),
            'pending_applications' => ApplicantApplication::where('applicant_account_id', $applicant->id)
                ->whereNotIn('status', [
                    ApplicationStatus::Hired->value,
                    ApplicationStatus::Rejected->value,
                    ApplicationStatus::Withdrawn->value,
                ])
                ->count(),
        ];

        // ============================================
        // RECENT APPLICATIONS
        // ============================================
        $recentApplications = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->with('jobPosting')
            ->latest('application_date')
            ->limit(3)
            ->get()
            ->map(function ($application) {
                return [
                    'id' => $application->id,
                    'job_title' => $application->jobPosting?->title ?? 'Job Application',
                    'status' => $application->status,
                    'application_date' => $application->application_date?->toDateString(),
                ];
            })
            ->values();

        // ============================================
        // UPCOMING INTERVIEWS
        // ============================================
        $upcomingInterviews = Interview::whereIn('application_id', $applicationIds)
            ->with('application.jobPosting')
            ->upcoming()
            ->limit(5)
            ->get()
            ->map(function ($interview) {
                return [
                    'id' => $interview->id,
                    'job_title' => $interview->application?->jobPosting?->title ?? $interview->position,
                    'interview_type' => $interview->type,
                    'date' => $interview->date?->toDateString(),
                    'time' => $interview->formatted_start_time ?? $interview->start_time,
                    'location' => $interview->method === 'Online' ? 'Online' : ($interview->location ?? ''),
                ];
            })
            ->values();

        // ============================================
        // RECOMMENDED JOBS (real published jobs, not yet applied)
        // ============================================
        $appliedJobIds = ApplicantApplication::where('applicant_account_id', $applicant->id)
            ->pluck('job_posting_id');

        $profile = ApplicantProfile::where('applicant_account_id', $applicant->id)->first();
        $skills = is_array($profile?->skills ?? null) ? $profile->skills : [];

        $recommendedJobs = JobPosting::forCareers()
            ->whereNotIn('id', $appliedJobIds)
            ->latest('published_date')
            ->limit(5)
            ->get()
            ->map(function ($job) use ($skills) {
                return [
                    'id' => $job->id,
                    'title' => $job->title,
                    'department' => $job->department ?? '',
                    'location' => $job->work_mode ?? '',
                    'employment_type' => $job->employment_type ?? '',
                    'match' => $this->matchScore($job, $skills),
                ];
            })
            ->values();

        return inertia('Dashboard/APPLICANTS/Dashboard', compact(
            'stats',
            'recentApplications',
            'upcomingInterviews',
            'recommendedJobs'
        ));
    }

    /**
     * Simple skill-based match score for a job posting.
     */
    protected function matchScore(JobPosting $job, array $skills): int
    {
        if (empty($skills)) {
            return 30;
        }

        $haystack = strtolower(implode(' ', array_filter([
            $job->title,
            $job->department,
            $job->employment_type,
            $job->recruitment_notes,
        ])));

        $keywords = collect($skills)
            ->map(fn ($skill) => strtolower(trim((string) $skill)))
            ->filter()
            ->values();

        if ($keywords->isEmpty()) {
            return 30;
        }

        $hits = $keywords->filter(fn ($keyword) => str_contains($haystack, $keyword))->count();

        return min(100, 35 + (int) round(($hits / $keywords->count()) * 65));
    }
}