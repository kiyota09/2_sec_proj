<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_requirements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('onboarding_id');
            $table->string('name');
            $table->string('category')->default('Employment Documents');
            $table->text('description')->nullable();
            $table->boolean('is_required')->default(true);
            $table->unsignedInteger('order')->default(0);
            $table->timestamps();

            $table->foreign('onboarding_id')
                ->references('id')
                ->on('onboarding_records')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_requirements');
    }
};