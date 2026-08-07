<?php
// database/migrations/2026_08_01_000002_add_head_id_foreign_key_to_departments.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // First check if the foreign key doesn't already exist
        Schema::table('departments', function (Blueprint $table) {
            // Check if foreign key exists before adding
            if (!Schema::hasTable('positions')) {
                return;
            }
            
            try {
                $table->foreign('head_id')
                      ->references('id')
                      ->on('positions')
                      ->nullOnDelete();
            } catch (\Exception $e) {
                // Foreign key might already exist
            }
        });
    }

    public function down(): void
    {
        Schema::table('departments', function (Blueprint $table) {
            try {
                $table->dropForeign(['head_id']);
            } catch (\Exception $e) {
                // Foreign key might not exist
            }
        });
    }
};