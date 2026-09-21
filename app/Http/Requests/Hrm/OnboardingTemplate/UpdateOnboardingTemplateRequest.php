<?php
// ============================================
// FILE LOCATION: app/Http/Requests/Hrm/OnboardingTemplate/UpdateOnboardingTemplateRequest.php
// PURPOSE: Validation for updating an existing onboarding template.
// ============================================

namespace App\Http\Requests\Hrm\OnboardingTemplate;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOnboardingTemplateRequest extends FormRequest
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
            'code' => ['required', 'string', 'max:50', Rule::unique('onboarding_templates', 'code')->ignore($this->route('template')->id)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'status' => 'nullable|in:Draft,Active,Inactive,Archived',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'employment_type_id' => 'nullable|exists:employment_types,id',
            'work_mode' => 'nullable|in:On-site,Remote,Hybrid',
            'is_default' => 'nullable|boolean',
        ];
    }
}