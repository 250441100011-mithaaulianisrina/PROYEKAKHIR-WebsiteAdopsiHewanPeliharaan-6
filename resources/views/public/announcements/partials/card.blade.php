@php
    $animal = $announcement->animal;

    $primaryPhoto = $animal?->photos
        ->firstWhere('is_primary', true)
        ?? $animal?->photos->first();

    $age = $animal?->age_description;

    if (!$age && $animal?->birth_date) {
        $birthDate = \Illuminate\Support\Carbon::parse($animal->birth_date);
        $years = $birthDate->diffInYears(now());
        $months = $birthDate->copy()->addYears($years)->diffInMonths(now());

        if ($years > 0) {
            $age = $years . ' tahun';
        } elseif ($months > 0) {
            $age = $months . ' bulan';
        } else {
            $age = 'Belum 1 bulan';
        }
    }

    $urgency = $announcement->urgency_level;

    $urgencyLabel = match ($urgency) {
        'urgent' => 'Mendesak',
        'very_urgent' => 'Sangat Mendesak',
        default => 'Normal',
    };

    $urgencyClass = match ($urgency) {
        'urgent' => 'urgent',
        'very_urgent' => 'very-urgent',
        default => '',
    };

    $categoryName = $animal?->animalType?->animalCategory?->name
        ?? 'Hewan';

    $typeName = $animal?->animalType?->name
        ?? 'Jenis tidak diketahui';

    $location = collect([
        $announcement->city,
        $announcement->province,
    ])->filter()->implode(', ');

    $isFav = in_array($announcement->id, $favoritedIds ?? []);
    $paletteIndex = (($cardIndex ?? 0) % 6) + 1;
@endphp

<article class="catalog-card catalog-palette-{{ $paletteIndex }}">
    <div class="catalog-card-image">
        @if ($primaryPhoto)
            <img
                src="{{ \Illuminate\Support\Str::startsWith($primaryPhoto->photo_path, ['http://', 'https://'])
                    ? $primaryPhoto->photo_path
                    : asset('storage/' . ltrim($primaryPhoto->photo_path, '/')) }}"
                alt="{{ $animal?->name ?? 'Hewan adopsi' }}"
                loading="lazy"
            >
        @else
            <div class="catalog-no-image">
                <x-cute-animal-svg name="paw-heart" size="42" />
            </div>
        @endif

        @if ($announcement->publication_status === 'adopted')
            <span class="catalog-urgency" style="background:#193027;color:#f3c87b;border:1px solid rgba(243,200,123,0.45);">
                Sudah Diadopsi
            </span>
        @else
            <span class="catalog-urgency {{ $urgencyClass }}">
                {{ $urgencyLabel }}
            </span>
        @endif

        @auth
            @role('Member')
                <form action="{{ route('member.favorites.toggle', $announcement->id) }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="catalog-fav-btn {{ $isFav ? 'is-favorited' : '' }}"
                        title="{{ $isFav ? 'Hapus dari favorit' : 'Simpan ke favorit' }}"
                        aria-label="{{ $isFav ? 'Hapus dari favorit' : 'Simpan ke favorit' }}"
                    >
                        <x-lucide-icon name="heart" size="16" class="{{ $isFav ? 'fill-current' : '' }}" />
                    </button>
                </form>
            @endrole
        @else
            <a
                href="{{ route('public.announcements.action', ['slug' => $announcement->slug, 'action' => 'favorite']) }}"
                class="catalog-fav-btn"
                title="Simpan ke favorit"
                aria-label="Simpan ke favorit"
            >
                <x-lucide-icon name="heart" size="16" />
            </a>
        @endauth
    </div>

    <div class="catalog-card-body">
        <div class="catalog-card-meta-top">
            <span class="catalog-card-category">
                {{ $categoryName }} • {{ $typeName }}
            </span>
        </div>

        <h3 class="catalog-card-title">
            {{ $animal?->name ?? $announcement->title }}
        </h3>

        <p class="catalog-card-description">
            {{ \Illuminate\Support\Str::limit(
                $announcement->story
                ?? $animal?->description
                ?? 'Sahabat kecil ini sedang menantikan keluarga baru.',
                95
            ) }}
        </p>

        <div class="catalog-card-info">
            @if ($animal?->breed)
                <span style="display:inline-flex;align-items:center;gap:4px;">
                    <x-lucide-icon name="paw-print" size="12" />
                    {{ $animal->breed }}
                </span>
            @endif

            @if ($age)
                <span style="display:inline-flex;align-items:center;gap:4px;">
                    <x-lucide-icon name="clock" size="12" />
                    {{ $age }}
                </span>
            @endif

            @if ($animal?->sex)
                <span>
                    {{ $animal->sex === 'male' ? '♂ Jantan' : '♀ Betina' }}
                </span>
            @endif
        </div>

        <div class="catalog-card-location" style="display:flex;align-items:center;gap:5px;">
            <x-lucide-icon name="map-pin" size="13" />
            <span>{{ $location ?: 'Lokasi belum tersedia' }}</span>
        </div>

        <a
            href="{{ route('public.announcements.show', $announcement->slug) }}"
            class="catalog-detail-button"
        >
            <span>Lihat Detail Hewan</span>
            <span aria-hidden="true">→</span>
        </a>
    </div>
</article>
