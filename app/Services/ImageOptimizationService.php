<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;

class ImageOptimizationService
{
    /**
     * Save and optimize an uploaded raster image (JPEG/PNG/WEBP -> resized JPEG or optimized PNG).
     */
    public static function saveOptimizedUpload(
        UploadedFile $file,
        string $destDir,
        string $filenameBase,
        int $maxWidth = 1200,
        int $maxHeight = 1200,
        int $quality = 78,
        bool $preservePngTransparency = false
    ): string {
        if (! is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        if ($ext === 'svg' || ! function_exists('imagecreatetruecolor')) {
            $filename = $filenameBase.'.'.$ext;
            $file->move($destDir, $filename);

            return $filename;
        }

        $realPath = $file->getRealPath();
        $source = $realPath ? self::createImageResource($realPath, $ext) : null;
        if (! $source) {
            $filename = $filenameBase.'.'.$ext;
            $file->move($destDir, $filename);

            return $filename;
        }

        [$resized, $isPng] = self::resizeResource($source, $maxWidth, $maxHeight, $preservePngTransparency && $ext === 'png');

        if ($isPng) {
            $filename = $filenameBase.'.png';
            imagepng($resized, $destDir.DIRECTORY_SEPARATOR.$filename, 7);
        } else {
            $filename = $filenameBase.'.jpg';
            imagejpeg($resized, $destDir.DIRECTORY_SEPARATOR.$filename, $quality);
        }

        imagedestroy($resized);

        return $filename;
    }

    /**
     * Optimize an existing image file on disk in-place.
     */
    public static function optimizeFileInPlace(string $path, int $maxWidth = 1400, int $maxHeight = 1800, int $quality = 78): bool
    {
        if (! file_exists($path) || ! function_exists('imagecreatetruecolor')) {
            return false;
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext === 'svg') {
            return false;
        }

        $source = self::createImageResource($path, $ext);
        if (! $source) {
            return false;
        }

        [$resized, $isPng] = self::resizeResource($source, $maxWidth, $maxHeight, $ext === 'png');

        if ($isPng) {
            imagepng($resized, $path, 8);
        } else {
            imagejpeg($resized, $path, $quality);
        }

        imagedestroy($resized);

        return true;
    }

    /**
     * Convert a local image file to a resized/compressed base64 data URI for DomPDF.
     *
     * @return array{uri: string, base64: string, mime: string}|null
     */
    public static function toPdfDataUri(string $path, int $maxWidth = 1000, int $maxHeight = 1200, int $quality = 76): ?array
    {
        if (! file_exists($path)) {
            return null;
        }

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext === 'svg') {
            $content = file_get_contents($path);
            if ($content === false) {
                return null;
            }
            $b64 = base64_encode($content);

            return [
                'uri' => 'data:image/svg+xml;base64,'.$b64,
                'base64' => $b64,
                'mime' => 'image/svg+xml',
            ];
        }

        if (function_exists('imagecreatetruecolor')) {
            $source = self::createImageResource($path, $ext);
            if ($source) {
                [$resized, $isPng] = self::resizeResource($source, $maxWidth, $maxHeight, $ext === 'png');
                ob_start();
                if ($isPng) {
                    imagepng($resized, null, 7);
                    $mime = 'image/png';
                } else {
                    imagejpeg($resized, null, $quality);
                    $mime = 'image/jpeg';
                }
                $bytes = ob_get_clean();
                imagedestroy($resized);

                if (is_string($bytes) && $bytes !== '') {
                    $b64 = base64_encode($bytes);

                    return [
                        'uri' => 'data:'.$mime.';base64,'.$b64,
                        'base64' => $b64,
                        'mime' => $mime,
                    ];
                }
            }
        }

        $mime = match ($ext) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };
        $content = file_get_contents($path);
        if ($content === false) {
            return null;
        }
        $b64 = base64_encode($content);

        return [
            'uri' => 'data:'.$mime.';base64,'.$b64,
            'base64' => $b64,
            'mime' => $mime,
        ];
    }

    private static function createImageResource(string $path, string $ext): mixed
    {
        return match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : null,
            default => @imagecreatefromstring((string) @file_get_contents($path)),
        };
    }

    /**
     * @return array{0: mixed, 1: bool}
     */
    private static function resizeResource(mixed $source, int $maxWidth, int $maxHeight, bool $preservePng): array
    {
        $origW = imagesx($source);
        $origH = imagesy($source);

        $scale = min(1.0, $maxWidth / max(1, $origW), $maxHeight / max(1, $origH));
        $newW = max(1, (int) round($origW * $scale));
        $newH = max(1, (int) round($origH * $scale));

        $canvas = imagecreatetruecolor($newW, $newH);
        if ($preservePng) {
            imagealphablending($canvas, false);
            imagesavealpha($canvas, true);
            $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
            imagefilledrectangle($canvas, 0, 0, $newW, $newH, $transparent);
        } else {
            $white = imagecolorallocate($canvas, 255, 255, 255);
            imagefilledrectangle($canvas, 0, 0, $newW, $newH, $white);
        }

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        imagedestroy($source);

        return [$canvas, $preservePng];
    }
}
