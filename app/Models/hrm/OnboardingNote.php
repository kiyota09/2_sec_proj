<?php
// ============================================
// FILE LOCATION: app/Models/hrm/OnboardingNote.php
// PURPOSE: Internal HR note attached to an onboarding record
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class OnboardingNote extends Model
{
    protected $table = 'onboarding_notes';

    protected $fillable = [
        'onboarding_id',
        'user_id',
        'content',
        'is_hr_private',
    ];

    protected $casts = [
        'is_hr_private' => 'boolean',
    ];

    public function onboarding()
    {
        return $this->belongsTo(OnboardingRecord::class, 'onboarding_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}