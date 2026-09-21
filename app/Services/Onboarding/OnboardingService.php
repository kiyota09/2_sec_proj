<?php
// ============================================
// FILE LOCATION: app/Services/Onboarding/OnboardingService.php
// PURPOSE: Core onboarding logic — template resolution, snapshotting,
// derived status, progress, completion validation and finalization.
// ============================================

namespace App\Services\Onboarding;

use App\Enums\OnboardingActivityStatus;
use App\Enums\OnboardingInputType;
use App\Enums\OnboardingItemStatus;
use App\Enums\OnboardingCategory;
use App\Enums\OnboardingTemplateStatus;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\OnboardingActivity;
use App\Models\hrm\OnboardingItem;
use App\Models\hrm\OnboardingRecord;
use App\Models\hrm\OnboardingTemplate;
use App\Models\hrm\OnboardingTemplateActivity;
use App\Models\hrm\OnboardingTemplateItem;
use Illuminate\Support\Collection;

class OnboardingService
{
    /**
     * Ensure an onboarding record exists for the application and, when it
     * has no snapshot items yet, apply the resolved template. Safe to call
     * repeatedly — existing records with items are left untouched.
     */
    public function ensureForApplication(ApplicantApplication $application): OnboardingRecord
    {
        $onboarding = $application->onboarding;

        if (!$onboarding) {
            $onboarding = OnboardingRecord::create([
                'application_id' => $application->id,
                'status' => OnboardingRecord::STATUS_IN_PROGRESS,
            ]);
        }

        if ($onboarding->items()->count() === 0) {
            $template = $this->resolveTemplate($application);
            $this->snapshotTemplate($template, $onboarding);
        }

        return $onboarding;
    }

    /**
     * Pick the most specific active template for the application's posting.
     * Applicability rules (specific to general):
     *   Position + Dept + EmpType + WorkMode
     *   > Dept + EmpType + WorkMode
     *   > Dept + EmpType
     *   > EmpType
     *   > Default template.
     */
    public function resolveTemplate(ApplicantApplication $application): ?OnboardingTemplate
    {
        $posting = $application->jobPosting;
        if (!$posting) {
            return $this->defaultTemplate();
        }

        $position = $posting->position;
        $departmentId = $position?->department_id;
        $positionId = $position?->id;
        $employmentTypeId = $posting->employment_type_id;
        $workMode = $posting->work_mode;

        $candidates = OnboardingTemplate::query()
            ->usable()
            ->with(['position', 'department', 'employmentType'])
            ->get();

        $ranks = [
            // 4-field exact match
            fn ($t) => $t->position_id 
                && $t->department_id 
                && $t->employment_type_id 
                && $t->work_mode
                && $t->position_id == $positionId
                && $t->department_id == $departmentId
                && $t->employment_type_id == $employmentTypeId
                && $t->work_mode == $workMode ? 400 : 0,
            // Dept + EmpType + WorkMode
            fn ($t) => $t->department_id
                && $t->employment_type_id
                && $t->work_mode
                && $t->department_id == $departmentId
                && $t->employment_type_id == $employmentTypeId
                && $t->work_mode == $workMode ? 300 : 0,
            // Dept + EmpType
            fn ($t) => $t->department_id
                && $t->employment_type_id
                && $t->department_id == $departmentId
                && $t->employment_type_id == $employmentTypeId ? 200 : 0,
            // EmpType
            fn ($t) => $t->employment_type_id
                && $t->employment_type_id == $employmentTypeId ? 100 : 0,
        ];

        $best = null;
        $bestScore = 0;

        foreach ($candidates as $template) {
            foreach ($ranks as $rankFn) {
                $score = $rankFn($template);
                if ($score > $bestScore) {
                    $bestScore = $score;
                    $best = $template;
                }
            }
        }

        if ($best) {
            return $best;
        }

        return $this->defaultTemplate();
    }

    public function defaultTemplate(): ?OnboardingTemplate
    {
        return OnboardingTemplate::usable()
            ->where('is_default', true)
            ->orderByDesc('version')
            ->first()
            ?: OnboardingTemplate::usable()->orderBy('code')->first();
    }

    /**
     * Copy every active template item into a snapshot `onboarding_items`
     * row, every active activity definition into a Draft `onboarding_activities`
     * row and record the template on the onboarding record.
     */
    public function snapshotTemplate(?OnboardingTemplate $template, OnboardingRecord $onboarding): OnboardingRecord
    {
        if (!$template) {
            return $onboarding;
        }

        foreach ($template->activeItems()->get() as $templateItem) {
            OnboardingItem::create($this->snapshotItemAttributes($onboarding, $templateItem));
        }

        foreach ($template->activeActivityDefinitions()->get() as $definition) {
            OnboardingActivity::create($this->snapshotActivityAttributes($onboarding, $definition));
        }

        $onboarding->update([
            'template_id' => $template->id,
            'template_code' => $template->code,
            'template_name' => $template->name,
            'template_version' => $template->version,
        ]);

        $this->recomputeStatus($onboarding);

        return $onboarding->fresh();
    }

    protected function snapshotActivityAttributes(OnboardingRecord $onboarding, OnboardingTemplateActivity $definition): array
    {
        return [
            'onboarding_id' => $onboarding->id,
            'template_activity_id' => $definition->id,
            'type' => $definition->type,
            'title' => $definition->title,
            'description' => $definition->description,
            'method' => $definition->default_method,
            'is_required' => $definition->is_required,
            'applicant_visible' => $definition->applicant_visible,
            'attendance_required' => $definition->attendance_required,
            'must_complete_before_onboarding_completion' => $definition->must_complete_before_onboarding_completion,
            'status' => OnboardingActivityStatus::Draft->value,
            'attendance_status' => 'Pending',
        ];
    }

    protected function snapshotItemAttributes(OnboardingRecord $onboarding, OnboardingTemplateItem $templateItem): array
    {
        return [
            'onboarding_id' => $onboarding->id,
            'template_item_id' => $templateItem->id,
            'category' => $templateItem->category,
            'name' => $templateItem->name,
            'description' => $templateItem->description,
            'input_type' => $templateItem->input_type,
            'responsible_party' => $templateItem->responsible_party,
            'is_required' => $templateItem->is_required,
            'applicant_visible' => $templateItem->applicant_visible,
            'status' => OnboardingItemStatus::Pending->value,
            'due_date' => $this->computeDueDate($onboarding, $templateItem),
            'sort_order' => $templateItem->sort_order,
        ];
    }

    protected function computeDueDate(OnboardingRecord $onboarding, OnboardingTemplateItem $templateItem): ?string
    {
        $rule = $templateItem->due_rule_type;
        $value = $templateItem->due_rule_value;

        if ($rule === 'specific_date' && $value) {
            return $value;
        }

        if (($rule === 'days_after_start' || $rule === 'days_before_start') && $value !== null && $value !== '') {
            $base = $rule === 'days_after_start'
                ? ($onboarding->start_date ?? $onboarding->expected_start_date)
                : ($onboarding->expected_start_date ?? $onboarding->start_date);

            if ($base) {
                $days = (int) $value;
                $date = $base->copy()->addDays($rule === 'days_before_start' ? -$days : $days);
                return $date->toDateString();
            }
        }

        return null;
    }

    // ============================================
    // STATUS / PROGRESS / COMPLETION
    // ============================================

    /**
     * Recompute and persist the derived onboarding status based on the
     * unified item snapshot and mandatory activities.
     */
    public function recomputeStatus(OnboardingRecord $onboarding): string
    {
        if ($onboarding->isCompleted()) {
            return $onboarding->status;
        }

        $items = $onboarding->items()->get();
        $activities = $onboarding->activities()->get();

        $hasRejected = $items
            ->where('is_required', true)
            ->contains(fn ($item) => $item->status === OnboardingItemStatus::Rejected->value);

        $requiredItemsDone = $items
            ->where('is_required', true)
            ->every(fn ($item) => $item->isDone());

        $requiredActivities = $activities->filter(
                fn ($a) => $a->required || $a->must_complete_before_onboarding_completion
            );

        $requiredActivitiesDone = $requiredActivities
            ->every(fn ($a) => $a->status === OnboardingActivityStatus::Completed->value);

        if ($hasRejected) {
            $onboarding->status = OnboardingRecord::STATUS_PENDING_REQUIREMENTS;
        } elseif ($requiredItemsDone && $requiredActivitiesDone) {
            $onboarding->status = OnboardingRecord::STATUS_READY_TO_HIRE;
        } else {
            $onboarding->status = OnboardingRecord::STATUS_IN_PROGRESS;
        }

        $onboarding->save();

        return $onboarding->status;
    }

    /**
     * Progress percentage across REQUIRED items only (optional items and
     * activities are excluded). Applicant-facing items count when
     * Verified/Completed; HR task items count when Completed.
     */
    public function progress(OnboardingRecord $onboarding): int
    {
        $items = $onboarding->items()->get();
        $required = $items->where('is_required', true);
        $total = $required->count();

        if ($total === 0) {
            return $onboarding->isCompleted() ? 100 : 0;
        }

        $done = $required->filter(fn ($item) => $item->isDone())->count();

        return (int) round($done / $total * 100);
    }

    /**
     * Whether the onboarding may be completed: every required item done AND
     * every required activity completed. Returns [bool, array].
     */
    public function canComplete(OnboardingRecord $onboarding): array
    {
        $missing = [];

        foreach ($onboarding->items()->where('is_required', true)->get() as $item) {
            if (!$item->isDone()) {
                $missing[] = $item->name;
            }
        }

        foreach ($onboarding->activities()->get() as $activity) {
            if (($activity->required || $activity->must_complete_before_onboarding_completion)
                && $activity->status !== OnboardingActivityStatus::Completed->value) {
                $missing[] = 'Activity: ' . $activity->title;
            }
        }

        return [count($missing) === 0, $missing];
    }

    /**
     * Final-review readiness summary: counts of required items and mandatory
     * activities already completed, plus any blocked/rejected items. Used by
     * the HRM detail page's "Final Review" block.
     */
    public function readiness(OnboardingRecord $onboarding): array
    {
        $items = $onboarding->items()->get();
        $activities = $onboarding->activities()->get();

        $requiredItems = $items->where('is_required', true);
        $requiredActivities = $activities->filter(
            fn ($a) => $a->required || $a->must_complete_before_onboarding_completion
        );

        return [
            'required_items_done' => $requiredItems->filter(fn ($item) => $item->isDone())->count(),
            'required_items_total' => $requiredItems->count(),
            'required_activities_done' => $requiredActivities->filter(fn ($a) => $a->status === OnboardingActivityStatus::Completed->value)->count(),
            'required_activities_total' => $requiredActivities->count(),
            'rejected_items' => $requiredItems->where('status', OnboardingItemStatus::Rejected->value)->count(),
            'blocked_items' => $items->where('status', OnboardingItemStatus::Blocked->value)->count(),
            'ready' => $this->canComplete($onboarding)[0],
            'completed' => $onboarding->isCompleted(),
        ];
    }

    /**
     * Mark the onboarding as Completed (requires everything done).
     */
    public function markCompleted(OnboardingRecord $onboarding, ?int $userId = null): bool
    {
        [$canComplete, $missing] = $this->canComplete($onboarding);

        if (!$canComplete) {
            return false;
        }

        $onboarding->status = OnboardingRecord::STATUS_COMPLETED;
        $onboarding->completed_at = now();
        $onboarding->completed_by = $userId;
        $onboarding->save();

        return true;
    }

    /**
     * Section aggregates used by the HRM detail page.
     */
    public function sections(OnboardingRecord $onboarding): array
    {
        $groups = [];

        $order = [
            OnboardingCategory::ApplicantRequirements->value => 0,
            OnboardingCategory::HRProcessing->value => 1,
            OnboardingCategory::CompanyPreparation->value => 2,
        ];

        $items = $onboarding->items()->with('latestSubmission')->get();

        foreach ($items as $item) {
            $groups[$item->category][] = $this->itemPayload($item);
        }

        uksort($groups, fn ($a, $b) => ($order[$a] ?? 99) <=> ($order[$b] ?? 99));

        return $groups;
    }

    public function itemPayload(OnboardingItem $item): array
    {
        $latest = $item->latestSubmission;

        return [
            'id' => $item->id,
            'template_item_id' => $item->template_item_id,
            'category' => $item->category,
            'name' => $item->name,
            'description' => $item->description,
            'input_type' => $item->input_type,
            'is_task' => $item->is_task,
            'responsible_party' => $item->responsible_party,
            'is_required' => $item->is_required,
            'applicant_visible' => $item->applicant_visible,
            'status' => $item->status,
            'status_badge' => $item->status_badge_class,
            'due_date' => $item->due_date?->format('Y-m-d'),
            'submitted_at' => $item->submitted_at?->format('Y-m-d H:i:s'),
            'reviewed_at' => $item->reviewed_at?->format('Y-m-d H:i:s'),
            'completed_at' => $item->completed_at?->format('Y-m-d H:i:s'),
            'rejection_reason' => $item->rejection_reason,
            'latest_submission' => $latest ? $this->submissionPayload($latest) : null,
            'submissions' => $item->submissions->take(5)->map(fn ($s) => $this->submissionPayload($s))->values(),
        ];
    }

    public function submissionPayload($submission): array
    {
        return [
            'id' => $submission->id,
            'status' => $submission->status,
            'file_url' => $submission->file_url,
            'original_name' => $submission->original_name,
            'value' => $submission->value,
            'notes' => $submission->notes,
            'rejection_reason' => $submission->rejection_reason,
            'reviewed_at' => $submission->reviewed_at?->format('Y-m-d H:i:s'),
            'submitted_at' => $submission->submitted_at?->format('Y-m-d H:i:s'),
        ];
    }

    public function activityPayload(OnboardingActivity $activity): array
    {
        return [
            'id' => $activity->id,
            'onboarding_item_id' => $activity->onboarding_item_id,
            'template_activity_id' => $activity->template_activity_id,
            'title' => $activity->title,
            'description' => $activity->description,
            'type' => $activity->type,
            'schedule_date' => $activity->schedule_date?->format('Y-m-d'),
            'start_time' => $activity->start_time,
            'end_time' => $activity->end_time,
            'method' => $activity->method,
            'location' => $activity->location,
            'meeting_link' => $activity->meeting_link,
            'facilitator' => $activity->facilitator,
            'organizer' => $activity->organizer,
            'is_required' => $activity->required,
            'applicant_visible' => $activity->applicant_visible,
            'attendance_required' => $activity->attendance_required,
            'must_complete_before_onboarding_completion' => $activity->must_complete_before_onboarding_completion,
            'timezone' => $activity->timezone,
            'notes' => $activity->notes,
            'attendance_status' => $activity->attendance_status,
            'status' => $activity->status,
            'status_badge' => $activity->status_badge_class,
            'completion_notes' => $activity->completion_notes,
            'completed_at' => $activity->completed_at?->format('Y-m-d H:i:s'),
        ];
    }
}