<?php
// app/Models/hrm/Department.php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Enums\DepartmentCategory;

class Department extends Model
{
    use SoftDeletes;

    protected $table = 'departments';

    protected $fillable = [
        'code',
        'name',
        'category',
        'description',
        'head_id',
        'employee_count',
        'open_positions',
        'active_projects',
        'status',
        'created_by',
        'updated_by',
        'archived_at',
    ];

    protected $casts = [
        'category' => DepartmentCategory::class,
        'employee_count' => 'integer',
        'open_positions' => 'integer',
        'active_projects' => 'integer',
        'archived_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function head()
    {
        return $this->belongsTo(Position::class, 'head_id');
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

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopeActive($query)
    {
        return $query->whereNull('archived_at');
    }

    public function scopeArchived($query)
    {
        return $query->whereNotNull('archived_at');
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
}