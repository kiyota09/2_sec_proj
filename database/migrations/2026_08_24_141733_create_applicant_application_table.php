<?php
// ============================================
// FILE LOCATION: database/migrations/2026_08_25_000001_create_applicant_applications_table.php
// PURPOSE: Create applicant applications table with notice_period and resume fields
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
        Schema::create('applicant_applications', function (Blueprint $table) {
            // ============================================
            // PRIMARY KEY
            // ============================================
            $table->id();
            
            // ============================================
            // FOREIGN KEYS
            // ============================================
            $table->foreignId('applicant_account_id')
                ->constrained('applicant_accounts')
                ->onDelete('cascade');
            
            $table->foreignId('job_posting_id')
                ->constrained('job_postings')
                ->onDelete('cascade');
            
            // ============================================
            // APPLICANT DETAILS (Snapshot at time of application)
            // ============================================
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            
            // ============================================
            // APPLICATION DETAILS
            // ============================================
            $table->text('cover_letter')->nullable();
            $table->decimal('expected_salary', 12, 2)->nullable();
            $table->date('availability_date')->nullable();
            
            // ✅ NEW: Notice Period field
            // Values: Immediate, 15_Days, 30_Days, 60_Days
            $table->string('notice_period')->default('30_Days');
            
            // ✅ NEW: Resume path for this specific application
            // Stores the resume file path used for this application
            $table->string('resume_path')->nullable();
            
            // ============================================
            // STATUS TRACKING
            // Statuses: Pending, Under Review, Shortlisted, 
            // Interview, Hired, Rejected, Withdrawn
            // ============================================
            $table->string('status')->default('Pending');
            $table->timestamp('application_date')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('reviewed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->text('notes')->nullable();
            
            // ============================================
            // SOFT DELETE (For archiving applications)
            // ============================================
            $table->softDeletes();
            
            // ============================================
            // LARAVEL TIMESTAMPS
            // ============================================
            $table->timestamps();
            
            // ============================================
            // UNIQUE CONSTRAINT - Prevents duplicate applications
            // One applicant can only apply once per job posting
            // ============================================
            $table->unique(
                ['applicant_account_id', 'job_posting_id'], 
                'unique_applicant_job_application'
            );
            
            // ============================================
            // INDEXES for better query performance
            // ============================================
            // For checking if applicant already applied
            $table->index(['applicant_account_id', 'job_posting_id']);
            
            // For filtering by status
            $table->index('status');
            
            // For sorting by date
            $table->index('application_date');
            
            // For individual lookups
            $table->index('applicant_account_id');
            $table->index('job_posting_id');
            
            // For review queries
            $table->index('reviewed_at');
            
            // Composite index for status + date queries
            $table->index(['status', 'application_date']);
            
            // For soft delete queries
            $table->index('deleted_at');
            
            // Index for notice_period filtering
            $table->index('notice_period');
            
            // Index for resume_path
            $table->index('resume_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_applications');
    }
};