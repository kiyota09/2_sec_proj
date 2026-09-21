<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->unsignedBigInteger('applicant_account_id')->nullable()->after('employment_type_id');
            $table->unsignedBigInteger('applicant_application_id')->nullable()->after('applicant_account_id');

            $table->foreign('applicant_account_id')
                ->references('id')
                ->on('applicant_accounts')
                ->nullOnDelete();
            $table->foreign('applicant_application_id')
                ->references('id')
                ->on('applicant_applications')
                ->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['applicant_account_id']);
            $table->dropForeign(['applicant_application_id']);
            $table->dropColumn(['applicant_account_id', 'applicant_application_id']);
        });
    }
};