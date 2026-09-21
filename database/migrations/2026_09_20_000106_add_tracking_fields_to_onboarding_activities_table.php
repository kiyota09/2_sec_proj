<?php
// ============================================
// FILE LOCATION: database/migrations/2026_09_20_000106_add_tracking_fields_to_onboarding_activities_table.php
// PURPOSE: Add fields required by the spec that onboarding activities
// did not yet carry: source template-activity link, timezone, attendance
// enforcement and completion-gating and notes.
// ============================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('onboarding_activities', function (Blueprint $table) {
            $table->unsignedBigInteger('template_activity_id')->nullable()
                ->comment('Optional link to the template activity this activity was snapshotted from');
            $table->string('timezone')->nullable()
                ->comment('IANA timezone in which the activity is scheduled');
            $table->boolean('attendance_required')->default(false);
            $table->boolean('must_complete_before_onboarding_completion')->default(false);
            $table->json('notes')->nullable()
                ->comment('Additional notes / checklist items attached to the activity');

            $table->foreign('template_activity_id')
                ->references('id')
                ->on('onboarding_template_activities')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('onboarding_activities', function (Blueprint $table) {
            $table->dropForeign(['template_activity_id']);
            $table->dropColumn([
                'template_activity_id',
                'timezone',
                'attendance_required',
                'must_complete_before_onboarding_completion',
                'notes',
            ]);
        });
    }
};