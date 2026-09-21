<?php
// ============================================
// FILE LOCATION: database/migrations/2026_09_20_000102_add_template_fields_to_onboarding_records_table.php
// PURPOSE: Extend onboarding_records with template linkage + completion
// metadata so it fully plays the role of the "onboardings" table.
// ============================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('onboarding_records', function (Blueprint $table) {
            $table->unsignedBigInteger('template_id')->nullable();
            $table->string('template_code')->nullable()
                ->comment('Snapshot of the template code used (preserved even if template is later changed/deleted)');
            $table->string('template_name')->nullable();
            $table->unsignedInteger('template_version')->nullable();
            $table->date('expected_completion_date')->nullable();
            $table->unsignedBigInteger('completed_by')->nullable();

            $table->foreign('template_id')->references('id')->on('onboarding_templates')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('onboarding_records', function (Blueprint $table) {
            $table->dropForeign(['template_id']);
            $table->dropColumn([
                'template_id',
                'template_code',
                'template_name',
                'template_version',
                'expected_completion_date',
                'completed_by',
            ]);
        });
    }
};