<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('onboarding_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->text('content');
            $table->boolean('is_hr_private')->default(true);
            $table->timestamps();

            $table->foreign('onboarding_id')
                ->references('id')
                ->on('onboarding_records')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_notes');
    }
};