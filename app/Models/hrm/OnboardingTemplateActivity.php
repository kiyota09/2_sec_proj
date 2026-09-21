<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingTemplateActivity.php
// PURPOSE: Reusable activity definition stored on an onboarding template.
// Snapshot into onboarding_activities when an onboarding instance is created.
// ============================================

namespace App\Models\hrm;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OnboardingTemplateActivity extends Model
{
    use SoftDeletes;

    protected $table = 'onboarding_template_activities';

    protected $fillable = [
        'template_id',
        'type',
        'title',
        'description',
        'default_method',
        'default_duration_minutes',
        'is_required',
        'applicant_visible',
        'attendance_required',
        'must_complete_before_onboarding_completion',
        'sort_order',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'applicant_visible' => 'boolean',
        'attendance_required' => 'boolean',
        'must_complete_before_onboarding_completion' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'default_duration_minutes' => 'integer',
    ];

    public function template()
    {
        return $this->belongsTo(OnboardingTemplate::class, 'template_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getRequiredAttribute(): bool
    {
        return (bool) $this->is_required;
    }
}