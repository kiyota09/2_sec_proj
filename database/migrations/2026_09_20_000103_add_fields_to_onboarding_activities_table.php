<?php
// ============================================
// FILE LOCATION: database/migrations/2026_09_20_000103_add_fields_to_onboarding_activities_table.php
// PURPOSE: Extend onboarding activities with fields required by the
// dynamic onboarding spec (meeting link, organizer, attendance,
// applicant visibility, lifecycle, link to an onboarding item).
// ============================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('onboarding_activities', function (Blueprint $table) {
            $table->unsignedBigInteger('onboarding_item_id')->nullable()
                ->comment('Optional link to an onboarding item this activity is tied to');
            $table->string('method')->nullable()
                ->comment('On-site | Online | Hybrid');
            $table->string('meeting_link')->nullable();
            $table->string('organizer')->nullable()
                ->comment('Name of the organizer / facilitator team');
            $table->boolean('applicant_visible')->default(true);
            $table->boolean('is_required')->default(false);
            $table->string('attendance_status')->nullable()
                ->comment('Pending | Confirmed | Present | Absent | Late | Excused | No Show');
            $table->text('completion_notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->foreign('onboarding_item_id')->references('id')->on('onboarding_items')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('onboarding_activities', function (Blueprint $table) {
            $table->dropForeign(['onboarding_item_id']);
            $table->dropColumn([
                'onboarding_item_id',
                'method',
                'meeting_link',
                'organizer',
                'applicant_visible',
                'is_required',
                'attendance_status',
                'completion_notes',
                'created_by',
                'updated_by',
            ]);
        });
    }
};