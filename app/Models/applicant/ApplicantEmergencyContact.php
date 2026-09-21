<?php
// ============================================
// FILE LOCATION: app/Models/applicant/ApplicantEmergencyContact.php
// PURPOSE: Applicant Emergency Contact Model - one-to-one with ApplicantProfile
// ============================================

namespace App\Models\applicant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicantEmergencyContact extends Model
{
    use HasFactory;

    protected $table = 'applicant_emergency_contacts';

    protected $fillable = [
        'applicant_profile_id',
        'name',
        'relationship',
        'phone',
        'address',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================
    
    public function applicantProfile()
    {
        return $this->belongsTo(ApplicantProfile::class);
    }
}