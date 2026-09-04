<?php
// database/migrations/2026_09_01_create_application_rejections_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_rejections', function (Blueprint $table) {
            $table->id();
            
            // Foreign key to applicant_applications
            $table->foreignId('application_id')
                ->constrained('applicant_applications')
                ->onDelete('cascade');
            
            // Who rejected - NULLABLE
            $table->foreignId('rejected_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');
            
            // Rejection stage: 'screening', 'interview', 'offer'
            $table->enum('stage', ['screening', 'interview', 'offer'])->default('screening');
            
            // Rejection details
            $table->string('reason')->nullable();
            $table->text('feedback')->nullable();
            $table->timestamp('rejected_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('application_id');
            $table->index('rejected_by');
            $table->index('stage');
            $table->index('rejected_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_rejections');
    }
};