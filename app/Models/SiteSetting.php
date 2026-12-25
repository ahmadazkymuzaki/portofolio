<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    /** Sections that can show a full-width photo behind their heading. */
    public const PHOTO_SECTIONS = [
        'hero' => 'Hero',
        'philosophy' => 'Philosophy',
        'contact' => 'Contact',
    ];
    public const PHOTO_POSITIONS = ['top', 'center', 'bottom'];
    public const PHOTO_DIM_DEFAULT = 35;

    protected $fillable = [
        'hero_bg_media_id',
        'hero_bg_dim',
        'hero_bg_position',
        'philosophy_bg_media_id',
        'philosophy_bg_dim',
        'philosophy_bg_position',
        'contact_bg_media_id',
        'contact_bg_dim',
        'contact_bg_position',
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

    public function heroBgMedia()
    {
        return $this->belongsTo(Media::class, 'hero_bg_media_id');
    }

    public function philosophyBgMedia()
    {
        return $this->belongsTo(Media::class, 'philosophy_bg_media_id');
    }

    public function contactBgMedia()
    {
        return $this->belongsTo(Media::class, 'contact_bg_media_id');
    }

    /**
     * @return array{media: Media, dim: int, position: string}|null
     */
    public function sectionPhoto(string $section): ?array
    {
        $media = $this->{$section . 'BgMedia'};
        if (! $media) {
            return null;
        }

        return [
            'media' => $media,
            'dim' => (int) ($this->{$section . '_bg_dim'} ?? self::PHOTO_DIM_DEFAULT),
            'position' => $this->{$section . '_bg_position'} ?: 'center',
        ];
    }
}
