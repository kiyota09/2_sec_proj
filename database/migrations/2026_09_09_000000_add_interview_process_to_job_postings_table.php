<?php
// database/migrations/2026_09_09_000000_add_interview_process_to_job_postings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            // Add interview process configuration
            $table->boolean('require_initial_interview')->default(true)->after('status');
            $table->boolean('require_final_interview')->default(false)->after('require_initial_interview');
        });
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropColumn(['require_initial_interview', 'require_final_interview']);
        });
    }
};
