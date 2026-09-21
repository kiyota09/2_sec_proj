<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingItem.php
// PURPOSE: Snapshot of a single onboarding item for a specific onboarding
// record. Replaces the legacy checklist-item / requirement split.
// ============================================

namespace App\Models\hrm;

use App\Enums\OnboardingItemStatus;
use Illuminate\Database\Eloquent\Model;

class OnboardingItem extends Model
{
    protected $table = 'onboarding_items';

    protected $fillable = [
        'onboarding_id',
        'template_item_id',
        'category',
        'name',
        'description',
        'input_type',
        'responsible_party',
        'is_required',
        'applicant_visible',
        'status',
        'due_date',
        'submitted_at',
        'reviewed_at',
        'completed_at',
        'completed_by',
        'rejection_reason',
        'sort_order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'applicant_visible' => 'boolean',
        'due_date' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'completed_at' => 'datetime',
        'sort_order' => 'integer',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function onboarding()
    {
        return $this->belongsTo(OnboardingRecord::class, 'onboarding_id');
    }

    public function templateItem()
    {
        return $this->belongsTo(OnboardingTemplateItem::class, 'template_item_id');
    }

    public function submissions()
    {
        return $this->hasMany(OnboardingItemSubmission::class, 'item_id')->orderByDesc('id');
    }

    public function latestSubmission()
    {
        return $this->hasOne(OnboardingItemSubmission::class, 'item_id')->latestOfMany();
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getIsTaskAttribute(): bool
    {
        return in_array($this->input_type, ['Task', 'Verification'], true);
    }

    public function isDone(): bool
    {
        return in_array($this->status, [OnboardingItemStatus::Verified->value, OnboardingItemStatus::Completed->value], true);
    }

    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status) {
            'Pending' => 'bg-slate-50 text-slate-500 border-slate-200',
            'Submitted', 'Resubmitted' => 'bg-blue-50 text-blue-600 border-blue-200',
            'Under Review', 'In Progress' => 'bg-amber-50 text-amber-700 border-amber-200',
            'Verified', 'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Rejected', 'Blocked' => 'bg-rose-50 text-rose-600 border-rose-200',
            default => 'bg-slate-50 text-slate-700 border-slate-200',
        };
    }
}