<?php
// app/Models/hrm/Department.php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
<<<<<<< HEAD
use App\Models\User;
=======
>>>>>>> master

class Department extends Model
{
    use SoftDeletes;

<<<<<<< HEAD
    protected $table = 'departments';

    protected $fillable = [
        'code',
        'name',
        'description',
        'head_id',
        'employee_count',
        'open_positions',
=======
    protected $fillable = [
        'code', 
        'name',
        'description',
        'parent_id',
        'company',
        'branch',
        'business_unit',
        'cost_center',
        'head_name',
        'assistant_head_name',
        'employee_count',
        'open_positions',
        'budget',
>>>>>>> master
        'active_projects',
        'status',
        'created_by',
        'updated_by',
        'archived_at',
    ];

    protected $casts = [
<<<<<<< HEAD
=======
        'budget' => 'decimal:2',
>>>>>>> master
        'employee_count' => 'integer',
        'open_positions' => 'integer',
        'active_projects' => 'integer',
        'archived_at' => 'datetime',
    ];

    // Relationships
<<<<<<< HEAD
    public function head()
    {
        return $this->belongsTo(Position::class, 'head_id');
=======
    public function parent()
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Department::class, 'parent_id');
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class);
>>>>>>> master
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

<<<<<<< HEAD
    public function employees()
    {
        return $this->hasMany(Employee::class);
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

=======
>>>>>>> master
    // Scopes
    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
    }

<<<<<<< HEAD
=======
    public function scopeByBranch($query, $branch)
    {
        return $query->where('branch', $branch);
    }

    public function scopeByBusinessUnit($query, $unit)
    {
        return $query->where('business_unit', $unit);
    }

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
<<<<<<< HEAD
=======

    public function getParentNameAttribute()
    {
        return $this->parent?->name ?? null;
    }

    public function getTotalEmployeesAttribute()
    {
        return $this->employee_count + $this->children->sum('employee_count');
    }

    public function getTotalBudgetAttribute()
    {
        return $this->budget + $this->children->sum('budget');
    }
>>>>>>> master
}