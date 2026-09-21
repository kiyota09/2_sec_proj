<?php
// ============================================
// FILE LOCATION: app/Services/Onboarding/OnboardingTemplateService.php
// PURPOSE: Management of onboarding templates + template items, including
// duplicate, applicability filtering and item reordering.
// ============================================

namespace App\Services\Onboarding;

use App\Enums\OnboardingTemplateStatus;
use App\Models\hrm\Department;
use App\Models\hrm\EmploymentType;
use App\Models\hrm\OnboardingTemplate;
use App\Models\hrm\OnboardingTemplateActivity;
use App\Models\hrm\OnboardingTemplateItem;
use App\Models\hrm\Position;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OnboardingTemplateService
{
    public function index(array $filters = []): Collection
    {
        $query = OnboardingTemplate::query()
            ->with(['items', 'department', 'position', 'employmentType'])
            ->withCount('activityDefinitions');

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                    ->orWhere('code', 'like', '%' . $filters['search'] . '%');
            });
        }

        return $query->orderBy('is_default', 'desc')
            ->orderBy('code')
            ->get();
    }

    public function store(array $data): OnboardingTemplate
    {
        $data['code'] = trim($data['code'] ?? '') ?: $this->generateCode();
        $data['version'] = 1;
        $data['created_by'] = auth()->id();
        $data['updated_by'] = auth()->id();

        return OnboardingTemplate::create($data);
    }

    public function update(OnboardingTemplate $template, array $data): OnboardingTemplate
    {
        $data['updated_by'] = auth()->id();

        if ($this->hasSignificantChange($template, $data)) {
            $data['version'] = $template->version + 1;
        }

        $template->update($data);

        return $template->fresh();
    }

    /**
     * Detect meaningful definition changes (core header and applicability
     * fields). Status changes are handled by setStatus() and never bump the
     * version.
     */
    protected function hasSignificantChange(OnboardingTemplate $template, array $data): bool
    {
        $fields = ['code', 'name', 'description', 'department_id', 'position_id', 'employment_type_id', 'work_mode', 'is_default'];

        foreach ($fields as $field) {
            if (!array_key_exists($field, $data)) {
                continue;
            }

            if ($this->scalar($template->{$field}) !== $this->scalar($data[$field])) {
                return true;
            }
        }

        return false;
    }

    protected function scalar($value): string
    {
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if ($value === null || $value === '') {
            return '';
        }

        return (string) $value;
    }

    protected function bumpVersion(OnboardingTemplate $template, int $by = 1): void
    {
        $template->increment('version', $by);
    }

    public function duplicate(OnboardingTemplate $template): OnboardingTemplate
    {
        return DB::transaction(function () use ($template) {
            $copy = $template->replicate();
            $copy->code = $this->generateCode($template->code);
            $copy->name = $template->name . ' (Copy)';
            $copy->status = 'Draft';
            $copy->is_default = false;
            $copy->version = 1;
            $copy->created_by = auth()->id();
            $copy->updated_by = auth()->id();
            $copy->save();

            foreach ($template->activeItems()->get() as $item) {
                $copy->items()->create($item->only([
                    'category', 'name', 'description', 'input_type', 'responsible_party',
                    'is_required', 'applicant_visible', 'due_rule_type', 'due_rule_value',
                    'sort_order', 'is_active',
                ]));
            }

            foreach ($template->activeActivityDefinitions()->get() as $activity) {
                $copy->activityDefinitions()->create($activity->only([
                    'type', 'title', 'description', 'default_method', 'default_duration_minutes',
                    'is_required', 'applicant_visible', 'attendance_required',
                    'must_complete_before_onboarding_completion', 'sort_order', 'is_active',
                ]));
            }

            return $copy;
        });
    }

    public function setStatus(OnboardingTemplate $template, string $status): void
    {
        $data = [
            'status' => $status,
            'updated_by' => auth()->id(),
        ];

        // A template that is no longer Active cannot be the default — clear
        // the flag so a usable (Active) template becomes the resolver default
        // again and the card on the list page shows the correct action.
        if ($status !== OnboardingTemplateStatus::Active->value && $template->is_default) {
            $data['is_default'] = false;
        }

        $template->update($data);
    }

    public function canDelete(OnboardingTemplate $template): bool
    {
        return $template->onboardings()->count() === 0;
    }

    public function addItem(OnboardingTemplate $template, array $data): OnboardingTemplateItem
    {
        return DB::transaction(function () use ($template, $data) {
            $data['sort_order'] = (int) ($template->items()->max('sort_order') ?? 0) + 1;

            $item = $template->items()->create($data);
            $this->bumpVersion($template);

            return $item;
        });
    }

    public function updateItem(OnboardingTemplateItem $item, array $data): OnboardingTemplateItem
    {
        return DB::transaction(function () use ($item, $data) {
            $item->update($data);
            $this->bumpVersion($item->template);

            return $item->fresh();
        });
    }

    public function removeItem(OnboardingTemplateItem $item): void
    {
        DB::transaction(function () use ($item) {
            $template = $item->template;
            $item->delete();
            $this->bumpVersion($template);
        });
    }

    public function reorder(OnboardingTemplate $template, array $orderedIds): void
    {
        DB::transaction(function () use ($template, $orderedIds) {
            foreach ($orderedIds as $position => $id) {
                OnboardingTemplateItem::where('template_id', $template->id)
                    ->where('id', $id)
                    ->update(['sort_order' => $position]);
            }

            $this->bumpVersion($template);
        });
    }

    // ============================================
    // TEMPLATE ACTIVITY DEFINITIONS
    // ============================================

    public function addActivity(OnboardingTemplate $template, array $data): OnboardingTemplateActivity
    {
        return DB::transaction(function () use ($template, $data) {
            $data['sort_order'] = (int) ($template->activityDefinitions()->max('sort_order') ?? -1) + 1;
            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();

            $activity = $template->activityDefinitions()->create($data);
            $this->bumpVersion($template);

            return $activity;
        });
    }

    public function updateActivity(OnboardingTemplateActivity $activity, array $data): OnboardingTemplateActivity
    {
        return DB::transaction(function () use ($activity, $data) {
            $activity->update($data);
            $this->bumpVersion($activity->template);

            return $activity->fresh();
        });
    }

    public function removeActivity(OnboardingTemplateActivity $activity): void
    {
        DB::transaction(function () use ($activity) {
            $template = $activity->template;
            $activity->delete();
            $this->bumpVersion($template);
        });
    }

    public function reorderActivities(OnboardingTemplate $template, array $orderedIds): void
    {
        DB::transaction(function () use ($template, $orderedIds) {
            foreach ($orderedIds as $position => $id) {
                OnboardingTemplateActivity::where('template_id', $template->id)
                    ->where('id', $id)
                    ->update(['sort_order' => $position]);
            }

            $this->bumpVersion($template);
        });
    }

    public function generateCode(string $prefix = 'TMP'): string
    {
        $code = str($prefix)->upper()->toString();
        $base = $code . '-' . now()->format('Y') . '-';
        $seq = OnboardingTemplate::withTrashed()->count() + 1;

        while (OnboardingTemplate::withTrashed()->where('code', $base . str_pad($seq, 3, '0', STR_PAD_LEFT))->exists()) {
            $seq++;
        }

        return $base . str_pad($seq, 3, '0', STR_PAD_LEFT);
    }

    public function optionPayload(): array
    {
        return [
            'departments' => Department::query()->orderBy('name')->get(['id', 'name']),
            'positions' => Position::query()->orderBy('name')->get(['id', 'name', 'department_id']),
            'employment_types' => EmploymentType::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            'work_modes' => ['On-site', 'Remote', 'Hybrid'],
        ];
    }
}