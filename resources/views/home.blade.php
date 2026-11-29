@extends('layouts.public')

@section('title', 'AnimalFriends - Platform Adopsi Hewan Peliharaan')

@section('content')

@include('layouts.partials.public-navbar')

<main>

    {{-- HERO SECTION --}}
    <section class="hero" id="beranda">
        <div class="hero-background"></div>
        <div class="hero-overlay"></div>
        <div class="hero-glow"></div>
        <div class="hero-orbit orbit-one"></div>
        <div class="hero-orbit orbit-two"></div>

        <div class="hero-content reveal">
            <div class="eyebrow">
                <span class="eyebrow-icon">✦</span>
                A LITTLE LOVE CHANGES EVERYTHING
            </div>

            <h1>
                Rumah bukan<br>
                sekadar tempat,<br>
                tapi <em>tempat hati</em><br>
                menemukan pulang.
            </h1>

            <p class="hero-description">
                AnimalFriends mempertemukan pemilik atau penyelamat hewan
                dengan calon adopter yang bertanggung jawab. Temukan sahabat
                barumu atau bantu hewan kesayangan menemukan keluarga baru.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('public.announcements.index') }}" class="btn btn-primary">
                    Cari Hewan <span>↗</span>
                </a>

                <a href="{{ route('member.animals.create') }}" class="btn-outline-hero">
                    Promosikan Hewan <span>→</span>
                </a>

                <a href="#tentang" class="btn-text btn-misi">
                    <span class="btn-circle-icon" aria-hidden="true">♡</span>
                    <span>Kenali misi kami</span>
                    <span class="btn-text-arrow">→</span>
                </a>
            </div>

            <div class="hero-note">
                <div class="af-cute-avatars" aria-hidden="true">
                    <span class="af-cute-avatar-item"><x-cute-animal-svg name="dog" size="42" /></span>
                    <span class="af-cute-avatar-item"><x-cute-animal-svg name="cat" size="42" /></span>
                    <span class="af-cute-avatar-item"><x-cute-animal-svg name="rabbit" size="42" /></span>
                </div>

                <div>
                    <strong>More than adoption.</strong>
                    <span>A lifetime of love and care.</span>
                </div>
            </div>
        </div>

        <div class="hero-visual reveal">
            <div class="hero-image-frame" style="position:relative;">
                <div class="af-cute-sticker af-cute-sticker-hero" aria-hidden="true">
                    <x-cute-animal-svg name="cat" size="54" />
                </div>
                <div class="image-glow"></div>

                <div class="hero-image">
                    <img
                        src="{{ asset('images/hero-animalfriends.jpg') }}"
                        alt="Anjing dan kucing yang menanti keluarga penuh kasih"
                    >
                </div>

                <div class="image-label">
                    <span class="label-dot"></span>
                    LOVE STARTS HERE
                </div>
            </div>

            <div class="floating-card floating-love">
                <span class="floating-heart">♡</span>
                <div>
                    <strong>Adopt with love</strong>
                    <span>Choose compassion.</span>
                </div>
            </div>

            <div class="floating-card floating-quote">
                <span>“</span>
                <p>Be their<br>happy ending.</p>
            </div>

            <div class="sparkle sparkle-one">✦</div>
            <div class="sparkle sparkle-two">✧</div>
            <div class="sparkle sparkle-three">✳</div>

            <div class="visual-number">01 — 04</div>
        </div>

        <div class="hero-bottom">
            <span>SCROLL TO DISCOVER</span>
            <span class="scroll-line"></span>
            <span>MADE WITH LOVE</span>
        </div>
    </section>


    {{-- ABOUT / MISSION SECTION --}}
    <section class="mission-section" id="tentang">
        <div class="mission-decoration">“</div>

        <div class="mission-content reveal">
            <span class="eyebrow">OUR HEART, OUR PURPOSE</span>

            <h2>
                Because every paw<br>
                deserves a <em>place to belong.</em>
            </h2>

            <p>
                AnimalFriends hadir sebagai platform perantara adopsi hewan
                yang mempertemukan kepedulian dengan kesempatan. Kami membantu
                pemilik hewan dan calon adopter terhubung melalui proses
                pemeriksaan yang terarah, aman, dan penuh tanggung jawab.
            </p>

            <a href="#panduan" class="underlined-link">
                Pelajari alur adopsi di AnimalFriends <span>↗</span>
            </a>
        </div>

        <div class="mission-side reveal">
            <div class="mission-orb">♡</div>
            <span class="mission-side-label">
                A BETTER WORLD FOR EVERY ANIMAL
            </span>
        </div>
    </section>


    {{-- CATEGORIES SECTION --}}
    <section class="category-section section-padding" id="kategori">
        <div class="section-bg section-bg-category" aria-hidden="true"></div>
        <div class="section-overlay section-overlay-cream" aria-hidden="true"></div>
        <div class="section-top reveal">
            <div>
                <span class="eyebrow">FIND YOUR LITTLE COMPANION</span>
                <h2>
                    Meet your new<br>
                    <em>favorite hello.</em>
                </h2>
            </div>

            <a href="{{ route('public.announcements.index') }}" class="underlined-link">
                Jelajahi semua hewan <span>↗</span>
            </a>
        </div>

        <div class="category-grid reveal">

            <a href="{{ $categoryRoutes['kucing'] }}" class="category-card category-cat">
                <div class="category-visual category-photo">
                    <img
                        src="{{ asset('images/category-cat.jpg') }}"
                        alt="Kucing"
                        loading="lazy"
                    >
                </div>

                <div class="category-info">
                    <span>01 / FELINE FRIENDS</span>
                    <h3>Kucing</h3>
                    <p>Manja, menggemaskan, dan siap mengisi harimu dengan kehangatan!</p>
                </div>

                <span class="category-arrow">↗</span>
            </a>

            <a href="{{ $categoryRoutes['anjing'] }}" class="category-card category-dog">
                <div class="category-visual category-photo">
                    <img
                        src="{{ asset('images/category-dog.jpg') }}"
                        alt="Anjing"
                        loading="lazy"
                    >
                </div>

                <div class="category-info">
                    <span>02 / LOYAL COMPANIONS</span>
                    <h3>Anjing</h3>
                    <p>Sahabat setia yang selalu ceria menyambut kepulanganmu di rumah!</p>
                </div>

                <span class="category-arrow">↗</span>
            </a>

            <a href="{{ $categoryRoutes['kelinci'] }}" class="category-card category-rabbit">
                <div class="category-visual category-photo">
                    <img
                        src="{{ asset('images/category-rabbit.jpg') }}"
                        alt="Kelinci"
                        loading="lazy"
                    >
                </div>

                <div class="category-info">
                    <span>03 / LITTLE HOPPERS</span>
                    <h3>Kelinci</h3>
                    <p>Berbulu lembut dan penuh pesona—cocok untuk keluarga yang hangat!</p>
                </div>

                <span class="category-arrow">↗</span>
            </a>

            <a href="{{ $categoryRoutes['burung'] }}" class="category-card category-bird">
                <div class="category-visual category-photo">
                    <img
                        src="{{ asset('images/category-bird.jpg') }}"
                        alt="Burung"
                        loading="lazy"
                    >
                </div>

                <div class="category-info">
                    <span>04 / FEATHERED FRIENDS</span>
                    <h3>Burung</h3>
                    <p>Kicauan merdu setiap pagi yang membawa suasana damai dan ceria!</p>
                </div>

                <span class="category-arrow">↗</span>
            </a>

            <a href="{{ $categoryRoutes['ikan'] }}" class="category-card category-fish">
                <div class="category-visual category-photo">
                    <img
                        src="{{ asset('images/category-fish.jpg') }}"
                        alt="Ikan"
                        loading="lazy"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                    >
                    <div class="category-fish-fallback" style="display:none; flex-direction:column; align-items:center; justify-content:center; gap:8px; color:#1d5f72;">
                        <x-cute-animal-svg name="fish" size="64" />
                        <span style="font-size:12px; font-weight:700; letter-spacing:1px; text-transform:uppercase;">Ikan Hias</span>
                    </div>
                </div>

                <div class="category-info">
                    <span>05 / AQUATIC GEMS</span>
                    <h3>Ikan</h3>
                    <p>Warna-warni menawan yang menghadirkan ketenangan di sudut rumahmu!</p>
                </div>

                <span class="category-arrow">↗</span>
            </a>

            <a href="{{ $categoryRoutes['lainnya'] }}" class="category-card category-other">
                <div class="category-visual category-photo">
                    <img
                        src="{{ asset('images/category-other.jpg') }}"
                        alt="Hewan lainnya"
                        loading="lazy"
                    >
                </div>

                <div class="category-info">
                    <span>06 / ALL COMPANIONS</span>
                    <h3>Hewan Lainnya</h3>
                    <p>Jelajahi seluruh hewan unik dari berbagai kategori yang menanti rumah baru!</p>
                </div>

                <span class="category-arrow">↗</span>
            </a>

        </div>
    </section>


    {{-- ADOPTION ANNOUNCEMENTS --}}
    <section class="featured-section section-padding" id="pengumuman">
        <div class="featured-heading reveal">
            <div>
                <span class="eyebrow">THEY ARE WAITING FOR YOU</span>
                <h2>
                    Every face has a story.<br>
                    <em>Be part of theirs.</em>
                </h2>
            </div>

            <a href="{{ route('public.announcements.index') }}" class="underlined-link">
                Lihat semua hewan di katalog <span>↗</span>
            </a>
        </div>

        @if ($featuredAnnouncements->isNotEmpty())
            <div class="home-featured-grid reveal">
                @foreach ($featuredAnnouncements as $announcement)
                    @php
                        $animal = $announcement->animal;
                        $primaryPhoto = $animal?->photos->firstWhere('is_primary', true) ?? $animal?->photos->first();
                        $photoSrc = $primaryPhoto?->photo_url;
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
                        $categoryName = $animal?->animalType?->animalCategory?->name ?? 'Hewan';
                        $typeName = $animal?->animalType?->name ?? 'Umum';
                        $location = collect([$announcement->city, $announcement->province])->filter()->implode(', ');
                    @endphp

                    @php
                        $petTheme = ($loop->index % 6) + 1;
                    @endphp
                    <article class="home-pet-card af-pet-theme-{{ $petTheme }}">
                        <div class="home-pet-image">
                            @if ($photoSrc)
                                <img src="{{ $photoSrc }}" alt="{{ $animal?->name ?? 'Hewan adopsi' }}" loading="lazy">
                            @else
                                <div class="home-pet-placeholder">
                                    <x-cute-animal-svg name="paw-heart" size="44" />
                                </div>
                            @endif
                            <span class="home-pet-badge {{ $urgencyClass }}" style="{{ $urgencyStyle }}">{{ $urgencyLabel }}</span>
                        </div>
                        <div class="home-pet-body">
                            <span class="af-pet-corner-paw" aria-hidden="true">
                                <x-cute-animal-svg name="paw-heart" size="48" />
                            </span>
                            <span class="home-pet-cat">{{ $categoryName }} / {{ $typeName }}</span>
                            <h3>{{ $animal?->name ?? $announcement->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($announcement->story ?? $animal?->description ?? 'Menantikan keluarga baru yang penuh kasih.', 85) }}</p>
                            <div class="home-pet-meta">
                                @if ($animal?->age_description)
                                    <span style="display:inline-flex;align-items:center;gap:4px;">
                                        <x-lucide-icon name="clock" size="12" />
                                        {{ $animal->age_description }}
                                    </span>
                                @endif
                                @if ($animal?->sex)
                                    <span>{{ $animal->sex === 'male' ? '♂ Jantan' : '♀ Betina' }}</span>
                                @endif
                                @if ($location)
                                    <span style="display:inline-flex;align-items:center;gap:4px;">
                                        <x-lucide-icon name="map-pin" size="12" />
                                        {{ $location }}
                                    </span>
                                @endif
                            </div>
                            <a href="{{ route('public.announcements.show', $announcement->slug) }}" class="home-pet-btn">
                                <span>Lihat Detail</span>
                                <x-lucide-icon name="arrow-right" size="14" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="featured-empty reveal af-empty-cute">
                <div class="empty-decoration" aria-hidden="true">
                    <x-lucide-icon name="sparkles" size="26" />
                </div>
                <span class="empty-paw" aria-hidden="true">
                    <x-cute-animal-svg name="sleeping-cat" size="78" />
                </span>

                <h3>Something wonderful is on its way.</h3>

                <p>
                    Pengumuman Adopsi akan ditampilkan di sini setelah
                    pemilik hewan mengirimkan pengumuman dan proses
                    pemeriksaan selesai.
                </p>

                <div class="empty-actions">
                    <a href="{{ route('member.animals.create') }}" class="btn btn-primary">
                        Promosikan Hewan <span>↗</span>
                    </a>
                    <a href="{{ route('register') }}" class="btn-outline-hero">
                        Bergabung dengan AnimalFriends <span>→</span>
                    </a>
                </div>
            </div>
        @endif
    </section>


    {{-- WHY ANIMALFRIENDS --}}
    <section class="why-section section-padding" id="keunggulan">
        <div class="section-bg section-bg-why" aria-hidden="true"></div>
        <div class="section-overlay section-overlay-sage" aria-hidden="true"></div>
        <div class="why-heading reveal">
            <span class="eyebrow">WHY ANIMALFRIENDS</span>

            <h2>
                More than finding a pet.<br>
                <em>Finding a lifelong friend.</em>
            </h2>

            <p>
                Kami percaya bahwa setiap proses adopsi harus
                dilakukan dengan penuh tanggung jawab. Karena
                menemukan rumah baru bukan sekadar pertemuan,
                tetapi awal dari komitmen seumur hidup.
            </p>
        </div>

        <div class="why-grid reveal">
            <article class="why-card af-why-card-1">
                <div class="af-why-bg" style="background-image: url('{{ asset('images/adoption-story.jpg') }}');" aria-hidden="true"></div>
                <div class="af-why-overlay" aria-hidden="true"></div>
                <span class="af-why-sticker" aria-hidden="true"><x-cute-animal-svg name="dog" size="46" /></span>
                <span class="why-number">01</span>
                <div class="why-icon"><x-lucide-icon name="heart-handshake" size="22" /></div>
                <h3>Adopsi Bertanggung Jawab</h3>
                <p>
                    Membantu calon adopter memahami kebutuhan
                    hewan sebelum memulai kehidupan bersama.
                </p>
            </article>

            <article class="why-card af-why-card-2">
                <div class="af-why-bg" style="background-image: url('{{ asset('images/adoption-guide.jpg') }}');" aria-hidden="true"></div>
                <div class="af-why-overlay" aria-hidden="true"></div>
                <span class="af-why-sticker" aria-hidden="true"><x-cute-animal-svg name="cat" size="46" /></span>
                <span class="why-number">02</span>
                <div class="why-icon"><x-lucide-icon name="clipboard-check" size="22" /></div>
                <h3>Proses Lebih Terarah</h3>
                <p>
                    Pengumuman dan pengajuan adopsi melalui
                    tahapan pemeriksaan yang jelas dan terpantau.
                </p>
            </article>

            <article class="why-card af-why-card-3">
                <div class="af-why-bg" style="background-image: url('{{ asset('images/partners-animals.jpg') }}');" aria-hidden="true"></div>
                <div class="af-why-overlay" aria-hidden="true"></div>
                <span class="af-why-sticker" aria-hidden="true"><x-cute-animal-svg name="rabbit" size="46" /></span>
                <span class="why-number">03</span>
                <div class="why-icon"><x-lucide-icon name="building-2" size="22" /></div>
                <h3>Terhubung dengan Mitra</h3>
                <p>
                    Mempertemukan pemilik hewan, calon adopter,
                    dan mitra shelter yang peduli kesejahteraan satwa.
                </p>
            </article>

            <article class="why-card af-why-card-4">
                <div class="af-why-bg" style="background-image: url('{{ asset('images/mission-animals.jpg') }}');" aria-hidden="true"></div>
                <div class="af-why-overlay" aria-hidden="true"></div>
                <span class="af-why-sticker" aria-hidden="true"><x-cute-animal-svg name="paw-heart" size="44" /></span>
                <span class="why-number">04</span>
                <div class="why-icon"><x-lucide-icon name="sparkles" size="22" /></div>
                <h3>Peduli Setiap Kehidupan</h3>
                <p>
                    Memberikan ruang bagi berbagai jenis hewan
                    untuk mendapatkan kesempatan menemukan rumah.
                </p>
            </article>
        </div>
    </section>


    {{-- ADOPTION GUIDE --}}
    <section class="guide-section af-home-rich-section section-padding" id="panduan">
        <div class="af-sec-glow af-sec-glow-blue" aria-hidden="true"></div>
        <div class="af-sec-glow af-sec-glow-sage" aria-hidden="true"></div>
        <div class="af-sec-ornament af-sec-ornament-tr" aria-hidden="true">
            <x-lucide-icon name="paw-print" size="130" />
        </div>
        <div class="af-sec-ornament af-sec-ornament-bl" aria-hidden="true">
            <x-lucide-icon name="compass" size="110" />
        </div>
        <div class="guide-visual reveal">
            <img
                src="{{ asset('images/adoption-guide.jpg') }}"
                alt="Panduan dan proses adopsi hewan"
                loading="lazy"
            >

            <div class="guide-image-caption">
                <span>ADOPTION WITH PURPOSE</span>
                <strong>Every step matters.</strong>
            </div>
        </div>

        <div class="guide-content reveal">
            <span class="eyebrow">A THOUGHTFUL WAY TO ADOPT</span>

            <h2>
                A little journey<br>
                towards <em>a lifetime of love.</em>
            </h2>

            <p>
                Adopsi bukan keputusan sesaat. Ada beberapa
                langkah yang perlu dilalui agar hewan dan
                keluarga barunya sama-sama siap.
            </p>

            <div class="guide-steps">
                <div class="guide-step">
                    <span class="guide-step-number">01</span>
                    <div>
                        <h3>Temukan Sahabatmu</h3>
                        <p>
                            Jelajahi katalog Cari Hewan dan pilih
                            hewan yang sesuai dengan kesiapanmu.
                        </p>
                    </div>
                </div>

                <div class="guide-step">
                    <span class="guide-step-number">02</span>
                    <div>
                        <h3>Ajukan Permohonan</h3>
                        <p>
                            Masuk sebagai Member lalu lengkapi formulir
                            kelayakan calon adopter dengan jujur.
                        </p>
                    </div>
                </div>

                <div class="guide-step">
                    <span class="guide-step-number">03</span>
                    <div>
                        <h3>Proses Pemeriksaan</h3>
                        <p>
                            Petugas meninjau pengajuan untuk
                            memastikan kesiapan dan kecocokan calon keluarga.
                        </p>
                    </div>
                </div>

                <div class="guide-step">
                    <span class="guide-step-number">04</span>
                    <div>
                        <h3>Serah Terima & Selesai</h3>
                        <p>
                            Setelah disetujui, koordinasikan penyerahan
                            hewan dan konfirmasi penyelesaian di sistem.
                        </p>
                    </div>
                </div>
            </div>

            <a href="{{ route('public.announcements.index') }}" class="btn btn-primary">
                Mulai Cari Hewan <span>↗</span>
            </a>
        </div>
    </section>


    {{-- ADOPTION STORY --}}
    <section class="story-section af-home-rich-section section-padding" id="cerita">
        <div class="af-sec-glow af-sec-glow-peach" aria-hidden="true"></div>
        <div class="af-sec-glow af-sec-glow-gold" aria-hidden="true"></div>
        <div class="af-sec-ornament af-sec-ornament-tl" aria-hidden="true">
            <x-lucide-icon name="heart" size="115" />
        </div>
        <div class="af-sec-ornament af-sec-ornament-br" aria-hidden="true">
            <x-lucide-icon name="paw-print" size="125" />
        </div>
        <div class="story-heading reveal">
            <span class="eyebrow">LITTLE PAWS, BIG STORIES</span>

            <h2>
                Every adoption begins<br>
                with <em>a little kindness.</em>
            </h2>

            <p>
                Di balik setiap proses adopsi, ada harapan,
                kepedulian, dan kesempatan untuk memulai cerita baru.
            </p>
        </div>

        <div class="story-content reveal">
            <div class="story-image">
                <img
                    src="{{ asset('images/adoption-story.jpg') }}"
                    alt="Momen kebersamaan manusia dan hewan"
                    loading="lazy"
                >
            </div>

            <div class="story-quote">
                <span class="story-quote-mark">“</span>

                <h3>
                    A home is not just a place.
                    It's where love finds its way.
                </h3>

                <p>
                    Setiap hewan memiliki cerita dan kebutuhan
                    yang berbeda. Kami ingin membantu setiap
                    pertemuan menjadi awal dari hubungan yang
                    penuh kasih dan tanggung jawab.
                </p>

                <span class="story-signature">THE ANIMALFRIENDS PROMISE</span>
            </div>
        </div>
    </section>


    {{-- PARTNERS --}}
    <section class="partner-section af-home-rich-section section-padding" id="mitra">
        <div class="af-sec-glow af-sec-glow-sage" aria-hidden="true"></div>
        <div class="af-sec-glow af-sec-glow-gold" aria-hidden="true"></div>
        <div class="af-sec-ornament af-sec-ornament-tr" aria-hidden="true">
            <x-lucide-icon name="heart-handshake" size="130" />
        </div>
        <div class="partner-content reveal">
            <span class="eyebrow">BETTER TOGETHER</span>

            <h2>
                Compassion grows<br>
                <em>when we work together.</em>
            </h2>

            <p>
                Kepedulian terhadap hewan membutuhkan dukungan
                banyak pihak. AnimalFriends berkolaborasi dengan
                shelter, komunitas penyelamat, klinik hewan, dan
                organisasi kesejahteraan satwa.
            </p>

            @if ($partners->isNotEmpty())
                <div class="home-partner-chips">
                    @foreach ($partners as $partner)
                        <a href="{{ route('partners.show', $partner->slug) }}" class="home-partner-chip af-home-partner-link">
                            <strong>{{ $partner->name }}</strong>
                            <span>{{ $partner->city }}{{ $partner->province ? ', ' . $partner->province : '' }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            <a href="{{ route('partners.public') }}" class="underlined-link">
                Lihat seluruh mitra kami <span>↗</span>
            </a>
        </div>

        <div class="partner-visual reveal">
            <img
                src="{{ asset('images/partners-animals.jpg') }}"
                alt="Kepedulian bersama terhadap hewan"
                loading="lazy"
            >

            <div class="partner-image-label">
                <span>STRONGER TOGETHER</span>
                <strong>One caring community.</strong>
            </div>
        </div>
    </section>

    {{-- ARTIKEL (MENGGABUNGKAN KONTEN EDUKASI & ARTIKEL SISTEM) --}}
    <section class="education-section af-home-rich-section section-padding" id="artikel">
        <div class="af-sec-glow af-sec-glow-sage" aria-hidden="true"></div>
        <div class="af-sec-glow af-sec-glow-peach" aria-hidden="true"></div>
        <div class="af-sec-ornament af-sec-ornament-tl" aria-hidden="true">
            <x-lucide-icon name="book-open" size="120" />
        </div>
        <div class="af-sec-ornament af-sec-ornament-br" aria-hidden="true">
            <x-lucide-icon name="sparkles" size="105" />
        </div>

        <div class="education-heading reveal">
            <div>
                <span class="af-home-eyebrow-badge">
                    <x-lucide-icon name="book-open" size="14" />
                    <span>ARTIKEL &amp; PANDUAN PERAWATAN</span>
                </span>

                <h2>
                    A little knowledge.<br>
                    <em>A lifetime of care.</em>
                </h2>
                <p class="af-home-edu-sub">
                    Portal edukasi seputar kesehatan, nutrisi, pelatihan, dan persiapan adopsi hewan peliharaan.
                </p>
            </div>

            <a href="{{ route('articles.public') }}" class="underlined-link">
                Jelajahi semua artikel <span>↗</span>
            </a>
        </div>

        <div class="education-grid reveal">
            @if ($articles->isNotEmpty())
                @foreach ($articles as $idx => $article)
                    @php
                        $readMin = max(1, (int) ceil(str_word_count(strip_tags($article->content)) / 180));
                        $catIcon = match (strtolower($article->category ?? '')) {
                            'kesehatan' => 'heart-pulse',
                            'nutrisi' => 'sparkles',
                            'perawatan' => 'shield-check',
                            'pelatihan' => 'award',
                            default => 'book-open',
                        };
                        $fallbackImages = [
                            'images/category-cat.jpg',
                            'images/adoption-guide.jpg',
                            'images/category-dog.jpg',
                        ];
                        $thumbSrc = $article->thumbnail_url;
                        $thumbFocusMap = [
                            20 => 'center 45%',
                            6 => 'center 28%',
                            14 => 'center 35%',
                            2 => 'center 25%',
                            18 => 'center 25%',
                        ];
                        $thumbObjectPosition = $thumbFocusMap[$article->id] ?? 'center 35%';
                    @endphp
                    <article class="education-card af-home-edu-card af-edu-theme-{{ ($idx % 3) + 1 }}">
                        <div class="af-home-edu-thumb">
                            <img src="{{ $thumbSrc }}" alt="{{ $article->title }}" loading="lazy" style="object-position: {{ $thumbObjectPosition }};">
                            <span class="af-home-edu-cat">
                                <x-lucide-icon :name="$catIcon" size="12" />
                                <span>{{ strtoupper($article->category ?? 'ARTIKEL') }}</span>
                            </span>
                        </div>
                        <div class="af-home-edu-body">
                            <div class="af-home-edu-meta">
                                <span>
                                    <x-lucide-icon name="calendar" size="13" />
                                    {{ $article->published_at ? $article->published_at->translatedFormat('d M Y') : 'Terbaru' }}
                                </span>
                                <span>
                                    <x-lucide-icon name="clock" size="13" />
                                    {{ $readMin }} mnt baca
                                </span>
                            </div>
                            <h3>{{ $article->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($article->excerpt, 125) }}</p>
                            <a href="{{ route('articles.show', $article->slug) }}" class="af-home-edu-btn">
                                <span>Baca selengkapnya</span>
                                <x-lucide-icon name="arrow-up-right" size="15" />
                            </a>
                        </div>
                    </article>
                @endforeach
            @else
                <article class="education-card af-home-edu-card af-edu-theme-1">
                    <div class="af-home-edu-body">
                        <div class="education-icon"><x-lucide-icon name="heart-handshake" size="22" /></div>
                        <span>RESPONSIBLE OWNERSHIP</span>
                        <h3>Menjadi Pemilik Hewan yang Bertanggung Jawab</h3>
                        <p>
                            Pelajari tanggung jawab pemilik hewan dalam
                            memenuhi kebutuhan makanan, tempat tinggal,
                            keamanan, perhatian, dan perawatan sepanjang hidupnya.
                        </p>
                        <a href="https://lnt.org/id/3-ways-you-and-your-pet-can-minimize-environmental-and-social-impacts/" target="_blank" rel="noopener noreferrer" class="af-home-edu-btn">
                            <span>Baca panduan</span>
                            <x-lucide-icon name="arrow-up-right" size="15" />
                        </a>
                    </div>
                </article>

                <article class="education-card af-home-edu-card af-edu-theme-2">
                    <div class="af-home-edu-body">
                        <div class="education-icon"><x-lucide-icon name="heart-pulse" size="22" /></div>
                        <span>ANIMAL HEALTH &amp; WELLBEING</span>
                        <h3>Memahami Kesehatan dan Kesejahteraan Hewan</h3>
                        <p>
                            Kenali berbagai informasi perawatan hewan,
                            kesehatan, perilaku, serta cara menjaga
                            hewan tetap sehat, aman, dan nyaman.
                        </p>
                        <a href="https://disnakeswan.lamongankab.go.id/posting/1232" target="_blank" rel="noopener noreferrer" class="af-home-edu-btn">
                            <span>Baca panduan</span>
                            <x-lucide-icon name="arrow-up-right" size="15" />
                        </a>
                    </div>
                </article>

                <article class="education-card af-home-edu-card af-edu-theme-3">
                    <div class="af-home-edu-body">
                        <div class="education-icon"><x-lucide-icon name="clipboard-check" size="22" /></div>
                        <span>ADOPTION PREPARATION</span>
                        <h3>Persiapan Sebelum Mengadopsi Hewan</h3>
                        <p>
                            Pertimbangkan kesiapan waktu, biaya, lingkungan,
                            kebutuhan kesehatan, dan komitmen jangka panjang
                            sebelum membawa hewan ke rumah.
                        </p>
                        <a href="https://rumahhewan.com/artikel/panduan-adopsi-hewan-peliharaan-syarat-dan-hal-yang-wajib-disiapkan-0UEU29D9JY/" target="_blank" rel="noopener noreferrer" class="af-home-edu-btn">
                            <span>Baca panduan</span>
                            <x-lucide-icon name="arrow-up-right" size="15" />
                        </a>
                    </div>
                </article>
            @endif
        </div>
    </section>

    {{-- FAQ RINGKAS --}}
    <section class="faq-section section-padding" id="faq">
        <div class="section-bg section-bg-faq" aria-hidden="true"></div>
        <div class="section-overlay section-overlay-mint" aria-hidden="true"></div>
        <div class="faq-heading reveal">
            <span class="eyebrow">HAVE SOME QUESTIONS?</span>

            <h2>
                Good things begin<br>
                with <em>understanding.</em>
            </h2>

            <p>
                Beberapa hal yang perlu kamu ketahui sebelum
                menggunakan AnimalFriends.
            </p>
        </div>

        <div class="faq-list reveal">
            @forelse ($faqs as $faq)
                <details class="faq-item">
                    <summary>
                        {{ $faq->question }}
                        <span>+</span>
                    </summary>
                    <p>{{ $faq->answer }}</p>
                </details>
            @empty
                <details class="faq-item">
                    <summary>
                        Apa itu AnimalFriends?
                        <span>+</span>
                    </summary>
                    <p>
                        AnimalFriends merupakan platform yang
                        mempertemukan pemilik atau penyelamat hewan
                        dengan calon adopter melalui pengumuman
                        adopsi dan proses pengajuan yang terarah.
                    </p>
                </details>
            @endforelse
        </div>

        <div class="faq-more-wrap reveal">
            <a href="{{ route('faqs.public') }}" class="btn btn-primary">
                Lihat Semua Pertanyaan (FAQ) <span>↗</span>
            </a>
        </div>
    </section>


    {{-- FINAL CALL TO ACTION --}}
    <section class="adoption-banner" id="mulai">
        <div class="banner-glow"></div>

        <div class="banner-content reveal">
            <span class="eyebrow">A CHANCE TO CHANGE A LIFE</span>

            <h2>
                Be the reason<br>
                someone gets a<br>
                <em>second chance.</em>
            </h2>

            <p>
                Punya hewan yang membutuhkan keluarga baru?
                Atau siap menyambut sahabat berbulu di rumahmu?
                Mari bergabung bersama AnimalFriends.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('member.animals.create') }}" class="btn btn-cream">
                    Promosikan Hewan <span>↗</span>
                </a>
                <a href="{{ route('public.announcements.index') }}" class="btn-outline-cream">
                    Cari Hewan <span>→</span>
                </a>
            </div>
        </div>

        <div class="banner-art">
            <div class="banner-circle"></div>
            <div class="af-cute-sticker-banner" aria-hidden="true">
                <x-cute-animal-svg name="dog" size="84" />
            </div>
            <span class="banner-star" aria-hidden="true">
                <x-lucide-icon name="sparkles" size="22" />
            </span>
            <span class="banner-caption">A HOME FULL OF LOVE</span>
        </div>
    </section>


    {{-- KONTAK & SALURAN KOMUNIKASI --}}
    <section class="contact-section section-padding" id="kontak">
        <div class="section-bg section-bg-contact" aria-hidden="true"></div>
        <div class="section-overlay section-overlay-warm" aria-hidden="true"></div>
        <div class="contact-header reveal">
            <span class="eyebrow">HUBUNGI KAMI</span>
            <h2>Terhubung dengan <em>AnimalFriends.</em></h2>
            <p>
                Punya pertanyaan, pengajuan kemitraan, atau ingin berkolaborasi? Hubungi kami melalui
                saluran dan akun media sosial resmi AnimalFriends berikut.
            </p>
        </div>

        <div class="contact-grid reveal">
            @if(config('animalfriends.contact_email'))
            <a href="mailto:{{ config('animalfriends.contact_email') }}" class="contact-card contact-card-email">
                <span class="contact-icon"><x-social-brand-icon name="email" size="22" /></span>
                <strong>Email</strong>
                <span>{{ config('animalfriends.contact_email') }}</span>
            </a>
            @endif

            @if(config('animalfriends.whatsapp'))
            <a href="https://wa.me/{{ config('animalfriends.whatsapp') }}" target="_blank" rel="noopener noreferrer" class="contact-card contact-card-wa">
                <span class="contact-icon"><x-social-brand-icon name="whatsapp" size="22" /></span>
                <strong>WhatsApp</strong>
                <span>{{ config('animalfriends.whatsapp_label') ?: '+62 823-2297-0113' }}</span>
            </a>
            @endif

            @if(config('animalfriends.instagram'))
            <a href="{{ config('animalfriends.instagram') }}" target="_blank" rel="noopener noreferrer" class="contact-card contact-card-ig">
                <span class="contact-icon"><x-social-brand-icon name="instagram" size="22" /></span>
                <strong>Instagram</strong>
                <span>{{ config('animalfriends.instagram_handle') ?: '@animalfriendsalliance' }}</span>
            </a>
            @endif

            @if(config('animalfriends.twitter'))
            <a href="{{ config('animalfriends.twitter') }}" target="_blank" rel="noopener noreferrer" class="contact-card contact-card-x">
                <span class="contact-icon"><x-social-brand-icon name="twitter" size="20" /></span>
                <strong>X (Twitter)</strong>
                <span>{{ config('animalfriends.twitter_handle') ?: '@Animal_Friends' }}</span>
            </a>
            @endif

            @if(config('animalfriends.facebook'))
            <a href="{{ config('animalfriends.facebook') }}" target="_blank" rel="noopener noreferrer" class="contact-card contact-card-fb">
                <span class="contact-icon"><x-social-brand-icon name="facebook" size="22" /></span>
                <strong>Facebook</strong>
                <span>{{ config('animalfriends.facebook_name') ?: 'AnimalFriends' }}</span>
            </a>
            @endif

            @if(config('animalfriends.tiktok'))
            <a href="{{ config('animalfriends.tiktok') }}" target="_blank" rel="noopener noreferrer" class="contact-card contact-card-tt">
                <span class="contact-icon"><x-social-brand-icon name="tiktok" size="21" /></span>
                <strong>TikTok</strong>
                <span>{{ config('animalfriends.tiktok_handle') ?: '@animalfriends.id' }}</span>
            </a>
            @endif

            @if(config('animalfriends.youtube'))
            <a href="{{ config('animalfriends.youtube') }}" target="_blank" rel="noopener noreferrer" class="contact-card contact-card-yt">
                <span class="contact-icon"><x-social-brand-icon name="youtube" size="22" /></span>
                <strong>YouTube</strong>
                <span>{{ config('animalfriends.youtube_name') ?: '@animals_friends' }}</span>
            </a>
            @endif

            @if(config('animalfriends.website_url'))
            <a href="{{ config('animalfriends.website_url') }}" target="_blank" rel="noopener noreferrer" class="contact-card contact-card-web">
                <span class="contact-icon"><x-social-brand-icon name="website" size="22" /></span>
                <strong>Website Resmi</strong>
                <span>{{ config('animalfriends.website_label') }}</span>
            </a>
            @else
            <a href="{{ route('home') }}" class="contact-card contact-card-web">
                <span class="contact-icon"><x-social-brand-icon name="website" size="22" /></span>
                <strong>Website Resmi</strong>
                <span>{{ config('animalfriends.website_label') }}</span>
            </a>
            @endif
        </div>
    </section>

</main>

@include('layouts.partials.public-footer')

@endsection
