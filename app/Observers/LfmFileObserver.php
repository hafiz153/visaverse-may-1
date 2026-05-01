<?php

namespace App\Observers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use UniSharp\LaravelFilemanager\Events\ImageWasUploaded;

class LfmFileObserver
{
    /**
     * Handle the image uploaded event.
     */
    public static function handleImageUploaded(ImageWasUploaded $event)
    {
        $path = $event->path();

        // Check if the file is an image
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array(strtolower($extension), $allowedExtensions)) {
            return;
        }

        // Get the file content
        $disk = 'public'; // Or whatever disk you're using
        $storage = Storage::disk($disk);

        // Make sure the path is relative to the disk
        $relativePath = str_replace(Storage::disk($disk)->path(''), '', $path);

        if ($storage->exists($relativePath)) {
            $fileContent = $storage->get($relativePath);

            // Create WebP version
            $manager = new ImageManager(new Driver());
            $image = $manager->read($fileContent);

            // Get config values
            $quality = config('lfm.webp_quality', 85);
            $preserveOriginal = config('lfm.preserve_original', false);

            // Get original file size in MB
            $originalSizeMB = $storage->size($relativePath) / (1024 * 1024);

            // Adjust quality based on original file size
            if ($originalSizeMB > 5) {
                $quality = 75; // Lower quality for very large files
            } elseif ($originalSizeMB > 2) {
                $quality = 80; // Medium quality for large files
            }

            // Generate WebP path
            $webpPath = Str::replaceLast($extension, 'webp', $relativePath);

            // Convert and save as WebP
            $webpContent = $image->toWebp($quality);
            $storage->put($webpPath, (string)$webpContent);

            // Check if the WebP file is still too large
            $webpSizeMB = $storage->size($webpPath) / (1024 * 1024);
            if ($webpSizeMB > 1) {
                // Try again with lower quality until we get below 1MB
                $newQuality = $quality - 10;
                while ($webpSizeMB > 1 && $newQuality >= 50) {
                    $webpContent = $image->toWebp($newQuality);
                    $storage->put($webpPath, (string)$webpContent);
                    $webpSizeMB = $storage->size($webpPath) / (1024 * 1024);
                    $newQuality -= 5;
                }
            }

            // Delete original if not preserving
            if (!$preserveOriginal) {
                $storage->delete($relativePath);
            }
        }
    }
}
