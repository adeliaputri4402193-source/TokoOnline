<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImageHelper
{
    public static function uploadAndResize(UploadedFile $file, string $directory, string $fileName, ?int $width = null, ?int $height = null): string
    {
        $destinationPath = public_path(trim($directory, '/\\'));

        if (!File::exists($destinationPath)) {
            File::makeDirectory($destinationPath, 0755, true);
        }

        $extension = strtolower($file->getClientOriginalExtension());
        $targetPath = $destinationPath . DIRECTORY_SEPARATOR . $fileName;

        if (!extension_loaded('gd')) {
            $file->move($destinationPath, $fileName);
            return $fileName;
        }

        $image = self::createImageResource($file->getRealPath(), $extension);
        if (! $image) {
            $file->move($destinationPath, $fileName);
            return $fileName;
        }

        $sourceWidth = imagesx($image);
        $sourceHeight = imagesy($image);

        $newWidth = $width ?: $sourceWidth;
        $newHeight = $height ?: $sourceHeight;

        if ($width && ! $height && $sourceHeight > 0) {
            $aspectRatio = $sourceWidth / $sourceHeight;
            $newHeight = (int) round($newWidth / $aspectRatio);
        }

        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        if (in_array($extension, ['png', 'gif', 'webp'], true)) {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefilledrectangle($newImage, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($newImage, $image, 0, 0, 0, 0, $newWidth, $newHeight, $sourceWidth, $sourceHeight);
        self::saveImageResource($newImage, $targetPath, $extension);

        imagedestroy($image);
        imagedestroy($newImage);

        return $fileName;
    }

    public static function upload(UploadedFile $file, string $directory = 'upload/user', int $width = 300, int $height = 300): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $fileName = date('YmdHis') . '_' . Str::random(8) . '.' . $extension;

        self::uploadAndResize($file, $directory, $fileName, $width, $height);

        return trim($directory, '/\\') . '/' . $fileName;
    }

    public static function delete(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $fullPath = public_path($relativePath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    private static function createImageResource(string $path, string $extension)
    {
        return match ($extension) {
            'jpeg', 'jpg' => @imagecreatefromjpeg($path),
            'png' => @imagecreatefrompng($path),
            'gif' => @imagecreatefromgif($path),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default => false,
        };
    }

    private static function saveImageResource($image, string $path, string $extension): bool
    {
        return match ($extension) {
            'jpeg', 'jpg' => imagejpeg($image, $path, 90),
            'png' => imagepng($image, $path),
            'gif' => imagegif($image, $path),
            'webp' => function_exists('imagewebp') ? imagewebp($image, $path, 90) : false,
            default => false,
        };
    }
}
