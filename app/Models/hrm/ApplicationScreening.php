<?php
// app/Models/hrm/ApplicationScreening.php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\applicant\ApplicantApplication;
use App\Models\User;

class ApplicationScreening extends Model
{
    use HasFactory;

    protected $table = 'application_screenings';

    protected $fillable = [
        'application_id',
        'screened_by',
        'resume_reviewed',
        'education_verified',
        'work_experience_reviewed',
        'skills_reviewed',
        'qualifications_met',
        'applicant_info_reviewed',
        'result',
        'notes',
        'screened_at',
    ];

    protected $casts = [
        'resume_reviewed' => 'boolean',
        'education_verified' => 'boolean',
        'work_experience_reviewed' => 'boolean',
        'skills_reviewed' => 'boolean',
        'qualifications_met' => 'boolean',
        'applicant_info_reviewed' => 'boolean',
        'screened_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function application()
    {
        return $this->belongsTo(ApplicantApplication::class, 'application_id');
    }

    public function screenedBy()
    {
        return $this->belongsTo(User::class, 'screened_by');
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getChecklistProgressAttribute()
    {
        $items = [
            $this->resume_reviewed,
            $this->education_verified,
            $this->work_experience_reviewed,
            $this->skills_reviewed,
            $this->qualifications_met,
            $this->applicant_info_reviewed,
        ];
        $completed = array_filter($items);
        return count($completed) . '/' . count($items);
    }

    public function getIsCompleteAttribute()
    {
        return $this->resume_reviewed &&
            $this->education_verified &&
            $this->work_experience_reviewed &&
            $this->skills_reviewed &&
            $this->qualifications_met &&
            $this->applicant_info_reviewed;
    }
}
