<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class AnimalPhotoValidator
{
    public static function validateUniqueFiles(array $photos): void
    {
        $exactHashes = [];
        $perceptualHashes = [];

        foreach ($photos as $index => $photo) {
            if (!$photo instanceof UploadedFile) {
                continue;
            }

            $exactHash = hash_file('sha256', $photo->getRealPath());

            if (isset($exactHashes[$exactHash])) {
                throw ValidationException::withMessages([
                    'photos' => 'Foto yang dipilih masih mengandung file yang sama. Pilih foto yang berbeda dan bervariasi untuk hewan tersebut.',
                ]);
            }

            $exactHashes[$exactHash] = $index;

            $perceptualHash = self::perceptualHash($photo);

            if ($perceptualHash !== null) {
                foreach ($perceptualHashes as $otherHash) {
                    if (self::hammingDistance($perceptualHash, $otherHash) <= 5) {
                        throw ValidationException::withMessages([
                            'photos' => 'Beberapa foto terdeteksi sama atau terlalu mirip. Unggah foto yang menampilkan sudut, posisi, atau kondisi hewan yang berbeda.',
                        ]);
                    }
                }

                $perceptualHashes[] = $perceptualHash;
            }
        }
    }

    private static function perceptualHash(UploadedFile $photo): ?string
    {
        $type = @exif_imagetype($photo->getRealPath());

        $image = match ($type) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($photo->getRealPath()),
            IMAGETYPE_PNG => @imagecreatefrompng($photo->getRealPath()),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp')
                ? @imagecreatefromwebp($photo->getRealPath())
                : false,
            default => false,
        };

        if (!$image instanceof \GdImage) {
            return null;
        }

        $small = imagecreatetruecolor(8, 8);

        if (!$small instanceof \GdImage) {
            imagedestroy($image);
            return null;
        }

        imagecopyresampled($small, $image, 0, 0, 0, 0, 8, 8, imagesx($image), imagesy($image));
        imagedestroy($image);

        $grayscale = [];

        for ($y = 0; $y < 8; $y++) {
            for ($x = 0; $x < 8; $x++) {
                $rgb = imagecolorat($small, $x, $y);
                $red = ($rgb >> 16) & 0xff;
                $green = ($rgb >> 8) & 0xff;
                $blue = $rgb & 0xff;
                $grayscale[] = (int) round(($red * 299 + $green * 587 + $blue * 114) / 1000);
            }
        }

        imagedestroy($small);

        $average = array_sum($grayscale) / count($grayscale);
        $hash = '';

        foreach ($grayscale as $value) {
            $hash .= $value >= $average ? '1' : '0';
        }

        return $hash;
    }

    private static function hammingDistance(string $left, string $right): int
    {
        $distance = 0;
        $length = min(strlen($left), strlen($right));

        for ($i = 0; $i < $length; $i++) {
            if ($left[$i] !== $right[$i]) {
                $distance++;
            }
        }

        return $distance;
    }
}
