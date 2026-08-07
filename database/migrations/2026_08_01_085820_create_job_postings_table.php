<?php
// database/migrations/2026_08_01_000001_create_job_postings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('posting_id')->unique();
            $table->string('title');
            $table->foreignId('position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->string('department')->nullable();
            $table->string('reports_to')->nullable();
            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->integer('vacancies')->default(1);
            $table->integer('filled_vacancies')->default(0);
            $table->integer('total_applications')->default(0);
            $table->integer('shortlisted')->default(0);
            $table->integer('interviewed')->default(0);
            $table->integer('offered')->default(0);
            $table->integer('hired_count')->default(0);
            $table->integer('rejected')->default(0);
            $table->string('hiring_priority')->default('Normal');
            $table->string('status')->default('Draft');
            $table->string('recruiter')->nullable();
            $table->string('hiring_manager')->nullable();
            $table->string('work_location')->default('Km 22 Emilio Aguinaldo Hwy, Anabu 1B, Imus, 4103 Cavite');
            $table->string('employment_type')->nullable()->default('Full-time');
            $table->string('work_mode')->default('On-site');
            $table->string('work_schedule')->nullable();
            $table->string('salary_visibility')->default('Show Range');
            $table->text('recruitment_notes')->nullable();
            $table->text('internal_notes')->nullable();
            $table->date('closing_date')->nullable();
            $table->date('expected_start_date')->nullable();
            $table->date('published_date')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Optional: Add indexes for better performance
            $table->index('posting_id');
            $table->index('status');
            $table->index('department');
            $table->index('employment_type');
            $table->index('archived_at');
            $table->index(['status', 'archived_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};