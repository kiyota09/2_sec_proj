<?php

use App\Models\applicant\ApplicantApplication;
use App\Models\applicant\ApplicantProfile;
use App\Models\hrm\ApplicantAccount;
use App\Models\hrm\Interview;
use App\Models\hrm\JobPosting;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;

function dashboardApplicant(): ApplicantAccount
{
    return ApplicantAccount::create([
        'email' => 'dashboard_' . uniqid() . '@example.com',
        'password' => Hash::make('secret'),
        'is_active' => true,
        'lockout_cycle' => 0,
    ]);
}

it('renders the dashboard with zeroed stats for a fresh applicant', function () {
    $applicant = dashboardApplicant();

    $this->actingAs($applicant, 'applicant')
        ->get('/applicant/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/APPLICANTS/Dashboard')
            ->where('stats.applications_count', 0)
            ->where('stats.interviews_count', 0)
            ->where('stats.pending_applications', 0)
            ->where('recentApplications', [])
            ->where('upcomingInterviews', []));
});

it('shows real application, interview and job data on the dashboard', function () {
    $applicant = dashboardApplicant();
    ApplicantProfile::create([
        'applicant_account_id' => $applicant->id,
        'email' => $applicant->email,
        'first_name' => 'Test',
        'last_name' => 'Candidate',
        'skills' => ['Laravel', 'PHP'],
    ]);

    $job = JobPosting::create([
        'posting_id' => 'POST-' . substr(uniqid(), -6),
        'title' => 'Laravel Developer',
        'department' => 'IT',
        'employment_type' => 'Full-time',
        'work_mode' => 'On-site',
        'status' => 'Published',
        'published_date' => now(),
    ]);

    $application = ApplicantApplication::create([
        'applicant_account_id' => $applicant->id,
        'job_posting_id' => $job->id,
        'status' => 'Interview Scheduled',
        'application_date' => now(),
    ]);

    Interview::create([
        'application_id' => $application->id,
        'candidate_name' => 'Test Candidate',
        'position' => 'Laravel Developer',
        'type' => 'Technical Interview',
        'method' => 'Online',
        'location' => null,
        'date' => now()->addDays(2)->toDateString(),
        'start_time' => '10:00',
        'end_time' => '11:00',
        'status' => 'Scheduled',
    ]);

    $this->actingAs($applicant, 'applicant')
        ->get('/applicant/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/APPLICANTS/Dashboard')
            ->where('stats.applications_count', 1)
            ->where('stats.interviews_count', 1)
            ->where('stats.pending_applications', 1)
            ->where('recentApplications.0.job_title', 'Laravel Developer')
            ->where('recentApplications.0.status', 'Interview Scheduled')
            ->where('upcomingInterviews.0.job_title', 'Laravel Developer')
            ->where('upcomingInterviews.0.interview_type', 'Technical Interview'));
});

it('recommends published jobs the applicant has not applied to', function () {
    $applicant = dashboardApplicant();

    $appliedJob = JobPosting::create([
        'posting_id' => 'POST-' . substr(uniqid(), -6),
        'title' => 'Sr PHP Engineer',
        'department' => 'IT',
        'status' => 'Published',
        'published_date' => now()->subDay(),
    ]);
    $recommendedJob = JobPosting::create([
        'posting_id' => 'POST-' . substr(uniqid(), -6),
        'title' => 'Frontend Developer',
        'department' => 'IT',
        'employment_type' => 'Full-time',
        'work_mode' => 'On-site',
        'status' => 'Published',
        'published_date' => now(),
    ]);
    $draftJob = JobPosting::create([
        'posting_id' => 'POST-' . substr(uniqid(), -6),
        'title' => 'Draft Job',
        'department' => 'IT',
        'status' => 'Draft',
    ]);

    ApplicantApplication::create([
        'applicant_account_id' => $applicant->id,
        'job_posting_id' => $appliedJob->id,
        'status' => 'Submitted',
        'application_date' => now(),
    ]);

    $this->actingAs($applicant, 'applicant')
        ->get('/applicant/dashboard')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Dashboard/APPLICANTS/Dashboard')
            // The recommended job (newest published) is shown first
            ->where('recommendedJobs.0.title', $recommendedJob->title)
            // Only one job is recommended (applied + draft jobs are excluded)
            ->count('recommendedJobs', 1)
            ->where('recommendedJobs.0.location', 'On-site'));
});