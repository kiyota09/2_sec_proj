<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('application_id');
            $table->string('status')->default('In Progress')
                ->comment('In Progress | Pending Requirements | Ready to Hire | Completed');
            $table->date('start_date')->nullable();
            $table->date('expected_start_date')->nullable();
            $table->string('assigned_manager')->nullable();
            $table->string('work_location')->nullable();
            $table->string('work_schedule')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('application_id')
                ->references('id')
                ->on('applicant_applications')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_records');
    }
};