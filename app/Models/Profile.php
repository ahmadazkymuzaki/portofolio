<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'display_name',
        'monogram',
        'professional_title',
        'personal_headline',
        'headline_second_line',
        'headline_accent',
        'short_bio',
        'full_bio',
        'profile_media_id',
        'location',
        'email',
        'phone',
        'current_position',
        'company_name',
        'positioning_items',
        'education_items',
    ];

    protected $casts = [
        'education_items' => 'array',
    ];

    public function photo()
    {
        return $this->belongsTo(Media::class, 'profile_media_id');
    }

    public function getPositioningArrayAttribute(): array
    {
        if (empty($this->positioning_items)) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->positioning_items))));
    }
}
