<?php
// ============================================
// FILE LOCATION: app/Models/hrm/Interview.php
// PURPOSE: Interview Model for HRM
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\applicant\ApplicantApplication;
use App\Models\User;
use App\Models\hrm\InterviewEvaluation;

class Interview extends Model
{
    use SoftDeletes;

    protected $table = 'interviews';

    protected $fillable = [
        'application_id',
        'interviewer_id',
        'candidate_name',
        'position',
        'type',
        'method',
        'location',
        'meeting_link',
        'date',
        'start_time',
        'end_time',
        'notes',
        'status',
        'result',
        'evaluation',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function application()
    {
        return $this->belongsTo(ApplicantApplication::class, 'application_id');
    }

    public function interviewer()
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Structured evaluation record for this interview (one per interview).
    public function evaluation()
    {
        return $this->hasOne(InterviewEvaluation::class, 'interview_id');
    }

    // Full evaluation history for this interview (multiple evaluations over time).
    public function evaluations()
    {
        return $this->hasMany(InterviewEvaluation::class, 'interview_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopeScheduled($query)
    {
        return $query->where('status', 'Scheduled');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'Completed');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'Cancelled');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date', '>=', now()->toDateString())
            ->where('status', 'Scheduled')
            ->orderBy('date', 'asc')
            ->orderBy('start_time', 'asc');
    }

    public function scopePassed($query)
    {
        return $query->where('result', 'Passed');
    }

    public function scopeFailed($query)
    {
        return $query->where('result', 'Failed');
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getFormattedDateAttribute()
    {
        return $this->date ? $this->date->format('M d, Y') : null;
    }

    public function getFullDateAttribute()
    {
        return $this->date ? $this->date->format('l, F d, Y') : null;
    }

    public function getFormattedStartTimeAttribute()
    {
        return $this->start_time ? date('h:i A', strtotime($this->start_time)) : null;
    }

    public function getFormattedEndTimeAttribute()
    {
        return $this->end_time ? date('h:i A', strtotime($this->end_time)) : null;
    }

    public function getTimeRangeAttribute()
    {
        if ($this->start_time && $this->end_time) {
            return $this->formatted_start_time . ' - ' . $this->formatted_end_time;
        }
        return null;
    }

    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'Scheduled' => 'bg-amber-50 text-amber-700 border-amber-200',
            'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
            'No Show' => 'bg-red-50 text-red-700 border-red-200',
            'Rescheduled' => 'bg-blue-50 text-blue-700 border-blue-200',
            default => 'bg-slate-50 text-slate-700 border-slate-200',
        };
    }

    public function getResultBadgeClassAttribute()
    {
        return match($this->result) {
            'Passed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'Failed' => 'bg-rose-50 text-rose-700 border-rose-200',
            'Pending' => 'bg-amber-50 text-amber-700 border-amber-200',
            default => 'bg-slate-50 text-slate-700 border-slate-200',
        };
    }

    public function getMethodIconAttribute()
    {
        return $this->method === 'Online' ? '💻' : '📍';
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'Initial Interview' => 'Initial',
            'Technical Interview' => 'Technical',
            'Final Interview' => 'Final',
            default => $this->type,
        };
    }
}