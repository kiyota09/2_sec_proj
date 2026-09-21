<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/hrm/OnboardingController.php
// PURPOSE: HRM Onboarding Management — new hires reaching the Onboarding
// stage. Uses the unified onboarding_items snapshot (template-driven),
// activities, internal notes, completion validation and employee creation.
// ============================================

namespace App\Http\Controllers\hrm;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\Department;
use App\Models\hrm\Employee;
use App\Models\hrm\EmploymentType;
use App\Models\hrm\OnboardingActivity;
use App\Models\hrm\OnboardingItem;
use App\Models\hrm\OnboardingItemSubmission;
use App\Models\hrm\OnboardingNote;
use App\Models\hrm\OnboardingRecord;
use App\Models\hrm\OnboardingTemplate;
use App\Services\Onboarding\OnboardingActivityService;
use App\Services\Onboarding\OnboardingItemService;
use App\Services\Onboarding\OnboardingService;
use App\Services\Onboarding\OnboardingTemplateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    public function __construct(
        protected OnboardingService $service,
        protected OnboardingItemService $itemService,
        protected OnboardingActivityService $activityService,
        protected OnboardingTemplateService $templateService,
    )
    {
    }

    // ============================================
    // LIST
    // ============================================

    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');
        $department = $request->query('department');
        $sort = $request->query('sort', 'created_at_desc');

        $query = ApplicantApplication::query()
            ->whereIn('status', [ApplicationStatus::Onboarding->value, ApplicationStatus::Onboard->value])
            ->with(['jobPosting.position.department', 'applicantAccount.profile', 'onboarding.template'])
            ->withTrashed();

        if (in_array($status, OnboardingRecord::STATUSES, true)) {
            $query->whereHas('onboarding', function ($q) use ($status) {
                $q->where('status', $status);
            });
        }

        if ($department) {
            $query->whereHas('jobPosting', function ($q) use ($department) {
                $q->where('department', $department);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('jobPosting', function ($sub) use ($search) {
                        $sub->where('title', 'like', "%{$search}%");
                    });
            });
        }

        $query->orderBy(
            $sort === 'start_date' ? 'availability_date' : 'created_at',
            'desc'
        );

        $items = $query->get()->map(function (ApplicantApplication $application) {
            $onboarding = $this->service->ensureForApplication($application);

            return $this->toListItem($application, $onboarding);
        })->values();

        $stats = ['all' => $items->count(), 'In Progress' => 0, 'Pending Requirements' => 0, 'Ready to Hire' => 0, 'Completed' => 0];
        foreach ($items as $item) {
            if (isset($stats[$item['status']])) {
                $stats[$item['status']]++;
            }
        }

        $departments = ApplicantApplication::whereIn('status', [
            ApplicationStatus::Onboarding->value,
            ApplicationStatus::Onboard->value,
        ])->with('jobPosting')->get()
            ->pluck('jobPosting.department')
            ->filter()->unique()->sort()->values();

        $templateCount = OnboardingTemplate::count();

        return Inertia::render('Dashboard/HRM/Onboarding', [
            'onboardings' => $items,
            'stats' => $stats,
            'filters' => ['search' => $search, 'status' => $status, 'department' => $department, 'sort' => $sort],
            'departments' => $departments,
            'templateCount' => $templateCount,
        ]);
    }

    // ============================================
    // DETAIL
    // ============================================

    public function show(Request $request, OnboardingRecord $onboarding)
    {
        $onboarding->load([
            'application.jobPosting.position.department',
            'application.applicantAccount.profile',
            'application.interviews',
            'application.screening',
            'application.rejection',
            'application.employee',
            'template',
        ]);

        $application = $onboarding->application;

        if (!in_array($application->status, [
            ApplicationStatus::Onboarding->value,
            ApplicationStatus::Onboard->value,
            ApplicationStatus::Hired->value,
        ], true) || $application->trashed()) {
            abort(404, 'This onboarding record is no longer active.');
        }

        [$canComplete, $missing] = $this->service->canComplete($onboarding);
        $progress = $this->service->progress($onboarding);

        return Inertia::render('Dashboard/HRM/OnboardingDetail', [
            'onboarding' => $this->toDetailItem($onboarding, $application),
            'sections' => $this->service->sections($onboarding),
            'activities' => $onboarding->activities()
                ->with('item')->orderBy('schedule_date')->get()
                ->map(fn ($a) => $this->service->activityPayload($a)),
            'notes' => $onboarding->notes()->with('user')->get(),
            'profile' => $this->profilePayload($application),
            'canComplete' => $canComplete,
            'missing' => $missing,
            'readiness' => $this->service->readiness($onboarding),
            'progress' => $progress,
            'alreadyHired' => (bool) ($application->employee ?? null),
            'templates' => OnboardingTemplate::query()
                ->where('status', 'Active')
                ->orderBy('name')
                ->get(['id', 'name', 'code', 'version']),
        ]);
    }

    // ============================================
    // UPDATE MAIN DETAILS (includes template selection)
    // ============================================

    public function update(Request $request, OnboardingRecord $onboarding)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'expected_start_date' => 'nullable|date',
            'expected_completion_date' => 'nullable|date',
            'assigned_manager' => 'nullable|string|max:255',
            'work_location' => 'nullable|string|max:255',
            'work_schedule' => 'nullable|string|max:255',
            'template_id' => 'nullable|exists:onboarding_templates,id',
        ]);

        if (!empty($validated['template_id'])
            && (int) $validated['template_id'] !== (int) $onboarding->template_id
            && $onboarding->items()->count() === 0) {
            // Manual template selection before snapshot exists.
            $template = OnboardingTemplate::find($validated['template_id']);
            if ($template) {
                $this->service->snapshotTemplate($template, $onboarding);
            }
        }

        unset($validated['template_id']);

        // When start/expected dates change, re-derive item due dates.
        $dateChanged = isset($validated['start_date'])
            || isset($validated['expected_start_date']);

        $onboarding->update($validated);

        if ($dateChanged && $onboarding->items()->count() > 0) {
            $this->refreshDueDates($onboarding);
        }

        return redirect()->back()->with('success', 'Onboarding details updated.');
    }

    protected function refreshDueDates(OnboardingRecord $onboarding): void
    {
        foreach ($onboarding->items()->get() as $item) {
            $templateItem = $item->templateItem;
            if (!$templateItem) {
                continue;
            }

            $rule = $templateItem->due_rule_type;
            $value = $templateItem->due_rule_value;
            $due = null;

            if ($rule === 'specific_date' && $value) {
                $due = $value;
            } elseif (($rule === 'days_after_start' || $rule === 'days_before_start') && $value !== null && $value !== '') {
                $base = $rule === 'days_after_start'
                    ? ($onboarding->start_date ?? $onboarding->expected_start_date)
                    : ($onboarding->expected_start_date ?? $onboarding->start_date);
                if ($base) {
                    $date = $base->copy()->addDays((int) $value * ($rule === 'days_before_start' ? -1 : 1));
                    $due = $date->toDateString();
                }
            }

            $item->update(['due_date' => $due]);
        }
    }

    // ============================================
    // ITEMS — HR review of applicant submissions
    // ============================================

    public function reviewItem(Request $request, OnboardingRecord $onboarding, OnboardingItem $item)
    {
        abort_if($item->onboarding_id !== $onboarding->id, 404, 'Item not found.');

        $validated = $request->validate([
            'decision' => 'required|in:approve,reject,pending',
            'reason' => 'nullable|string|max:1000',
        ]);

        $this->itemService->review($item, $validated['decision'], $validated['reason'] ?? null);

        return redirect()->back()->with('success', 'Item review saved.');
    }

    // ============================================
    // ITEMS — HR task status update (Task/Verification types)
    // ============================================

    public function updateItemStatus(Request $request, OnboardingRecord $onboarding, OnboardingItem $item)
    {
        abort_if($item->onboarding_id !== $onboarding->id, 404, 'Item not found.');
        abort_if(!$item->is_task, 422, 'Only task-type items can have their status set directly.');

        $validated = $request->validate([
            'status' => 'required|in:Pending,In Progress,Completed,Blocked',
        ]);

        $this->itemService->updateTaskStatus($item, $validated['status']);

        return redirect()->back()->with('success', 'Task status updated.');
    }

    // ============================================
    // NOTES
    // ============================================

    public function storeNote(Request $request, OnboardingRecord $onboarding)
    {
        $validated = $request->validate([
            'content' => 'required|string|max:5000',
            'is_hr_private' => 'nullable|boolean',
        ]);

        $onboarding->notes()->create([
            'user_id' => auth()->id(),
            'content' => $validated['content'],
            'is_hr_private' => $validated['is_hr_private'] ?? true,
        ]);

        return redirect()->back()->with('success', 'Note added.');
    }

    public function destroyNote(OnboardingRecord $onboarding, OnboardingNote $note)
    {
        abort_if($note->onboarding_id !== $onboarding->id, 404, 'Note not found.');
        $note->delete();

        return redirect()->back()->with('success', 'Note removed.');
    }

    // ============================================
    // ACTIVITIES
    // ============================================

    public function storeActivity(Request $request, OnboardingRecord $onboarding)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'type' => 'required|string|max:100',
            'schedule_date' => 'nullable|date',
            'start_time' => 'nullable|string|max:10',
            'end_time' => 'nullable|string|max:10',
            'method' => 'nullable|in:On-site,Online,Hybrid',
            'location' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|string|max:500',
            'facilitator' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'is_required' => 'nullable|boolean',
            'applicant_visible' => 'nullable|boolean',
            'onboarding_item_id' => 'nullable|exists:onboarding_items,id',
        ]);

        $this->activityService->store($onboarding, $validated);

        return redirect()->back()->with('success', 'Activity scheduled.');
    }

    public function updateActivity(Request $request, OnboardingRecord $onboarding, OnboardingActivity $activity)
    {
        abort_if($activity->onboarding_id !== $onboarding->id, 404, 'Activity not found.');

        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => 'required|in:' . implode(',', OnboardingActivity::STATUSES),
            'schedule_date' => 'nullable|date',
            'start_time' => 'nullable|string|max:10',
            'end_time' => 'nullable|string|max:10',
            'method' => 'nullable|in:On-site,Online,Hybrid',
            'location' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|string|max:500',
            'facilitator' => 'nullable|string|max:255',
            'organizer' => 'nullable|string|max:255',
            'is_required' => 'nullable|boolean',
            'applicant_visible' => 'nullable|boolean',
            'attendance_status' => 'nullable|in:Pending,Confirmed,Present,Absent,Late,Excused,No Show',
            'completion_notes' => 'nullable|string|max:5000',
            'onboarding_item_id' => 'nullable|exists:onboarding_items,id',
        ]);

        $this->activityService->update($activity, $validated);

        return redirect()->back()->with('success', 'Activity updated.');
    }

    public function destroyActivity(OnboardingRecord $onboarding, OnboardingActivity $activity)
    {
        abort_if($activity->onboarding_id !== $onboarding->id, 404, 'Activity not found.');
        $this->activityService->destroy($activity);

        return redirect()->back()->with('success', 'Activity removed.');
    }

    // ============================================
    // COMPLETE ONBOARDING
    // ============================================

    public function complete(Request $request, OnboardingRecord $onboarding)
    {
        [$canComplete, $missing] = $this->service->canComplete($onboarding);

        if (!$canComplete) {
            return redirect()->back()
                ->withErrors(['onboarding' => 'Cannot complete onboarding yet. Outstanding items: ' . implode(', ', $missing)])
                ->with('error', 'Onboarding cannot be completed yet.');
        }

        $this->service->markCompleted($onboarding, auth()->id());

        return redirect()->back()->with('success', 'Onboarding marked as Completed. You can now create the employee record.');
    }

    // ============================================
    // CREATE EMPLOYEE
    // ============================================

    public function createEmployee(Request $request, OnboardingRecord $onboarding)
    {
        $application = $onboarding->application;

        if ($application->employee) {
            return redirect()->back()
                ->withErrors(['employee' => 'An employee record already exists for this applicant (' . $application->employee->employee_id . ').'])
                ->with('error', 'Employee already created for this applicant.');
        }

        [$canComplete, $missing] = $this->service->canComplete($onboarding);
        if (!$onboarding->isCompleted() && !$canComplete) {
            return redirect()->back()
                ->withErrors(['employee' => 'The onboarding must be completed first. Outstanding items: ' . implode(', ', $missing)])
                ->with('error', 'Complete the onboarding first.');
        }

        DB::beginTransaction();

        try {
            $profile = $application->applicantAccount?->profile;
            $jobPosting = $application->jobPosting;
            $position = $jobPosting?->position;

            $departmentId = $position?->department_id
                ?: Department::where('name', $jobPosting?->department)->value('id');

            $employmentTypeId = $jobPosting?->employment_type_id
                ?: EmploymentType::where('is_active', true)->value('id');

            $employee = Employee::create([
                'employee_id' => Employee::generateEmployeeId(),
                'first_name' => $profile?->first_name ?: $application->first_name,
                'middle_name' => $profile?->middle_name ?: $application->middle_name,
                'last_name' => $profile?->last_name ?: $application->last_name,
                'email' => $profile?->email ?: $application->email ?: $application->applicantAccount?->email,
                'phone' => $profile?->phone ?: $application->phone,
                'department_id' => $departmentId,
                'position_id' => $position?->id,
                'employment_type_id' => $employmentTypeId,
                'applicant_account_id' => $application->applicant_account_id,
                'applicant_application_id' => $application->id,
                'hire_date' => $onboarding->start_date ?: now()->toDateString(),
                'status' => 'active',
                'created_by' => auth()->id() ?? $jobPosting?->created_by,
                'updated_by' => auth()->id() ?? $jobPosting?->updated_by,
            ]);

            $application->update([
                'status' => ApplicationStatus::Hired->value,
                'reviewed_at' => $application->reviewed_at ?: now(),
                'reviewed_by' => $application->reviewed_by ?: auth()->id(),
            ]);

            if ($jobPosting) {
                $jobPosting->increment('hired_count');
                $jobPosting->incrementFilled();
            }

            $onboarding->update([
                'status' => OnboardingRecord::STATUS_COMPLETED,
                'completed_at' => now(),
                'completed_by' => auth()->id(),
            ]);

            DB::commit();

            return redirect()->route('hrm.onboarding.status.index')
                ->with('success', 'Employee ' . $employee->employee_id . ' created and applicant marked as Hired.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Failed to create employee from onboarding', [
                'onboarding_id' => $onboarding->id,
                'application_id' => $application->id,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()
                ->withErrors(['employee' => 'Failed to create employee: ' . $e->getMessage()])
                ->with('error', 'Failed to create employee record.');
        }
    }

    // ============================================
    // HELPERS
    // ============================================

    protected function toListItem(ApplicantApplication $application, OnboardingRecord $onboarding): array
    {
        $jobPosting = $application->jobPosting;
        $position = $jobPosting?->position;
        $department = $jobPosting?->department ?: $position?->department?->name;

        return [
            'id' => $onboarding->id,
            'application_id' => $application->id,
            'name' => trim(($application->first_name ?? '') . ' ' . ($application->last_name ?? '')),
            'initials' => strtoupper(substr((string) $application->first_name, 0, 1)) . strtoupper(substr((string) $application->last_name, 0, 1)),
            'email' => $application->email,
            'phone' => $application->phone,
            'position' => $jobPosting?->title ?: $position?->name,
            'department' => $department,
            'application_status' => $application->status,
            'status' => $onboarding->status,
            'status_badge' => $onboarding->status_badge_class,
            'template_name' => $onboarding->template_label,
            'start_date' => $onboarding->start_date?->format('Y-m-d'),
            'expected_start_date' => $onboarding->expected_start_date?->format('Y-m-d'),
            'work_location' => $onboarding->work_location ?: $jobPosting?->work_location,
            'work_schedule' => $onboarding->work_schedule ?: $jobPosting?->work_schedule,
            'assigned_manager' => $onboarding->assigned_manager ?: $jobPosting?->hiring_manager,
            'progress' => $onboarding->progress,
            'created_at' => $application->created_at?->format('Y-m-d H:i:s'),
        ];
    }

    protected function toDetailItem(OnboardingRecord $onboarding, ApplicantApplication $application): array
    {
        $jobPosting = $application->jobPosting;
        $position = $jobPosting?->position;

        return [
            'id' => $onboarding->id,
            'application_id' => $application->id,
            'name' => trim(($application->first_name ?? '') . ' ' . ($application->last_name ?? '')),
            'email' => $application->email,
            'phone' => $application->phone,
            'position' => $jobPosting?->title ?: $position?->name,
            'department' => $jobPosting?->department ?: $position?->department?->name,
            'employment_type' => $jobPosting?->employmentType?->name ?? $jobPosting?->employment_type,
            'work_mode' => $jobPosting?->work_mode,
            'salary' => $jobPosting?->salary_max ? '₱' . number_format($jobPosting->salary_min, 2) . ' - ₱' . number_format($jobPosting->salary_max, 2) : null,
            'application_status' => $application->status,
            'status' => $onboarding->status,
            'status_badge' => $onboarding->status_badge_class,
            'template' => $onboarding->template_label,
            'template_code' => $onboarding->template_code,
            'template_id' => $onboarding->template_id,
            'start_date' => $onboarding->start_date?->format('Y-m-d'),
            'expected_start_date' => $onboarding->expected_start_date?->format('Y-m-d'),
            'expected_completion_date' => $onboarding->expected_completion_date?->format('Y-m-d'),
            'work_location' => $onboarding->work_location ?: $jobPosting?->work_location,
            'work_schedule' => $onboarding->work_schedule ?: $jobPosting?->work_schedule,
            'assigned_manager' => $onboarding->assigned_manager ?: $jobPosting?->hiring_manager,
            'completed_at' => $onboarding->completed_at?->format('Y-m-d H:i:s'),
        ];
    }

    protected function profilePayload(ApplicantApplication $application): ?array
    {
        $profile = $application->applicantAccount?->profile;
        if (!$profile) {
            return null;
        }

        return [
            'photo' => $profile->profile_photo_path ? asset('storage/' . $profile->profile_photo_path) : null,
            'full_name' => $profile->full_name ?? trim(($profile->first_name ?? '') . ' ' . ($profile->last_name ?? '')),
            'birth_date' => $profile->birth_date?->format('Y-m-d'),
            'gender' => $profile->gender,
            'civil_status' => $profile->civil_status,
            'email' => $profile->email,
            'phone' => $profile->phone,
            'address' => implode(', ', array_filter([
                $profile->street, $profile->barangay, $profile->city, $profile->province,
            ])),
            'zip_code' => $profile->zip_code,
            'education' => $profile->education_summary,
            'skills' => $profile->skills_list,
            'emergency_contact' => $profile->emergencyContact ? [
                'name' => $profile->emergencyContact->name,
                'relationship' => $profile->emergencyContact->relationship,
                'phone' => $profile->emergencyContact->phone,
            ] : null,
        ];
    }
}