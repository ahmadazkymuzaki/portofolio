<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

    /** Widths in pixels of the WebP copies made by ImageVariantService. */
    public const VARIANT_WIDTHS = [480, 960, 1600, 2400];

    /** Largest copy opened in the lightbox. Originals above this width are left out of srcset. */
    private const LARGE_WIDTH = 1600;

    protected $table = 'media';

    protected $fillable = [
        'uuid',
        'title',
        'original_name',
        'file_name',
        'disk',
        'directory',
        'path',
        'mime_type',
        'extension',
        'size_bytes',
        'width',
        'height',
        'alt_text',
        'uploaded_by',
    ];

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getUrlAttribute(): string
    {
        return $this->publicUrl((string) $this->path);
    }

    public function variantPath(int $width): string
    {
        return preg_replace('/\.[^.\/]+$/', '', (string) $this->path) . "-w{$width}.webp";
    }

    /**
     * Value for an <img srcset>. Null when no smaller copies exist, so the original is used.
     */
    public function getSrcsetAttribute(): ?string
    {
        $candidates = [];
        foreach ($this->existingVariantWidths() as $width) {
            $candidates[] = $this->publicUrl($this->variantPath($width)) . " {$width}w";
        }
        if ($candidates === []) {
            return null;
        }
        if ($this->width && $this->width <= self::LARGE_WIDTH) {
            $candidates[] = "{$this->url} {$this->width}w";
        }

        return implode(', ', $candidates);
    }

    public function getLargeUrlAttribute(): string
    {
        $width = self::LARGE_WIDTH;

        return in_array($width, $this->existingVariantWidths(), true)
            ? $this->publicUrl($this->variantPath($width))
            : $this->url;
    }

    private function existingVariantWidths(): array
    {
        $disk = Storage::disk($this->disk ?: 'public');

        return array_values(array_filter(
            self::VARIANT_WIDTHS,
            fn (int $width) => $this->path && $disk->exists($this->variantPath($width))
        ));
    }

    private function publicUrl(string $path): string
    {
        $cleanPath = ltrim($path, '/');
        if (file_exists(public_path('storage'))) {
            return asset('storage/' . $cleanPath);
        }

        return route('portfolio.media.file', ['path' => $cleanPath]);
    }

    public function getHumanSizeAttribute(): string
    {
        $bytes = (int) $this->size_bytes;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    /**
     * Inspect all content tables referencing this media record before deletion.
     */
    public function usageReferences(): array
    {
        $refs = [];

        if (Profile::where('profile_media_id', $this->id)->exists()) {
            $refs[] = 'Profile Photo';
        }

        $projCount = Project::withTrashed()->where('featured_media_id', $this->id)->count();
        if ($projCount > 0) {
            $refs[] = "Project Featured Image ({$projCount})";
        }

        $galCount = ProjectImage::where('media_id', $this->id)->count();
        if ($galCount > 0) {
            $refs[] = "Project Gallery Image ({$galCount})";
        }

        $skillCount = Skill::where('media_id', $this->id)->count();
        if ($skillCount > 0) {
            $refs[] = "Skill Icon ({$skillCount})";
        }

        if (SiteSetting::where('logo_media_id', $this->id)->orWhere('favicon_media_id', $this->id)->exists()) {
            $refs[] = 'Appearance Logo / Favicon';
        }

        foreach (SiteSetting::PHOTO_SECTIONS as $section => $label) {
            if (SiteSetting::where("{$section}_bg_media_id", $this->id)->exists()) {
                $refs[] = "{$label} Background Photo";
            }
        }

        if (SeoSetting::where('og_media_id', $this->id)->exists()) {
            $refs[] = 'SEO Open Graph Image';
        }

        return $refs;
    }

    public function deleteFileFromDisk(): void
    {
        $disk = Storage::disk($this->disk ?: 'public');

        foreach ($this->existingVariantWidths() as $width) {
            $disk->delete($this->variantPath($width));
        }
        if ($this->path && $disk->exists($this->path)) {
            $disk->delete($this->path);
        }
    }
}
