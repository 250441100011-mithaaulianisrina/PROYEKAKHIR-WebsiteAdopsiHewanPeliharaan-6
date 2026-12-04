@extends('layouts.public')

@section('title', ($announcement->animal?->name ?? 'Detail Hewan') . ' - AnimalFriends')

@section('content')

@include('layouts.partials.public-navbar')

@php
    $animal = $announcement->animal;

    $photos = $animal?->photos
        ? $animal->photos->sortBy('sort_order')->values()
        : collect();

    $primaryPhoto = $photos->firstWhere('is_primary', true)
        ?? $photos->first();

    $photoUrl = fn ($path) => \App\Support\MediaUrl::animal($path);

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

    $urgencyInlineStyle = match ($urgency) {
        'expired' => 'background:#4b5563;color:#ffffff;',
        'urgent' => 'background:#d97706;color:#ffffff;',
        'very_urgent' => 'background:#b91c1c;color:#ffffff;',
        default => 'background:#2d6a4f;color:#ffffff;',
    };

    $vaccinationLabel = match ($animal?->vaccination_status) {
        'complete' => 'Sudah Vaksin Lengkap',
        'incomplete', 'partial' => 'Belum / Vaksin Sebagian',
        'not_vaccinated' => 'Belum Vaksin',
        'unknown' => 'Belum Diketahui',
        default => $animal?->vaccination_status ?: 'Belum diinformasikan',
    };

    $sterilizationLabel = match ($animal?->sterilization_status) {
        'sterilized' => 'Sudah Steril',
        'not_sterilized' => 'Belum Steril',
        'unknown' => 'Belum Diketahui',
        default => $animal?->sterilization_status ?: 'Belum diinformasikan',
    };

    $categoryName = $animal?->animalType?->animalCategory?->name ?? 'Hewan';
    $typeName = $animal?->animalType?->name ?? 'Jenis tidak diketahui';

    $location = collect([
        $announcement->district,
        $announcement->city,
        $announcement->province,
    ])->filter()->implode(', ');

    $ownerName = $animal?->user?->name ?? 'Member AnimalFriends';

    $deadlineWib = $announcement->deadlineAtWib();
    $deadlineStatus = $announcement->deadlineStatus();
    $daysLeftWib = $announcement->daysUntilDeadlineWib();
    $daysLeftClamped = $announcement->remainingDaysClampedWib();
    $deadlineBadgeText = match ($deadlineStatus) {
        'expired' => 'Terlewati (Sisa 0 hari)',
        'urgent' => 'Sangat Dekat (Sisa ' . $daysLeftClamped . ' hari)',
        'warning' => 'Mendekati Batas Waktu (H-' . $daysLeftClamped . ')',
        'safe' => 'Aktif (Sisa ' . $daysLeftClamped . ' hari)',
        default => 'Belum Ditentukan',
    };
    $initialSummary = match (true) {
        !$deadlineWib => 'Batas waktu pengumuman belum ditentukan oleh pengelola.',
        $daysLeftWib < 0 => 'Deadline telah terlewati pada ' . $deadlineWib->translatedFormat('d F Y') . ' WIB (Sisa 0 hari).',
        $daysLeftWib === 0 => 'Berakhir hari ini (' . $deadlineWib->translatedFormat('d F Y') . ' pukul ' . $deadlineWib->format('H:i') . ' WIB) • Sisa 0 hari.',
        default => 'Pengumuman ini akan berakhir dalam ' . $daysLeftClamped . ' hari.',
    };
@endphp

<div class="af-detail-page">
    <div class="af-detail-ambient" aria-hidden="true"></div>

    <main class="af-detail-container">

        {{-- TOP BAR --}}
        <div class="af-detail-top-bar">
            <a href="{{ route('public.announcements.index') }}" class="af-detail-back">
                <x-lucide-icon name="arrow-left" size="16" />
                <span>Kembali ke Cari Hewan</span>
            </a>

            @auth
                @role('Member')
                    <form action="{{ route('member.favorites.toggle', $announcement->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="af-detail-fav-btn {{ ($isFavorited ?? false) ? 'is-favorited' : '' }}">
                            <x-lucide-icon name="heart" size="16" class="{{ ($isFavorited ?? false) ? 'is-filled' : '' }}" />
                            <span>{{ ($isFavorited ?? false) ? 'Tersimpan di Favorit' : 'Simpan ke Favorit' }}</span>
                        </button>
                    </form>
                @endrole
            @else
                <a
                    href="{{ route('public.announcements.action', ['slug' => $announcement->slug, 'action' => 'favorite']) }}"
                    class="af-detail-fav-btn"
                    title="Simpan ke favorit"
                    aria-label="Simpan ke favorit"
                >
                    <x-lucide-icon name="heart" size="16" />
                    <span>Simpan ke Favorit</span>
                </a>
            @endauth
        </div>

        <div class="af-detail-layout">

            {{-- GALERI FOTO / CAROUSEL + LIGHTBOX --}}
            @php
                $initialPhotoIndex = $primaryPhoto
                    ? max(0, $photos->search(fn ($p) => $p->id === $primaryPhoto->id))
                    : 0;
            @endphp
            <section class="af-detail-gallery" aria-label="Galeri Foto Hewan">
                <div class="af-gallery-frame">
                    <div class="af-detail-main-image" id="detailMainImageBox">
                        @if ($primaryPhoto)
                            <img
                                id="mainAnimalImage"
                                src="{{ $photoUrl($primaryPhoto->photo_path) }}"
                                alt="{{ $animal?->name ?? 'Foto hewan adopsi' }}"
                                onclick="openPhotoLightbox()"
                            >
                            <button
                                type="button"
                                class="af-gallery-zoom-btn"
                                onclick="openPhotoLightbox()"
                                aria-label="Perbesar foto hewan"
                                title="Perbesar foto"
                            >
                                <x-lucide-icon name="maximize-2" size="16" />
                                <span>Perbesar</span>
                            </button>
                            @if ($photos->count() > 1)
                                <button type="button" class="af-slider-btn af-slider-prev" onclick="stepAnimalImage(-1)" aria-label="Foto sebelumnya">
                                    <x-lucide-icon name="chevron-left" size="20" />
                                </button>
                                <button type="button" class="af-slider-btn af-slider-next" onclick="stepAnimalImage(1)" aria-label="Foto berikutnya">
                                    <x-lucide-icon name="chevron-right" size="20" />
                                </button>
                                <span class="af-photo-counter" id="photoCounter">
                                    <x-lucide-icon name="camera" size="13" />
                                    <span>{{ $initialPhotoIndex + 1 }} / {{ $photos->count() }}</span>
                                </span>
                            @endif
                        @else
                            <div class="af-image-placeholder">
                                <x-lucide-icon name="paw-print" size="56" />
                            </div>
                        @endif
                    </div>

                    @if ($photos->count() > 1)
                        <div class="af-gallery-thumbs-wrap">
                            <button type="button" class="af-thumb-nav-btn" onclick="scrollThumbnails(-1)" aria-label="Geser thumbnail ke kiri" title="Geser ke kiri">
                                <x-lucide-icon name="chevron-left" size="16" />
                            </button>
                            <div class="af-detail-thumbnails" id="detailThumbnails">
                                @foreach ($photos as $idx => $photo)
                                    <button
                                        type="button"
                                        class="af-detail-thumbnail {{ $photo->id === $primaryPhoto?->id ? 'active' : '' }}"
                                        onclick="changeAnimalImage(this, {{ $idx }})"
                                        data-image="{{ $photoUrl($photo->photo_path) }}"
                                        aria-label="Lihat foto {{ $loop->iteration }}"
                                    >
                                        <img
                                            src="{{ $photoUrl($photo->photo_path) }}"
                                            alt="Foto {{ $loop->iteration }}"
                                        >
                                    </button>
                                @endforeach
                            </div>
                            <button type="button" class="af-thumb-nav-btn" onclick="scrollThumbnails(1)" aria-label="Geser thumbnail ke kanan" title="Geser ke kanan">
                                <x-lucide-icon name="chevron-right" size="16" />
                            </button>
                        </div>
                        <p class="af-gallery-hint">
                            Geser foto atau pilih dari {{ $photos->count() }} thumbnail • Ketuk foto untuk memperbesar
                        </p>
                    @endif
                </div>
            </section>

            {{-- INFORMASI UTAMA & KARTU BERWARNA --}}
            <section class="af-detail-info">

                <div class="af-detail-badges">
                    <span class="af-detail-badge af-badge-category">
                        <x-lucide-icon name="paw-print" size="14" />
                        <span>{{ $categoryName }} • {{ $typeName }}</span>
                    </span>

                    <span class="af-detail-badge af-badge-urgency {{ $urgencyClass }}" style="{{ $urgencyInlineStyle }}">
                        <x-lucide-icon name="alert-triangle" size="14" />
                        <span>{{ $urgencyLabel }}</span>
                    </span>
                </div>

                <h1 class="af-detail-title">
                    {{ $animal?->name ?? $announcement->title }}
                </h1>

                <p class="af-detail-subtitle">
                    {{ $animal?->breed ?: 'Ras tidak diketahui' }}
                </p>

                <div class="af-detail-location-pill">
                    <x-lucide-icon name="map-pin" size="16" />
                    <span>{{ $location ?: 'Lokasi belum tersedia' }}</span>
                </div>

                {{-- 1. INFORMASI DASAR HEWAN (SAGE GREEN) --}}
                <div class="af-info-card af-card-sage">
                    <div class="af-info-card-head">
                        <span class="af-info-icon"><x-lucide-icon name="paw-print" size="18" /></span>
                        <h2>Informasi Hewan</h2>
                    </div>

                    <div class="af-spec-grid">
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="sparkles" size="13" /> Nama Hewan</span>
                            <span class="af-spec-value">{{ $animal?->name ?? '-' }}</span>
                        </div>
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="paw-print" size="13" /> Kategori</span>
                            <span class="af-spec-value">{{ $categoryName }}</span>
                        </div>
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="tag" size="13" /> Jenis Hewan</span>
                            <span class="af-spec-value">{{ $typeName }}</span>
                        </div>
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="tag" size="13" /> Ras</span>
                            <span class="af-spec-value">{{ $animal?->breed ?: '-' }}</span>
                        </div>
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="calendar" size="13" /> Usia</span>
                            <span class="af-spec-value">{{ $age ?: 'Tidak diketahui' }}</span>
                        </div>
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="user" size="13" /> Jenis Kelamin</span>
                            <span class="af-spec-value">{{ $animal?->sex === 'male' ? 'Jantan' : ($animal?->sex === 'female' ? 'Betina' : '-') }}</span>
                        </div>
                    </div>
                </div>

                {{-- 2. KONDISI & KESEHATAN (SOFT OLIVE) --}}
                <div class="af-info-card af-card-olive">
                    <div class="af-info-card-head">
                        <span class="af-info-icon"><x-lucide-icon name="heart-pulse" size="18" /></span>
                        <h2>Kondisi dan Kesehatan</h2>
                    </div>

                    <div class="af-spec-grid">
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="heart-pulse" size="13" /> Kondisi Kesehatan</span>
                            <span class="af-spec-value">{{ $animal?->health_condition ?: 'Belum diinformasikan' }}</span>
                        </div>
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="shield-check" size="13" /> Status Vaksinasi</span>
                            <span class="af-spec-value">{{ $vaccinationLabel }}</span>
                        </div>
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="stethoscope" size="13" /> Status Sterilisasi</span>
                            <span class="af-spec-value">{{ $sterilizationLabel }}</span>
                        </div>
                        <div class="af-spec-item">
                            <span class="af-spec-label"><x-lucide-icon name="sparkles" size="13" /> Kebutuhan Khusus</span>
                            <span class="af-spec-value">{{ $animal?->special_needs ?: 'Tidak ada informasi khusus' }}</span>
                        </div>
                    </div>
                </div>

                {{-- 3. CERITA PENGUMUMAN (WARM CREAM) --}}
                <div class="af-info-card af-card-cream">
                    <div class="af-info-card-head">
                        <span class="af-info-icon"><x-lucide-icon name="book-open" size="18" /></span>
                        <h2>Cerita Pengumuman</h2>
                    </div>
                    <p class="af-info-prose">{{ $announcement->story ?: 'Belum ada cerita pengumuman.' }}</p>
                </div>

                {{-- 4. ALASAN PENGAJUAN ADOPSI (SOFT PEACH) --}}
                <div class="af-info-card af-card-peach">
                    <div class="af-info-card-head">
                        <span class="af-info-icon"><x-lucide-icon name="sparkles" size="18" /></span>
                        <h2>Alasan Pengajuan Adopsi</h2>
                    </div>
                    <p class="af-info-prose">{{ $announcement->adoption_reason ?: 'Belum ada informasi alasan adopsi.' }}</p>
                </div>

                {{-- 5. KETENTUAN & SYARAT ADOPTER (DUSTY BLUE) --}}
                <div class="af-info-card af-card-blue">
                    <div class="af-info-card-head">
                        <span class="af-info-icon"><x-lucide-icon name="clipboard-check" size="18" /></span>
                        <h2>Ketentuan &amp; Syarat Adopter</h2>
                    </div>
                    <p class="af-info-prose" style="white-space: pre-line;">{{ $announcement->adoption_requirements ?: 'Silakan ikuti prosedur pemeriksaan calon adopter bersama petugas AnimalFriends.' }}</p>
                </div>

                {{-- 6. INFORMASI PENGUNGGAH (MUTED TERRACOTTA) --}}
                <div class="af-info-card af-card-terracotta">
                    <div class="af-info-card-head">
                        <span class="af-info-icon"><x-lucide-icon name="user-check" size="18" /></span>
                        <h2>Informasi Pengunggah</h2>
                    </div>
                    <div class="af-owner-row">
                        <div class="af-owner-avatar">
                            <x-lucide-icon name="user-check" size="22" />
                        </div>
                        <div>
                            <div class="af-owner-name">{{ $ownerName }}</div>
                            <div class="af-owner-caption">Pengunggah Pengumuman Adopsi Terverifikasi</div>
                        </div>
                    </div>
                </div>

                {{-- 7. BATAS WAKTU PENGUMUMAN & COUNTDOWN WIB --}}
                <div
                    class="af-countdown-card is-{{ $deadlineStatus }}"
                    id="announcementCountdown"
                    @if ($deadlineWib) data-deadline-iso="{{ $deadlineWib->toIso8601String() }}" @endif
                    data-deadline-formatted="{{ $deadlineWib ? $deadlineWib->translatedFormat('d F Y') : '' }}"
                >
                    <div class="af-countdown-header">
                        <div class="af-countdown-title-wrap">
                            <span class="af-countdown-icon" aria-hidden="true">
                                <x-lucide-icon name="clock" size="20" />
                            </span>
                            <div>
                                <strong>Batas Waktu Pengumuman Adopsi</strong>
                                <span class="af-countdown-date">
                                    <x-lucide-icon name="calendar" size="13" />
                                    @if ($deadlineWib)
                                        <span>{{ $deadlineWib->translatedFormat('d F Y') }} • {{ $deadlineWib->format('H:i') }} WIB</span>
                                    @else
                                        <span>Tanggal batas waktu belum tersedia</span>
                                    @endif
                                </span>
                            </div>
                        </div>

                        <span class="af-countdown-status-badge" id="countdownStatusBadge">
                            {{ $deadlineBadgeText }}
                        </span>
                    </div>

                    <p class="af-countdown-summary" id="countdownSummary">
                        {{ $initialSummary }}
                    </p>

                    @if ($urgency === 'expired' && $announcement->publication_status !== 'adopted')
                        <div style="margin-top:12px;padding:14px 16px;border-radius:12px;background:#fef3c7;border:1px solid #f59e0b;color:#78350f;font-size:13px;line-height:1.55;">
                            <strong style="display:block;margin-bottom:4px;">Status: Terlewati — Menunggu Konfirmasi Pemilik</strong>
                            Pengumuman adopsi ini telah melewati batas waktu yang ditentukan. Saat ini tim AnimalFriends sedang menunggu konfirmasi dari pemilik mengenai ketersediaan hewan. Ada kemungkinan hewan telah diadopsi atau tidak lagi tersedia melalui pihak lain di luar AnimalFriends. Oleh karena itu, ketersediaan hewan belum dapat dipastikan. Silakan tunggu konfirmasi lebih lanjut sebelum mengajukan permohonan adopsi.
                        </div>
                    @endif

                    @if ($deadlineWib)
                        <div class="af-countdown-grid" id="countdownGrid" aria-live="polite">
                            <div class="af-countdown-box">
                                <span class="af-countdown-num" id="cdDays">00</span>
                                <span class="af-countdown-label">Hari</span>
                            </div>
                            <div class="af-countdown-box">
                                <span class="af-countdown-num" id="cdHours">00</span>
                                <span class="af-countdown-label">Jam</span>
                            </div>
                            <div class="af-countdown-box">
                                <span class="af-countdown-num" id="cdMinutes">00</span>
                                <span class="af-countdown-label">Menit</span>
                            </div>
                            <div class="af-countdown-box">
                                <span class="af-countdown-num" id="cdSeconds">00</span>
                                <span class="af-countdown-label">Detik</span>
                            </div>
                        </div>
                    @endif
                </div>

            </section>
        </div>

        @php
            $isAdopted = $announcement->publication_status === 'adopted';
            $isAnnouncementOwner = auth()->check() && $animal && (int) $animal->user_id === (int) auth()->id();
            $consultUrl = auth()->check()
                ? route('conversations.consult', $announcement->slug)
                : route('public.announcements.action', ['slug' => $announcement->slug, 'action' => 'consult']);
            $adoptUrl = auth()->check()
                ? route('member.applications.create', $announcement->slug)
                : route('public.announcements.action', ['slug' => $announcement->slug, 'action' => 'adopt']);
        @endphp

        @if ($isAdopted)
            <section class="af-application-cta">
                <div class="af-cta-glow" aria-hidden="true"></div>
                <div class="af-cta-content">
                    <span class="af-cta-eyebrow">
                        <x-lucide-icon name="check-circle-2" size="14" />
                        <span>STATUS ADOPSI</span>
                    </span>
                    <h2>{{ $animal?->name ?? 'Hewan ini' }} sudah resmi menemukan keluarga barunya.</h2>
                    <p>
                        Terima kasih atas perhatian Anda. Pengajuan adopsi baru untuk pengumuman ini telah ditutup karena proses adopsi telah selesai.
                    </p>
                </div>
                <div class="af-cta-actions">
                    <a href="{{ route('public.announcements.index') }}" class="af-cta-button">
                        <x-lucide-icon name="paw-print" size="18" />
                        <span>Lihat Hewan Lainnya</span>
                        <x-lucide-icon name="arrow-up-right" size="18" class="af-cta-arrow" />
                    </a>
                </div>
            </section>
        @else
            {{-- BAGIAN AKSI 1: TANYA LEBIH LANJUT --}}
            <section
                style="margin-top:42px;border-radius:24px;padding:30px 36px;background:linear-gradient(135deg,#fbf7ee 0%,#f4ebd7 100%);border:1px solid #dfd0af;box-shadow:0 16px 36px rgba(35,61,50,0.08);display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap;"
            >
                <div style="flex:1;min-width:260px;">
                    <span style="display:inline-flex;align-items:center;gap:6px;color:#233d32;font-size:11px;font-weight:800;letter-spacing:1.8px;text-transform:uppercase;margin-bottom:8px;">
                        <x-lucide-icon name="message-circle" size="14" />
                        <span>KONSULTASI &amp; INFORMASI HEWAN</span>
                    </span>
                    <h2 style="margin:0 0 8px;color:#1b342a;font-family:'Playfair Display',serif;font-size:clamp(21px,2.5vw,27px);line-height:1.25;">
                        Ingin Bertanya Mengenai {{ $animal?->name ?? 'Hewan Ini' }}?
                    </h2>
                    <p style="margin:0;color:#46584f;font-size:14px;line-height:1.7;max-width:600px;">
                        Masih memiliki pertanyaan mengenai hewan ini? Hubungi tim AnimalFriends untuk mendapatkan informasi lebih lanjut mengenai kondisi, karakteristik, dan proses adopsinya.
                    </p>
                </div>

                <div style="display:flex;flex-direction:column;align-items:flex-start;gap:8px;min-width:220px;">
                    @auth
                        @role('Member')
                            @if ($isAnnouncementOwner)
                                <span style="font-size:13px;color:#5a6961;font-weight:600;">
                                    Ini adalah pengumuman hewan milik Anda sendiri.
                                </span>
                            @else
                                <a
                                    href="{{ $consultUrl }}"
                                    style="display:inline-flex;align-items:center;justify-content:center;gap:10px;padding:14px 24px;border-radius:14px;background:#233d32;color:#f3c87b;font-weight:700;font-size:14px;text-decoration:none;border:1px solid #1b342a;box-shadow:0 10px 22px rgba(27,52,42,0.18);transition:transform .2s ease,background-color .2s ease;"
                                    onmouseover="this.style.transform='translateY(-2px)';this.style.background='#182c24';"
                                    onmouseout="this.style.transform='translateY(0)';this.style.background='#233d32';"
                                >
                                    <x-lucide-icon name="message-circle" size="18" />
                                    <span>Tanya Lebih Lanjut</span>
                                    <x-lucide-icon name="arrow-up-right" size="17" />
                                </a>
                            @endif
                        @else
                            <span style="font-size:13px;color:#5a6961;font-weight:600;">
                                Konsultasi hewan tersedia untuk akun Member.
                            </span>
                        @endrole
                    @else
                        <a
                            href="{{ $consultUrl }}"
                            style="display:inline-flex;align-items:center;justify-content:center;gap:10px;padding:14px 24px;border-radius:14px;background:#233d32;color:#f3c87b;font-weight:700;font-size:14px;text-decoration:none;border:1px solid #1b342a;box-shadow:0 10px 22px rgba(27,52,42,0.18);transition:transform .2s ease,background-color .2s ease;"
                            onmouseover="this.style.transform='translateY(-2px)';this.style.background='#182c24';"
                            onmouseout="this.style.transform='translateY(0)';this.style.background='#233d32';"
                        >
                            <x-lucide-icon name="message-circle" size="18" />
                            <span>Tanya Lebih Lanjut</span>
                            <x-lucide-icon name="arrow-up-right" size="17" />
                        </a>
                        <span style="font-size:12px;color:#5a6961;">
                            Perlu login terlebih dahulu untuk memulai percakapan.
                        </span>
                    @endauth
                </div>
            </section>

            {{-- BAGIAN AKSI 2: AJUKAN ADOPSI --}}
            <section class="af-application-cta" style="margin-top:24px;">
                <div class="af-cta-glow" aria-hidden="true"></div>
                <div class="af-cta-content">
                    <span class="af-cta-eyebrow">
                        <x-lucide-icon name="sparkles" size="14" />
                        <span>MULAI PERJALANAN ADOPSI</span>
                    </span>
                    <h2>Siap Memberikan Rumah Baru untuk {{ $animal?->name ?? 'Hewan Ini' }}?</h2>
                    <p>
                        Merasa cocok dan ingin memberikan rumah baru bagi hewan ini? Silakan ajukan permohonan adopsi melalui formulir yang tersedia. Tim AnimalFriends akan membantu memproses pengajuan Anda.
                    </p>
                </div>

                <div class="af-cta-actions">
                    @auth
                        @role('Member')
                            @if ($isAnnouncementOwner)
                                <span class="af-cta-note">
                                    Ini adalah pengumuman hewan milik Anda sendiri.
                                </span>
                            @elseif ($deadlineStatus === 'expired')
                                <button type="button" onclick="showExpiredAdoptionNotice()" class="af-cta-button">
                                    <x-lucide-icon name="heart" size="18" />
                                    <span>Ajukan Adopsi</span>
                                    <x-lucide-icon name="alert-circle" size="18" class="af-cta-arrow" />
                                </button>
                                <span class="af-cta-note">
                                    Pengumuman berstatus Terlewati. Klik tombol untuk melihat informasi ketersediaan.
                                </span>
                            @else
                                <a href="{{ $adoptUrl }}" class="af-cta-button">
                                    <x-lucide-icon name="heart" size="18" />
                                    <span>Ajukan Adopsi</span>
                                    <x-lucide-icon name="arrow-up-right" size="18" class="af-cta-arrow" />
                                </a>
                                <span class="af-cta-note">
                                    Formulir akan terhubung otomatis dengan profil {{ $animal?->name ?? 'hewan ini' }}.
                                </span>
                            @endif
                        @else
                            <span class="af-cta-note">
                                Pengajuan adopsi hanya tersedia untuk akun Member.
                            </span>
                        @endrole
                    @else
                        @if ($deadlineStatus === 'expired')
                            <button type="button" onclick="showExpiredAdoptionNotice()" class="af-cta-button">
                                <x-lucide-icon name="heart" size="18" />
                                <span>Ajukan Adopsi</span>
                                <x-lucide-icon name="alert-circle" size="18" class="af-cta-arrow" />
                            </button>
                            <span class="af-cta-note">
                                Pengumuman berstatus Terlewati. Klik tombol untuk melihat informasi ketersediaan.
                            </span>
                        @else
                            <a href="{{ $adoptUrl }}" class="af-cta-button">
                                <x-lucide-icon name="heart" size="18" />
                                <span>Ajukan Adopsi</span>
                                <x-lucide-icon name="arrow-up-right" size="18" class="af-cta-arrow" />
                            </a>
                            <span class="af-cta-note">
                                Anda akan diarahkan ke halaman login atau registrasi terlebih dahulu sebelum mengisi formulir adopsi.
                            </span>
                        @endif
                    @endauth
                </div>
            </section>

            @if ($deadlineStatus === 'expired' || session('expired_adoption_notice'))
                <div
                    id="expiredAdoptionNoticeBox"
                    role="alert"
                    aria-live="polite"
                    @if (!session('expired_adoption_notice')) hidden @endif
                    style="margin-top:16px;padding:18px 22px;border-radius:20px;background:linear-gradient(135deg,#fffbeb,#fef3c7);border:1.5px solid #f59e0b;color:#78350f;box-shadow:0 12px 28px rgba(180,83,9,0.12);"
                >
                    <div style="display:flex;align-items:flex-start;gap:12px;">
                        <span style="flex:0 0 auto;width:36px;height:36px;border-radius:12px;background:#fef08a;color:#b45309;display:inline-flex;align-items:center;justify-content:center;border:1px solid #f59e0b;">
                            <x-lucide-icon name="alert-triangle" size="20" />
                        </span>
                        <div style="flex:1;min-width:0;">
                            <strong style="display:block;font-size:15px;font-weight:800;color:#78350f;margin-bottom:4px;">
                                Hewan Berstatus Terlewati — Pengajuan Adopsi Belum Dapat Dibuka
                            </strong>
                            <p style="margin:0;font-size:13.5px;line-height:1.65;color:#92400e;">
                                {{ session('expired_adoption_notice') ?? 'Hewan ini memiliki status Terlewati sehingga ketersediaannya belum dapat dipastikan. Silakan tunggu konfirmasi lebih lanjut sebelum mengajukan permohonan adopsi. Anda juga dapat bertanya terlebih dahulu kepada Tim AnimalFriends melalui fitur konsultasi untuk memastikan ketersediaan hewan ini.' }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        @endif

    </main>
</div>

{{-- LIGHTBOX MODAL --}}
@if ($primaryPhoto)
    <div class="af-lightbox" id="photoLightbox" hidden role="dialog" aria-modal="true" aria-label="Pratinjau Foto Hewan">
        <button type="button" class="af-lightbox-close" onclick="closePhotoLightbox()" aria-label="Tutup pratinjau">
            <x-lucide-icon name="x" size="22" />
        </button>
        @if ($photos->count() > 1)
            <button type="button" class="af-lightbox-nav af-lightbox-prev" onclick="stepLightboxImage(-1)" aria-label="Foto sebelumnya">
                <x-lucide-icon name="chevron-left" size="26" />
            </button>
        @endif
        <div class="af-lightbox-stage">
            <img id="lightboxImage" src="{{ $photoUrl($primaryPhoto->photo_path) }}" alt="{{ $animal?->name ?? 'Foto hewan' }}">
        </div>
        @if ($photos->count() > 1)
            <button type="button" class="af-lightbox-nav af-lightbox-next" onclick="stepLightboxImage(1)" aria-label="Foto berikutnya">
                <x-lucide-icon name="chevron-right" size="26" />
            </button>
        @endif
    </div>
@endif

@include('layouts.partials.public-footer')

<script>
    let currentPhotoIndex = {{ $initialPhotoIndex ?? 0 }};

    function changeAnimalImage(button, index = null) {
        const mainImage = document.getElementById('mainAnimalImage');
        const lightboxImage = document.getElementById('lightboxImage');
        const thumbnails = Array.from(document.querySelectorAll('.af-detail-thumbnail'));
        const counter = document.querySelector('#photoCounter span');

        if (!mainImage || !button) return;

        mainImage.style.opacity = '0.35';
        setTimeout(function () {
            mainImage.src = button.dataset.image;
            mainImage.style.opacity = '1';
        }, 120);

        if (lightboxImage) {
            lightboxImage.src = button.dataset.image;
        }

        thumbnails.forEach(function (thumbnail, idx) {
            thumbnail.classList.remove('active');
            if (thumbnail === button) {
                currentPhotoIndex = idx;
            }
        });

        button.classList.add('active');
        if (index !== null) {
            currentPhotoIndex = index;
        }
        if (typeof button.scrollIntoView === 'function') {
            button.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
        }
        if (counter && thumbnails.length > 0) {
            counter.textContent = (currentPhotoIndex + 1) + ' / ' + thumbnails.length;
        }
    }

    function stepAnimalImage(delta) {
        const thumbnails = Array.from(document.querySelectorAll('.af-detail-thumbnail'));
        if (thumbnails.length === 0) return;
        const nextIndex = (currentPhotoIndex + delta + thumbnails.length) % thumbnails.length;
        changeAnimalImage(thumbnails[nextIndex], nextIndex);
    }

    function scrollThumbnails(direction) {
        const container = document.getElementById('detailThumbnails');
        if (!container) return;
        const step = Math.max(160, Math.floor(container.clientWidth * 0.75));
        container.scrollBy({ left: direction * step, behavior: 'smooth' });
    }

    function bindGallerySwipe(element) {
        if (!element) return;
        let startX = 0;
        let startY = 0;

        element.addEventListener('touchstart', function (e) {
            if (!e.touches || e.touches.length !== 1) return;
            startX = e.touches[0].clientX;
            startY = e.touches[0].clientY;
        }, { passive: true });

        element.addEventListener('touchend', function (e) {
            if (!e.changedTouches || e.changedTouches.length !== 1) return;
            const dx = e.changedTouches[0].clientX - startX;
            const dy = e.changedTouches[0].clientY - startY;
            if (Math.abs(dx) >= 40 && Math.abs(dx) > Math.abs(dy) * 1.2) {
                stepAnimalImage(dx < 0 ? 1 : -1);
            }
        }, { passive: true });
    }

    function showExpiredAdoptionNotice() {
        const box = document.getElementById('expiredAdoptionNoticeBox');
        if (!box) return;
        box.hidden = false;
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
        box.style.outline = '3px solid rgba(245, 158, 11, 0.45)';
        setTimeout(function () {
            box.style.outline = 'none';
        }, 1200);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const noticeBox = document.getElementById('expiredAdoptionNoticeBox');
        if (noticeBox && !noticeBox.hidden) {
            noticeBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        bindGallerySwipe(document.getElementById('detailMainImageBox'));
        bindGallerySwipe(document.getElementById('photoLightbox'));
    });

    function openPhotoLightbox() {
        const lightbox = document.getElementById('photoLightbox');
        const mainImage = document.getElementById('mainAnimalImage');
        const lightboxImage = document.getElementById('lightboxImage');
        if (!lightbox || !mainImage || !lightboxImage) return;
        lightboxImage.src = mainImage.src;
        lightbox.hidden = false;
        document.body.style.overflow = 'hidden';
    }

    function closePhotoLightbox() {
        const lightbox = document.getElementById('photoLightbox');
        if (!lightbox) return;
        lightbox.hidden = true;
        document.body.style.overflow = '';
    }

    function stepLightboxImage(delta) {
        stepAnimalImage(delta);
    }

    document.addEventListener('keydown', function (e) {
        const lightbox = document.getElementById('photoLightbox');
        if (!lightbox || lightbox.hidden) return;
        if (e.key === 'Escape') closePhotoLightbox();
        if (e.key === 'ArrowLeft') stepLightboxImage(-1);
        if (e.key === 'ArrowRight') stepLightboxImage(1);
    });

    document.addEventListener('click', function (e) {
        const lightbox = document.getElementById('photoLightbox');
        if (lightbox && e.target === lightbox) {
            closePhotoLightbox();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        const card = document.getElementById('announcementCountdown');
        if (!card || !card.dataset.deadlineIso) return;

        const deadlineMs = Date.parse(card.dataset.deadlineIso);
        if (Number.isNaN(deadlineMs)) return;

        const daysEl = document.getElementById('cdDays');
        const hoursEl = document.getElementById('cdHours');
        const minsEl = document.getElementById('cdMinutes');
        const secsEl = document.getElementById('cdSeconds');
        const summaryEl = document.getElementById('countdownSummary');
        const badgeEl = document.getElementById('countdownStatusBadge');
        const formattedDate = card.dataset.deadlineFormatted || '';

        const pad = (val) => String(Math.max(0, val)).padStart(2, '0');

        function setCardStatus(statusClass, badgeText, summaryText) {
            card.classList.remove('is-safe', 'is-warning', 'is-urgent', 'is-expired');
            card.classList.add('is-' + statusClass);
            if (badgeEl) badgeEl.textContent = badgeText;
            if (summaryEl) summaryEl.textContent = summaryText;
        }

        function updateCountdown() {
            const diff = deadlineMs - Date.now();

            if (diff <= 0) {
                if (daysEl) daysEl.textContent = '00';
                if (hoursEl) hoursEl.textContent = '00';
                if (minsEl) minsEl.textContent = '00';
                if (secsEl) secsEl.textContent = '00';

                setCardStatus(
                    'expired',
                    'Pengumuman Berakhir',
                    formattedDate
                        ? 'Pengumuman telah berakhir pada ' + formattedDate + ' WIB.'
                        : 'Pengumuman telah berakhir.'
                );
                return false;
            }

            const totalSeconds = Math.floor(diff / 1000);
            const days = Math.floor(totalSeconds / 86400);
            const hours = Math.floor((totalSeconds % 86400) / 3600);
            const minutes = Math.floor((totalSeconds % 3600) / 60);
            const seconds = totalSeconds % 60;

            if (daysEl) daysEl.textContent = pad(days);
            if (hoursEl) hoursEl.textContent = pad(hours);
            if (minsEl) minsEl.textContent = pad(minutes);
            if (secsEl) secsEl.textContent = pad(seconds);

            if (days === 0) {
                setCardStatus('urgent', 'Berakhir Hari Ini', 'Berakhir hari ini! Segera ajukan adopsi sebelum batas waktu habis.');
            } else if (days <= 3) {
                setCardStatus('urgent', 'Sangat Dekat', 'Pengumuman ini akan berakhir dalam ' + days + ' hari lagi.');
            } else if (days <= 5) {
                setCardStatus('warning', 'Mendekati Batas Waktu (H-5)', 'Pengumuman ini akan berakhir dalam ' + days + ' hari.');
            } else {
                setCardStatus('safe', 'Aktif & Masih Lama', 'Pengumuman ini akan berakhir dalam ' + days + ' hari.');
            }

            return true;
        }

        if (updateCountdown()) {
            const timer = setInterval(function () {
                if (!updateCountdown()) {
                    clearInterval(timer);
                }
            }, 1000);
        }
    });
</script>

@endsection
