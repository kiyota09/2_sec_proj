<?php
// ============================================
// FILE LOCATION: app/Http/Controllers/hrm/OnboardingTemplateController.php
// PURPOSE: HRM Onboarding Template Manager — list, build, duplicate,
// activate/inactivate/archive templates and manage their items and
// reusable activity definitions.
// ============================================

namespace App\Http\Controllers\hrm;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hrm\OnboardingTemplate\ReorderItemsRequest;
use App\Http\Requests\Hrm\OnboardingTemplate\StoreOnboardingTemplateRequest;
use App\Http\Requests\Hrm\OnboardingTemplate\StoreTemplateActivityRequest;
use App\Http\Requests\Hrm\OnboardingTemplate\StoreTemplateItemRequest;
use App\Http\Requests\Hrm\OnboardingTemplate\UpdateOnboardingTemplateRequest;
use App\Http\Requests\Hrm\OnboardingTemplate\UpdateTemplateActivityRequest;
use App\Http\Requests\Hrm\OnboardingTemplate\UpdateTemplateItemRequest;
use App\Models\hrm\OnboardingTemplate;
use App\Models\hrm\OnboardingTemplateActivity;
use App\Models\hrm\OnboardingTemplateItem;
use App\Services\Onboarding\OnboardingTemplateService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OnboardingTemplateController extends Controller
{
    public function __construct(protected OnboardingTemplateService $service)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', OnboardingTemplate::class);

        $filters = [
            'status' => $request->query('status'),
            'search' => trim((string) $request->query('search', '')),
        ];

        return Inertia::render('Dashboard/HRM/OnboardingTemplates', [
            'templates' => $this->service->index($filters)
                ->map(fn ($t) => $this->payload($t)),
            'filters' => $filters,
            'options' => $this->service->optionPayload(),
        ]);
    }

    public function show(OnboardingTemplate $template)
    {
        $this->authorize('view', $template);

        $template->load(['items', 'activityDefinitions', 'department', 'position', 'employmentType', 'creator']);

        return Inertia::render('Dashboard/HRM/OnboardingTemplateBuilder', [
            'template' => $this->payload($template, true),
            'inputTypes' => \App\Enums\OnboardingInputType::values(),
            'categories' => \App\Enums\OnboardingCategory::values(),
            'responsibleParties' => \App\Enums\OnboardingResponsibleParty::values(),
            'activityTypes' => \App\Enums\OnboardingActivityType::values(),
            'activityMethods' => \App\Enums\OnboardingActivityMethod::values(),
            'options' => $this->service->optionPayload(),
        ]);
    }

    public function store(StoreOnboardingTemplateRequest $request)
    {
        $validated = $request->validated();

        // Only one default template allowed.
        if (!empty($validated['is_default'])) {
            OnboardingTemplate::where('is_default', true)->update(['is_default' => false]);
        }

        $template = $this->service->store($validated);

        return redirect()->route('hrm.onboarding.templates.show', $template->id)
            ->with('success', 'Template created. Add items to define its onboarding steps.');
    }

    public function update(UpdateOnboardingTemplateRequest $request, OnboardingTemplate $template)
    {
        $validated = $request->validated();

        if (!empty($validated['is_default']) && !$template->is_default) {
            OnboardingTemplate::where('is_default', true)
                ->where('id', '!=', $template->id)
                ->update(['is_default' => false]);
        }

        $this->service->update($template, $validated);

        return redirect()->back()->with('success', 'Template updated.');
    }

    public function duplicate(OnboardingTemplate $template)
    {
        $this->authorize('duplicate', $template);

        $copy = $this->service->duplicate($template);

        return redirect()->route('hrm.onboarding.templates.show', $copy->id)
            ->with('success', 'Template duplicated.');
    }

    public function setStatus(Request $request, OnboardingTemplate $template)
    {
        $validated = $request->validate([
            'status' => 'required|in:Active,Inactive,Archived',
        ]);

        if ($validated['status'] === 'Active' && $template->items()->count() === 0) {
            return redirect()->back()
                ->withErrors(['template' => 'This template cannot be activated because it has no onboarding items. Add at least one item first.'])
                ->with('error', 'Template cannot be activated — it is empty.');
        }

        $this->service->setStatus($template, $validated['status']);

        return redirect()->back()->with('success', 'Template marked as ' . $validated['status'] . '.');
    }

    public function destroy(Request $request, OnboardingTemplate $template)
    {
        $this->authorize('delete', $template);

        if (!$this->service->canDelete($template)) {
            return redirect()->back()
                ->withErrors(['template' => 'This template can only be archived because onboarding records already use it.'])
                ->with('error', 'Template cannot be deleted.');
        }

        $template->delete();

        return redirect()->route('hrm.onboarding.templates.index')
            ->with('success', 'Template deleted.');
    }

    // ============================================
    // TEMPLATE ITEMS
    // ============================================

    public function storeItem(StoreTemplateItemRequest $request, OnboardingTemplate $template)
    {
        $this->service->addItem($template, $request->validated());

        return redirect()->back()->with('success', 'Item added to template.');
    }

    public function updateItem(UpdateTemplateItemRequest $request, OnboardingTemplate $template, OnboardingTemplateItem $item)
    {
        abort_if($item->template_id !== $template->id, 404, 'Item not found.');

        $this->service->updateItem($item, $request->validated());

        return redirect()->back()->with('success', 'Item updated.');
    }

    public function destroyItem(OnboardingTemplate $template, OnboardingTemplateItem $item)
    {
        $this->authorize('update', $template);
        abort_if($item->template_id !== $template->id, 404, 'Item not found.');

        $this->service->removeItem($item);

        return redirect()->back()->with('success', 'Item removed.');
    }

    public function reorder(ReorderItemsRequest $request, OnboardingTemplate $template)
    {
        $this->service->reorder($template, $request->validated()['ordered_ids']);

        return redirect()->back()->with('success', 'Order saved.');
    }

    // ============================================
    // TEMPLATE ACTIVITY DEFINITIONS
    // ============================================

    public function storeActivity(StoreTemplateActivityRequest $request, OnboardingTemplate $template)
    {
        $this->service->addActivity($template, $request->validated());

        return redirect()->back()->with('success', 'Activity definition added.');
    }

    public function updateActivity(UpdateTemplateActivityRequest $request, OnboardingTemplate $template, OnboardingTemplateActivity $activity)
    {
        abort_if($activity->template_id !== $template->id, 404, 'Activity definition not found.');

        $this->service->updateActivity($activity, $request->validated());

        return redirect()->back()->with('success', 'Activity definition updated.');
    }

    public function destroyActivity(OnboardingTemplate $template, OnboardingTemplateActivity $activity)
    {
        $this->authorize('update', $template);
        abort_if($activity->template_id !== $template->id, 404, 'Activity definition not found.');

        $this->service->removeActivity($activity);

        return redirect()->back()->with('success', 'Activity definition removed.');
    }

    public function reorderActivities(ReorderItemsRequest $request, OnboardingTemplate $template)
    {
        $this->service->reorderActivities($template, $request->validated()['ordered_ids']);

        return redirect()->back()->with('success', 'Activity order saved.');
    }

    protected function payload(OnboardingTemplate $template, bool $withItems = false): array
    {
        $data = [
            'id' => $template->id,
            'code' => $template->code,
            'name' => $template->name,
            'description' => $template->description,
            'status' => $template->status,
            'status_badge' => $template->status_badge_class,
            'department_id' => $template->department_id,
            'position_id' => $template->position_id,
            'employment_type_id' => $template->employment_type_id,
            'work_mode' => $template->work_mode,
            'is_default' => $template->is_default,
            'version' => $template->version,
            'applicability' => $template->applicability_summary,
            'item_count' => $template->items_count ?? $template->items()->count(),
            'activity_count' => $template->activity_definitions_count ?? $template->activityDefinitions()->count(),
            'active_uses' => $template->onboardings()->count(),
            'created_by' => $template->creator?->name,
            'created_at' => $template->created_at?->format('Y-m-d'),
        ];

        if ($template->relationLoaded('department')) {
            $data['department'] = $template->department?->name;
        }
        if ($template->relationLoaded('position')) {
            $data['position'] = $template->position?->name;
        }
        if ($template->relationLoaded('employmentType')) {
            $data['employment_type'] = $template->employmentType?->name;
        }

        if ($withItems) {
            $groups = [];
            $order = ['Applicant Requirements' => 0, 'HR Processing' => 1, 'Company Preparation' => 2];
            foreach ($template->items as $item) {
                $groups[$item->category][] = [
                    'id' => $item->id,
                    'name' => $item->name,
                    'description' => $item->description,
                    'input_type' => $item->input_type,
                    'responsible_party' => $item->responsible_party,
                    'is_required' => $item->is_required,
                    'applicant_visible' => $item->applicant_visible,
                    'due_rule_type' => $item->due_rule_type,
                    'due_rule_value' => $item->due_rule_value,
                    'sort_order' => $item->sort_order,
                    'is_active' => $item->is_active,
                ];
            }
            uksort($groups, fn ($a, $b) => ($order[$a] ?? 99) <=> ($order[$b] ?? 99));
            $data['item_groups'] = $groups;

            $data['activity_definitions'] = $template->activityDefinitions->map(fn ($a) => [
                'id' => $a->id,
                'type' => $a->type,
                'title' => $a->title,
                'description' => $a->description,
                'default_method' => $a->default_method,
                'default_duration_minutes' => $a->default_duration_minutes,
                'is_required' => $a->is_required,
                'applicant_visible' => $a->applicant_visible,
                'attendance_required' => $a->attendance_required,
                'must_complete_before_onboarding_completion' => $a->must_complete_before_onboarding_completion,
                'sort_order' => $a->sort_order,
                'is_active' => $a->is_active,
            ])->sortBy('sort_order')->values();
        }

        return $data;
    }
}