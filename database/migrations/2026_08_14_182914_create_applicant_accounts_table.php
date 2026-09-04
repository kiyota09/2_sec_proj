<?php
// ============================================
// FILE LOCATION: database/migrations/2026_08_14_182914_create_applicant_accounts_table.php
// PURPOSE: Create applicant_accounts table for public job applicants
// ============================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applicant_accounts', function (Blueprint $table) {
            // ============================================
            // PRIMARY KEY
            // ============================================
            $table->id();
            
            // ============================================
            // ACCOUNT CREDENTIALS
            // ============================================
            $table->string('email')->unique();
            $table->string('password');
            
            // ============================================
            // EMAIL VERIFICATION
            // ============================================
            $table->timestamp('email_verified_at')->nullable();
            
            // ============================================
            // OTP (One-Time Password) FIELDS
            // ============================================
            $table->string('otp_hash')->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->integer('otp_attempts')->default(0);
            $table->timestamp('otp_locked_until')->nullable();
            $table->timestamp('otp_last_sent_at')->nullable();
            
            // ============================================
            // PROGRESSIVE LOCKOUT
            // ============================================
            $table->integer('lockout_cycle')->default(0);
            
            // ============================================
            // ACCOUNT STATUS
            // ============================================
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
            
            // ============================================
            // REMEMBER TOKEN & TIMESTAMPS
            // ============================================
            $table->rememberToken();
            $table->timestamps();

            // ============================================
            // INDEXES FOR PERFORMANCE
            // ============================================
            $table->index('email');
            $table->index('otp_expires_at');
            $table->index('otp_locked_until');
            $table->index('is_active');
            $table->index('lockout_cycle');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_accounts');
    }
};