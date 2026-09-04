<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interviews', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to applicant_applications
            $table->foreignId('application_id')
                ->constrained('applicant_applications')
                ->onDelete('cascade');
            
            // Interviewer (User who conducts the interview)
            $table->foreignId('interviewer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            
            // Candidate details (snapshot)
            $table->string('candidate_name');
            $table->string('position');
            
            // Interview details
            $table->enum('type', [
                'Initial Interview',
                'Technical Interview',
                'Final Interview'
            ])->default('Initial Interview');
            
            // ✅ Method column - already exists in your migration
            $table->enum('method', ['Online', 'Onsite'])->default('Online');
            $table->string('location')->nullable();
            $table->string('meeting_link')->nullable();
            
            $table->date('date');
            $table->string('start_time');
            $table->string('end_time');
            
            $table->text('notes')->nullable();
            
            // Interview status
            $table->enum('status', [
                'Scheduled',
                'Completed',
                'Cancelled',
                'No Show',
                'Rescheduled'
            ])->default('Scheduled');
            
            // Interview result
            $table->enum('result', ['Passed', 'Failed', 'Pending'])->default('Pending');
            $table->text('evaluation')->nullable();
            
            // Audit
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            
            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            
            $table->softDeletes();
            $table->timestamps();
            
            // Indexes
            $table->index('application_id');
            $table->index('interviewer_id');
            $table->index('status');
            $table->index('date');
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interviews');
    }
};