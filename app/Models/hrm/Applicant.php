<?php
// ============================================
// FILE LOCATION: app/Models/hrm/Applicant.php
// PURPOSE: Applicant Model for HRM Recruitment
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Applicant extends Model
{
    use SoftDeletes;

    protected $table = 'applicants';

    protected $fillable = [
        // Personal Information
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'phone_country',
        'phone_raw',
        'phone_number',
        'street_address',
        'city',
        'state_province',
        'postal_zip_code',
        'job_posting_id', // This links to the job posting
        'notice_period',
        'status',
        'image',
        'cover_letter',
        
        // Personal Details
        'date_of_birth',
        'place_of_birth',
        'citizenship',
        'weight',
        'height',
        'civil_status',
        'sex',
        'religion',
        
        // Government IDs
        'sss_number',
        'philhealth_number',
        'pagibig_number',
        'tin_number',
        'sss_file',
        'philhealth_file',
        'pagibig_file',
        
        // Family
        'spouse_name',
        'spouse_occupation',
        'spouse_address',
        'number_of_children',
        'mother_name',
        'mother_address',
        'father_name',
        'father_address',
        'languages',
        'children',
        
        // Emergency
        'emergency_name',
        'emergency_relationship',
        'emergency_phone',
        'emergency_address',
        
        // Education
        'elementary_school',
        'elementary_year',
        'high_school',
        'high_year',
        'college',
        'college_year',
        'vocational',
        'vocational_year',
        'special_skills',
        
        // Employment
        'has_employment_record',
        'employment_records',
        'machine_operation',
        'referred_by',
        'referred_by_address',
        'previous_employment_company',
        'previous_employment_when',
        'previous_employment_position',
        'previous_employment_department',
        'related_employees',
        
        // Meta
        'created_by',
        'updated_by',
        'notes',
    ];

    protected $casts = [
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'children' => 'array',
        'employment_records' => 'array',
        'date_of_birth' => 'date',
        'deleted_at' => 'datetime',
        'has_employment_record' => 'boolean',
        'number_of_children' => 'integer',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class, 'job_posting_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . ($this->middle_name ? $this->middle_name . ' ' : '') . $this->last_name;
    }

    public function getInitialsAttribute()
    {
        $initials = strtoupper(substr($this->first_name, 0, 1));
        if ($this->last_name) {
            $initials .= strtoupper(substr($this->last_name, 0, 1));
        }
        return $initials;
    }

    public function getApplyingForAttribute()
    {
        return $this->jobPosting?->title ?? 'Not specified';
    }
    
    public function getInternalPositionAttribute()
    {
        return $this->jobPosting?->position?->name ?? $this->jobPosting?->title ?? 'Not specified';
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'Pending',
            'reviewed' => 'Reviewed',
            'shortlisted' => 'Shortlisted',
            'rejected' => 'Rejected',
            'hired' => 'Hired',
            'withdrawn' => 'Withdrawn',
            default => ucfirst($this->status ?? 'Unknown'),
        };
    }

    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-[#FBF3E3] text-[#8A6116] border-[#EFD9AA]',
            'reviewed' => 'bg-[#EAF1F8] text-[#1F4E79] border-[#C6DAEC]',
            'shortlisted' => 'bg-[#F1EDF8] text-[#5B4590] border-[#D9CDEF]',
            'rejected' => 'bg-[#FBEAE8] text-[#9C3B2E] border-[#F0CAC4]',
            'hired' => 'bg-[#EAF4EE] text-[#2F6B45] border-[#BFE0CB]',
            'withdrawn' => 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]',
            default => 'bg-[#F1EFEA] text-[#6B6559] border-[#E1DCCF]',
        };
    }

    public function getStatusColorClassAttribute()
    {
        return match($this->status) {
            'pending' => 'bg-[#FBF3E3]',
            'reviewed' => 'bg-[#EAF1F8]',
            'shortlisted' => 'bg-[#F1EDF8]',
            'rejected' => 'bg-[#FBEAE8]',
            'hired' => 'bg-[#EAF4EE]',
            'withdrawn' => 'bg-[#F1EFEA]',
            default => 'bg-[#F1EFEA]',
        };
    }

    public function getStatusTextColorClassAttribute()
    {
        return match($this->status) {
            'pending' => 'text-[#8A6116]',
            'reviewed' => 'text-[#1F4E79]',
            'shortlisted' => 'text-[#5B4590]',
            'rejected' => 'text-[#9C3B2E]',
            'hired' => 'text-[#2F6B45]',
            'withdrawn' => 'text-[#6B6559]',
            default => 'text-[#6B6559]',
        };
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null;
    }

    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->street_address,
            $this->city,
            $this->state_province,
            $this->postal_zip_code,
        ]);
        return implode(', ', $parts);
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    public function scopeShortlisted($query)
    {
        return $query->where('status', 'shortlisted');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeHired($query)
    {
        return $query->where('status', 'hired');
    }

    public function scopeWithdrawn($query)
    {
        return $query->where('status', 'withdrawn');
    }

    public function scopeActive($query)
    {
        return $query->whereIn('status', ['pending', 'reviewed', 'shortlisted']);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('phone_number', 'like', "%{$search}%")
                ->orWhereHas('jobPosting', function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%");
                });
        });
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    /**
     * Check if applicant is in a specific status
     */
    public function isStatus($status): bool
    {
        return $this->status === $status;
    }

    /**
     * Check if applicant can be advanced to next stage
     */
    public function canAdvance(): bool
    {
        $stages = ['pending', 'reviewed', 'shortlisted', 'hired'];
        $currentIndex = array_search($this->status, $stages);
        return $currentIndex !== false && $currentIndex < count($stages) - 1;
    }

    /**
     * Get next stage for advancement
     */
    public function getNextStage(): ?string
    {
        $stages = ['pending', 'reviewed', 'shortlisted', 'hired'];
        $currentIndex = array_search($this->status, $stages);
        if ($currentIndex !== false && $currentIndex < count($stages) - 1) {
            return $stages[$currentIndex + 1];
        }
        return null;
    }

    /**
     * Advance applicant to next stage
     */
    public function advance(): bool
    {
        $nextStage = $this->getNextStage();
        if ($nextStage) {
            $this->status = $nextStage;
            return $this->save();
        }
        return false;
    }
}