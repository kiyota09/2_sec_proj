<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingRecord.php
// PURPOSE: Core onboarding record tied to an applicant application
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\applicant\ApplicantApplication;

class OnboardingRecord extends Model
{
    use SoftDeletes;

    protected $table = 'onboarding_records';

    public const STATUS_IN_PROGRESS = 'In Progress';
    public const STATUS_PENDING_REQUIREMENTS = 'Pending Requirements';
    public const STATUS_READY_TO_HIRE = 'Ready to Hire';
    public const STATUS_COMPLETED = 'Completed';

    public const STATUSES = [
        self::STATUS_IN_PROGRESS,
        self::STATUS_PENDING_REQUIREMENTS,
        self::STATUS_READY_TO_HIRE,
        self::STATUS_COMPLETED,
    ];

    protected $fillable = [
        'application_id',
        'status',
        'start_date',
        'expected_start_date',
        'template_id',
        'template_code',
        'template_name',
        'template_version',
        'expected_completion_date',
        'assigned_manager',
        'work_location',
        'work_schedule',
        'completed_at',
        'completed_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'expected_start_date' => 'date',
        'expected_completion_date' => 'date',
        'completed_at' => 'datetime',
        'template_version' => 'integer',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function application()
    {
        return $this->belongsTo(ApplicantApplication::class, 'application_id');
    }

    public function checklistItems()
    {
        return $this->hasMany(OnboardingChecklistItem::class, 'onboarding_id')->orderBy('order');
    }

    public function requirements()
    {
        return $this->hasMany(OnboardingRequirement::class, 'onboarding_id')->orderBy('order');
    }

    public function items()
    {
        return $this->hasMany(OnboardingItem::class, 'onboarding_id')->orderBy('sort_order');
    }

    public function template()
    {
        return $this->belongsTo(OnboardingTemplate::class, 'template_id');
    }

    public function activities()
    {
        return $this->hasMany(OnboardingActivity::class, 'onboarding_id');
    }

    public function notes()
    {
        return $this->hasMany(OnboardingNote::class, 'onboarding_id')->latest();
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            self::STATUS_IN_PROGRESS => 'bg-blue-50 text-blue-700 border-blue-200',
            self::STATUS_PENDING_REQUIREMENTS => 'bg-amber-50 text-amber-700 border-amber-200',
            self::STATUS_READY_TO_HIRE => 'bg-violet-50 text-violet-700 border-violet-200',
            self::STATUS_COMPLETED => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            default => 'bg-slate-50 text-slate-500 border-slate-200',
        };
    }

    public function getProgressAttribute()
    {
        return app(\App\Services\Onboarding\OnboardingService::class)->progress($this);
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED || !empty($this->completed_at);
    }

    public function getTemplateLabelAttribute(): string
    {
        if ($this->template_name) {
            return $this->template_name . ($this->template_version ? ' v' . $this->template_version : '');
        }
        return 'Legacy (no template)';
    }
}