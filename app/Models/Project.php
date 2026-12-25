<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'category',
        'short_description',
        'full_description',
        'featured_media_id',
        'diagram_type',
        'role',
        'technologies',
        'key_features',
        'project_url',
        'github_url',
        'project_status',
        'is_published',
        'is_featured',
        'display_order',
        'seo_title',
        'seo_description',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'display_order' => 'integer',
    ];

    public function featuredMedia()
    {
        return $this->belongsTo(Media::class, 'featured_media_id');
    }

    public function galleryImages()
    {
        return $this->hasMany(ProjectImage::class)->orderBy('display_order');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getTechArrayAttribute(): array
    {
        if (empty($this->technologies)) {
            return [];
        }
        return array_values(array_filter(array_map('trim', explode(',', $this->technologies))));
    }

    public function getFeaturesArrayAttribute(): array
    {
        if (empty($this->key_features)) {
            return [];
        }
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $this->key_features))));
    }
}
