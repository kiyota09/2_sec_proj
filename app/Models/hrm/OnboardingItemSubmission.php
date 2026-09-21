<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingItemSubmission.php
// PURPOSE: Individual submission for an onboarding item. Every submission
// is preserved as its own row (full audit trail).
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;

class OnboardingItemSubmission extends Model
{
    protected $table = 'onboarding_item_submissions';

    public const STATUS_SUBMITTED = 'Submitted';
    public const STATUS_UNDER_REVIEW = 'Under Review';
    public const STATUS_VERIFIED = 'Verified';
    public const STATUS_REJECTED = 'Rejected';
    public const STATUS_RESUBMITTED = 'Resubmitted';

    public const STATUSES = [
        self::STATUS_SUBMITTED,
        self::STATUS_UNDER_REVIEW,
        self::STATUS_VERIFIED,
        self::STATUS_REJECTED,
        self::STATUS_RESUBMITTED,
    ];

    protected $fillable = [
        'item_id',
        'status',
        'file_path',
        'original_name',
        'value',
        'notes',
        'applicant_id',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'submitted_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(OnboardingItem::class, 'item_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(\App\Models\User::class, 'reviewed_by');
    }

    public function getFileUrlAttribute()
    {
        return $this->file_path ? asset('storage/' . $this->file_path) : null;
    }

    public function isVerified(): bool
    {
        return $this->status === self::STATUS_VERIFIED;
    }
}