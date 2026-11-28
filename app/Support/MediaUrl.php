<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaUrl
{
    public static function forStoragePath(?string $path, string $fallback): string
    {
        if (!$path) {
            return asset($fallback);
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $path = ltrim($path, '/');

        if (Storage::disk('public')->exists($path)) {
            return asset('storage/' . $path);
        }

        return asset($fallback);
    }

    public static function animal(?string $path): string
    {
        return self::forStoragePath($path, 'images/category-dog.jpg');
    }

    public static function article(?string $path): string
    {
        return self::forStoragePath($path, 'images/adoption-guide.jpg');
    }

    public static function partner(?string $path): string
    {
        return self::forStoragePath($path, 'images/partners-animals.jpg');
    }

    public static function document(?string $path): string
    {
        return self::forStoragePath($path, 'images/adoption-guide.jpg');
    }
}
