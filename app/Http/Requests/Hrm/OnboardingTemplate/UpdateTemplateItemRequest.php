<?php
// ============================================
// FILE LOCATION: app/Http/Requests/Hrm/OnboardingTemplate/UpdateTemplateItemRequest.php
// PURPOSE: Validation for editing an onboarding step/item on a template.
// ============================================

namespace App\Http\Requests\Hrm\OnboardingTemplate;

use App\Enums\OnboardingCategory;
use App\Enums\OnboardingInputType;
use App\Enums\OnboardingResponsibleParty;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTemplateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        // HRM routes currently run without auth middleware, so a guest (null
        // user) must not throw. Authenticated users still go through the policy.
        return !$this->user() || $this->user()->can('update', $this->route('template'));
    }

    public function rules(): array
    {
        return [
            'category' => 'required|in:' . implode(',', OnboardingCategory::values()),
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'input_type' => 'required|in:' . implode(',', OnboardingInputType::values()),
            'responsible_party' => 'required|in:' . implode(',', OnboardingResponsibleParty::values()),
            'is_required' => 'nullable|boolean',
            'applicant_visible' => 'nullable|boolean',
            'due_rule_type' => 'nullable|in:none,specific_date,days_after_start,days_before_start',
            'due_rule_value' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];
    }
}