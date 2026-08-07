<?php
// app/Models/hrm/JobPosting.php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class JobPosting extends Model
{
    use SoftDeletes;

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
        'work_mode',
        'work_schedule',
        'salary_visibility',
        'recruitment_notes',
        'internal_notes',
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
        'closing_date' => 'date',
        'expected_start_date' => 'date',
        'published_date' => 'datetime', // CHANGED: from 'date' to 'datetime'
        'archived_at' => 'datetime',
    ];

    const WORK_LOCATION = 'Km 22 Emilio Aguinaldo Hwy, Anabu 1B, Imus, 4103 Cavite';
    
    const EMPLOYMENT_TYPES = [
        'Full-time',
        'Part-time',
        'Contract',
        'Temporary',
        'Internship',
        'Freelance',
    ];

    // Relationships
    public function position()
    {
        return $this->belongsTo(Position::class);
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
    // SCOPES FOR ACTIVE JOB POSTINGS
    // ============================================

    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'Published');
    }

    public function scopeOpen($query)
    {
        return $query->whereNotIn('status', ['Closed', 'Filled', 'Cancelled']);
    }

    public function scopeForCareers($query)
    {
        return $query->active()
            ->published()
            ->open()
            ->whereRaw('vacancies - filled_vacancies > 0');
    }

    // Helper Methods
    public function archive(): void
    {
        $this->update(['archived_at' => now()]);
    }

    public function reactivate(): void
    {
        $this->update(['archived_at' => null]);
    }

    public function publish(): void
    {
        $this->update([
            'status' => 'Published',
            'published_date' => now(), // CHANGED: full timestamp instead of just date
        ]);
    }

    public function close(): void
    {
        $this->update(['status' => 'Closed']);
    }

    public function isPublished(): bool
    {
        return $this->status === 'Published';
    }

    public function isDraft(): bool
    {
        return $this->status === 'Draft';
    }

    public function getRemainingVacanciesAttribute()
    {
        return $this->vacancies - $this->filled_vacancies;
    }

    public function getProgressPercentageAttribute()
    {
        if ($this->vacancies == 0) return 0;
        return round(($this->filled_vacancies / $this->vacancies) * 100);
    }

    public function getSalaryRangeAttribute()
    {
        if ($this->salary_min && $this->salary_max) {
            return '₱' . number_format($this->salary_min, 2) . ' - ₱' . number_format($this->salary_max, 2);
        }
        return '—';
    }

    public function getFullWorkLocationAttribute()
    {
        return self::WORK_LOCATION;
    }
}