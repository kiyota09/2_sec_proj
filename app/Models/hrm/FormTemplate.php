<?php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FormTemplate extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
        'category',
        'created_by',
        'updated_by',
        'settings',
        'published_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'published_at' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function sections()
    {
        return $this->hasMany(FormSection::class)->orderBy('sort_order');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function getFullStructure()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'status' => $this->status,
            'category' => $this->category,
            'settings' => $this->settings,
            'published_at' => $this->published_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'sections' => $this->sections->map(function ($section) {
                return [
                    'id' => $section->id,
                    'name' => $section->name,
                    'description' => $section->description,
                    'sort_order' => $section->sort_order,
                    'columns' => $section->columns,
                    'is_collapsible' => $section->is_collapsible,
                    'is_collapsed' => $section->is_collapsed,
                    'settings' => $section->settings,
                    'fields' => $section->fields->map(function ($field) {
                        return [
                            'id' => $field->id,
                            'label' => $field->label,
                            'field_type' => $field->field_type,
                            'placeholder' => $field->placeholder,
                            'help_text' => $field->help_text,
                            'default_value' => $field->default_value,
                            'is_required' => $field->is_required,
                            'is_read_only' => $field->is_read_only,
                            'is_hidden' => $field->is_hidden,
                            'sort_order' => $field->sort_order,
                            'grid_width' => $field->grid_width,
                            'label_position' => $field->label_position,
                            'css_class' => $field->css_class,
                            'tooltip' => $field->tooltip,
                            'options' => $field->options,
                            'file_config' => $field->file_config,
                            'visibility_rules' => $field->visibility_rules,
                            'min_length' => $field->min_length,
                            'max_length' => $field->max_length,
                            'settings' => $field->settings,
                        ];
                    }),
                ];
            }),
        ];
    }
}