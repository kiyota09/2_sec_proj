<?php
// ============================================
// FILE LOCATION: app/Models/hrm/JobPosting.php
// PURPOSE: Job Posting Model - Contains job posting data with position relationship
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\applicant\ApplicantApplication;
use App\Models\hrm\Position;

class JobPosting extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'job_postings';

    protected $fillable = [
        'posting_id',
        'title',
        'position_id',
        'department',
        'reports_to',
        'salary_min',
        'salary_max',
        'vacancies',
        'filled_vacancies',
        'total_applications',
        'shortlisted',
        'interviewed',
        'offered',
        'hired_count',
        'rejected',
        'hiring_priority',
        'status',
        'recruiter',
        'hiring_manager',
        'work_location',
        'employment_type',
        'employment_type_id',
        'work_mode',
        'work_schedule',
        'salary_visibility',
        'recruitment_notes',
        'internal_notes',
        'require_initial_interview',
        'require_final_interview',
        'closing_date',
        'expected_start_date',
        'published_date',
        'created_by',
        'updated_by',
        'archived_at',
    ];

    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'vacancies' => 'integer',
        'filled_vacancies' => 'integer',
        'total_applications' => 'integer',
        'shortlisted' => 'integer',
        'interviewed' => 'integer',
        'offered' => 'integer',
        'hired_count' => 'integer',
        'rejected' => 'integer',
        'require_initial_interview' => 'boolean',
        'require_final_interview' => 'boolean',
        'closing_date' => 'date',
        'expected_start_date' => 'date',
        'published_date' => 'datetime',
        'archived_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    /**
     * Get the position associated with this job posting
     */
    public function position()
    {
        return $this->belongsTo(Position::class, 'position_id');
    }

    /**
     * Get the employment type associated with this job posting
     */
    public function employmentType()
    {
        return $this->belongsTo(EmploymentType::class, 'employment_type_id');
    }

    /**
     * Get the applications for this job posting
     */
    public function applications()
    {
        return $this->hasMany(ApplicantApplication::class, 'job_posting_id');
    }

    /**
     * Get the user who created this job posting
     */
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    /**
     * Get the user who last updated this job posting
     */
    public function updater()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }

    // ============================================
    // SCOPES
    // ============================================

    /**
     * Scope for active careers (published, not closed, not archived)
     */
    public function scopeForCareers($query)
    {
        return $query->where('status', 'Published')
            ->whereNull('archived_at')
            ->where(function ($q) {
                $q->whereNull('closing_date')
                    ->orWhere('closing_date', '>=', now()->toDateString());
            });
    }

    /**
     * Scope for active postings
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Published')
            ->whereNull('archived_at')
            ->where('closing_date', '>=', now()->toDateString());
    }

    /**
     * Scope for draft postings
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'Draft');
    }

    /**
     * Scope for closed postings
     */
    public function scopeClosed($query)
    {
        return $query->where('status', 'Closed');
    }

    /**
     * Scope for archived postings
     */
    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    /**
     * Scope for urgent postings
     */
    public function scopeUrgent($query)
    {
        return $query->where('hiring_priority', 'Urgent');
    }

    /**
     * Scope for high priority postings
     */
    public function scopeHighPriority($query)
    {
        return $query->where('hiring_priority', 'High');
    }

    /**
     * Scope for normal priority postings
     */
    public function scopeNormalPriority($query)
    {
        return $query->where('hiring_priority', 'Normal');
    }

    /**
     * Scope by department
     */
    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    /**
     * Scope by employment type
     */
    public function scopeByEmploymentType($query, $type)
    {
        return $query->where('employment_type', $type);
    }

    /**
     * Scope by work mode
     */
    public function scopeByWorkMode($query, $mode)
    {
        return $query->where('work_mode', $mode);
    }

    /**
     * Scope search
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
                ->orWhere('posting_id', 'LIKE', "%{$search}%")
                ->orWhere('department', 'LIKE', "%{$search}%")
                ->orWhereHas('position', function ($subQuery) use ($search) {
                    $subQuery->where('name', 'LIKE', "%{$search}%")
                        ->orWhere('code', 'LIKE', "%{$search}%");
                });
        });
    }

    // ============================================
    // ACCESSORS
    // ============================================

    /**
     * Get available vacancies
     */
    public function getAvailableVacanciesAttribute()
    {
        return max(0, ($this->vacancies ?? 0) - ($this->filled_vacancies ?? 0));
    }

    /**
     * Check if job is open for applications
     */
    public function getIsOpenAttribute()
    {
        $available = $this->available_vacancies;
        if ($available <= 0) return false;
        if ($this->closing_date && $this->closing_date < now()) return false;
        return $this->status === 'Published' && is_null($this->archived_at);
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'Draft' => 'bg-amber-50 text-amber-700 border-amber-200',
            'Published' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Closed' => 'bg-slate-50 text-slate-500 border-slate-200',
            'Filled' => 'bg-blue-50 text-blue-700 border-blue-200',
            'Cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
            'Archived' => 'bg-slate-50 text-slate-400 border-slate-200',
        ];
        return $classes[$this->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
    }

    /**
     * Get employment type badge class
     */
    public function getEmploymentBadgeClassAttribute()
    {
        $map = [
            'Full-time' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Part-time' => 'bg-blue-50 text-blue-700 border-blue-200',
            'Contract' => 'bg-amber-50 text-amber-700 border-amber-200',
            'Temporary' => 'bg-purple-50 text-purple-700 border-purple-200',
            'Internship' => 'bg-rose-50 text-rose-700 border-rose-200',
            'Freelance' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        ];
        return $map[$this->employment_type] ?? 'bg-slate-50 text-slate-700 border-slate-200';
    }

    // ============================================
    // METHODS
    // ============================================

    /**
     * Increment application count
     */
    public function incrementApplications()
    {
        $this->increment('total_applications');
    }

    /**
     * Decrement application count
     */
    public function decrementApplications()
    {
        if ($this->total_applications > 0) {
            $this->decrement('total_applications');
        }
    }

    /**
     * Increment filled vacancies
     */
    public function incrementFilled()
    {
        $this->increment('filled_vacancies');
        if ($this->filled_vacancies >= $this->vacancies) {
            $this->status = 'Filled';
            $this->save();
        }
    }

    /**
     * Check if job can be published
     */
    public function canPublish()
    {
        return $this->status === 'Draft' && is_null($this->archived_at);
    }

    /**
     * Check if job can be closed
     */
    public function canClose()
    {
        return $this->status === 'Published' && is_null($this->archived_at);
    }

    /**
     * Check if job can be reopened
     */
    public function canReopen()
    {
        return $this->status === 'Closed' && is_null($this->archived_at);
    }

    /**
     * Check if job can be archived
     */
    public function canArchive()
    {
        return is_null($this->archived_at);
    }

    /**
     * Check if job can be restored
     */
    public function canRestore()
    {
        return !is_null($this->archived_at);
    }

    /**
     * Publish the job posting
     */
    public function publish()
    {
        if ($this->canPublish()) {
            $this->status = 'Published';
            $this->published_date = now();
            return $this->save();
        }
        return false;
    }

    /**
     * Close the job posting
     */
    public function close()
    {
        if ($this->canClose()) {
            $this->status = 'Closed';
            return $this->save();
        }
        return false;
    }

    /**
     * Reopen the job posting
     */
    public function reopen()
    {
        if ($this->canReopen()) {
            $this->status = 'Published';
            return $this->save();
        }
        return false;
    }

    /**
     * Archive the job posting
     */
    public function archive()
    {
        if ($this->canArchive()) {
            $this->archived_at = now();
            return $this->save();
        }
        return false;
    }

    /**
     * Restore the job posting from archive
     */
    public function restoreFromArchive()
    {
        if ($this->canRestore()) {
            $this->archived_at = null;
            return $this->save();
        }
        return false;
    }

    /**
     * Generate unique posting ID
     */
    public static function generatePostingId()
    {
        $prefix = 'JOB';
        $year = date('Y');
        $month = date('m');
        $random = strtoupper(substr(uniqid(), -4));
        
        $postingId = $prefix . '-' . $year . $month . '-' . $random;
        
        // Ensure uniqueness
        while (self::where('posting_id', $postingId)->exists()) {
            $random = strtoupper(substr(uniqid(), -4));
            $postingId = $prefix . '-' . $year . $month . '-' . $random;
        }
        
        return $postingId;
    }
}