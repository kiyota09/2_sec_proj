<?php
// database/migrations/2026_09_19_000002_expand_interview_evaluation_recommendations.php
// PURPOSE: Expand the recommendation enum on interview_evaluations so that
// Final Interviews can record their own recommendation set
// (proceed_to_onboarding_training, do_not_proceed, further_assessment_required).

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const INITIAL_RECOMMENDATIONS = [
        'proceed_to_final_interview',
        'recommend_onboarding_training',
        'do_not_proceed',
    ];

    private const ALL_RECOMMENDATIONS = [
        'proceed_to_final_interview',
        'recommend_onboarding_training',
        'do_not_proceed',
        'proceed_to_onboarding_training',
        'further_assessment_required',
    ];

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            // Non-MySQL drivers (e.g. sqlite tests) store enums as plain
            // strings, so no schema change is required there.
            return;
        }

        DB::statement('ALTER TABLE interview_evaluations MODIFY recommendation ENUM(' . $this->quote(self::ALL_RECOMMENDATIONS) . ') NULL');
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement('ALTER TABLE interview_evaluations MODIFY recommendation ENUM(' . $this->quote(self::INITIAL_RECOMMENDATIONS) . ') NULL');
    }

    private function quote(array $values): string
    {
        return implode(', ', array_map(fn ($value) => "'" . $value . "'", $values));
    }
};