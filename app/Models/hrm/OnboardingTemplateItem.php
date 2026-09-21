<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingTemplateItem.php
// PURPOSE: Single item definition within an onboarding template.
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;

class OnboardingTemplateItem extends Model
{
    protected $table = 'onboarding_template_items';

    protected $fillable = [
        'template_id',
        'category',
        'name',
        'description',
        'input_type',
        'responsible_party',
        'is_required',
        'applicant_visible',
        'due_rule_type',
        'due_rule_value',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'applicant_visible' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function template()
    {
        return $this->belongsTo(OnboardingTemplate::class, 'template_id');
    }
}