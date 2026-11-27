@extends('layouts.public')

@section('title', $partner->name . ' - Profil Mitra AnimalFriends')

@section('content')

@include('layouts.partials.public-navbar')

@php
    $typeLabel = match ($partner->type) {
        'shelter' => 'Shelter Penampungan',
        'klinik', 'clinic' => 'Klinik Hewan',
        'komunitas', 'rescue_community' => 'Komunitas Penyelamat',
        'organisasi', 'organization' => 'Organisasi Kesejahteraan Satwa',
        default => ucfirst($partner->type),
    };
    $typeLucide = match ($partner->type) {
        'shelter' => 'home',
        'klinik', 'clinic' => 'stethoscope',
        'komunitas', 'rescue_community' => 'paw-print',
        default => 'heart-handshake',
    };
    $cleanWa = preg_replace('/[^0-9]/', '', $partner->whatsapp ?? $partner->phone ?? '');
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $locationLabel = collect([$partner->city, $partner->province])->filter()->implode(', ') ?: 'Indonesia';
    $hasValidAddress = !empty(trim((string) $partner->address));
    $mapQuery = urlencode(trim(($partner->address ? $partner->address . ', ' : '') . $locationLabel));
@endphp

<div class="af-subpage af-partner-detail-page">

    {{-- HERO PROFIL MITRA --}}
    <section class="af-partner-detail-hero">
        <div class="af-hero-glow af-hero-glow-1" aria-hidden="true"></div>
        <div class="af-hero-glow af-hero-glow-2" aria-hidden="true"></div>

        <div class="af-detail-shell">
            <div class="af-breadcrumb-row">
                <a href="{{ route('partners.public') }}" class="af-back-pill">
                    <x-lucide-icon name="arrow-left" size="15" />
                    <span>Kembali ke Katalog Mitra</span>
                </a>
            </div>

            <div class="af-partner-profile-header">
                <div class="af-profile-logo-lg">
                    @if ($partner->logo_path)
                        <img src="{{ asset('storage/' . $partner->logo_path) }}" alt="{{ $partner->name }}">
                    @else
                        <x-lucide-icon :name="$typeLucide" size="42" />
                    @endif
                </div>

                <div class="af-profile-identity">
                    <div class="af-profile-badges">
                        <span class="af-type-pill af-pill-lg">
                            <x-lucide-icon :name="$typeLucide" size="14" />
                            <span>{{ $typeLabel }}</span>
                        </span>

                        @if ($partner->is_verified)
                            <span class="af-verified-pill af-pill-lg">
                                <x-lucide-icon name="shield-check" size="14" />
                                <span>Mitra Resmi Terverifikasi</span>
                            </span>
                        @else
                            <span class="af-demo-pill af-pill-lg">
                                <x-lucide-icon name="compass" size="14" />
                                <span>Direktori Ekosistem Satwa</span>
                            </span>
                        @endif
                    </div>

                    <h1>{{ $partner->name }}</h1>

                    <div class="af-profile-meta-strip">
                        <span>
                            <x-lucide-icon name="map-pin" size="15" />
                            {{ $locationLabel }}
                        </span>
                        @if ($partner->contact_person)
                            <span>
                                <x-lucide-icon name="user-check" size="15" />
                                Narahubung: {{ $partner->contact_person }}
                            </span>
                        @endif
                        <span>
                            <x-lucide-icon name="check" size="15" />
                            Status Kemitraan: {{ $partner->partnership_status === 'active' ? 'Aktif' : ucfirst($partner->partnership_status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="af-detail-shell af-partner-detail-main">
        <div class="af-partner-detail-grid">

            {{-- KOLOM UTAMA --}}
            <div class="af-partner-main-col">

                {{-- Tentang Organisasi --}}
                <section class="af-info-panel af-panel-ivory">
                    <div class="af-panel-head">
                        <span class="af-panel-icon"><x-lucide-icon name="building-2" size="20" /></span>
                        <div>
                            <span class="af-panel-kicker">PROFIL ORGANISASI</span>
                            <h2>Tentang {{ $partner->name }}</h2>
                        </div>
                    </div>

                    <p class="af-panel-lead">{{ $partner->description }}</p>

                    @if ($partner->notes)
                        <div class="af-panel-note">
                            <x-lucide-icon name="info" size="16" />
                            <span>{{ $partner->notes }}</span>
                        </div>
                    @endif
                </section>

                {{-- Layanan & Bentuk Kerja Sama --}}
                <section class="af-info-panel af-panel-sage">
                    <div class="af-panel-head">
                        <span class="af-panel-icon"><x-lucide-icon name="heart-handshake" size="20" /></span>
                        <div>
                            <span class="af-panel-kicker">LAYANAN &amp; KOLABORASI</span>
                            <h2>Bentuk Dukungan &amp; Kegiatan</h2>
                        </div>
                    </div>

                    @if ($partner->services_description)
                        <p class="af-panel-lead">{{ $partner->services_description }}</p>
                    @else
                        <p class="af-panel-lead">Mendukung ekosistem adopsi dan kesejahteraan satwa bersama AnimalFriends sesuai kapasitas operasional mitra.</p>
                    @endif

                    <div class="af-coop-tags">
                        <div class="af-coop-item">
                            <x-lucide-icon name="paw-print" size="16" />
                            <span>Koordinasi Satwa &amp; Adopsi</span>
                        </div>
                        <div class="af-coop-item">
                            <x-lucide-icon name="shield-check" size="16" />
                            <span>Komitmen Kesejahteraan Hewan</span>
                        </div>
                        <div class="af-coop-item">
                            <x-lucide-icon name="book-open" size="16" />
                            <span>Edukasi Pemilik Bertanggung Jawab</span>
                        </div>
                    </div>
                </section>

                {{-- Lokasi & Peta --}}
                <section class="af-info-panel af-panel-blue">
                    <div class="af-panel-head">
                        <span class="af-panel-icon"><x-lucide-icon name="map" size="20" /></span>
                        <div>
                            <span class="af-panel-kicker">WILAYAH OPERASIONAL</span>
                            <h2>Lokasi &amp; Jangkauan</h2>
                        </div>
                    </div>

                    <div class="af-location-summary">
                        <div class="af-loc-row">
                            <x-lucide-icon name="map-pin" size="18" />
                            <div>
                                <strong>{{ $locationLabel }}</strong>
                                @if ($hasValidAddress)
                                    <p>{{ $partner->address }}</p>
                                @else
                                    <p>Beroperasi di wilayah {{ $locationLabel }} (alamat lokasi spesifik bersifat privat atau belum dipublikasikan secara terbuka).</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($hasValidAddress)
                        <div class="af-map-embed-wrap">
                            <iframe
                                title="Peta Lokasi {{ $partner->name }}"
                                src="https://maps.google.com/maps?q={{ $mapQuery }}&t=&z=14&ie=UTF8&iwloc=&output=embed"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade">
                            </iframe>
                        </div>
                    @endif
                </section>

            </div>

            {{-- SIDEBAR KONTAK & AKSI --}}
            <aside class="af-partner-side-col">

                <section class="af-info-panel af-panel-peach af-sticky-panel">
                    <div class="af-panel-head">
                        <span class="af-panel-icon"><x-lucide-icon name="building-2" size="20" /></span>
                        <div>
                            <span class="af-panel-kicker">INFORMASI RESMI</span>
                            <h2>Identitas &amp; Wilayah</h2>
                        </div>
                    </div>

                    @if (!$partner->is_verified)
                        <div class="af-demo-notice-box">
                            <x-lucide-icon name="compass" size="17" />
                            <p>
                                Tercantum dalam <strong>Direktori Ekosistem Satwa</strong> sebagai organisasi atau fasilitas
                                nyata yang relevan dan berpotensi menjalin kolaborasi dengan AnimalFriends.
                            </p>
                        </div>
                    @endif

                    <ul class="af-contact-list">
                        <li>
                            <span class="af-cl-icon"><x-lucide-icon name="tag" size="16" /></span>
                            <div>
                                <small>Kategori</small>
                                <strong>{{ $typeLabel }}</strong>
                            </div>
                        </li>
                        <li>
                            <span class="af-cl-icon"><x-lucide-icon name="map-pin" size="16" /></span>
                            <div>
                                <small>Wilayah Operasional</small>
                                <strong>{{ $locationLabel }}</strong>
                            </div>
                        </li>
                        @if ($partner->contact_person)
                            <li>
                                <span class="af-cl-icon"><x-lucide-icon name="user" size="16" /></span>
                                <div>
                                    <small>Narahubung</small>
                                    <strong>{{ $partner->contact_person }}</strong>
                                </div>
                            </li>
                        @endif
                        @if ($partner->website)
                            <li>
                                <span class="af-cl-icon"><x-lucide-icon name="globe" size="16" /></span>
                                <div>
                                    <small>Situs Web Resmi</small>
                                    <strong><a href="{{ $partner->website }}" target="_blank" rel="noopener noreferrer">{{ $partner->website }}</a></strong>
                                </div>
                            </li>
                        @endif
                    </ul>

                    <div class="af-side-actions">
                        @if ($partner->website)
                            <a href="{{ $partner->website }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="af-btn-forest af-btn-full">
                                <x-lucide-icon name="globe" size="16" />
                                <span>Kunjungi Website Mitra</span>
                            </a>
                        @endif

                        <a href="{{ route('public.announcements.index') }}" class="af-btn-gold af-btn-full">
                            <x-lucide-icon name="paw-print" size="16" />
                            <span>Lihat Hewan Adopsi</span>
                        </a>
                    </div>
                </section>

            </aside>
        </div>

        {{-- MITRA TERKAIT LAINNYA --}}
        @if ($relatedPartners->isNotEmpty())
            <section class="af-related-section">
                <div class="af-section-title-row">
                    <div>
                        <span class="af-eyebrow-sm">JELAJAHI JEJARING LAINNYA</span>
                        <h2>Mitra AnimalFriends Lainnya</h2>
                    </div>
                    <a href="{{ route('partners.public') }}" class="af-link-arrow">
                        <span>Semua Mitra</span>
                        <x-lucide-icon name="arrow-right" size="15" />
                    </a>
                </div>

                <div class="af-cards-grid-3">
                    @foreach ($relatedPartners as $idx => $rel)
                        @php
                            $relTypeLabel = match ($rel->type) {
                                'shelter' => 'Shelter',
                                'klinik', 'clinic' => 'Klinik Hewan',
                                'komunitas', 'rescue_community' => 'Komunitas',
                                default => 'Organisasi',
                            };
                        @endphp
                        <a href="{{ route('partners.show', $rel->slug) }}" class="af-related-mini-card af-palette-{{ ($idx % 6) + 1 }}">
                            <div class="af-related-top">
                                <span class="af-type-pill">{{ $relTypeLabel }}</span>
                                @if ($rel->is_verified)
                                    <span class="af-verified-pill"><x-lucide-icon name="shield-check" size="11" /> Terverifikasi</span>
                                @else
                                    <span class="af-demo-pill"><x-lucide-icon name="compass" size="11" /> Direktori</span>
                                @endif
                            </div>
                            <h3>{{ $rel->name }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($rel->description, 95) }}</p>
                            <span class="af-mini-link">Lihat Profil <x-lucide-icon name="arrow-up-right" size="14" /></span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

</div>

@include('layouts.partials.public-footer')

@endsection
