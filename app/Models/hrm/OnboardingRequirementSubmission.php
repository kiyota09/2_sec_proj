<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingRequirementSubmission.php
// PURPOSE: Individual document submission for an onboarding requirement.
// Each submission is preserved as its own row (full audit trail).
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class OnboardingRequirementSubmission extends Model
{
    protected $table = 'onboarding_requirement_submissions';

    public const STATUS_SUBMITTED = 'Submitted';
    public const STATUS_VERIFIED = 'Verified';
    public const STATUS_REJECTED = 'Rejected';
    public const STATUS_RESUBMITTED = 'Resubmitted';

    public const STATUSES = [
        self::STATUS_SUBMITTED,
        self::STATUS_VERIFIED,
        self::STATUS_REJECTED,
        self::STATUS_RESUBMITTED,
    ];

    protected $fillable = [
        'requirement_id',
        'onboarding_id',
        'applicant_id',
        'status',
        'file_path',
        'original_name',
        'notes',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
        'submitted_at',
    ];

    protected $casts = [
        'reviewed_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public function requirement()
    {
        return $this->belongsTo(OnboardingRequirement::class, 'requirement_id');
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