<?php
// app/Models/hrm/Position.php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Position extends Model
{
    use SoftDeletes;

    protected $table = 'positions';

    protected $fillable = [
        'code',
        'name',
        'description',
        'department_id',
        'reports_to_id',
        'management_level',
        'organization_level',
        'responsibilities',
        'qualifications',
        'required_skills',
        'salary_min',
        'salary_max',
        'overtime_eligible', 
        'approved_headcount',
        'filled_positions',
        'vacant_positions',
        'required_training',
        'required_certifications',
        'required_equipment',
        'status',
        'rank',
        'created_by',
        'updated_by',
        'archived_at',
    ];

    protected $casts = [
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
        'overtime_eligible' => 'boolean',
        'archived_at' => 'datetime',
        'approved_headcount' => 'integer',
        'filled_positions' => 'integer',
        'vacant_positions' => 'integer',
        'rank' => 'integer',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function reportsTo()
    {
        return $this->belongsTo(Position::class, 'reports_to_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Position::class, 'reports_to_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function jobPostings()
    {
        return $this->hasMany(JobPosting::class, 'position_id');
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getDepartmentNameAttribute()
    {
        return $this->department?->name ?? 'N/A';
    }

    public function getReportsToNameAttribute()
    {
        return $this->reportsTo?->name ?? null;
    }

    public function getSupervisesCountAttribute()
    {
        return $this->subordinates()->count();
    }

    public function getRankLabelAttribute()
    {
        $labels = [
            1 => 'Highest Priority',
            2 => 'Very High',
            3 => 'High',
            4 => 'High-Medium',
            5 => 'Medium',
            6 => 'Medium-Low',
            7 => 'Low',
            8 => 'Very Low',
            9 => 'Minimal',
            10 => 'Lowest Priority'
        ];
        return $labels[$this->rank] ?? null;
    }

    public function getSalaryRangeAttribute()
    {
        if ($this->salary_min && $this->salary_max) {
            return '₱' . number_format($this->salary_min, 2) . ' - ₱' . number_format($this->salary_max, 2);
        }
        if ($this->salary_min) {
            return 'From ₱' . number_format($this->salary_min, 2);
        }
        if ($this->salary_max) {
            return 'Up to ₱' . number_format($this->salary_max, 2);
        }
        return 'Negotiable';
    }

    public function getStatusBadgeClassAttribute()
    {
        $classes = [
            'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'inactive' => 'bg-slate-50 text-slate-500 border-slate-200',
            'draft' => 'bg-amber-50 text-amber-700 border-amber-200',
        ];
        return $classes[$this->status] ?? 'bg-slate-50 text-slate-700 border-slate-200';
    }

    public function getManagementLevelLabelAttribute()
    {
        $labels = [
            'Individual Contributor' => 'Individual Contributor',
            'Supervisory' => 'Supervisory',
            'Middle Management' => 'Middle Management',
            'Senior Management' => 'Senior Management',
            'Executive' => 'Executive',
        ];
        return $labels[$this->management_level] ?? $this->management_level;
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active')->whereNull('archived_at');
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByRank($query, $rank)
    {
        return $query->where('rank', $rank);
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    public function archive(): void
    {
        $this->update(['archived_at' => now()]);
    }

    public function reactivate(): void
    {
        $this->update(['archived_at' => null]);
    }

    public function updateVacantPositions(): void
    {
        $this->vacant_positions = $this->approved_headcount - $this->filled_positions;
        $this->save();
    }
}