<?php
// ============================================
// FILE LOCATION: database/migrations/2026_09_20_000101_create_onboarding_items_table.php
// PURPOSE: Unified item SNAPSHOT for each onboarding record + submission
// history. Replaces the legacy split of checklist items and requirements.
// ============================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('onboarding_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('onboarding_id');
            $table->unsignedBigInteger('template_item_id')->nullable()
                ->comment('Which template item this snapshot came from (nullable for legacy items)');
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
            $table->string('status')->default('Pending')
                ->comment('Pending | Submitted | Under Review | Verified | Rejected | Resubmitted | Completed | In Progress | Blocked');
            $table->date('due_date')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedBigInteger('completed_by')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->foreign('onboarding_id')->references('id')->on('onboarding_records')->onDelete('cascade');
            $table->foreign('template_item_id')->references('id')->on('onboarding_template_items')->onDelete('set null');
            $table->index(['onboarding_id', 'category', 'sort_order']);
            $table->index(['onboarding_id', 'applicant_visible', 'status']);
        });

        Schema::create('onboarding_item_submissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id');
            $table->string('status')->default('Submitted')
                ->comment('Submitted | Under Review | Verified | Rejected | Resubmitted');
            $table->string('file_path')->nullable();
            $table->string('original_name')->nullable();
            $table->text('value')->nullable()
                ->comment('Raw value for non-file input types (text, form JSON, date, etc.)');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('applicant_id')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->foreign('item_id')->references('id')->on('onboarding_items')->onDelete('cascade');
            $table->index(['item_id', 'id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('onboarding_item_submissions');
        Schema::dropIfExists('onboarding_items');
    }
};