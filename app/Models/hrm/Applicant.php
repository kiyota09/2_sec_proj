<?php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Applicant extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        // Personal & Contact
        'first_name',
        'middle_name',
        'last_name',
        'image',
        'email',
        'phone_country',
        'phone_raw',
        'phone_number',
        'street_address',
        'city',
        'state_province',
        'postal_zip_code',
        'position_applied',
        'notice_period',
        'status',
        'sss_file',
        'philhealth_file',
        'pagibig_file',

        // New personal fields
        'date_of_birth',
        'place_of_birth',
        'citizenship',
        'weight',
        'height',
        'civil_status',
        'sex',
        'religion',
        'contact_number',
        'sss_number',
        'philhealth_number',
        'pagibig_number',

        // Family
        'spouse_name',
        'spouse_occupation',
        'spouse_address',
        'number_of_children',
        'children',
        'mother_name',
        'mother_address',
        'father_name',
        'father_address',
        'languages',

        // Emergency
        'emergency_name',
        'emergency_relationship',
        'emergency_phone',
        'emergency_address',

        // Education & Skills
        'elementary_school',
        'elementary_year',
        'high_school',
        'high_year',
        'college',
        'college_year',
        'vocational',
        'vocational_year',
        'special_skills',
        'has_employment_record',
        'employment_records',
        'machine_operation',
        'referred_by',
        'referred_by_address',

        // Previous employment details
        'previous_employment_company',
        'previous_employment_when',
        'previous_employment_position',
        'previous_employment_department',

        'related_employees',

        // Workflow & Admin
        'admin_notes',
        'ip_address',
        'user_agent',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'weight' => 'decimal:2',
        'height' => 'decimal:2',
        'number_of_children' => 'integer',
        'children' => 'array',
        'has_employment_record' => 'boolean',
        'employment_records' => 'array',
        'related_employees' => 'array',
        'archived' => 'boolean',
        'date_of_birth' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'deleted_at',
    ];

    /**
     * Get the applicant's full name.
     */
    public function getFullNameAttribute(): string
    {
        $middle = $this->middle_name ? ' ' . $this->middle_name . ' ' : ' ';
        return trim($this->first_name . $middle . $this->last_name);
    }

    /**
     * Get the applicant's full name (short version).
     */
    public function getNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Accessor for profile image URL.
     */
    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . $this->image) : null;
    }

    /**
     * Accessor for SSS file URL.
     */
    public function getSssFileUrlAttribute(): ?string
    {
        return $this->sss_file ? asset('storage/' . $this->sss_file) : null;
    }

    /**
     * Accessor for PhilHealth file URL.
     */
    public function getPhilhealthFileUrlAttribute(): ?string
    {
        return $this->philhealth_file ? asset('storage/' . $this->philhealth_file) : null;
    }

    /**
     * Accessor for Pag-IBIG file URL.
     */
    public function getPagibigFileUrlAttribute(): ?string
    {
        return $this->pagibig_file ? asset('storage/' . $this->pagibig_file) : null;
    }

    /**
     * Get the full address.
     */
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->street_address,
            $this->city,
            $this->state_province,
            $this->postal_zip_code,
        ]);

        return implode(', ', $parts);
    }

    /**
     * Get the full phone number with country code.
     */
    public function getFullPhoneAttribute(): string
    {
        return ($this->phone_country ?? '+63') . ($this->phone_raw ?? $this->phone_number ?? '');
    }

    /**
     * Get the status badge color.
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'reviewed' => 'bg-blue-100 text-blue-800',
            'shortlisted' => 'bg-purple-100 text-purple-800',
            'hired' => 'bg-green-100 text-green-800',
            'rejected' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get the status icon.
     */
    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            'pending' => '⏳',
            'reviewed' => '📋',
            'shortlisted' => '⭐',
            'hired' => '✅',
            'rejected' => '❌',
            default => '📌',
        };
    }

    /**
     * Relationship: An applicant has one interview schedule.
     */
    public function interview(): HasOne
    {
        return $this->hasOne(Interview::class);
    }

    /**
     * Scope a query to only include applicants of a given status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include pending applicants.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include reviewed applicants.
     */
    public function scopeReviewed($query)
    {
        return $query->where('status', 'reviewed');
    }

    /**
     * Scope a query to only include hired applicants.
     */
    public function scopeHired($query)
    {
        return $query->where('status', 'hired');
    }

    /**
     * Scope a query to search by name or email.
     */
    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'LIKE', "%{$search}%")
                ->orWhere('last_name', 'LIKE', "%{$search}%")
                ->orWhere('email', 'LIKE', "%{$search}%")
                ->orWhere('position_applied', 'LIKE', "%{$search}%");
        });
    }
}
