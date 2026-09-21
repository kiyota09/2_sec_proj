<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_evaluations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('interview_id')
                ->constrained('interviews')
                ->onDelete('cascade');

            $table->foreignId('application_id')
                ->constrained('applicant_applications')
                ->onDelete('cascade');

            $table->foreignId('interviewer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Structured ratings (1 = Poor, 2 = Below Expectations, 3 = Meets
            // Expectations, 4 = Good, 5 = Excellent)
            $table->unsignedTinyInteger('communication_skills');
            $table->unsignedTinyInteger('relevant_skills');
            $table->unsignedTinyInteger('technical_knowledge');
            $table->unsignedTinyInteger('problem_solving');
            $table->unsignedTinyInteger('work_experience');
            $table->unsignedTinyInteger('adaptability');
            $table->unsignedTinyInteger('teamwork');
            $table->unsignedTinyInteger('professionalism');

            // Computed by the backend: (sum of the 8 ratings) / 8
            $table->decimal('overall_score', 3, 2)->default(0);

            // Written evaluation
            $table->text('strengths')->nullable();
            $table->text('concerns')->nullable();
            $table->text('interview_notes')->nullable();

            // Interview result and interviewer recommendation (stored lowercase)
            $table->enum('result', ['passed', 'failed', 'pending_review'])
                ->default('pending_review');
            $table->enum('recommendation', [
                'proceed_to_final_interview',
                'recommend_onboarding_training',
                'do_not_proceed',
            ])->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            // Enforce one evaluation per interview (prevents duplicates)
            $table->unique('interview_id');

            $table->index('application_id');
            $table->index('interviewer_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_evaluations');
    }
};