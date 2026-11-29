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

    $urgency = $announcement->computedUrgencyStatus();
    $urgencyLabel = $announcement->computedUrgencyLabel();

    $urgencyClass = match ($urgency) {
        'expired' => 'expired',
        'urgent' => 'urgent',
        'very_urgent' => 'very-urgent',
        default => '',
    };

    $urgencyStyle = match ($urgency) {
        'expired' => 'background:#4b5563;color:#ffffff;',
        'urgent' => 'background:#d97706;color:#ffffff;',
        'very_urgent' => 'background:#b91c1c;color:#ffffff;',
        default => 'background:#2d6a4f;color:#ffffff;',
    };

    $deadlineWib = $announcement->deadlineAtWib();
    $remainingDays = $announcement->remainingDaysClampedWib();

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
                src="{{ $primaryPhoto?->photo_url ?? asset('images/category-dog.jpg') }}"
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
            <span class="catalog-urgency {{ $urgencyClass }}" style="{{ $urgencyStyle }}">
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

        @if ($deadlineWib && $announcement->publication_status !== 'adopted')
            <div style="margin-top:8px;font-size:11px;color:#4b5563;display:flex;align-items:center;justify-content:space-between;gap:6px;">
                <span>Deadline: <strong>{{ $deadlineWib->translatedFormat('d M Y') }}</strong></span>
                <span>Sisa: <strong>{{ $remainingDays }} hari</strong></span>
            </div>
        @endif

        @if ($urgency === 'expired' && $announcement->publication_status !== 'adopted')
            <div style="margin-top:8px;padding:8px 10px;border-radius:10px;background:#f3f4f6;border:1px solid #d1d5db;color:#374151;font-size:11px;line-height:1.45;">
                <strong>Terlewati:</strong> Deadline telah terlewati. Menunggu konfirmasi pemilik mengenai ketersediaan hewan.
            </div>
        @endif

        <a
            href="{{ route('public.announcements.show', $announcement->slug) }}"
            class="catalog-detail-button"
        >
            <span>Lihat Detail Hewan</span>
            <span aria-hidden="true">→</span>
        </a>
    </div>
</article>
