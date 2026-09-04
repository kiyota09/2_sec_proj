<?php
// ============================================
// FILE LOCATION: app/Models/hrm/ApplicantAccount.php
// PURPOSE: Model for applicant accounts with PROGRESSIVE OTP lockout
// ============================================

namespace App\Models\hrm;

use App\Models\applicant\ApplicantProfile;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class ApplicantAccount extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'applicant_accounts';

    protected $fillable = [
        'email',
        'password',
        'email_verified_at',
        'otp_hash',
        'otp_expires_at',
        'otp_attempts',
        'otp_locked_until',
        'otp_last_sent_at',
        'is_active',
        'last_login_at',
        'lockout_cycle',
    ];

    protected $hidden = [
        'password',
        'otp_hash',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'otp_locked_until' => 'datetime',
        'otp_last_sent_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
        'password' => 'hashed',
        'lockout_cycle' => 'integer',
    ];

    // ============================================
    // RELATIONSHIPS
    // ============================================

    public function applicant()
    {
        return $this->hasOne(Applicant::class, 'email', 'email');
    }

    public function profile()
    {
        return $this->hasOne(ApplicantProfile::class, 'applicant_account_id');
    }

    // ============================================
    // SCOPES
    // ============================================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }

    public function scopeUnverified($query)
    {
        return $query->whereNull('email_verified_at');
    }

    // ============================================
    // PROGRESSIVE LOCKOUT METHODS
    // ============================================

    public static function getLockoutDurations(): array
    {
        return [
            1 => 5,   // 5 minutes
            2 => 15,  // 15 minutes
            3 => 30,  // 30 minutes
            4 => 60,  // 60 minutes (1 hour)
            5 => 120, // 120 minutes (2 hours)
        ];
    }

    public function getLockoutDuration(): int
    {
        $durations = self::getLockoutDurations();
        return $durations[$this->lockout_cycle] ?? $durations[5];
    }

    public function getNextLockoutDuration(): int
    {
        $nextCycle = $this->lockout_cycle + 1;
        $durations = self::getLockoutDurations();
        return $durations[$nextCycle] ?? $durations[5];
    }

    public function isVerified(): bool
    {
        return !is_null($this->email_verified_at);
    }

    public function isOtpExpired(): bool
    {
        if (is_null($this->otp_expires_at)) {
            return true;
        }
        return now()->gt($this->otp_expires_at);
    }

    public function hasValidOtp(): bool
    {
        return !is_null($this->otp_hash) && !$this->isOtpExpired();
    }

    public function isOtpLocked(): bool
    {
        if (is_null($this->otp_locked_until)) {
            return false;
        }
        return now()->lt($this->otp_locked_until);
    }

    public function getLockRemainingSeconds(): int
    {
        if (!$this->isOtpLocked()) {
            return 0;
        }
        $remaining = now()->diffInSeconds($this->otp_locked_until);
        return max(0, $remaining);
    }

    public function canResendOtp(): bool
    {
        if (is_null($this->otp_last_sent_at)) {
            return true;
        }
        return now()->diffInSeconds($this->otp_last_sent_at) >= 60;
    }

    public function markEmailAsVerified(): bool
    {
        return $this->forceFill([
            'email_verified_at' => now(),
        ])->save();
    }

    public function updateLastLogin(): bool
    {
        return $this->forceFill([
            'last_login_at' => now(),
        ])->save();
    }

    public function activate(): bool
    {
        return $this->forceFill([
            'is_active' => true,
        ])->save();
    }

    public function deactivate(): bool
    {
        return $this->forceFill([
            'is_active' => false,
        ])->save();
    }

    public function setOtp(string $hashedOtp, int $expiresInMinutes = 10): bool
    {
        return $this->forceFill([
            'otp_hash' => $hashedOtp,
            'otp_expires_at' => now()->addMinutes($expiresInMinutes),
            'otp_attempts' => 0,
            'otp_locked_until' => null,
            'otp_last_sent_at' => now(),
        ])->save();
    }

    public function clearOtp(): bool
    {
        return $this->forceFill([
            'otp_hash' => null,
            'otp_expires_at' => null,
            'otp_attempts' => 0,
            'otp_locked_until' => null,
        ])->save();
    }

    public function incrementOtpAttempts(): bool
    {
        $this->otp_attempts++;
        
        if ($this->otp_attempts >= 5) {
            $this->lockout_cycle++;
            $lockoutMinutes = $this->getLockoutDuration();
            $this->otp_locked_until = now()->addMinutes($lockoutMinutes);
            $this->otp_attempts = 0;
        }
        
        return $this->save();
    }

    public function verifyOtp(string $plainOtp): bool
    {
        if ($this->isOtpLocked()) {
            return false;
        }

        if (!$this->hasValidOtp()) {
            return false;
        }

        $isValid = password_verify($plainOtp, $this->otp_hash);
        
        if ($isValid) {
            $this->markEmailAsVerified();
            $this->clearOtp();
            $this->lockout_cycle = 0;
            $this->save();
            return true;
        }

        $this->incrementOtpAttempts();
        return false;
    }

    // ============================================
    // STATIC METHODS
    // ============================================

    public static function generateOtp(): string
    {
        return (string) random_int(100000, 999999);
    }

    public static function hashOtp(string $otp): string
    {
        return password_hash($otp, PASSWORD_BCRYPT);
    }

    public static function createAccount(string $email, string $password): self
    {
        return self::create([
            'email' => $email,
            'password' => $password,
            'is_active' => true,
            'lockout_cycle' => 0,
        ]);
    }
}