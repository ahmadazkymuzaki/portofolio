<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use HasFactory;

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
        $cleanPath = ltrim((string) $this->path, '/');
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

        if (SeoSetting::where('og_media_id', $this->id)->exists()) {
            $refs[] = 'SEO Open Graph Image';
        }

        return $refs;
    }

    public function deleteFileFromDisk(): void
    {
        if ($this->path && Storage::disk($this->disk ?: 'public')->exists($this->path)) {
            Storage::disk($this->disk ?: 'public')->delete($this->path);
        }
    }
}
