<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_checklist_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('onboarding_id');
            $table->string('section')->default('Applicant Information');
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_required')->default(true);
            $table->unsignedInteger('order')->default(0);
            $table->string('status')->default('Pending')
                ->comment('Pending | Submitted | Verified | Rejected | Completed');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->foreign('onboarding_id')
                ->references('id')
                ->on('onboarding_records')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_checklist_items');
    }
};