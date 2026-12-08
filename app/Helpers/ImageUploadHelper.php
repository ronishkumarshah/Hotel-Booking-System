<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploadHelper
{
    public static function upload(UploadedFile $file, string $directory, ?string $name = null): string
    {
        if ($name) {
            $extension = $file->getClientOriginalExtension();
            $filename = $name . '.' . $extension;
            return $file->storeAs($directory, $filename, 'public');
        }
        
        return $file->store($directory, 'public');
    }

    public static function delete(?string $path): bool
    {
        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->delete($path);
        }
        return false;
    }

    public static function uploadAndReplace(UploadedFile $file, string $directory, ?string $oldPath = null, ?string $name = null): string
    {
        // Delete old file if exists
        if ($oldPath) {
            self::delete($oldPath);
        }
        
        // Upload new file
        return self::upload($file, $directory, $name);
    }
}