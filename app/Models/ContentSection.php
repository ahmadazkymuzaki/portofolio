<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContentSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_key',
        'section_label',
        'heading',
        'subtitle',
        'description',
        'structured_items',
        'is_visible',
        'display_order',
    ];

    protected $casts = [
        'structured_items' => 'array',
        'is_visible' => 'boolean',
        'display_order' => 'integer',
    ];
}
