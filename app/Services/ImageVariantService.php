<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Creates smaller WebP copies next to an uploaded photo. The original file is never changed.
 */
class ImageVariantService
{
    private const SUPPORTED_MIMES = ['image/jpeg', 'image/png', 'image/webp'];
    private const WEBP_QUALITY = 80;
    private const MEMORY_LIMIT_MB = 512;

    public static function isAvailable(): bool
    {
        return function_exists('imagewebp') && function_exists('imagecreatefromstring');
    }

    /**
     * @return int Number of variants written. Zero means the original keeps being served.
     */
    public static function generate(Media $media, bool $force = false): int
    {
        if (! self::isAvailable() || ! in_array($media->mime_type, self::SUPPORTED_MIMES, true)) {
            return 0;
        }

        $disk = Storage::disk($media->disk ?: 'public');
        if (! $disk->exists($media->path)) {
            return 0;
        }

        $absolutePath = $disk->path($media->path);
        $info = @getimagesize($absolutePath);
        if ($info === false) {
            return 0;
        }

        $orientation = self::orientation($absolutePath, $media->mime_type);
        $isSideways = $orientation >= 5;
        $displayWidth = $isSideways ? $info[1] : $info[0];
        $displayHeight = $isSideways ? $info[0] : $info[1];

        $widths = array_values(array_filter(
            Media::VARIANT_WIDTHS,
            fn (int $w) => $w < $displayWidth && ($force || ! $disk->exists($media->variantPath($w)))
        ));
        if ($widths === []) {
            return 0;
        }

        $previousLimit = ini_get('memory_limit');
        if ($previousLimit !== '-1' && self::toMegabytes($previousLimit) < self::MEMORY_LIMIT_MB) {
            @ini_set('memory_limit', self::MEMORY_LIMIT_MB . 'M');
        }

        $written = 0;
        try {
            $image = @imagecreatefromstring((string) file_get_contents($absolutePath));
            if ($image === false) {
                return 0;
            }
            if (! imageistruecolor($image)) {
                imagepalettetotruecolor($image);
            }

            rsort($widths);
            foreach ($widths as $width) {
                $height = max(1, (int) round($displayHeight * $width / $displayWidth));
                $image = self::resize($image, $isSideways ? $height : $width, $isSideways ? $width : $height);
                $upright = self::rotate($image, $orientation);

                ob_start();
                $ok = imagewebp($upright, null, self::WEBP_QUALITY);
                $binary = (string) ob_get_clean();

                if ($ok && $binary !== '' && $disk->put($media->variantPath($width), $binary)) {
                    $written++;
                }
            }
        } catch (\Throwable $e) {
            Log::warning("Image variants skipped for media {$media->id}: {$e->getMessage()}");
        } finally {
            @ini_set('memory_limit', $previousLimit);
        }

        return $written;
    }

    private static function toMegabytes(string $limit): float
    {
        $value = (float) $limit;

        return match (strtolower(substr(trim($limit), -1))) {
            'g' => $value * 1024,
            'm' => $value,
            'k' => $value / 1024,
            default => $value / 1048576,
        };
    }

    private static function resize(\GdImage $source, int $width, int $height): \GdImage
    {
        $target = imagecreatetruecolor($width, $height);
        imagealphablending($target, false);
        imagesavealpha($target, true);
        imagecopyresampled($target, $source, 0, 0, 0, 0, $width, $height, imagesx($source), imagesy($source));

        return $target;
    }

    private static function orientation(string $path, string $mime): int
    {
        if ($mime !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return 1;
        }
        $exif = @exif_read_data($path);

        return (int) ($exif['Orientation'] ?? 1);
    }

    private static function rotate(\GdImage $image, int $orientation): \GdImage
    {
        $angles = [3 => 180, 4 => 180, 5 => -90, 6 => -90, 7 => 90, 8 => 90];
        if (isset($angles[$orientation])) {
            $image = imagerotate($image, $angles[$orientation], 0);
            imagesavealpha($image, true);
        }
        if (in_array($orientation, [2, 4, 5, 7], true)) {
            imageflip($image, IMG_FLIP_HORIZONTAL);
        }

        return $image;
    }
}
