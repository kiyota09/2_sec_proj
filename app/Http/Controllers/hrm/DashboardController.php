<?php

namespace App\Http\Controllers\hrm;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\Department;
use App\Models\hrm\Employee;
use App\Models\hrm\EmploymentType;
use App\Models\hrm\Interview;
use App\Models\hrm\JobPosting;
use App\Models\hrm\OnboardingRecord;
use App\Models\hrm\OnboardingTemplate;
use App\Enums\ApplicationStatus;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $statusBreakdown = Employee::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalEmployees = (int) $statusBreakdown->sum();
        $activeEmployees = (int) ($statusBreakdown->get('active', 0));

        $monthStart = now()->startOfMonth();
        $prevMonthStart = now()->subMonth()->startOfMonth();
        $prevMonthEnd = $monthStart->copy()->subSecond();

        $newHiresThisMonth = Employee::where('hire_date', '>=', $monthStart->toDateString())->count();
        $newHiresLastMonth = Employee::whereBetween('hire_date', [$prevMonthStart->toDateString(), $prevMonthEnd->toDateString()])->count();

        $hireTrend = $newHiresLastMonth > 0
            ? round((($newHiresThisMonth - $newHiresLastMonth) / $newHiresLastMonth) * 100)
            : ($newHiresThisMonth > 0 ? 100 : 0);

        $pendingInterviews = Interview::scheduled()->count();
        $activePostings = JobPosting::whereNull('archived_at')->where('status', 'Published')->count();
        $onboardingInProgress = OnboardingRecord::whereIn('status', [
            OnboardingRecord::STATUS_IN_PROGRESS,
            OnboardingRecord::STATUS_PENDING_REQUIREMENTS,
            OnboardingRecord::STATUS_READY_TO_HIRE,
        ])->count();

        $kpis = [
            [
                'label' => 'Total Employees',
                'value' => number_format($totalEmployees),
                'perm' => 'dashboard.hr.workforce',
                'route' => 'hrm.workforce.employees.index',
            ],
            [
                'label' => 'Active Employees',
                'value' => number_format($activeEmployees),
                'perm' => 'dashboard.hr.workforce',
                'route' => 'hrm.workforce.employees.index',
            ],
            [
                'label' => 'New Hires',
                'value' => number_format($newHiresThisMonth),
                'trend' => $hireTrend > 0 ? "+{$hireTrend}%" : "{$hireTrend}%",
                'trendUp' => $hireTrend >= 0,
                'perm' => 'dashboard.hr.recruitment',
                'route' => 'hrm.workforce.employees.index',
            ],
            [
                'label' => 'Pending Interviews',
                'value' => number_format($pendingInterviews),
                'perm' => 'dashboard.hr.recruitment',
                'route' => 'hrm.recruitment.interviews.list',
            ],
            [
                'label' => 'Active Job Postings',
                'value' => number_format($activePostings),
                'perm' => 'dashboard.hr.recruitment',
                'route' => 'hrm.recruitment.job-postings.index',
            ],
            [
                'label' => 'Onboarding In Progress',
                'value' => number_format($onboardingInProgress),
                'perm' => 'dashboard.hr.recruitment',
                'route' => 'hrm.onboarding.status.index',
            ],
        ];

        $departments = Department::query()
            ->withCount('employees')
            ->orderByDesc('employees_count')
            ->get()
            ->map(function (Department $dept) use ($totalEmployees) {
                return [
                    'name' => $dept->name,
                    'count' => (int) $dept->employees_count,
                    'pct' => $totalEmployees > 0 ? round(($dept->employees_count / $totalEmployees) * 100) : 0,
                ];
            });

        $employmentTypes = EmploymentType::query()
            ->withCount('employees')
            ->orderByDesc('employees_count')
            ->get()
            ->map(function (EmploymentType $type) use ($totalEmployees) {
                return [
                    'name' => $type->name,
                    'count' => (int) $type->employees_count,
                    'pct' => $totalEmployees > 0 ? round(($type->employees_count / $totalEmployees) * 100) : 0,
                ];
            });

        $newHires = Employee::query()
            ->with(['position', 'department'])
            ->whereNotNull('hire_date')
            ->orderByDesc('hire_date')
            ->take(6)
            ->get()
            ->map(fn (Employee $employee) => [
                'name' => trim("{$employee->first_name} {$employee->last_name}"),
                'position' => $employee->position?->title ?? 'Unassigned Position',
                'department' => $employee->department?->name ?? null,
                'date' => $employee->hire_date?->format('M d, Y'),
            ]);

        $applications = ApplicantApplication::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $countByStatus = fn (array $statuses) => (int) $applications->filter(fn ($_, string $key) => in_array($key, $statuses, true))->sum();

        $pipeline = [
            ['label' => 'Applied', 'count' => $countByStatus([ApplicationStatus::Submitted->value])],
            ['label' => 'Screening', 'count' => $countByStatus([ApplicationStatus::Screening->value, ApplicationStatus::Shortlisted->value])],
            ['label' => 'Interview', 'count' => $countByStatus([
                ApplicationStatus::InterviewScheduled->value,
                ApplicationStatus::InitialInterview->value,
                ApplicationStatus::FinalInterview->value,
                ApplicationStatus::Interviewed->value,
            ])],
            ['label' => 'Offer', 'count' => $countByStatus([
                ApplicationStatus::Selected->value,
                ApplicationStatus::JobOffer->value,
                ApplicationStatus::OfferAccepted->value,
                ApplicationStatus::PreEmployment->value,
            ])],
            ['label' => 'Hired', 'count' => $countByStatus([ApplicationStatus::Hired->value])],
        ];

        $totalApplications = (int) $applications->sum();

        $onboardingRecords = OnboardingRecord::query()
            ->with('application')
            ->latest('created_at')
            ->take(3)
            ->get()
            ->map(fn (OnboardingRecord $record) => [
                'name' => $record->application
                    ? trim("{$record->application->first_name} {$record->application->last_name}")
                    : 'Unknown Applicant',
                'status' => $record->status,
                'template' => $record->template_label,
            ]);

        $onboardingCompleted = OnboardingRecord::where('status', OnboardingRecord::STATUS_COMPLETED)->count();
        $activeTemplates = OnboardingTemplate::where('status', 'Active')->count();

        $upcomingInterviews = Interview::upcoming()
            ->take(4)
            ->get()
            ->map(fn (Interview $interview) => [
                'name' => $interview->candidate_name,
                'position' => $interview->position,
                'details' => $interview->full_date . ' · ' . $interview->formatted_start_time,
            ]);

        $recentApplications = ApplicantApplication::query()
            ->latest('created_at')
            ->take(3)
            ->get()
            ->map(fn (ApplicantApplication $application) => [
                'name' => trim("{$application->first_name} {$application->last_name}"),
                'status' => $application->status,
            ]);

        $pendingScreening = $countByStatus([
            ApplicationStatus::Submitted->value,
            ApplicationStatus::Screening->value,
        ]);

        $publishedPostings = JobPosting::whereNull('archived_at')
            ->where('status', 'Published')
            ->orderByDesc('published_date')
            ->take(3)
            ->get(['id', 'title', 'department']);

        $quickActions = [
            'employees' => 'hrm.workforce.employees.index',
            'job_posting' => 'hrm.recruitment.job-postings.index',
            'interview' => 'hrm.recruitment.interviews.index',
            'onboarding' => 'hrm.onboarding.status.index',
        ];

        return Inertia::render('Dashboard/HRM/HRMDashboard', [
            'kpis' => $kpis,
            'workforce' => [
                'departments' => $departments,
                'employmentTypes' => $employmentTypes,
                'newHires' => $newHires,
                'active' => $activeEmployees,
                'total' => $totalEmployees,
            ],
            'recruitment' => [
                'pipeline' => $pipeline,
                'total' => $totalApplications,
                'activeOpenings' => $activePostings,
                'recentApplications' => $recentApplications,
                'publishedPostings' => $publishedPostings,
                'pendingScreening' => $pendingScreening,
            ],
            'interviews' => [
                'pendingCount' => $pendingInterviews,
                'upcoming' => $upcomingInterviews,
            ],
            'onboarding' => [
                'inProgress' => $onboardingInProgress,
                'completed' => $onboardingCompleted,
                'activeTemplates' => $activeTemplates,
                'records' => $onboardingRecords,
            ],
            'quickActions' => $quickActions,
        ]);
    }
}