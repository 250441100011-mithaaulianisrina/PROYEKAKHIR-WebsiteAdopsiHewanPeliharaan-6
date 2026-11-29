@props([
    'name' => '',
    'size' => 'md',  // sm | md | lg
    'shape' => 'rounded-xl', // rounded-xl | rounded-full
])

@php
    /**
     * Generate inisial dari nama organisasi.
     * Contoh:
     *   "Arapet Care Bangkalan"      → AC
     *   "Animal Friends Community"   → AF
     *   "Rumah Peduli Satwa"         → RP
     *   "Yayasan Kucing Bahagia"     → YK
     *   "K9 Rescue"                  → KR
     */
    $words = preg_split('/[\s\-\_]+/', trim($name));
    // Ambil kata bermakna (lewati kata penghubung pendek)
    $stopwords = ['dan', 'atau', 'di', 'ke', 'dari', 'untuk', 'the', 'and', 'of', 'for'];
    $meaningful = array_filter($words, fn($w) => strlen($w) > 1 && !in_array(strtolower($w), $stopwords));
    $meaningful = array_values($meaningful);

    if (count($meaningful) >= 2) {
        $initials = strtoupper(mb_substr($meaningful[0], 0, 1) . mb_substr($meaningful[1], 0, 1));
    } elseif (count($meaningful) === 1) {
        $initials = strtoupper(mb_substr($meaningful[0], 0, min(2, mb_strlen($meaningful[0]))));
    } else {
        $initials = strtoupper(mb_substr($name, 0, 2));
    }

    /**
     * Palet warna — 8 kombinasi harmonis bertema AnimalFriends (teal-forest + warm accent).
     * Dipilih deterministik dari nama agar konsisten antar page load.
     */
    $palettes = [
        // bg, text, ring
        ['#133b42', '#f3c87b', '#1e5460'],  // Teal gelap + emas
        ['#233d32', '#d4f0dc', '#2f5240'],  // Forest hijau + mint
        ['#4a1428', '#ffd6e0', '#6b1f3a'],  // Maroon + blush
        ['#1d3b72', '#c8deff', '#274f96'],  // Biru navy + sky
        ['#3d2b00', '#ffe8b3', '#5a3f00'],  // Coklat amber + kuning
        ['#1a4035', '#b8f0d8', '#24573f'],  // Sage hijau + seafoam
        ['#5c1a1a', '#fddcdc', '#7a2525'],  // Merah bata + rose muda
        ['#0d2d45', '#c0e8ff', '#174060'],  // Biru petrol + langit
    ];
    $paletteIndex = crc32($name) % count($palettes);
    if ($paletteIndex < 0) $paletteIndex += count($palettes);
    [$bg, $fg, $ring] = $palettes[$paletteIndex];

    // Ukuran
    $sizeClass = match($size) {
        'sm'  => 'w-8 h-8 text-xs',
        'lg'  => 'w-14 h-14 text-base',
        default => 'w-11 h-11 text-sm',
    };
@endphp

<span
    class="{{ $sizeClass }} {{ $shape }} shrink-0 inline-flex items-center justify-center font-bold leading-none select-none"
    style="background-color: {{ $bg }}; color: {{ $fg }}; box-shadow: 0 0 0 2px {{ $ring }};"
    title="{{ $name }}"
    aria-label="Inisial {{ $name }}"
>
    {{ $initials }}
</span>
