<?php
// ============================================
// FILE LOCATION: app/Models/hrm/ApplicationRejection.php
// PURPOSE: Store rejection feedback for applications
// ============================================

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\applicant\ApplicantApplication;
use App\Models\User;

class ApplicationRejection extends Model
{
    use HasFactory;

    protected $table = 'application_rejections';

    protected $fillable = [
        'application_id',
        'rejected_by',
        'feedback',
        'reason',
        'rejected_at',
    ];

    protected $casts = [
        'rejected_at' => 'datetime',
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

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    // ============================================
    // ACCESSORS
    // ============================================

    public function getRejectedAtFormattedAttribute()
    {
        return $this->rejected_at?->format('M d, Y g:i A') ?? 'N/A';
    }
}