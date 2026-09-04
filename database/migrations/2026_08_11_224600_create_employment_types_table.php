<?php
// database/migrations/2026_08_12_000000_create_employment_types_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employment_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        // Insert default employment types
        DB::table('employment_types')->insert([
            [
                'name' => 'Full-time',
                'slug' => 'full-time',
                'description' => 'Regular full-time employment (40 hours/week)',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Part-time',
                'slug' => 'part-time',
                'description' => 'Part-time employment (less than 40 hours/week)',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Contract',
                'slug' => 'contract',
                'description' => 'Fixed-term contract employment',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Temporary',
                'slug' => 'temporary',
                'description' => 'Temporary/Seasonal employment',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Internship',
                'slug' => 'internship',
                'description' => 'Internship program for students',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Freelance',
                'slug' => 'freelance',
                'description' => 'Freelance/Independent contractor',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('employment_types');
    }
};