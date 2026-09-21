<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_requirement_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('requirement_id');
            $table->unsignedBigInteger('onboarding_id');
            $table->unsignedBigInteger('applicant_id')->nullable();
            $table->string('status')->default('Submitted')
                ->comment('Submitted | Verified | Rejected | Resubmitted');
            $table->string('file_path')->nullable();
            $table->string('original_name')->nullable();
            $table->string('notes')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->foreign('requirement_id')
                ->references('id')
                ->on('onboarding_requirements')
                ->onDelete('cascade');
            $table->foreign('onboarding_id')
                ->references('id')
                ->on('onboarding_records')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_requirement_submissions');
    }
};