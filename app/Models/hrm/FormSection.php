<?php

namespace App\Models\hrm;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'form_template_id',
        'name',
        'description',
        'sort_order',
        'columns',
        'is_collapsible',
        'is_collapsed',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
        'is_collapsible' => 'boolean',
        'is_collapsed' => 'boolean',
    ];

    public function template()
    {
        return $this->belongsTo(FormTemplate::class, 'form_template_id');
    }

    public function fields()
    {
        return $this->hasMany(FormField::class)->orderBy('sort_order');
    }
}