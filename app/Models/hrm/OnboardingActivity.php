<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingActivity.php
// PURPOSE: Scheduled onboarding / orientation / training activity.
// Has its own lifecycle and optionally links to an onboarding item.
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OnboardingActivity extends Model
{
    use SoftDeletes;

    protected $table = 'onboarding_activities';

    public const STATUS_DRAFT = 'Draft';
    public const STATUS_SCHEDULED = 'Scheduled';
    public const STATUS_IN_PROGRESS = 'In Progress';
    public const STATUS_COMPLETED = 'Completed';
    public const STATUS_CANCELLED = 'Cancelled';
    public const STATUS_RESCHEDULED = 'Rescheduled';
    public const STATUS_NO_SHOW = 'No Show';

    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_SCHEDULED,
        self::STATUS_IN_PROGRESS,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
        self::STATUS_RESCHEDULED,
        self::STATUS_NO_SHOW,
    ];

    protected $fillable = [
        'onboarding_id',
        'onboarding_item_id',
        'template_activity_id',
        'title',
        'description',
        'type',
        'schedule_date',
        'start_time',
        'end_time',
        'method',
        'location',
        'meeting_link',
        'facilitator',
        'organizer',
        'is_mandatory',
        'is_required',
        'applicant_visible',
        'attendance_required',
        'must_complete_before_onboarding_completion',
        'attendance_status',
        'status',
        'timezone',
        'notes',
        'completion_notes',
        'completed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_mandatory' => 'boolean',
        'is_required' => 'boolean',
        'applicant_visible' => 'boolean',
        'attendance_required' => 'boolean',
        'must_complete_before_onboarding_completion' => 'boolean',
        'schedule_date' => 'date',
        'completed_at' => 'datetime',
        'notes' => 'array',
    ];

    public function onboarding()
    {
        return $this->belongsTo(OnboardingRecord::class, 'onboarding_id');
    }

    public function item()
    {
        return $this->belongsTo(OnboardingItem::class, 'onboarding_item_id');
    }

    public function templateActivity()
    {
        return $this->belongsTo(OnboardingTemplateActivity::class, 'template_activity_id');
    }

    public function isDone(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }

    public function getRequiredAttribute(): bool
    {
        return (bool) ($this->is_required ?? $this->is_mandatory);
    }

    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            self::STATUS_SCHEDULED => 'bg-blue-50 text-blue-600 border-blue-200',
            self::STATUS_IN_PROGRESS => 'bg-amber-50 text-amber-700 border-amber-200',
            self::STATUS_COMPLETED => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            self::STATUS_CANCELLED, self::STATUS_NO_SHOW => 'bg-rose-50 text-rose-600 border-rose-200',
            self::STATUS_RESCHEDULED => 'bg-violet-50 text-violet-700 border-violet-200',
            default => 'bg-slate-50 text-slate-500 border-slate-200',
        };
    }
}