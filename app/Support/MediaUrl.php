<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaUrl
{
    public static function mediaDisk(): string
    {
        return config('filesystems.media_disk', 'public');
    }

    public static function documentDisk(): string
    {
        return config('filesystems.document_disk', 'public');
    }

    public static function deleteIfExists(?string $path, ?string $disk = null): void
    {
        if (!$path) {
            return;
        }

        $disk = $disk ?: self::mediaDisk();

        if (Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }

    public static function forStoragePath(?string $path, string $fallback, ?string $disk = null): string
    {
        if (!$path) {
            return asset($fallback);
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $path = ltrim($path, '/');
        $disk = $disk ?: config('filesystems.media_disk', 'public');

        if ($disk !== 'public') {
            $publicBaseUrl = config("filesystems.disks.{$disk}.url");
            if (is_string($publicBaseUrl) && $publicBaseUrl !== '') {
                return rtrim($publicBaseUrl, '/') . '/' . $path;
            }

            try {
                return Storage::disk($disk)->url($path);
            } catch (\Throwable) {
                // Fallback ke disk public lokal jika disk remote belum terkonfigurasi.
            }
        }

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
        return self::forStoragePath(
            $path,
            'images/adoption-guide.jpg',
            config('filesystems.document_disk', 'public')
        );
    }
}
