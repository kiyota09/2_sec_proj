<?php
// database/migrations/2026_09_01_create_application_screenings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_screenings', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to applicant_applications
            $table->foreignId('application_id')
                ->constrained('applicant_applications')
                ->onDelete('cascade');
            
            // Screened by (HR user) - Temporary default to 1
            $table->foreignId('screened_by')
                ->default(1) // ✅ TEMPORARY: Default to user ID 1
                ->constrained('users')
                ->onDelete('cascade');
            
            // Checklist items
            $table->boolean('resume_reviewed')->default(false);
            $table->boolean('education_verified')->default(false);
            $table->boolean('work_experience_reviewed')->default(false);
            $table->boolean('skills_reviewed')->default(false);
            $table->boolean('qualifications_met')->default(false);
            $table->boolean('applicant_info_reviewed')->default(false);
            
            // Screening result: 'passed' or 'rejected'
            $table->enum('result', ['passed', 'rejected'])->nullable();
            
            // Screening notes
            $table->text('notes')->nullable();
            
            // Timestamps
            $table->timestamp('screened_at')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('application_id');
            $table->index('screened_by');
            $table->index('result');
            $table->index('screened_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_screenings');
    }
};