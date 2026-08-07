// database/migrations/2026_01_01_000011_create_form_sections_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_template_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('sort_order')->default(0);
            $table->integer('columns')->default(2); // 1, 2, 3, or 4 columns
            $table->boolean('is_collapsible')->default(false);
            $table->boolean('is_collapsed')->default(false);
            $table->json('settings')->nullable(); // Section-specific settings
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_sections');
    }
};