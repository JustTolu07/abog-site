<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Stores admin uploads on the public disk and returns a path relative to /public
 * (e.g. "storage/products/abc123.jpg"). Files that ship with the site live under
 * "assets/" and are never deleted by this class.
 */
class ImageStorage
{
    public static function store(UploadedFile $file, string $directory): string
    {
        // store() generates a random name and derives the extension from the real MIME type,
        // never from the client-supplied filename.
        return 'storage/' . $file->store($directory, 'public');
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $path = ltrim($path, '/');

        if (Str::startsWith($path, 'storage/')) {
            Storage::disk('public')->delete(Str::after($path, 'storage/'));
        }
    }

    public static function url(?string $path): ?string
    {
        return $path ? asset(ltrim($path, '/')) : null;
    }
}
