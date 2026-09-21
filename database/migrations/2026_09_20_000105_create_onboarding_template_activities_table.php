<?php
// ============================================
// FILE LOCATION: database/migrations/2026_09_20_000105_create_onboarding_template_activities_table.php
// PURPOSE: Reusable activity definitions attached to an onboarding
// template. When an onboarding is created from a template, these
// definitions are snapshotted into onboarding_activities rows.
// ============================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_template_activities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('template_id');
            $table->string('type')->default('Orientation')
                ->comment('Orientation | HR Orientation | Department Orientation | Training | Safety Training | Equipment Training | ERP Training | Meeting | Medical Examination | Seminar | Other');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('default_method')->nullable()
                ->comment('On-site | Online | Hybrid');
            $table->unsignedInteger('default_duration_minutes')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('applicant_visible')->default(true);
            $table->boolean('attendance_required')->default(false);
            $table->boolean('must_complete_before_onboarding_completion')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('template_id')
                ->references('id')
                ->on('onboarding_templates')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_template_activities');
    }
};