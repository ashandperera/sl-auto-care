<?php

declare(strict_types=1);

namespace App\Services\Media;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Secure image intake (spec §62). Defends against malicious uploads by:
 *  - trusting the server-detected MIME (finfo), not the client's;
 *  - confirming real raster dimensions via getimagesize();
 *  - generating a random filename (no path traversal / overwrite);
 *  - re-encoding through GD when available to strip metadata and any embedded
 *    payload. Where GD is absent (e.g. some dev boxes) the validated bytes are
 *    stored as-is — production Core++ has GD, so re-encoding applies there.
 * Files are written to the PUBLIC disk because gallery/blog images are public.
 */
class ImageUploadService
{
    private const ALLOWED = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    public function store(UploadedFile $file, string $directory): string
    {
        $mime = (string) $file->getMimeType();
        if (! isset(self::ALLOWED[$mime])) {
            throw new RuntimeException('Unsupported image type.');
        }

        // Must be a genuine raster image (rejects polyglots / renamed files).
        $info = @getimagesize($file->getRealPath());
        if ($info === false) {
            throw new RuntimeException('File is not a valid image.');
        }

        $extension = self::ALLOWED[$mime];
        $path = trim($directory, '/').'/'.Str::uuid()->toString().'.'.$extension;

        $bytes = $this->reencode($file->getRealPath(), $mime) ?? (string) file_get_contents($file->getRealPath());

        Storage::disk('public')->put($path, $bytes);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /** Re-encode via GD to strip metadata; null if GD is unavailable. */
    private function reencode(string $realPath, string $mime): ?string
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $image = @imagecreatefromstring((string) file_get_contents($realPath));
        if ($image === false) {
            throw new RuntimeException('File is not a valid image.');
        }

        ob_start();
        match ($mime) {
            'image/png' => imagepng($image),
            'image/webp' => imagewebp($image),
            default => imagejpeg($image, null, 85),
        };
        $bytes = (string) ob_get_clean();
        imagedestroy($image);

        return $bytes;
    }
}
