<?php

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
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            
            // Personal Identity
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('phone_country')->default('+63');
            $table->string('phone_raw');
            $table->string('phone_number')->nullable();
            $table->string('position_applied');
            $table->string('notice_period')->default('Immediate');
            
            // Address
            $table->text('street_address')->nullable();
            $table->string('city')->nullable();
            $table->string('state_province')->nullable();
            $table->string('postal_zip_code')->nullable();
            
            // Personal Details
            $table->string('profile_photo')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('citizenship')->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->decimal('height', 5, 2)->nullable();
            $table->string('civil_status')->nullable();
            $table->string('sex')->nullable();
            $table->string('religion')->nullable();
            
            // Government IDs
            $table->string('sss_number')->nullable();
            $table->string('philhealth_number')->nullable();
            $table->string('pagibig_number')->nullable();
            
            // Government ID Files
            $table->string('sss_file')->nullable();
            $table->string('philhealth_file')->nullable();
            $table->string('pagibig_file')->nullable();
            
            // Spouse Information
            $table->string('spouse_name')->nullable();
            $table->string('spouse_occupation')->nullable();
            $table->text('spouse_address')->nullable();
            
            // Children
            $table->integer('number_of_children')->default(0);
            $table->json('children')->nullable();
            
            // Parents Information
            $table->string('mother_name')->nullable();
            $table->text('mother_address')->nullable();
            $table->string('father_name')->nullable();
            $table->text('father_address')->nullable();
            
            // Languages
            $table->string('languages')->nullable();
            
            // Emergency Contact
            $table->string('emergency_name')->nullable();
            $table->string('emergency_relationship')->nullable();
            $table->string('emergency_phone')->nullable();
            $table->text('emergency_address')->nullable();
            
            // Educational Background
            $table->string('elementary_school')->nullable();
            $table->string('elementary_year')->nullable();
            $table->string('high_school')->nullable();
            $table->string('high_year')->nullable();
            $table->string('college')->nullable();
            $table->string('college_year')->nullable();
            $table->string('vocational')->nullable();
            $table->string('vocational_year')->nullable();
            $table->text('special_skills')->nullable();
            
            // Employment Records
            $table->boolean('has_employment_record')->default(false);
            $table->json('employment_records')->nullable();
            
            // Machine Operation
            $table->string('machine_operation')->nullable();
            
            // Referral
            $table->string('referred_by')->nullable();
            $table->text('referred_by_address')->nullable();
            
            // Previous Employment with Monti Textile
            $table->string('previous_employment_company')->nullable();
            $table->string('previous_employment_when')->nullable();
            $table->string('previous_employment_position')->nullable();
            $table->string('previous_employment_department')->nullable();
            
            // Related Employees
            $table->text('related_employees')->nullable();
            
            // Status
            $table->enum('status', ['pending', 'reviewed', 'shortlisted', 'hired', 'rejected'])->default('pending');
            $table->text('admin_notes')->nullable();
            
            // IP and User Agent
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index(['email', 'position_applied']);
            $table->index('status');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};