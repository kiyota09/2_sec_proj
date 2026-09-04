<?php
// app/Models/applicant/ApplicantApplication.php

namespace App\Models\applicant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\hrm\JobPosting;
use App\Models\hrm\ApplicantAccount;
use App\Models\hrm\ApplicationRejection;
use App\Models\hrm\ApplicationScreening;
use App\Models\hrm\Interview; // Add this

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
            'Submitted' => 'Submitted',
            'Screening' => 'Screening',
            'Shortlisted' => 'Shortlisted',
            'Interview Scheduled' => 'Interview Scheduled',
            'Interviewed' => 'Interviewed',
            'Selected' => 'Selected',
            'Job Offer' => 'Job Offer',
            'Offer Accepted' => 'Offer Accepted',
            'Pre-employment' => 'Pre-employment',
            'Onboarding' => 'Onboarding',
            'Hired' => 'Hired',
            'Rejected' => 'Rejected',
            'Withdrawn' => 'Withdrawn',
        ];
        return $labels[$this->status] ?? $this->status;
    }

    public function getApplicantPortalStatusAttribute()
    {
        $map = [
            'Submitted' => 'Application Submitted',
            'Screening' => 'Under Review',
            'Shortlisted' => 'Shortlisted',
            'Interview Scheduled' => 'Interview Scheduled',
            'Interviewed' => 'Interview Completed',
            'Selected' => 'Selected',
            'Job Offer' => 'Job Offer',
            'Offer Accepted' => 'Offer Accepted',
            'Pre-employment' => 'Completing Requirements',
            'Onboarding' => 'Onboarding',
            'Hired' => 'Hired',
            'Rejected' => 'Not Selected',
            'Withdrawn' => 'Withdrawn',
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
            'Submitted' => 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
            'Screening' => 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
            'Shortlisted' => 'bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]',
            'Interview Scheduled' => 'bg-[#EAF0F8] text-[#173A63] border-[#C7D8EE]',
            'Interviewed' => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            'Selected' => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            'Job Offer' => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            'Offer Accepted' => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            'Pre-employment' => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            'Onboarding' => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            'Hired' => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            'Rejected' => 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
            'Withdrawn' => 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]',
        ];
        return $classes[$this->status] ?? 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]';
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'Submitted');
    }

    public function scopeScreening($query)
    {
        return $query->where('status', 'Screening');
    }

    public function scopeShortlisted($query)
    {
        return $query->where('status', 'Shortlisted');
    }

    public function scopeInterviewScheduled($query)
    {
        return $query->where('status', 'Interview Scheduled');
    }

    public function scopeInterviewed($query)
    {
        return $query->where('status', 'Interviewed');
    }

    public function scopeSelected($query)
    {
        return $query->where('status', 'Selected');
    }

    public function scopeHired($query)
    {
        return $query->where('status', 'Hired');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'Rejected');
    }

    public function scopeWithdrawn($query)
    {
        return $query->where('status', 'Withdrawn');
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