<?php
// app/Models/hrm/Employee.php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;

class Employee extends Model
{
    use SoftDeletes;

    protected $table = 'employees';

    protected $fillable = [
        'employee_id',
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'phone',
        'department_id',
        'position_id',
        'employment_type_id',
        'applicant_account_id',
        'applicant_application_id',
        'hire_date',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'hire_date' => 'date',
        'deleted_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function employmentType()
    {
        return $this->belongsTo(EmploymentType::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function user()
    {
        return $this->hasOne(User::class, 'employee_id', 'employee_id');
    }

    public function applicantAccount()
    {
        return $this->belongsTo(ApplicantAccount::class, 'applicant_account_id');
    }

    public function application()
    {
        return $this->belongsTo(\App\Models\applicant\ApplicantApplication::class, 'applicant_application_id');
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getFullNameAttribute()
    {
        if ($this->middle_name) {
            return $this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name;
        }
        return $this->first_name . ' ' . $this->last_name;
    }

    public function getFullNameLastFirstAttribute()
    {
        return $this->last_name . ', ' . $this->first_name . ($this->middle_name ? ' ' . $this->middle_name : '');
    }

    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'active' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'inactive' => 'bg-slate-50 text-slate-500 border-slate-200',
            'terminated' => 'bg-rose-50 text-rose-700 border-rose-200',
            'on_leave' => 'bg-amber-50 text-amber-700 border-amber-200',
            'probation' => 'bg-blue-50 text-blue-700 border-blue-200',
            default => 'bg-slate-50 text-slate-500 border-slate-200',
        };
    }

    public function getStatusIconAttribute()
    {
        return match($this->status) {
            'active' => '✅',
            'inactive' => '💤',
            'terminated' => '🚫',
            'on_leave' => '🌴',
            'probation' => '📋',
            default => '📌',
        };
    }

    public function getDepartmentNameAttribute()
    {
        return $this->department?->name ?? 'N/A';
    }

    public function getPositionNameAttribute()
    {
        return $this->position?->name ?? 'N/A';
    }

    public function getEmploymentTypeNameAttribute()
    {
        return $this->employmentType?->name ?? 'N/A';
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    public function scopeTerminated($query)
    {
        return $query->where('status', 'terminated');
    }

    public function scopeOnLeave($query)
    {
        return $query->where('status', 'on_leave');
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeByPosition($query, $positionId)
    {
        return $query->where('position_id', $positionId);
    }

    public function scopeByEmploymentType($query, $employmentTypeId)
    {
        return $query->where('employment_type_id', $employmentTypeId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('employee_id', 'like', "%{$search}%")
              ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
        });
    }

    // ============================================
    // HELPER METHODS
    // ============================================

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isTerminated(): bool
    {
        return $this->status === 'terminated';
    }

    public function isOnLeave(): bool
    {
        return $this->status === 'on_leave';
    }

    public function activate(): void
    {
        $this->update(['status' => 'active']);
    }

    public function terminate(): void
    {
        $this->update(['status' => 'terminated']);
    }

    public function deactivate(): void
    {
        $this->update(['status' => 'inactive']);
    }

    public function setOnLeave(): void
    {
        $this->update(['status' => 'on_leave']);
    }

    // ============================================
    // STATIC METHODS
    // ============================================

    public static function generateEmployeeId(): string
    {
        $latest = self::orderBy('id', 'desc')->first();
        
        if (!$latest) {
            return 'EMP-0001';
        }
        
        $lastId = $latest->employee_id;
        $number = intval(substr($lastId, 4));
        $newNumber = $number + 1;
        
        return 'EMP-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}