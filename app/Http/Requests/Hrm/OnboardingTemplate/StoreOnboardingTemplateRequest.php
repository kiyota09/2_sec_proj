<?php
// ============================================
// FILE LOCATION: app/Http/Requests/Hrm/OnboardingTemplate/StoreOnboardingTemplateRequest.php
// PURPOSE: Validation for creating a new onboarding template.
// ============================================

namespace App\Http\Requests\Hrm\OnboardingTemplate;

use Illuminate\Foundation\Http\FormRequest;

class StoreOnboardingTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        // HRM routes currently run without auth middleware, so a guest (null
        // user) must not throw. Authenticated users still go through the policy.
        return !$this->user() || $this->user()->can('create', \App\Models\hrm\OnboardingTemplate::class);
    }

    public function rules(): array
    {
        return [
            'code' => 'nullable|string|max:50',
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