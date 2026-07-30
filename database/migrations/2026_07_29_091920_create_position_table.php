<?php
// database/migrations/2026_01_01_000005_create_positions_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('branch')->default('HQ');
            $table->string('business_unit')->nullable();
            $table->foreignId('reports_to_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->string('management_level')->default('Individual Contributor');
            $table->integer('organization_level')->default(3);
            $table->text('responsibilities')->nullable();
            $table->text('qualifications')->nullable();
            $table->text('required_skills')->nullable();
            $table->string('salary_grade')->nullable();
            $table->decimal('salary_min', 12, 2)->nullable();
            $table->decimal('salary_max', 12, 2)->nullable();
            $table->boolean('overtime_eligible')->default(false);
            $table->integer('approved_headcount')->default(0);
            $table->integer('filled_positions')->default(0);
            $table->integer('vacant_positions')->default(0);
            $table->text('required_training')->nullable();
            $table->text('required_certifications')->nullable();
            $table->text('required_equipment')->nullable();
            $table->string('status')->default('active');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('positions');
    }
};