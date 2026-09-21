<?php
// ============================================
// FILE LOCATION: database/migrations/2026_09_20_000100_create_onboarding_templates_table.php
// PURPOSE: Dynamic onboarding templates + their item definitions.
// Templates are reusable, versioned, and applicable by department /
// position / employment type / work mode. Item content on an actual
// onboarding is a SNAPSHOT copied from the template at creation time.
// ============================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_templates', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('Human-readable unique code e.g. STD-001');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->default('Draft')
                ->comment('Draft | Active | Inactive | Archived');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('position_id')->nullable();
            $table->unsignedBigInteger('employment_type_id')->nullable();
            $table->string('work_mode')->nullable()
                ->comment('On-site | Remote | Hybrid');
            $table->boolean('is_default')->default(false);
            $table->unsignedInteger('version')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('position_id')->references('id')->on('positions')->onDelete('set null');
            $table->foreign('employment_type_id')->references('id')->on('employment_types')->onDelete('set null');
        });

        Schema::create('onboarding_template_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('template_id');
            $table->string('category')->default('Applicant Requirements')
                ->comment('Applicant Requirements | HR Processing | Company Preparation');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('input_type')->default('Document Upload')
                ->comment('Document Upload | Form | Text | Number | Date | Checkbox | Acknowledgement | Signature | Task | Verification');
            $table->string('responsible_party')->default('Applicant')
                ->comment('Applicant | HR | Manager | IT | Finance | Admin | Payroll | Security | Other');
            $table->boolean('is_required')->default(true);
            $table->boolean('applicant_visible')->default(true);
            $table->string('due_rule_type')->default('none')
                ->comment('none | specific_date | days_after_start | days_before_start');
            $table->string('due_rule_value')->nullable()
                ->comment('ISO date or integer number of days depending on due_rule_type');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('template_id')->references('id')->on('onboarding_templates')->onDelete('cascade');
            $table->index(['template_id', 'category', 'sort_order']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_template_items');
        Schema::dropIfExists('onboarding_templates');
    }
};