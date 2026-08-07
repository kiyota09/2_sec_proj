<?php
// database/migrations/2026_08_07_xxxxxx_add_employment_type_and_fix_published_date_to_job_postings_table.php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add employment_type column if it doesn't exist
        if (!Schema::hasColumn('job_postings', 'employment_type')) {
            Schema::table('job_postings', function (Blueprint $table) {
                $table->string('employment_type')->nullable()->default('Full-time')->after('work_location');
                $table->index('employment_type');
            });
        }

        // 2. Check and change published_date from DATE to DATETIME
        // Get the current column type
        $columns = DB::select("SHOW COLUMNS FROM job_postings WHERE Field = 'published_date'");
        if (!empty($columns)) {
            $columnType = $columns[0]->Type;
            
            // Only change if it's DATE type (not DATETIME)
            if (strpos(strtolower($columnType), 'date') !== false && 
                strpos(strtolower($columnType), 'datetime') === false) {
                DB::statement('ALTER TABLE job_postings MODIFY published_date DATETIME NULL');
            }
        }

        // 3. Fix existing data
        // For records that only have date (Y-m-d), add time (00:00:00)
        DB::table('job_postings')
            ->where('status', 'Published')
            ->whereNotNull('published_date')
            ->whereRaw('CHAR_LENGTH(published_date) = 10')
            ->update([
                'published_date' => DB::raw('CONCAT(published_date, " 00:00:00")')
            ]);

        // For records that are published but have no published_date, use created_at
        DB::table('job_postings')
            ->where('status', 'Published')
            ->whereNull('published_date')
            ->update([
                'published_date' => DB::raw('created_at')
            ]);
    }

    public function down(): void
    {
        // 1. Drop employment_type column if it exists
        if (Schema::hasColumn('job_postings', 'employment_type')) {
            Schema::table('job_postings', function (Blueprint $table) {
                $table->dropIndex(['employment_type']);
                $table->dropColumn('employment_type');
            });
        }
        
        // 2. Revert published_date back to DATE
        $columns = DB::select("SHOW COLUMNS FROM job_postings WHERE Field = 'published_date'");
        if (!empty($columns)) {
            $columnType = $columns[0]->Type;
            if (strpos(strtolower($columnType), 'datetime') !== false) {
                DB::statement('ALTER TABLE job_postings MODIFY published_date DATE NULL');
            }
        }
    }
};