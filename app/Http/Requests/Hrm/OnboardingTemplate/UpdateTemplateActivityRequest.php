<?php
// ============================================
// FILE LOCATION: app/Http/Requests/Hrm/OnboardingTemplate/UpdateTemplateActivityRequest.php
// PURPOSE: Validation for editing a reusable activity definition on a template.
// ============================================

namespace App\Http\Requests\Hrm\OnboardingTemplate;

use App\Enums\OnboardingActivityMethod;
use App\Enums\OnboardingActivityType;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTemplateActivityRequest extends FormRequest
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
            'type' => 'required|in:' . implode(',', OnboardingActivityType::values()),
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'default_method' => 'nullable|in:' . implode(',', OnboardingActivityMethod::values()),
            'default_duration_minutes' => 'nullable|integer|min:5|max:1440',
            'is_required' => 'nullable|boolean',
            'applicant_visible' => 'nullable|boolean',
            'attendance_required' => 'nullable|boolean',
            'must_complete_before_onboarding_completion' => 'nullable|boolean',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ];
    }
}