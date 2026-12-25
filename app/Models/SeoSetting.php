<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SeoSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_key',
        'site_title',
        'meta_description',
        'keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_media_id',
        'twitter_card',
        'robots_meta',
        'custom_robots_txt',
        'enable_person_schema',
    ];

    protected $casts = [
        'enable_person_schema' => 'boolean',
    ];

    public function ogMedia()
    {
        return $this->belongsTo(Media::class, 'og_media_id');
    }
}
