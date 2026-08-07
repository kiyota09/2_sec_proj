<?php
// app/Models/hrm/Position.php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
<<<<<<< HEAD
use App\Models\User;
=======
>>>>>>> master

class Position extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'description',
        'department_id',
<<<<<<< HEAD
=======
        'branch',
        'business_unit',
>>>>>>> master
        'reports_to_id',
        'management_level',
        'organization_level',
        'responsibilities',
        'qualifications',
        'required_skills',
<<<<<<< HEAD
        'salary_min',
        'salary_max',
        'overtime_eligible', 
=======
        'salary_grade',
        'salary_min',
        'salary_max',
        'overtime_eligible',
>>>>>>> master
        'approved_headcount',
        'filled_positions',
        'vacant_positions',
        'required_training',
        'required_certifications',
        'required_equipment',
        'status',
<<<<<<< HEAD
        'rank',
=======
>>>>>>> master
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
<<<<<<< HEAD
        'rank' => 'integer',
=======
>>>>>>> master
    ];

    // Relationships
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

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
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

<<<<<<< HEAD
    public function scopeByRank($query, $rank)
    {
        return $query->where('rank', $rank);
    }

=======
>>>>>>> master
    // Helper Methods
    public function archive(): void
    {
        $this->update(['archived_at' => now()]);
    }

    public function reactivate(): void
    {
        $this->update(['archived_at' => null]);
    }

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

<<<<<<< HEAD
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

=======
>>>>>>> master
    public function updateVacantPositions(): void
    {
        $this->vacant_positions = $this->approved_headcount - $this->filled_positions;
        $this->save();
    }
}