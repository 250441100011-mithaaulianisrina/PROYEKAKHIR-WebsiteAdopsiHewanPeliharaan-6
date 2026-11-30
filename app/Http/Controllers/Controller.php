<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

abstract class Controller
{
    protected const NO_CHANGES_MESSAGE = 'Tidak ada perubahan yang dilakukan. Silakan ubah data terlebih dahulu jika ingin memperbarui informasi.';

    /**
     * Membandingkan daftar pasangan [nilai_lama, nilai_baru] dan file unggahan
     * untuk menentukan apakah terdapat perubahan nyata pada formulir.
     *
     * @param  array<int, array{0: mixed, 1: mixed, 2?: string}>  $comparisons  Setiap item: [nilaiLama, nilaiBaru, tipeOpsional ('scalar'|'bool'|'date'|'datetime'|'array')]
     * @param  array<int, string>  $fileKeys
     */
    protected function hasFormChanges(array $comparisons, ?Request $request = null, array $fileKeys = []): bool
    {
        if ($request) {
            foreach ($fileKeys as $key) {
                if ($request->hasFile($key)) {
                    return true;
                }
            }
        }

        foreach ($comparisons as $item) {
            $old = $item[0] ?? null;
            $new = $item[1] ?? null;
            $type = $item[2] ?? 'scalar';

            if ($this->valuesDiffer($old, $new, $type)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Mengembalikan redirect informatif ketika tidak ada perubahan data.
     */
    protected function noChangesRedirect(?string $route = null, string $message = self::NO_CHANGES_MESSAGE): RedirectResponse
    {
        return ($route ? redirect()->route($route) : back())->with('info', $message);
    }

    protected function ensureOwnUser(Request $request, User $user): void
    {
        $currentUser = $request->user();

        abort_unless($currentUser instanceof User && $user->is($currentUser), 403);
    }

    private function valuesDiffer(mixed $old, mixed $new, string $type): bool
    {
        return match ($type) {
            'bool' => (bool) $old !== (bool) $new,
            'date' => $this->normalizeDate($old, 'Y-m-d') !== $this->normalizeDate($new, 'Y-m-d'),
            'datetime' => $this->normalizeDate($old, 'Y-m-d H:i') !== $this->normalizeDate($new, 'Y-m-d H:i'),
            'array' => $this->normalizeArray($old) !== $this->normalizeArray($new),
            default => $this->normalizeScalar($old) !== $this->normalizeScalar($new),
        };
    }

    private function normalizeScalar(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $trimmed = trim((string) $value);

        return $trimmed === '' ? null : $trimmed;
    }

    private function normalizeDate(mixed $value, string $format): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if ($value instanceof CarbonInterface) {
            return $value->format($format);
        }

        try {
            return Carbon::parse((string) $value)->format($format);
        } catch (\Throwable) {
            return trim((string) $value);
        }
    }

    private function normalizeArray(mixed $value): array
    {
        if (!is_array($value)) {
            return [];
        }
        $normalized = array_map(fn ($v) => $this->normalizeScalar($v), $value);
        $normalized = array_filter($normalized, fn ($v) => $v !== null);
        sort($normalized);

        return array_values($normalized);
    }
}
