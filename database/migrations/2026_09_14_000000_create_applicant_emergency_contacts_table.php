<?php
// ============================================
// FILE LOCATION: database/migrations/2026_09_14_create_applicant_emergency_contacts_table.php
// PURPOSE: Create applicant_emergency_contacts table for applicant emergency contact info
// ============================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applicant_emergency_contacts', function (Blueprint $table) {
            $table->id();

            // ============================================
            // FOREIGN KEY
            // ============================================
            $table->foreignId('applicant_profile_id')
                ->constrained('applicant_profiles')
                ->onDelete('cascade')
                ->unique();

            // ============================================
            // EMERGENCY CONTACT INFORMATION (ALL OPTIONAL)
            // ============================================
            $table->string('name')->nullable();
            $table->string('relationship')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();

            // ============================================
            // TIMESTAMPS
            // ============================================
            $table->timestamps();

            // ============================================
            // INDEXES
            // ============================================
            $table->index('applicant_profile_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_emergency_contacts');
    }
};