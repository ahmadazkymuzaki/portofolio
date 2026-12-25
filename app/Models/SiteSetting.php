<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'logo_media_id',
        'favicon_media_id',
        'primary_accent',
        'accent_preset',
        'background_color',
        'typography',
        'default_theme',
        'website_status',
        'show_nav_about',
        'show_nav_journey',
        'show_nav_domains',
        'show_nav_projects',
        'show_nav_stack',
        'show_nav_beyond',
        'show_nav_philosophy',
        'show_nav_contact',
        'footer_title',
        'footer_tagline',
    ];

    protected $casts = [
        'show_nav_about' => 'boolean',
        'show_nav_journey' => 'boolean',
        'show_nav_domains' => 'boolean',
        'show_nav_projects' => 'boolean',
        'show_nav_stack' => 'boolean',
        'show_nav_beyond' => 'boolean',
        'show_nav_philosophy' => 'boolean',
        'show_nav_contact' => 'boolean',
    ];

    public function logoMedia()
    {
        return $this->belongsTo(Media::class, 'logo_media_id');
    }

    public function faviconMedia()
    {
        return $this->belongsTo(Media::class, 'favicon_media_id');
    }
}
