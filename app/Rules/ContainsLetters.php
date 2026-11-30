<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class ContainsLetters implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return;
        }

        if (!is_scalar($value)) {
            $fail('Teks harus mengandung minimal satu huruf; angka saja tidak diperbolehkan.');

            return;
        }

        $text = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = strip_tags($text);

        if (preg_match('/\p{L}/u', $text) !== 1) {
            $fail('Teks harus mengandung minimal satu huruf; angka saja tidak diperbolehkan.');
        }
    }
}
