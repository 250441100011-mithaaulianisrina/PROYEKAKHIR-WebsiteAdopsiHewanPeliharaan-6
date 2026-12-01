<?php

namespace App\Support;

use Illuminate\Filesystem\FilesystemAdapter;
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
        if (! $path) {
            return;
        }

        $disk = $disk ?: self::mediaDisk();

        try {
            if (Storage::disk($disk)->exists($path)) {
                Storage::disk($disk)->delete($path);
            }
        } catch (\Throwable) {
            // Abaikan error remote storage saat menghapus berkas lama agar transaksi utama tidak gagal.
        }
    }

    public static function forStoragePath(?string $path, string $fallback, ?string $disk = null): string
    {
        if (! $path) {
            return asset($fallback);
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        $path = ltrim($path, '/');
        $disk = $disk ?: self::mediaDisk();

        if ($disk !== 'public') {
            $publicBaseUrl = config("filesystems.disks.{$disk}.url");
            if (is_string($publicBaseUrl) && $publicBaseUrl !== '') {
                return rtrim($publicBaseUrl, '/').'/'.$path;
            }

            $diskConfig = config("filesystems.disks.{$disk}", []);
            if (! empty($diskConfig['key']) && ! empty($diskConfig['secret']) && ! empty($diskConfig['endpoint'])) {
                try {
                    return Storage::disk($disk)->url($path);
                } catch (\Throwable) {
                    // Fallback ke disk public lokal jika disk remote gagal membentuk URL.
                }
            }
        }

        if ($disk === 'supabase_media') {
            /** @var FilesystemAdapter $mediaDisk */
            $mediaDisk = Storage::disk($disk);

            if ($mediaDisk->exists($path)) {
                return $mediaDisk->url($path);
            }
        }

        // Fallback untuk file lama yang masih tersimpan lokal.
        if (Storage::disk('public')->exists($path)) {
            return asset('storage/'.$path);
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
            self::documentDisk()
        );
    }
}
