// database/migrations/2026_01_01_000012_create_form_fields_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('form_section_id')->constrained()->cascadeOnDelete();
            $table->foreignId('form_template_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->string('field_type'); // Text, Long Text, Number, Email, Phone, Password, Dropdown, Radio Button, Checkbox, Multi Select, Date, Time, Date & Time, Resume Upload, File Upload, Image Upload, URL, Rating, Signature, Divider, Heading, Paragraph, Spacer
            $table->string('placeholder')->nullable();
            $table->text('help_text')->nullable();
            $table->text('default_value')->nullable();
            $table->boolean('is_required')->default(false);
            $table->boolean('is_read_only')->default(false);
            $table->boolean('is_hidden')->default(false);
            $table->integer('sort_order')->default(0);
            
            // Validation
            $table->integer('min_length')->nullable();
            $table->integer('max_length')->nullable();
            $table->json('validation_rules')->nullable(); // Additional validation rules
            
            // Appearance
            $table->integer('grid_width')->default(6); // 1-12 (Bootstrap grid equivalent, 6 = 50%, 12 = 100%)
            $table->enum('label_position', ['top', 'left', 'placeholder'])->default('top');
            $table->string('css_class')->nullable();
            $table->string('tooltip')->nullable();
            
            // Options (for dropdown, radio, checkbox, multi-select)
            $table->json('options')->nullable(); // [{ "label": "Option 1", "value": "option_1" }]
            
            // File upload configuration
            $table->json('file_config')->nullable(); // { "allowed_types": [".pdf",".doc"], "max_size": 10, "multiple": false }
            
            // Conditional logic
            $table->json('visibility_rules')->nullable(); // [{ "field_id": 1, "operator": "=", "value": "Fresh Graduate" }]
            
            $table->json('settings')->nullable(); // Additional field-specific settings
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};