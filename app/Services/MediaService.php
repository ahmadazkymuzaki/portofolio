<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class MediaService
{
    private const ALLOWED_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/svg+xml' => 'svg',
        'text/xml' => 'svg',
    ];

    public static function storeUploadedImage(
        UploadedFile $file,
        ?string $customTitle = null,
        ?string $altText = null,
        string $subfolder = 'library'
    ): Media {
        $realMime = strtolower((string) $file->getMimeType());
        $clientExt = strtolower((string) $file->getClientOriginalExtension());

        if (! isset(self::ALLOWED_MIMES[$realMime])) {
            throw ValidationException::withMessages([
                'file' => 'Unsupported MIME type (' . $realMime . '). Allowed formats: JPG, JPEG, PNG, WEBP, or sanitized SVG.',
            ]);
        }

        if ($realMime === 'text/xml' && $clientExt !== 'svg') {
            throw ValidationException::withMessages([
                'file' => 'XML files are not permitted unless they are valid sanitized SVG graphics.',
            ]);
        }

        $isSvg = ($realMime === 'image/svg+xml' || $clientExt === 'svg');
        $ext = $isSvg ? 'svg' : ($clientExt === 'jpeg' ? 'jpeg' : self::ALLOWED_MIMES[$realMime]);

        $uuid = (string) Str::uuid();
        $directory = 'media/' . trim($subfolder, '/') . '/' . date('Y/m');
        $fileName = $uuid . '.' . $ext;
        $relativePath = $directory . '/' . $fileName;

        $width = null;
        $height = null;
        $sizeBytes = (int) $file->getSize();

        if ($isSvg) {
            $rawSvg = (string) file_get_contents($file->getRealPath());
            $cleanSvg = HtmlSanitizer::cleanSvg($rawSvg);
            if ($cleanSvg === null) {
                throw ValidationException::withMessages([
                    'file' => 'SVG file failed security sanitization check.',
                ]);
            }
            Storage::disk('public')->put($relativePath, $cleanSvg);
            $sizeBytes = strlen($cleanSvg);

            if (preg_match('/viewBox=["\']\s*[\d.\-]+\s+[\d.\-]+\s+([\d.]+)\s+([\d.]+)/i', $cleanSvg, $m)) {
                $width = (int) round((float) $m[1]);
                $height = (int) round((float) $m[2]);
            }
            $realMime = 'image/svg+xml';
        } else {
            $imgInfo = @getimagesize($file->getRealPath());
            if ($imgInfo === false) {
                throw ValidationException::withMessages([
                    'file' => 'Uploaded file could not be verified as a valid raster image.',
                ]);
            }
            $width = isset($imgInfo[0]) ? (int) $imgInfo[0] : null;
            $height = isset($imgInfo[1]) ? (int) $imgInfo[1] : null;

            Storage::disk('public')->putFileAs($directory, $file, $fileName);
        }

        $origName = $file->getClientOriginalName();
        $baseTitle = $customTitle ?: pathinfo($origName, PATHINFO_FILENAME);

        $media = Media::create([
            'uuid' => $uuid,
            'title' => Str::limit($baseTitle, 160, ''),
            'original_name' => Str::limit($origName, 200, ''),
            'file_name' => $fileName,
            'disk' => 'public',
            'directory' => $directory,
            'path' => $relativePath,
            'mime_type' => $realMime,
            'extension' => $ext,
            'size_bytes' => $sizeBytes,
            'width' => $width,
            'height' => $height,
            'alt_text' => $altText ?: Str::limit($baseTitle, 160, ''),
            'uploaded_by' => Auth::id(),
        ]);

        ImageVariantService::generate($media);

        ActivityLog::record('uploaded', 'Media Library', "Uploaded media file: {$media->original_name}", $media);

        return $media;
    }
}
