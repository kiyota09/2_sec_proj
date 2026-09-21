<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingRequirement.php
// PURPOSE: A document/requirement an applicant must submit during onboarding
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;

class OnboardingRequirement extends Model
{
    protected $table = 'onboarding_requirements';

    protected $fillable = [
        'onboarding_id',
        'name',
        'category',
        'description',
        'is_required',
        'order',
    ];

    protected $casts = [
        'is_required' => 'boolean',
    ];

    public function onboarding()
    {
        return $this->belongsTo(OnboardingRecord::class, 'onboarding_id');
    }

    public function submissions()
    {
        return $this->hasMany(OnboardingRequirementSubmission::class, 'requirement_id')->latest('id');
    }

    public function latestSubmission()
    {
        return $this->hasOne(OnboardingRequirementSubmission::class, 'requirement_id')->latestOfMany();
    }

    public function getLatestStatusAttribute()
    {
        return $this->latestSubmission?->status ?? 'Pending';
    }

    public function isVerified(): bool
    {
        return $this->latestSubmission?->status === OnboardingRequirementSubmission::STATUS_VERIFIED;
    }
}