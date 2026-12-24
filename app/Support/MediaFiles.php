<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * The gallery's files, on the private disk (storage/app/private/media): no public storage link is needed, and a
 * picture can be opened only through App\Http\Controllers\MediaFileController, which checks who may see it.
 *
 * @phpstan-type StoredFile array{path: string, thumbnail_path: string, width: int|null, height: int|null}
 */
class MediaFiles
{
    public const DISK = 'local';

    private const DIRECTORY = 'media';

    /**
     * Longest side in pixels, and WebP quality, of the pictures the site serves.
     */
    private const FULL_SIZE = 1600;

    private const THUMBNAIL_SIZE = 640;

    private const QUALITY = 82;

    /**
     * Largest picture accepted, in pixels: opening one takes 4 bytes of memory per pixel, and PHP allows 128 MB.
     */
    private const MAX_PIXELS = 20_000_000;

    /**
     * Saves a picture as WebP in two sizes. The original is not kept, nor what the camera wrote in it (EXIF), such
     * as the GPS position of a member's home. Null when the file can't be read as a picture or has too many pixels.
     *
     * @return StoredFile|null
     */
    public static function storePicture(UploadedFile $file): ?array
    {
        $contents = (string) $file->get();
        $size = @getimagesizefromstring($contents);

        if ($size === false || $size[0] * $size[1] > self::MAX_PIXELS) {
            return null;
        }

        $source = @imagecreatefromstring($contents);

        if ($source === false) {
            return null;
        }

        $angle = self::uprightAngle($file);
        $full = self::upright(self::resize($source, self::FULL_SIZE), $angle);
        $thumbnail = self::resize($full, self::THUMBNAIL_SIZE);
        $name = self::DIRECTORY.'/'.Str::uuid();

        self::putWebp("{$name}.webp", $full);
        self::putWebp("{$name}-thumbnail.webp", $thumbnail);

        return [
            'path' => "{$name}.webp",
            'thumbnail_path' => "{$name}-thumbnail.webp",
            'width' => imagesx($full),
            'height' => imagesy($full),
        ];
    }

    /**
     * Saves an SVG illustration as it is; it is sharp at any size, so it is its own thumbnail. App\Rules\SafeSvg
     * checks it first.
     *
     * @return StoredFile
     */
    public static function storeIllustration(UploadedFile $file): array
    {
        $path = self::DIRECTORY.'/'.Str::uuid().'.svg';
        self::put($path, (string) $file->get());

        return ['path' => $path, 'thumbnail_path' => $path, 'width' => null, 'height' => null];
    }

    /**
     * Saves a PDF as it is, with whatever its author's software wrote in it, and gives its path.
     */
    public static function storeDocument(UploadedFile $file): string
    {
        $path = self::DIRECTORY.'/'.Str::uuid().'.pdf';
        self::put($path, (string) $file->get());

        return $path;
    }

    public static function delete(string ...$paths): void
    {
        Storage::disk(self::DISK)->delete(array_values(array_unique($paths)));
    }

    /**
     * The width of the thumbnail made from a full picture of this size.
     */
    public static function thumbnailWidth(int $width, int $height): int
    {
        return max(1, (int) round($width * self::scale($width, $height, self::THUMBNAIL_SIZE)));
    }

    private static function scale(int $width, int $height, int $size): float
    {
        return min(1, $size / max($width, $height));
    }

    /**
     * The picture shrunk so its longest side is at most $size, never enlarged, keeping its transparency.
     */
    private static function resize(GdImage $image, int $size): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $scale = self::scale($width, $height, $size);
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $resized;
    }

    /**
     * Phones save a photo sideways and note how to turn it in its EXIF data, which the WebP copies don't keep.
     */
    private static function uprightAngle(UploadedFile $file): int
    {
        if ($file->getMimeType() !== 'image/jpeg' || ! function_exists('exif_read_data')) {
            return 0;
        }

        $exif = @exif_read_data((string) $file->getRealPath());

        return match ($exif['Orientation'] ?? 1) {
            3 => 180,
            6 => 270,
            8 => 90,
            default => 0,
        };
    }

    private static function upright(GdImage $image, int $angle): GdImage
    {
        if ($angle === 0) {
            return $image;
        }

        return imagerotate($image, $angle, 0) ?: $image;
    }

    private static function putWebp(string $path, GdImage $image): void
    {
        ob_start();
        $encoded = imagewebp($image, null, self::QUALITY);
        $contents = (string) ob_get_clean();

        if (! $encoded || $contents === '') {
            throw new RuntimeException('The picture could not be saved as WebP: check that PHP\'s GD extension supports it.');
        }

        self::put($path, $contents);
    }

    private static function put(string $path, string $contents): void
    {
        if (! Storage::disk(self::DISK)->put($path, $contents)) {
            throw new RuntimeException("The media file [{$path}] could not be written.");
        }
    }
}
