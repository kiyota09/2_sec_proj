<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingChecklistItem.php
// PURPOSE: Single onboarding checklist task / sub-item
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;

class OnboardingChecklistItem extends Model
{
    protected $table = 'onboarding_checklist_items';

    public const STATUS_PENDING = 'Pending';
    public const STATUS_SUBMITTED = 'Submitted';
    public const STATUS_VERIFIED = 'Verified';
    public const STATUS_REJECTED = 'Rejected';
    public const STATUS_COMPLETED = 'Completed';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_SUBMITTED,
        self::STATUS_VERIFIED,
        self::STATUS_REJECTED,
        self::STATUS_COMPLETED,
    ];

    protected $fillable = [
        'onboarding_id',
        'section',
        'name',
        'description',
        'is_required',
        'order',
        'status',
        'completed_at',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function onboarding()
    {
        return $this->belongsTo(OnboardingRecord::class, 'onboarding_id');
    }

    public function isDone(): bool
    {
        return in_array($this->status, [self::STATUS_VERIFIED, self::STATUS_COMPLETED], true);
    }
}