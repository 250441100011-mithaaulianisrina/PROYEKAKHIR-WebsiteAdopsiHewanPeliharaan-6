@extends('layouts.public')

@section('title', 'Mitra AnimalFriends - Shelter, Klinik & Komunitas Satwa')

@section('content')

@include('layouts.partials.public-navbar')

<div class="af-subpage af-partners-page">

    {{-- HERO SECTION --}}
    <section class="af-subhero af-subhero-partners">
        <div class="af-hero-glow af-hero-glow-1" aria-hidden="true"></div>
        <div class="af-hero-glow af-hero-glow-2" aria-hidden="true"></div>
        <div class="af-hero-paw-ornament af-ornament-left" aria-hidden="true">
            <x-lucide-icon name="paw-print" size="110" />
        </div>
        <div class="af-hero-paw-ornament af-ornament-right" aria-hidden="true">
            <x-lucide-icon name="heart-handshake" size="120" />
        </div>

        <div class="af-subhero-inner">
            <span class="af-eyebrow-pill">
                <x-lucide-icon name="sparkles" size="14" />
                <span>JEJARING MITRA ANIMALFRIENDS</span>
            </span>

            <h1>Mitra Shelter, Klinik &amp; <em>Komunitas Satwa.</em></h1>

            <p>
                AnimalFriends berkolaborasi bersama shelter penampungan, klinik veteriner, komunitas relawan,
                dan organisasi pemerhati kesejahteraan hewan untuk menghadirkan ekosistem adopsi yang aman,
                terverifikasi, dan penuh kepedulian.
            </p>

            <div class="af-hero-stats-row">
                <div class="af-hero-stat">
                    <span class="af-stat-icon"><x-lucide-icon name="building-2" size="18" /></span>
                    <div>
                        <strong>{{ $totalPartners }}</strong>
                        <span>Mitra Terdaftar</span>
                    </div>
                </div>
                <div class="af-hero-stat">
                    <span class="af-stat-icon"><x-lucide-icon name="shield-check" size="18" /></span>
                    <div>
                        <strong>{{ $verifiedCount }}</strong>
                        <span>Mitra Terverifikasi</span>
                    </div>
                </div>
                <div class="af-hero-stat">
                    <span class="af-stat-icon"><x-lucide-icon name="map-pin" size="18" /></span>
                    <div>
                        <strong>{{ $cities->count() }}</strong>
                        <span>Kota Jangkauan</span>
                    </div>
                </div>
                <div class="af-hero-stat">
                    <span class="af-stat-icon"><x-lucide-icon name="layers" size="18" /></span>
                    <div>
                        <strong>4</strong>
                        <span>Kategori Layanan</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="af-subpage-container">

        {{-- PENGANTAR KERJA SAMA ANIMALFRIENDS --}}
        <section class="af-collab-pillars">
            <div class="af-pillar-card af-pillar-sage">
                <div class="af-pillar-icon"><x-lucide-icon name="heart-pulse" size="22" /></div>
                <div>
                    <h3>Dukungan Medis &amp; Vaksinasi</h3>
                    <p>Klinik hewan mitra membantu pemeriksaan fisik, sterilisasi, dan kesiapan kesehatan pra-adopsi.</p>
                </div>
            </div>
            <div class="af-pillar-card af-pillar-peach">
                <div class="af-pillar-icon"><x-lucide-icon name="home" size="22" /></div>
                <div>
                    <h3>Penampungan &amp; Kasus Mendesak</h3>
                    <p>Shelter dan foster home berkoordinasi dengan Petugas saat dibutuhkan ruang transit sementara.</p>
                </div>
            </div>
            <div class="af-pillar-card af-pillar-blue">
                <div class="af-pillar-icon"><x-lucide-icon name="users" size="22" /></div>
                <div>
                    <h3>Edukasi &amp; Advokasi Satwa</h3>
                    <p>Komunitas dan organisasi aktif mengedukasi masyarakat tentang adopsi yang bertanggung jawab.</p>
                </div>
            </div>
        </section>

        {{-- FILTER & PENCARIAN --}}
        <section class="af-filter-shell">
            <form action="{{ route('partners.public') }}" method="GET" class="af-filter-form">
                <div class="af-filter-tabs" role="tablist" aria-label="Filter kategori mitra">
                    <a href="{{ route('partners.public', ['type' => 'all', 'q' => $search, 'city' => $city]) }}"
                       class="af-filter-tab {{ $type === 'all' || empty($type) ? 'active' : '' }}">
                        <x-lucide-icon name="layers" size="15" />
                        <span>Semua Mitra</span>
                    </a>
                    <a href="{{ route('partners.public', ['type' => 'shelter', 'q' => $search, 'city' => $city]) }}"
                       class="af-filter-tab {{ $type === 'shelter' ? 'active' : '' }}">
                        <x-lucide-icon name="home" size="15" />
                        <span>Shelter</span>
                    </a>
                    <a href="{{ route('partners.public', ['type' => 'klinik', 'q' => $search, 'city' => $city]) }}"
                       class="af-filter-tab {{ in_array($type, ['klinik', 'clinic']) ? 'active' : '' }}">
                        <x-lucide-icon name="stethoscope" size="15" />
                        <span>Klinik Hewan</span>
                    </a>
                    <a href="{{ route('partners.public', ['type' => 'komunitas', 'q' => $search, 'city' => $city]) }}"
                       class="af-filter-tab {{ in_array($type, ['komunitas', 'rescue_community']) ? 'active' : '' }}">
                        <x-lucide-icon name="paw-print" size="15" />
                        <span>Komunitas</span>
                    </a>
                    <a href="{{ route('partners.public', ['type' => 'organisasi', 'q' => $search, 'city' => $city]) }}"
                       class="af-filter-tab {{ in_array($type, ['organisasi', 'organization']) ? 'active' : '' }}">
                        <x-lucide-icon name="heart-handshake" size="15" />
                        <span>Organisasi</span>
                    </a>
                </div>

                <div class="af-filter-controls">
                    <input type="hidden" name="type" value="{{ $type }}">

                    <div class="af-select-wrap">
                        <x-lucide-icon name="map-pin" size="15" />
                        <select name="city" onchange="this.form.submit()" aria-label="Filter kota mitra">
                            <option value="">Semua Kota</option>
                            @foreach ($cities as $c)
                                <option value="{{ $c }}" {{ $city === $c ? 'selected' : '' }}>{{ $c }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="af-search-input-wrap">
                        <x-lucide-icon name="search" size="16" />
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama mitra atau layanan...">
                    </div>

                    <button type="submit" class="af-btn-forest">Cari</button>

                    @if ($type !== 'all' || !empty($city) || !empty($search))
                        <a href="{{ route('partners.public') }}" class="af-btn-reset" title="Reset Filter">
                            <x-lucide-icon name="x" size="15" />
                        </a>
                    @endif
                </div>
            </form>

            <div class="af-results-meta">
                <span>
                    Menampilkan <strong>{{ $partners->count() }}</strong> dari <strong>{{ $partners->total() }}</strong> mitra &amp; lembaga
                    @if ($city) di <strong>{{ $city }}</strong> @endif
                </span>
                <span class="af-demo-legend">
                    <x-lucide-icon name="compass" size="14" />
                    <span>Mencakup <strong>Mitra Terkonfirmasi</strong> &amp; <strong>Direktori Ekosistem</strong> nyata di Indonesia.</span>
                </span>
            </div>
        </section>

        {{-- GRID KARTU MITRA --}}
        @if ($partners->count() > 0)
            <div class="af-cards-grid-3">
                @foreach ($partners as $index => $partner)
                    @php
                        $paletteClass = 'af-palette-' . (($index % 6) + 1);
                        $typeLabel = match ($partner->type) {
                            'shelter' => 'Shelter',
                            'klinik', 'clinic' => 'Klinik Hewan',
                            'komunitas', 'rescue_community' => 'Komunitas Penyelamat',
                            'organisasi', 'organization' => 'Organisasi',
                            default => ucfirst($partner->type),
                        };
                        $typeLucide = match ($partner->type) {
                            'shelter' => 'home',
                            'klinik', 'clinic' => 'stethoscope',
                            'komunitas', 'rescue_community' => 'paw-print',
                            default => 'heart-handshake',
                        };
                    @endphp

                    <article class="af-partner-card {{ $paletteClass }} af-reveal" style="--reveal-delay: {{ ($index % 6) * 60 }}ms;">
                        <div class="af-card-shine" aria-hidden="true"></div>

                        <div class="af-partner-card-top">
                            <div class="af-partner-logo-frame">
                                @if ($partner->logo_path)
                                    <img src="{{ asset('storage/' . $partner->logo_path) }}" alt="{{ $partner->name }}">
                                @else
                                    <x-lucide-icon :name="$typeLucide" size="26" />
                                @endif
                            </div>

                            <div class="af-partner-badges">
                                <span class="af-type-pill">
                                    <x-lucide-icon :name="$typeLucide" size="12" />
                                    <span>{{ $typeLabel }}</span>
                                </span>

                                @if ($partner->is_verified)
                                    <span class="af-verified-pill">
                                        <x-lucide-icon name="shield-check" size="12" />
                                        <span>Mitra Terverifikasi</span>
                                    </span>
                                @else
                                    <span class="af-demo-pill">
                                        <x-lucide-icon name="compass" size="12" />
                                        <span>Direktori Ekosistem</span>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="af-partner-card-body">
                            <h3>
                                <a href="{{ route('partners.show', $partner->slug) }}">{{ $partner->name }}</a>
                            </h3>

                            <div class="af-partner-loc">
                                <x-lucide-icon name="map-pin" size="14" />
                                <span>{{ collect([$partner->city, $partner->province])->filter()->implode(', ') ?: 'Indonesia' }}</span>
                            </div>

                            <p class="af-partner-desc">{{ \Illuminate\Support\Str::limit($partner->description, 135) }}</p>

                            @if ($partner->services_description)
                                <div class="af-partner-services-glass">
                                    <div class="af-services-label">
                                        <x-lucide-icon name="sparkles" size="13" />
                                        <span>Layanan &amp; Dukungan</span>
                                    </div>
                                    <p>{{ \Illuminate\Support\Str::limit($partner->services_description, 110) }}</p>
                                </div>
                            @endif

                            @if ($partner->contact_person)
                                <div class="af-partner-contact-mini">
                                    <x-lucide-icon name="user-check" size="14" />
                                    <span>Narahubung: <strong>{{ $partner->contact_person }}</strong></span>
                                </div>
                            @endif
                        </div>

                        <div class="af-partner-card-footer">
                            <a href="{{ route('partners.show', $partner->slug) }}" class="af-btn-detail">
                                <span>Lihat Profil Mitra</span>
                                <x-lucide-icon name="arrow-up-right" size="15" />
                            </a>

                            @if ($partner->website)
                                <a href="{{ $partner->website }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="af-btn-wa-icon"
                                   title="Kunjungi Website Resmi {{ $partner->name }}">
                                    <x-lucide-icon name="globe" size="17" />
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($partners->hasPages())
                <div class="af-pagination-wrap">
                    {{ $partners->links('vendor.pagination.animalfriends', ['itemLabel' => 'mitra']) }}
                </div>
            @endif
        @else
            <div class="af-empty-state">
                <div class="af-empty-icon-circle">
                    <x-lucide-icon name="search" size="30" />
                </div>
                <h3>Belum Ada Mitra Ditemukan</h3>
                <p>Tidak ada data mitra yang cocok dengan filter atau kata kunci pencarian saat ini.</p>
                <a href="{{ route('partners.public') }}" class="af-btn-forest">
                    <x-lucide-icon name="layers" size="15" />
                    <span>Tampilkan Semua Mitra</span>
                </a>
            </div>
        @endif

        {{-- AJAKAN MENJADI MITRA --}}
        @php
            $afContact = config('animalfriends.contact', []);
            $afEmail = $afContact['email'] ?? 'animalfriends@gmail.com';
            $afWaDisplay = $afContact['whatsapp_display'] ?? '+62 823-2297-0113';
            $afWaLink = $afContact['whatsapp_link'] ?? 'https://wa.me/6282322970113';
        @endphp
        <section class="af-partner-cta-banner">
            <div class="af-cta-glow" aria-hidden="true"></div>
            <div class="af-cta-content">
                <span class="af-cta-eyebrow">
                    <x-lucide-icon name="heart-handshake" size="14" />
                    <span>KOLABORASI EKOSISTEM SATWA</span>
                </span>
                <h2>Ingin Bergabung Sebagai Mitra Resmi AnimalFriends?</h2>
                <p>
                    Kami terbuka untuk menjalin kerja sama dengan shelter, klinik hewan, komunitas penyelamat,
                    dan organisasi kesejahteraan satwa di seluruh Indonesia. Pengajuan kemitraan akan diverifikasi
                    oleh tim Super Admin AnimalFriends.
                </p>
            </div>
            <div class="af-cta-actions">
                <a href="{{ $afWaLink }}?text={{ urlencode('Halo Tim AnimalFriends, organisasi kami tertarik untuk berdiskusi mengenai kemitraan.') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="af-btn-gold">
                    <x-lucide-icon name="message-circle" size="16" />
                    <span>WhatsApp {{ $afWaDisplay }}</span>
                </a>
                <a href="mailto:{{ $afEmail }}" class="af-btn-glass-light">
                    <x-lucide-icon name="mail" size="16" />
                    <span>{{ $afEmail }}</span>
                </a>
            </div>
        </section>

    </main>

</div>

@include('layouts.partials.public-footer')

@endsection
