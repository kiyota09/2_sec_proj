<?php

use App\Enums\ApplicationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $legacyMappings = [
            'Pending' => ApplicationStatus::Submitted->value,
            'Under Review' => ApplicationStatus::Screening->value,
            'Interview' => ApplicationStatus::InterviewScheduled->value,
        ];

        foreach ($legacyMappings as $legacyStatus => $canonicalStatus) {
            DB::table('applicant_applications')
                ->where('status', $legacyStatus)
                ->update(['status' => $canonicalStatus]);
        }

        Schema::table('applicant_applications', function (Blueprint $table): void {
            $table->string('status')
                ->default(ApplicationStatus::Submitted->value)
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('applicant_applications', function (Blueprint $table): void {
            $table->string('status')
                ->default('Pending')
                ->change();
        });
    }
};