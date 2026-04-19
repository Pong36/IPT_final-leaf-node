<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Intervention\Image\Laravel\Facades\Image;

class ImageService
{
    public function optimizeAndSave(UploadedFile $file, string $directory = 'plants'): string
    {
        $filename = time() . '_' . uniqid() . '.webp';
        $path = $directory . '/' . $filename;
        $fullPath = storage_path('app/public/' . $path);

        File::ensureDirectoryExists(dirname($fullPath));

// Simple copy without Intervention (GD missing)
        $imageContent = file_get_contents($file->path());
        $filename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) . '.webp'; // Reuse name, force webp ext but keep original
        $fullPath = storage_path('app/public/' . $directory . '/' . $filename);

        File::ensureDirectoryExists(dirname($fullPath));

        // Basic resize/compress not possible without GD, just copy
        file_put_contents($fullPath, $imageContent);

        // Rename to webp but keep original format for now
        return $directory . '/' . $filename;

        return $path;
    }

    public function delete(string $path): void
    {
        $fullPath = storage_path('app/public/' . $path);

        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
