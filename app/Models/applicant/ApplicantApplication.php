<?php
// app/Models/applicant/ApplicantApplication.php

namespace App\Models\applicant;

use App\Enums\ApplicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\hrm\JobPosting;
use App\Models\hrm\ApplicantAccount;
use App\Models\hrm\ApplicationRejection;
use App\Models\hrm\ApplicationScreening;
use App\Models\hrm\Interview; // Add this
use App\Models\hrm\OnboardingRecord;

class ApplicantApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'applicant_applications';

    protected $fillable = [
        'applicant_account_id',
        'job_posting_id',
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'phone',
        'cover_letter',
        'expected_salary',
        'availability_date',
        'notice_period',
        'resume_path',
        'status',
        'application_date',
        'reviewed_at',
        'reviewed_by',
        'notes',
    ];

    protected $casts = [
        'expected_salary' => 'decimal:2',
        'availability_date' => 'date',
        'application_date' => 'datetime',
        'reviewed_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function applicantAccount()
    {
        return $this->belongsTo(ApplicantAccount::class);
    }

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class, 'job_posting_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(\App\Models\User::class, 'reviewed_by');
    }

    public function profile()
    {
        return $this->hasOne(ApplicantProfile::class, 'applicant_account_id', 'applicant_account_id');
    }

    public function rejection()
    {
        return $this->hasOne(ApplicationRejection::class, 'application_id');
    }

    public function screening()
    {
        return $this->hasOne(ApplicationScreening::class, 'application_id');
    }

    // ============================================
    // INTERVIEW RELATIONSHIPS - ADD THESE
    // ============================================

    public function interviews()
    {
        return $this->hasMany(Interview::class, 'application_id');
    }

    public function latestInterview()
    {
        return $this->hasOne(Interview::class, 'application_id')->latest();
    }

    public function scheduledInterview()
    {
        return $this->hasOne(Interview::class, 'application_id')
            ->where('status', 'Scheduled')
            ->latest();
    }

    public function onboarding()
    {
        return $this->hasOne(OnboardingRecord::class, 'application_id');
    }

    public function employee()
    {
        return $this->hasOne(\App\Models\hrm\Employee::class, 'applicant_application_id');
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getInitialsAttribute()
    {
        $initials = strtoupper(substr($this->first_name, 0, 1));
        if ($this->last_name) {
            $initials .= strtoupper(substr($this->last_name, 0, 1));
        }
        return $initials;
    }

    public function getStatusLabelAttribute()
    {
        $labels = [
            ApplicationStatus::Submitted->value => 'Submitted',
            ApplicationStatus::Screening->value => 'Screening',
            ApplicationStatus::Shortlisted->value => 'Shortlisted',
            ApplicationStatus::InterviewScheduled->value => 'Interview Scheduled',
            ApplicationStatus::InitialInterview->value => 'Initial Interview',
            ApplicationStatus::FinalInterview->value => 'Final Interview',
            ApplicationStatus::Interviewed->value => 'Interviewed',
            ApplicationStatus::Selected->value => 'Selected',
            ApplicationStatus::JobOffer->value => 'Job Offer',
            ApplicationStatus::OfferAccepted->value => 'Offer Accepted',
            ApplicationStatus::PreEmployment->value => 'Pre-employment',
            ApplicationStatus::Onboard->value => 'Onboard',
            ApplicationStatus::Onboarding->value => 'Onboarding',
            ApplicationStatus::Hired->value => 'Hired',
            ApplicationStatus::Rejected->value => 'Rejected',
            ApplicationStatus::Withdrawn->value => 'Withdrawn',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getApplicantPortalStatusAttribute()
    {
        $map = [
            ApplicationStatus::Submitted->value => 'Application Submitted',
            ApplicationStatus::Screening->value => 'Under Review',
            ApplicationStatus::Shortlisted->value => 'Shortlisted',
            ApplicationStatus::InterviewScheduled->value => 'Interview Scheduled',
            ApplicationStatus::InitialInterview->value => 'Initial Interview',
            ApplicationStatus::FinalInterview->value => 'Final Interview',
            ApplicationStatus::Interviewed->value => 'Interview Completed',
            ApplicationStatus::Selected->value => 'Selected',
            ApplicationStatus::JobOffer->value => 'Job Offer',
            ApplicationStatus::OfferAccepted->value => 'Offer Accepted',
            ApplicationStatus::PreEmployment->value => 'Completing Requirements',
            ApplicationStatus::Onboard->value => 'Onboard',
            ApplicationStatus::Onboarding->value => 'Onboarding',
            ApplicationStatus::Hired->value => 'Hired',
            ApplicationStatus::Rejected->value => 'Not Selected',
            ApplicationStatus::Withdrawn->value => 'Withdrawn',
        ];
        return $map[$this->status] ?? $this->status;
    }

    public function getNoticePeriodLabelAttribute()
    {
        $map = [
            'Immediate' => 'Immediate',
            '15_Days' => '15 Days',
            '30_Days' => '30 Days',
            '60_Days' => '60 Days',
        ];
        return $map[$this->notice_period] ?? $this->notice_period;
    }

    public function getNoticePeriodHumanAttribute()
    {
        $map = [
            'Immediate' => 'Immediate',
            '15_Days' => '15 Days',
            '30_Days' => '30 Days',
            '60_Days' => '60 Days',
        ];
        return $map[$this->notice_period] ?? '30 Days';
    }

    public function getResumeFileNameAttribute()
    {
        if (!$this->resume_path) {
            return null;
        }
        return basename($this->resume_path);
    }

    public function getResumeUrlAttribute()
    {
        if (!$this->resume_path) {
            return null;
        }
        return asset('storage/' . $this->resume_path);
    }

    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            ApplicationStatus::Submitted->value => 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
            ApplicationStatus::Screening->value => 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
            ApplicationStatus::Shortlisted->value => 'bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]',
            ApplicationStatus::InterviewScheduled->value => 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
            ApplicationStatus::InitialInterview->value => 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
            ApplicationStatus::FinalInterview->value => 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
            ApplicationStatus::Interviewed->value => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            ApplicationStatus::Selected->value => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            ApplicationStatus::JobOffer->value => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            ApplicationStatus::OfferAccepted->value => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            ApplicationStatus::PreEmployment->value => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            ApplicationStatus::Onboard->value => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            ApplicationStatus::Onboarding->value => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            ApplicationStatus::Hired->value => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            ApplicationStatus::Rejected->value => 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
            ApplicationStatus::Withdrawn->value => 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]',
        ];
        return $classes[$this->status] ?? 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopeSubmitted($query)
    {
        return $query->where('status', ApplicationStatus::Submitted->value);
    }

    public function scopeScreening($query)
    {
        return $query->where('status', ApplicationStatus::Screening->value);
    }

    public function scopeShortlisted($query)
    {
        return $query->where('status', ApplicationStatus::Shortlisted->value);
    }

    public function scopeInterviewScheduled($query)
    {
        return $query->where('status', ApplicationStatus::InterviewScheduled->value);
    }

    public function scopeInterviewed($query)
    {
        return $query->where('status', ApplicationStatus::Interviewed->value);
    }

    public function scopeSelected($query)
    {
        return $query->where('status', ApplicationStatus::Selected->value);
    }

    public function scopeHired($query)
    {
        return $query->where('status', ApplicationStatus::Hired->value);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', ApplicationStatus::Rejected->value);
    }

    public function scopeWithdrawn($query)
    {
        return $query->where('status', ApplicationStatus::Withdrawn->value);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhereHas('jobPosting', function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%");
                });
        });
    }
}