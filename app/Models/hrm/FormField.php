<?php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_section_id',
        'form_template_id',
        'label',
        'field_type',
        'placeholder',
        'help_text',
        'default_value',
        'is_required',
        'is_read_only',
        'is_hidden',
        'sort_order',
        'grid_width',
        'label_position',
        'css_class',
        'tooltip',
        'options',
        'file_config',
        'validation_rules',
        'visibility_rules',
        'min_length',
        'max_length',
        'settings',
    ];

    protected $casts = [
        'options' => 'array',
        'file_config' => 'array',
        'validation_rules' => 'array',
        'visibility_rules' => 'array',
        'settings' => 'array',
        'is_required' => 'boolean',
        'is_read_only' => 'boolean',
        'is_hidden' => 'boolean',
    ];

    public function section()
    {
        return $this->belongsTo(FormSection::class, 'form_section_id');
    }

    public function template()
    {
        return $this->belongsTo(FormTemplate::class, 'form_template_id');
    }
}