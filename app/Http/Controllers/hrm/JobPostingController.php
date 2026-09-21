<?php
// app/Http/Controllers/hrm/JobPostingController.php

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Models\hrm\JobPosting;
use App\Models\hrm\Position;
use App\Models\hrm\EmploymentType;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JobPostingController extends Controller
{
    /**
     * Define work location constant - Single location
     */
    const WORK_LOCATION = "Km 22 Emilio Aguinaldo Hwy, Anabu 1B, Imus, 4103 Cavite";

    /**
     * Generate a unique posting ID.
     */
    private function generatePostingId(): string
    {
        $latest = JobPosting::orderBy('id', 'desc')->first();
        
        if (!$latest) {
            return 'JOB-2026-001';
        }
        
        $lastId = $latest->posting_id;
        $lastDashPos = strrpos($lastId, '-');
        if ($lastDashPos !== false) {
            $lastNumber = intval(substr($lastId, $lastDashPos + 1));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return 'JOB-2026-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Build the shared page data for the job postings index page.
     */
    private function buildIndexData(Request $request): array
    {
        $query = JobPosting::with(['position', 'position.department', 'creator', 'employmentType'])
            ->whereNull('archived_at');

        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('posting_id', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->department) {
            $query->where('department', $request->department);
        }

        if ($request->employment_type_id) {
            $query->where('employment_type_id', $request->employment_type_id);
        }

        $postings = $query->orderBy('created_at', 'desc')->paginate(20);

        $departments = JobPosting::whereNull('archived_at')->distinct()->pluck('department')->filter();
        $statuses = ['Draft', 'Published', 'Closed', 'Filled', 'Cancelled'];
        
        // Fetch employment types from database
        $employmentTypesCollection = EmploymentType::where('is_active', true)
            ->whereNull('deleted_at')
            ->orderBy('name')
            ->get();

        $metrics = [
            'active' => JobPosting::whereNull('archived_at')->where('status', 'Published')->count(),
            'drafts' => JobPosting::whereNull('archived_at')->where('status', 'Draft')->count(),
            'total_applicants' => JobPosting::whereNull('archived_at')->sum('total_applications'),
            'hired' => JobPosting::whereNull('archived_at')->sum('hired_count'),
            'urgent' => JobPosting::whereNull('archived_at')->where('hiring_priority', 'Urgent')->where('status', 'Published')->count(),
            'vacancies' => JobPosting::whereNull('archived_at')->where('status', 'Published')->sum(DB::raw('vacancies - filled_vacancies')),
            'closed' => JobPosting::whereNull('archived_at')->whereIn('status', ['Closed', 'Filled'])->count(),
            'archived' => JobPosting::whereNotNull('archived_at')->count(),
        ];

        $postingsData = $postings->through(function ($posting) {
            return [
                'id' => $posting->id,
                'posting_id' => $posting->posting_id,
                'title' => $posting->title,
                'position' => $posting->position?->name,
                'position_id' => $posting->position_id,
                'department' => $posting->department,
                'reports_to' => $posting->reports_to,
                'salary_min' => $posting->salary_min,
                'salary_max' => $posting->salary_max,
                'vacancies' => $posting->vacancies,
                'filled_vacancies' => $posting->filled_vacancies,
                'total_applications' => $posting->total_applications,
                'shortlisted' => $posting->shortlisted,
                'interviewed' => $posting->interviewed,
                'offered' => $posting->offered,
                'hired_count' => $posting->hired_count,
                'rejected' => $posting->rejected,
                'hiring_priority' => $posting->hiring_priority,
                'status' => $posting->status,
                'recruiter' => $posting->recruiter,
                'hiring_manager' => $posting->hiring_manager,
                'work_location' => $posting->work_location,
                'employment_type_id' => $posting->employment_type_id,
                'employment_type' => $posting->employmentType?->name ?? 'Full-time',
                'work_mode' => $posting->work_mode,
                'work_schedule' => $posting->work_schedule,
                'salary_visibility' => $posting->salary_visibility,
                'recruitment_notes' => $posting->recruitment_notes,
                'internal_notes' => $posting->internal_notes,
                'require_initial_interview' => $posting->require_initial_interview,
                'require_final_interview' => $posting->require_final_interview,
                'closing_date' => $posting->closing_date?->format('Y-m-d'),
                'expected_start_date' => $posting->expected_start_date?->format('Y-m-d'),
                'published_date' => $posting->published_date?->format('Y-m-d'),
                'archived_at' => $posting->archived_at,
                'created_at' => $posting->created_at?->format('M d, Y'),
                'updated_at' => $posting->updated_at?->format('M d, Y'),
            ];
        });

        $positions = Position::whereNull('archived_at')
            ->where('status', 'active')
            ->with(['department', 'reportsTo'])
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'department_id', 'reports_to_id', 'salary_min', 'salary_max', 'approved_headcount', 'filled_positions']);

        $positionsData = $positions->map(function ($position) {
            return [
                'id' => $position->id,
                'name' => $position->name,
                'code' => $position->code,
                'department_id' => $position->department_id,
                'department_name' => $position->department?->name,
                'reports_to_id' => $position->reports_to_id,
                'reports_to_name' => $position->reportsTo?->name,
                'salary_min' => $position->salary_min,
                'salary_max' => $position->salary_max,
                'approved_headcount' => $position->approved_headcount,
                'filled_positions' => $position->filled_positions,
                'available_vacancies' => $position->approved_headcount - $position->filled_positions,
            ];
        });

        $highRankPositionsByDepartment = Position::whereNull('archived_at')
            ->where('status', 'active')
            ->whereNotNull('rank')
            ->whereBetween('rank', [1, 5])
            ->with(['department'])
            ->orderBy('rank')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'rank', 'department_id'])
            ->groupBy('department_id')
            ->map(function ($positions) {
                return $positions->map(function ($position) {
                    return [
                        'id' => $position->id,
                        'name' => $position->name,
                        'code' => $position->code,
                        'rank' => $position->rank,
                        'department_id' => $position->department_id,
                        'department_name' => $position->department?->name,
                    ];
                });
            });

        return [
            'postingsData' => $postingsData,
            'filters' => $request->only(['search', 'status', 'department', 'employment_type_id']),
            'filterOptions' => [
                'departments' => $departments,
                'statuses' => $statuses,
                'employmentTypes' => $employmentTypesCollection->map(fn($t) => ['id' => $t->id, 'name' => $t->name]),
            ],
            'metrics' => $metrics,
            'positions' => $positionsData,
            'highRankPositionsByDepartment' => $highRankPositionsByDepartment,
            'workLocation' => self::WORK_LOCATION,
        ];
    }

    /**
     * Display a listing of job postings.
     */
    public function index(Request $request): Response
    {
        return Inertia::render('Dashboard/HRM/JobPosting', $this->buildIndexData($request));
    }

    /**
     * Show the job posting creation form.
     *
     * The recruitment UI is a single-page CRUD, so creation reuses the
     * index page with an open "create" modal.
     */
    public function create(): Response
    {
        return Inertia::render('Dashboard/HRM/JobPosting', array_merge(
            $this->buildIndexData(request()),
            ['createMode' => true]
        ));
    }

    /**
     * Display the specified job posting.
     */
    public function show(JobPosting $job_posting): Response
    {
        return Inertia::render('Dashboard/HRM/JobPosting', array_merge(
            $this->buildIndexData(request()),
            ['focusPostingId' => $job_posting->id]
        ));
    }

    /**
     * Show the form for editing the specified job posting.
     */
    public function edit(JobPosting $job_posting): Response
    {
        return Inertia::render('Dashboard/HRM/JobPosting', array_merge(
            $this->buildIndexData(request()),
            ['editPostingId' => $job_posting->id]
        ));
    }

    /**
     * Return position details (salary range, vacancies, reporting line) as
     * JSON for the job posting form's position selector.
     */
    public function getPositionDetails(Request $request)
    {
        $position = Position::with(['department', 'reportsTo'])
            ->whereNull('archived_at')
            ->where('status', 'active')
            ->find($request->integer('position_id'));

        if (!$position) {
            return response()->json(['error' => 'Position not found.'], 404);
        }

        return response()->json([
            'id' => $position->id,
            'name' => $position->name,
            'code' => $position->code,
            'department_id' => $position->department_id,
            'department_name' => $position->department?->name,
            'reports_to_id' => $position->reports_to_id,
            'reports_to_name' => $position->reportsTo?->name,
            'salary_min' => $position->salary_min,
            'salary_max' => $position->salary_max,
            'approved_headcount' => $position->approved_headcount,
            'filled_positions' => $position->filled_positions,
            'available_vacancies' => (int) $position->approved_headcount - (int) $position->filled_positions,
        ]);
    }

    /**
     * Store a newly created job posting.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'position_id' => 'required|exists:positions,id',
            'department' => 'nullable|string|max:255',
            'reports_to' => 'nullable|string|max:255',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'vacancies' => 'nullable|integer|min:1',
            'hiring_priority' => 'nullable|string|in:Normal,High,Urgent',
            'status' => 'nullable|string|in:Draft,Published,Closed,Filled,Cancelled',
            'recruiter' => 'nullable|string|max:255',
            'hiring_manager' => 'nullable|string|max:255',
            'employment_type_id' => 'nullable|exists:employment_types,id',
            'work_mode' => 'nullable|string|in:On-site,Remote,Hybrid',
            'work_schedule' => 'nullable|string|max:255',
            'salary_visibility' => 'nullable|string|in:Show Range,Hide,Show on Application',
            'recruitment_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
            'require_initial_interview' => 'nullable|boolean',
            'require_final_interview' => 'nullable|boolean',
            'closing_date' => 'nullable|date',
            'expected_start_date' => 'nullable|date',
        ]);

        $validated['posting_id'] = $this->generatePostingId();
        $validated['created_by'] = Auth::id();
        $validated['filled_vacancies'] = 0;
        $validated['total_applications'] = 0;
        $validated['shortlisted'] = 0;
        $validated['interviewed'] = 0;
        $validated['offered'] = 0;
        $validated['hired_count'] = 0;
        $validated['rejected'] = 0;
        $validated['status'] = $validated['status'] ?? 'Draft';
        $validated['work_location'] = self::WORK_LOCATION;
        
        // Set default employment type ID (Full-time) if not provided
        if (!$validated['employment_type_id']) {
            $fullTimeType = EmploymentType::where('slug', 'full-time')->first();
            $validated['employment_type_id'] = $fullTimeType?->id ?? 1;
        }
        
        $validated['require_initial_interview'] = $validated['require_initial_interview'] ?? true;
        $validated['require_final_interview'] = $validated['require_final_interview'] ?? false;

        if ($validated['status'] === 'Published') {
            $validated['published_date'] = now();
        }

        $posting = JobPosting::create($validated);

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting created successfully. ID: ' . $posting->posting_id);
    }

    /**
     * Update the specified job posting.
     */
    public function update(Request $request, JobPosting $jobPosting)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'position_id' => 'required|exists:positions,id',
            'department' => 'nullable|string|max:255',
            'reports_to' => 'nullable|string|max:255',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'vacancies' => 'nullable|integer|min:1',
            'hiring_priority' => 'nullable|string|in:Normal,High,Urgent',
            'status' => 'nullable|string|in:Draft,Published,Closed,Filled,Cancelled',
            'recruiter' => 'nullable|string|max:255',
            'hiring_manager' => 'nullable|string|max:255',
            'employment_type_id' => 'nullable|exists:employment_types,id',
            'work_mode' => 'nullable|string|in:On-site,Remote,Hybrid',
            'work_schedule' => 'nullable|string|max:255',
            'salary_visibility' => 'nullable|string|in:Show Range,Hide,Show on Application',
            'recruitment_notes' => 'nullable|string',
            'internal_notes' => 'nullable|string',
            'require_initial_interview' => 'nullable|boolean',
            'require_final_interview' => 'nullable|boolean',
            'closing_date' => 'nullable|date',
            'expected_start_date' => 'nullable|date',
        ]);

        $validated['updated_by'] = Auth::id();
        $validated['work_location'] = self::WORK_LOCATION;

        if ($validated['status'] === 'Published' && $jobPosting->status !== 'Published') {
            $validated['published_date'] = now();
        }

        $jobPosting->update($validated);

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting updated successfully.');
    }

    /**
     * Remove the specified job posting.
     */
    public function destroy(JobPosting $jobPosting)
    {
        if ($jobPosting->total_applications > 0) {
            return redirect()
                ->route('hrm.recruitment.job-postings.index')
                ->with('error', 'Cannot delete posting with existing applications.');
        }

        $jobPosting->delete();

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting deleted successfully.');
    }

    /**
     * Publish the specified job posting.
     */
    public function publish(JobPosting $jobPosting)
    {
        $jobPosting->publish();

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting published successfully.');
    }

    /**
     * Unpublish the specified job posting.
     */
    public function unpublish(JobPosting $jobPosting)
    {
        $jobPosting->update(['status' => 'Draft', 'published_date' => null]);

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting unpublished successfully.');
    }

    /**
     * Close the specified job posting.
     */
    public function close(JobPosting $jobPosting)
    {
        $jobPosting->close();

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting closed successfully.');
    }

    /**
     * Reopen the specified job posting.
     */
    public function reopen(JobPosting $jobPosting)
    {
        $jobPosting->update(['status' => 'Published']);

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting reopened successfully.');
    }

    /**
     * Archive the specified job posting.
     */
    public function archive(JobPosting $jobPosting)
    {
        $jobPosting->archive();

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting archived successfully.');
    }

    /**
     * Reactivate the specified job posting.
     */
    public function reactivate(JobPosting $jobPosting)
    {
        $jobPosting->reactivate();

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting reactivated successfully.');
    }

    /**
     * Duplicate the specified job posting.
     */
    public function duplicate(JobPosting $jobPosting)
    {
        $clone = $jobPosting->replicate();
        $clone->posting_id = $this->generatePostingId();
        $clone->title = $jobPosting->title . ' (Copy)';
        $clone->status = 'Draft';
        $clone->published_date = null;
        $clone->total_applications = 0;
        $clone->shortlisted = 0;
        $clone->interviewed = 0;
        $clone->offered = 0;
        $clone->hired_count = 0;
        $clone->rejected = 0;
        $clone->filled_vacancies = 0;
        $clone->created_by = Auth::id();
        $clone->updated_by = null;
        $clone->archived_at = null;
        $clone->save();

        return redirect()
            ->route('hrm.recruitment.job-postings.index')
            ->with('success', 'Job posting duplicated successfully.');
    }

    /**
     * Export job postings data.
     */
    public function export(Request $request)
    {
        $postings = JobPosting::with('position')
            ->whereNull('archived_at')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->department, fn($q) => $q->where('department', $request->department))
            ->when($request->employment_type, fn($q) => $q->where('employment_type', $request->employment_type))
            ->get();

        $filename = 'job_postings_export_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($postings) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['Posting ID', 'Title', 'Position', 'Department', 'Employment Type', 'Salary Min', 'Salary Max', 'Vacancies', 'Filled', 'Applications', 'Hired', 'Status', 'Recruiter', 'Hiring Manager', 'Work Location', 'Published Date', 'Closing Date']);

            foreach ($postings as $posting) {
                fputcsv($file, [
                    $posting->posting_id,
                    $posting->title,
                    $posting->position?->name ?? '',
                    $posting->department,
                    $posting->employment_type ?? 'Full-time',
                    $posting->salary_min,
                    $posting->salary_max,
                    $posting->vacancies,
                    $posting->filled_vacancies,
                    $posting->total_applications,
                    $posting->hired_count,
                    $posting->status,
                    $posting->recruiter,
                    $posting->hiring_manager,
                    $posting->work_location,
                    $posting->published_date?->format('Y-m-d H:i:s'),
                    $posting->closing_date?->format('Y-m-d'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get job posting stats for dashboard.
     */
    public function stats()
    {
        $stats = [
            'total' => JobPosting::count(),
            'active' => JobPosting::whereNull('archived_at')->where('status', 'Published')->count(),
            'drafts' => JobPosting::whereNull('archived_at')->where('status', 'Draft')->count(),
            'closed' => JobPosting::whereNull('archived_at')->whereIn('status', ['Closed', 'Filled'])->count(),
            'archived' => JobPosting::whereNotNull('archived_at')->count(),
            'total_applicants' => JobPosting::sum('total_applications'),
            'total_hired' => JobPosting::sum('hired_count'),
            'by_status' => JobPosting::select('status', DB::raw('count(*) as count'))
                ->groupBy('status')
                ->get(),
            'by_employment_type' => JobPosting::select('employment_type', DB::raw('count(*) as count'))
                ->groupBy('employment_type')
                ->get(),
        ];

        return response()->json($stats);
    }
}