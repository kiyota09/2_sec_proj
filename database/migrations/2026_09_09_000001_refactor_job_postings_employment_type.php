<?php
// database/migrations/2026_09_09_000001_refactor_job_postings_employment_type.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            // Add new employment_type_id column as foreign key
            $table->foreignId('employment_type_id')
                ->nullable()
                ->after('employment_type')
                ->constrained('employment_types')
                ->nullOnDelete();
        });

        // Migrate data from string employment_type to employment_type_id
        $employmentTypes = DB::table('employment_types')->pluck('id', 'name');
        
        foreach ($employmentTypes as $name => $id) {
            DB::table('job_postings')
                ->where('employment_type', $name)
                ->update(['employment_type_id' => $id]);
        }

        // Handle any null or unmatched employment_type values
        // Default to 'Full-time' if employment_type doesn't match
        $fullTimeId = DB::table('employment_types')->where('slug', 'full-time')->first()?->id;
        if ($fullTimeId) {
            DB::table('job_postings')
                ->whereNull('employment_type_id')
                ->update(['employment_type_id' => $fullTimeId]);
        }
    }

    public function down(): void
    {
        Schema::table('job_postings', function (Blueprint $table) {
            $table->dropForeignKey(['employment_type_id']);
            $table->dropColumn('employment_type_id');
        });
    }
};
