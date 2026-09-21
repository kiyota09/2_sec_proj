<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingTemplate.php
// PURPOSE: Reusable onboarding template with applicability rules.
// ============================================

namespace App\Models\hrm;

use App\Enums\OnboardingTemplateStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OnboardingTemplate extends Model
{
    use SoftDeletes;

    protected $table = 'onboarding_templates';

    protected $fillable = [
        'code',
        'name',
        'description',
        'status',
        'department_id',
        'position_id',
        'employment_type_id',
        'work_mode',
        'is_default',
        'version',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_default' => 'boolean',
        'version' => 'integer',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function items()
    {
        return $this->hasMany(OnboardingTemplateItem::class, 'template_id')->orderBy('sort_order');
    }

    public function activeItems()
    {
        return $this->hasMany(OnboardingTemplateItem::class, 'template_id')
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function activityDefinitions()
    {
        return $this->hasMany(OnboardingTemplateActivity::class, 'template_id')
            ->orderBy('sort_order');
    }

    public function activeActivityDefinitions()
    {
        return $this->hasMany(OnboardingTemplateActivity::class, 'template_id')
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function employmentType()
    {
        return $this->belongsTo(EmploymentType::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function onboardings()
    {
        return $this->hasMany(OnboardingRecord::class, 'template_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopeUsable($query)
    {
        return $query->where('status', OnboardingTemplateStatus::Active->value)
            ->whereNull('deleted_at');
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'Active' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Inactive' => 'bg-slate-50 text-slate-500 border-slate-200',
            'Archived' => 'bg-slate-100 text-slate-400 border-slate-200',
            default => 'bg-amber-50 text-amber-700 border-amber-200',
        };
    }

    public function getApplicabilitySummaryAttribute(): string
    {
        $parts = [];
        if ($this->position) {
            $parts[] = 'Position: ' . $this->position->name;
        }
        if ($this->department) {
            $parts[] = 'Dept: ' . $this->department->name;
        }
        if ($this->employmentType) {
            $parts[] = 'EmpType: ' . $this->employmentType->name;
        }
        if ($this->work_mode) {
            $parts[] = 'Work Mode: ' . $this->work_mode;
        }
        if (empty($parts)) {
            return 'Default (no restrictions)';
        }

        return implode(' · ', $parts);
    }

    public function isUseable(): bool
    {
        return $this->status === OnboardingTemplateStatus::Active->value;
    }
}