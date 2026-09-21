<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('onboarding_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('type')->default('Orientation')
                ->comment('Orientation | Training | Pre-Employment | Team Introduction | Equipment Setup | Other');
            $table->date('schedule_date')->nullable();
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->string('location')->nullable();
            $table->string('facilitator')->nullable();
            $table->boolean('is_mandatory')->default(false);
            $table->string('status')->default('Not Scheduled')
                ->comment('Not Scheduled | Scheduled | In Progress | Completed');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('onboarding_id')
                ->references('id')
                ->on('onboarding_records')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_activities');
    }
};