<?php
// ============================================
// FILE LOCATION: app/Models/applicant/ApplicantProfile.php
// PURPOSE: Applicant Profile Model - Contains full profile data including multiple resumes
// ============================================

namespace App\Models\applicant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\hrm\ApplicantAccount;

class ApplicantProfile extends Model
{
    use HasFactory;

    protected $table = 'applicant_profiles';

    protected $fillable = [
        'applicant_account_id',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'birth_date',
        'gender',
        'civil_status',
        'email',
        'phone',
        'street',
        'barangay',
        'city',
        'province',
        'zip_code',
        'highest_education',
        'school',
        'course',
        'graduation_year',
        'elementary_school',
        'elementary_year',
        'high_school',
        'high_year',
        'college',
        'college_year',
        'vocational',
        'vocational_year',
        'special_skills',
        'skills',
        'work_experience',
        'resume_path',
        'resumes',
        'profile_photo_path',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'skills' => 'array',
        'work_experience' => 'array',
        'resumes' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================
    
    public function applicantAccount()
    {
        return $this->belongsTo(ApplicantAccount::class);
    }

    public function emergencyContact()
    {
        return $this->hasOne(ApplicantEmergencyContact::class, 'applicant_profile_id');
    }

    // ============================================
    // ACCESSORS
    // ============================================
    
    public function getFullNameAttribute()
    {
        $parts = array_filter([
            $this->first_name,
            $this->middle_name,
            $this->last_name,
            $this->suffix,
        ]);
        return trim(implode(' ', $parts));
    }

    public function getInitialsAttribute()
    {
        $initials = '';
        if ($this->first_name) {
            $initials .= strtoupper(substr($this->first_name, 0, 1));
        }
        if ($this->last_name) {
            $initials .= strtoupper(substr($this->last_name, 0, 1));
        }
        return $initials ?: '?';
    }

    public function getEducationSummaryAttribute()
    {
        $parts = array_filter([
            $this->highest_education,
            $this->school,
            $this->course,
            $this->graduation_year,
        ]);
        return implode(' - ', $parts) ?: 'No education data';
    }

    public function getAddressFullAttribute()
    {
        $parts = array_filter([
            $this->street,
            $this->barangay,
            $this->city,
            $this->province,
            $this->zip_code,
        ]);
        return implode(', ', $parts) ?: 'No address data';
    }

    public function getSkillsListAttribute()
    {
        if (empty($this->skills)) {
            return [];
        }
        return is_array($this->skills) ? $this->skills : json_decode($this->skills, true);
    }

    public function getWorkExperienceListAttribute()
    {
        if (empty($this->work_experience)) {
            return [];
        }
        return is_array($this->work_experience) ? $this->work_experience : json_decode($this->work_experience, true);
    }

    public function getResumesListAttribute()
    {
        if (empty($this->resumes)) {
            return [];
        }
        return is_array($this->resumes) ? $this->resumes : json_decode($this->resumes, true);
    }

    // ============================================
    // COMPLETION METHODS
    // ============================================
    
    public function getRequiredFields(): array
    {
        return [
            'first_name',
            'last_name',
            'email',
            'phone',
            'birth_date',
            'gender',
            'civil_status',
            'street',
            'barangay',
            'city',
            'province',
            'zip_code',
        ];
    }

    public function isComplete(): bool
    {
        foreach ($this->getRequiredFields() as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }
        return true;
    }

    public function getMissingFields(): array
    {
        $missing = [];
        foreach ($this->getRequiredFields() as $field) {
            if (empty($this->$field)) {
                $missing[] = $field;
            }
        }
        return $missing;
    }

    public function getCompletionPercentage(): int
    {
        $fields = $this->getRequiredFields();
        $completed = 0;
        
        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $completed++;
            }
        }
        
        return count($fields) > 0 ? round(($completed / count($fields)) * 100) : 0;
    }

    public function getEducationData(): array
    {
        return [
            'highest_education' => $this->highest_education,
            'school' => $this->school,
            'course' => $this->course,
            'graduation_year' => $this->graduation_year,
            'elementary' => [
                'school' => $this->elementary_school,
                'year' => $this->elementary_year,
            ],
            'high_school' => [
                'school' => $this->high_school,
                'year' => $this->high_year,
            ],
            'college' => [
                'school' => $this->college,
                'year' => $this->college_year,
            ],
            'vocational' => [
                'school' => $this->vocational,
                'year' => $this->vocational_year,
            ],
            'special_skills' => $this->special_skills,
        ];
    }

    public function isEducationComplete(): bool
    {
        $educationFields = [
            'highest_education',
            'school',
            'course',
            'graduation_year',
        ];
        
        foreach ($educationFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }
        return true;
    }

    public function isAddressComplete(): bool
    {
        $addressFields = [
            'street',
            'barangay',
            'city',
            'province',
            'zip_code',
        ];
        
        foreach ($addressFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }
        return true;
    }
}