<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageUploader
{
    /**
     * Store an uploaded image below public/ and downscale it when needed.
     *
     * @return string Relative public path, e.g. images/menus/uploads/menu-ab12cd34.jpg.
     */
    public static function store(UploadedFile $file, string $directory, string $prefix, int $maxWidth = 1600): string
    {
        $directory = trim($directory, '/');
        $absoluteDirectory = public_path($directory);

        if (!is_dir($absoluteDirectory)) {
            mkdir($absoluteDirectory, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = Str::slug($prefix) . '-' . Str::lower(Str::random(8)) . '.' . $extension;

        $file->move($absoluteDirectory, $filename);

        $relativePath = $directory . '/' . $filename;
        self::optimize(public_path($relativePath), $maxWidth);
        self::thumb($relativePath);

        return $relativePath;
    }

    /**
     * Return a small card-sized version of a local image, generating it on
     * first use. Remote URLs and unavailable formats fall back to the source.
     */
    public static function thumb(?string $path, int $width = 480): ?string
    {
        if (!$path || preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = ltrim($path, '/');
        $thumbPath = self::thumbPath($path);
        $absoluteThumb = public_path($thumbPath);
        $absoluteSource = public_path($path);

        if (is_file($absoluteThumb)) {
            return $thumbPath;
        }

        if (!is_file($absoluteSource) || !function_exists('getimagesize')) {
            return $path;
        }

        $info = @getimagesize($absoluteSource);

        if (!$info || empty($info['mime'])) {
            return $path;
        }

        $source = match ($info['mime']) {
            'image/jpeg' => @imagecreatefromjpeg($absoluteSource),
            'image/png' => @imagecreatefrompng($absoluteSource),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($absoluteSource) : false,
            default => false,
        };

        if (!$source) {
            return $path;
        }

        $newWidth = min($width, $info[0]);
        $newHeight = max(1, (int) round($info[1] * ($newWidth / $info[0])));
        $resized = imagescale($source, $newWidth, $newHeight);

        if ($resized === false) {
            imagedestroy($source);

            return $path;
        }

        $thumbDirectory = dirname($absoluteThumb);

        if (!is_dir($thumbDirectory)) {
            mkdir($thumbDirectory, 0755, true);
        }

        if ($info['mime'] === 'image/png') {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
        }

        $saved = match ($info['mime']) {
            'image/jpeg' => imagejpeg($resized, $absoluteThumb, 82),
            'image/png' => imagepng($resized, $absoluteThumb, 7),
            'image/webp' => function_exists('imagewebp') ? imagewebp($resized, $absoluteThumb, 82) : false,
            default => false,
        };

        imagedestroy($resized);
        imagedestroy($source);

        return $saved && is_file($absoluteThumb) ? $thumbPath : $path;
    }

    public static function thumbPath(string $path): string
    {
        $directory = dirname($path);
        $filename = basename($path);

        return ($directory === '.' ? '' : $directory . '/') . 'thumbs/' . $filename;
    }

    /**
     * Downscale oversized images in place. Falls back silently when GD or the
     * image format is unavailable so the original upload is still usable.
     */
    public static function optimize(string $absolutePath, int $maxWidth = 1600): void
    {
        if (!is_file($absolutePath) || !function_exists('getimagesize')) {
            return;
        }

        $info = @getimagesize($absolutePath);

        if (!$info || empty($info['mime']) || $info[0] <= $maxWidth) {
            return;
        }

        $source = match ($info['mime']) {
            'image/jpeg' => @imagecreatefromjpeg($absolutePath),
            'image/png' => @imagecreatefrompng($absolutePath),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($absolutePath) : false,
            default => false,
        };

        if (!$source) {
            return;
        }

        $newWidth = $maxWidth;
        $newHeight = max(1, (int) round($info[1] * ($maxWidth / $info[0])));
        $resized = imagescale($source, $newWidth, $newHeight);

        if ($resized === false) {
            imagedestroy($source);

            return;
        }

        match ($info['mime']) {
            'image/jpeg' => imagejpeg($resized, $absolutePath, 84),
            'image/png' => imagepng($resized, $absolutePath, 7),
            'image/webp' => function_exists('imagewebp') ? imagewebp($resized, $absolutePath, 84) : null,
            default => null,
        };

        imagedestroy($resized);
        imagedestroy($source);
    }

    /**
     * Delete a managed upload path. Seed gallery files are intentionally left
     * alone because many menus can reference the same image.
     */
    public static function deleteManaged(string $path): void
    {
        if (!preg_match('#^images/(menus/uploads|reviews|payments)/#', $path)) {
            return;
        }

        $absolutePath = public_path($path);

        if (is_file($absolutePath)) {
            @unlink($absolutePath);
        }

        $thumb = public_path(self::thumbPath(ltrim($path, '/')));

        if (is_file($thumb)) {
            @unlink($thumb);
        }
    }
}
