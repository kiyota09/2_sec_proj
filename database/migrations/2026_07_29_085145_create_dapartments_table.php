<?php
// database/migrations/2026_01_01_000004_create_departments_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('company')->default('Nexus Corp');
            $table->string('branch')->default('HQ');
            $table->string('business_unit')->nullable();
            $table->string('cost_center')->nullable();
            $table->string('head_name')->nullable();
            $table->string('assistant_head_name')->nullable();
            $table->integer('employee_count')->default(0);
            $table->integer('open_positions')->default(0);
            $table->decimal('budget', 15, 2)->default(0);
            $table->integer('active_projects')->default(0);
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
        Schema::dropIfExists('departments');
    }
};