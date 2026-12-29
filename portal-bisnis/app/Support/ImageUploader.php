<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploader
{
    public static function diskName(): string
    {
        return (string) config('portal.upload_disk', 'public');
    }

    /**
     * Store an uploaded image inside uploads/{folder} on the configured disk.
     */
    public static function store(UploadedFile $file, string $folder): string
    {
        $disk = static::diskName();
        $path = $file->store('uploads/'.trim($folder, '/'), $disk);

        if ($disk === 's3') {
            return Storage::disk($disk)->url($path);
        }

        return $path;
    }

    /**
     * Delete a previously uploaded image safely (never deletes static public/images/* files).
     */
    public static function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'images/') || str_starts_with($path, 'http')) {
            return;
        }

        $disk = static::diskName();
        if (Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    /**
     * Resolve a stored image path (static asset, local public disk, or full URL).
     */
    public static function resolveUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        if (str_starts_with($path, 'images/')) {
            return asset($path);
        }

        return Storage::disk(static::diskName())->url($path);
    }
}
