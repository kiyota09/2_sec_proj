<?php
// ============================================
// FILE LOCATION: database/migrations/2026_08_19_create_applicant_profiles_table.php
// PURPOSE: Create applicant_profiles table with all fields including multiple resumes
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
        Schema::create('applicant_profiles', function (Blueprint $table) {
            $table->id();
            
            // ============================================
            // FOREIGN KEY
            // ============================================
            $table->foreignId('applicant_account_id')
                ->constrained('applicant_accounts')
                ->onDelete('cascade')
                ->unique();
            
            // ============================================
            // PERSONAL INFORMATION
            // ============================================
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('suffix')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('gender')->nullable();
            $table->string('civil_status')->nullable();
            
            // ============================================
            // CONTACT INFORMATION
            // ============================================
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            
            // ============================================
            // ADDRESS
            // ============================================
            $table->string('street')->nullable();
            $table->string('barangay')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->string('zip_code')->nullable();
            
            // ============================================
            // EDUCATION
            // ============================================
            $table->string('highest_education')->nullable();
            $table->string('school')->nullable();
            $table->string('course')->nullable();
            $table->string('graduation_year')->nullable();
            
            // Elementary
            $table->string('elementary_school')->nullable();
            $table->string('elementary_year')->nullable();
            
            // High School
            $table->string('high_school')->nullable();
            $table->string('high_year')->nullable();
            
            // College
            $table->string('college')->nullable();
            $table->string('college_year')->nullable();
            
            // Vocational
            $table->string('vocational')->nullable();
            $table->string('vocational_year')->nullable();
            
            // Special Skills
            $table->string('special_skills')->nullable();
            
            // ============================================
            // SKILLS & EXPERIENCE (JSON)
            // ============================================
            $table->json('skills')->nullable();
            $table->json('work_experience')->nullable();
            
            // ============================================
            // FILES
            // ============================================
            $table->string('resume_path')->nullable(); // Legacy single resume (keep for backward compatibility)
            $table->json('resumes')->nullable(); // NEW: Multiple resumes as JSON array
            $table->string('profile_photo_path')->nullable();
            
            // ============================================
            // TIMESTAMPS
            // ============================================
            $table->timestamps();
            
            // ============================================
            // INDEXES
            // ============================================
            $table->index('applicant_account_id');
            $table->index('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_profiles');
    }
};