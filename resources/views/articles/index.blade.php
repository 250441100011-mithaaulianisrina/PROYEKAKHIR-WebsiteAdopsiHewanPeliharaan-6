@extends('layouts.public')

@section('title', 'Artikel & Panduan Perawatan Hewan - AnimalFriends')

@section('content')

@include('layouts.partials.public-navbar')

<div class="af-subpage af-articles-page">

    {{-- HERO SECTION --}}
    <section class="af-subhero af-subhero-articles">
        <div class="af-hero-glow af-hero-glow-1" aria-hidden="true"></div>
        <div class="af-hero-glow af-hero-glow-2" aria-hidden="true"></div>
        <div class="af-hero-paw-ornament af-ornament-left" aria-hidden="true">
            <x-lucide-icon name="book-open" size="110" />
        </div>
        <div class="af-hero-paw-ornament af-ornament-right" aria-hidden="true">
            <x-lucide-icon name="sparkles" size="105" />
        </div>

        <div class="af-subhero-inner">
            <span class="af-eyebrow-pill">
                <x-lucide-icon name="book-open" size="14" />
                <span>PORTAL EDUKASI &amp; ARTIKEL SATWA</span>
            </span>

            <h1>Pengetahuan yang baik,<br><em>perawatan seumur hidup.</em></h1>

            <p>
                Kumpulan artikel perawatan hewan, panduan persiapan adopsi, nutrisi, pelatihan,
                serta referensi edukasi pilihan untuk membantu pemilik dan calon adopter merawat sahabatnya
                dengan penuh tanggung jawab.
            </p>
        </div>
    </section>

    <main class="af-subpage-container">

        {{-- FILTER & PENCARIAN --}}
        <section class="af-filter-shell">
            <form action="{{ route('articles.public') }}" method="GET" class="af-filter-form">
                <div class="af-filter-tabs" role="tablist" aria-label="Filter topik artikel">
                    <a href="{{ route('articles.public', ['kategori' => 'all', 'q' => $search]) }}"
                       class="af-filter-tab {{ $category === 'all' || empty($category) ? 'active' : '' }}">
                        <x-lucide-icon name="layers" size="15" />
                        <span>Semua Topik</span>
                    </a>
                    @foreach ($categories as $cat)
                        @php
                            $catIcon = match (strtolower($cat)) {
                                'kesehatan' => 'heart-pulse',
                                'nutrisi' => 'sparkles',
                                'perawatan' => 'shield-check',
                                'pelatihan' => 'award',
                                default => 'compass',
                            };
                        @endphp
                        <a href="{{ route('articles.public', ['kategori' => $cat, 'q' => $search]) }}"
                           class="af-filter-tab {{ strtolower($category) === strtolower($cat) ? 'active' : '' }}">
                            <x-lucide-icon :name="$catIcon" size="15" />
                            <span>{{ $cat }}</span>
                        </a>
                    @endforeach
                </div>

                <div class="af-filter-controls">
                    <input type="hidden" name="kategori" value="{{ $category }}">
                    <div class="af-search-input-wrap">
                        <x-lucide-icon name="search" size="16" />
                        <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau topik artikel...">
                    </div>
                    <button type="submit" class="af-btn-forest">Cari</button>
                    @if (($category !== 'all' && !empty($category)) || !empty($search))
                        <a href="{{ route('articles.public') }}" class="af-btn-reset" title="Reset Filter">
                            <x-lucide-icon name="x" size="15" />
                        </a>
                    @endif
                </div>
            </form>

            <div class="af-results-meta">
                <span>
                    Menampilkan <strong>{{ $articles->count() }}</strong> dari <strong>{{ $articles->total() }}</strong> artikel edukasi
                </span>
            </div>
        </section>

        @if ($articles->count() > 0)
            @php
                $showFeatured = ($category === 'all' || empty($category)) && empty($search) && $articles->currentPage() === 1;
                $featuredArticle = $showFeatured ? $articles->first() : null;
                $gridArticles = $showFeatured ? $articles->slice(1) : $articles;
            @endphp

            {{-- ARTIKEL UNGGULAN (SPOTLIGHT) --}}
            @if ($featuredArticle)
                @php
                    $featReadMin = max(1, (int) ceil(str_word_count(strip_tags($featuredArticle->content)) / 180));
                    $featCatIcon = match (strtolower($featuredArticle->category)) {
                        'kesehatan' => 'heart-pulse',
                        'nutrisi' => 'sparkles',
                        'perawatan' => 'shield-check',
                        'pelatihan' => 'award',
                        default => 'book-open',
                    };
                @endphp
                <article class="af-featured-article af-reveal">
                    <div class="af-featured-media">
                        @if ($featuredArticle->thumbnail_path)
                            <img src="{{ asset('storage/' . $featuredArticle->thumbnail_path) }}" alt="{{ $featuredArticle->title }}">
                        @else
                            <div class="af-art-cover-fallback af-cover-featured">
                                <div class="af-cover-pattern" aria-hidden="true"></div>
                                <div class="af-cover-emblem">
                                    <x-lucide-icon :name="$featCatIcon" size="42" />
                                </div>
                                <span class="af-cover-label">{{ ucfirst($featuredArticle->category) }}</span>
                            </div>
                        @endif
                        <span class="af-featured-ribbon">
                            <x-lucide-icon name="sparkles" size="13" />
                            <span>Artikel Unggulan</span>
                        </span>
                    </div>

                    <div class="af-featured-body">
                        <div class="af-article-badges-row">
                            <span class="af-cat-pill">
                                <x-lucide-icon :name="$featCatIcon" size="12" />
                                <span>{{ ucfirst($featuredArticle->category) }}</span>
                            </span>
                            <span class="af-readtime-pill">
                                <x-lucide-icon name="clock" size="12" />
                                <span>{{ $featReadMin }} menit baca</span>
                            </span>
                        </div>

                        <h2>
                            <a href="{{ route('articles.show', $featuredArticle->slug) }}">
                                {{ $featuredArticle->title }}
                            </a>
                        </h2>

                        <p>{{ \Illuminate\Support\Str::limit($featuredArticle->excerpt, 210) }}</p>

                        <div class="af-featured-footer">
                            <div class="af-article-meta-line">
                                <span>
                                    <x-lucide-icon name="calendar" size="14" />
                                    {{ $featuredArticle->published_at ? $featuredArticle->published_at->translatedFormat('d M Y') : 'Terbaru' }}
                                </span>
                                @if ($featuredArticle->author)
                                    <span>
                                        <x-lucide-icon name="user" size="14" />
                                        {{ $featuredArticle->author->name }}
                                    </span>
                                @endif
                                <span>
                                    <x-lucide-icon name="eye" size="14" />
                                    {{ $featuredArticle->views_count }}x dibaca
                                </span>
                            </div>

                            <a href="{{ route('articles.show', $featuredArticle->slug) }}" class="af-btn-forest">
                                <span>Baca Artikel</span>
                                <x-lucide-icon name="arrow-right" size="15" />
                            </a>
                        </div>
                    </div>
                </article>
            @endif

            {{-- GRID KARTU ARTIKEL --}}
            @if ($gridArticles->count() > 0)
                <div class="af-cards-grid-3">
                    @foreach ($gridArticles as $index => $art)
                        @php
                            $paletteClass = 'af-palette-' . (($index % 6) + 1);
                            $readMinutes = max(1, (int) ceil(str_word_count(strip_tags($art->content)) / 180));
                            $catIcon = match (strtolower($art->category)) {
                                'kesehatan' => 'heart-pulse',
                                'nutrisi' => 'sparkles',
                                'perawatan' => 'shield-check',
                                'pelatihan' => 'award',
                                default => 'book-open',
                            };
                        @endphp

                        <article class="af-article-card {{ $paletteClass }} af-reveal" style="--reveal-delay: {{ ($index % 6) * 55 }}ms;">
                            <div class="af-article-thumb">
                                @if ($art->thumbnail_path)
                                    <img src="{{ asset('storage/' . $art->thumbnail_path) }}" alt="{{ $art->title }}" loading="lazy">
                                @else
                                    <div class="af-art-cover-fallback af-cover-{{ ($index % 6) + 1 }}">
                                        <div class="af-cover-pattern" aria-hidden="true"></div>
                                        <div class="af-cover-emblem">
                                            <x-lucide-icon :name="$catIcon" size="30" />
                                        </div>
                                        <span class="af-cover-label">{{ ucfirst($art->category) }}</span>
                                    </div>
                                @endif

                                <span class="af-art-cat-floating">
                                    <x-lucide-icon :name="$catIcon" size="12" />
                                    <span>{{ ucfirst($art->category) }}</span>
                                </span>
                            </div>

                            <div class="af-article-body">
                                <div class="af-article-meta-line">
                                    <span>
                                        <x-lucide-icon name="calendar" size="13" />
                                        {{ $art->published_at ? $art->published_at->translatedFormat('d M Y') : 'Terbaru' }}
                                    </span>
                                    <span>
                                        <x-lucide-icon name="clock" size="13" />
                                        {{ $readMinutes }} mnt
                                    </span>
                                    <span>
                                        <x-lucide-icon name="eye" size="13" />
                                        {{ $art->views_count }}
                                    </span>
                                </div>

                                <h3>
                                    <a href="{{ route('articles.show', $art->slug) }}">{{ $art->title }}</a>
                                </h3>

                                <p>{{ \Illuminate\Support\Str::limit($art->excerpt, 125) }}</p>

                                <div class="af-article-footer">
                                    <span class="af-article-author">
                                        <x-lucide-icon name="user" size="13" />
                                        <span>{{ $art->author->name ?? 'Tim AnimalFriends' }}</span>
                                    </span>

                                    <a href="{{ route('articles.show', $art->slug) }}" class="af-read-pill">
                                        <span>Baca</span>
                                        <x-lucide-icon name="arrow-right" size="14" />
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            @if ($articles->hasPages())
                <div class="af-pagination-wrap">
                    {{ $articles->links('vendor.pagination.animalfriends', ['itemLabel' => 'artikel']) }}
                </div>
            @endif
        @else
            <div class="af-empty-state">
                <div class="af-empty-icon-circle">
                    <x-lucide-icon name="book-open" size="30" />
                </div>
                <h3>Tidak Ada Artikel Ditemukan</h3>
                <p>Belum ada artikel yang cocok dengan filter atau kata kunci pencarian Anda.</p>
                <a href="{{ route('articles.public') }}" class="af-btn-forest">
                    <x-lucide-icon name="layers" size="15" />
                    <span>Lihat Semua Artikel</span>
                </a>
            </div>
        @endif

        {{-- PANDUAN & REFERENSI EKSTERNAL PILIHAN --}}
        <section class="af-edu-portal-box">
            <div class="af-edu-header">
                <span class="af-eyebrow-sm">PANDUAN &amp; REFERENSI PILIHAN</span>
                <h2>Bacaan Dasar Calon Adopter &amp; Pemilik Hewan</h2>
                <p>
                    Selain artikel yang dikelola oleh tim AnimalFriends, berikut adalah tiga
                    panduan utama dan sumber bacaan eksternal yang telah kami kurasi.
                </p>
            </div>

            <div class="af-cards-grid-3">
                <article class="af-edu-card af-palette-1">
                    <div class="af-edu-icon"><x-lucide-icon name="heart-handshake" size="24" /></div>
                    <span class="af-edu-kicker">RESPONSIBLE OWNERSHIP</span>
                    <h3>Menjadi Pemilik Hewan yang Bertanggung Jawab</h3>
                    <p>
                        Pelajari tanggung jawab pemilik hewan dalam memenuhi kebutuhan makanan,
                        tempat tinggal, keamanan, perhatian, dan perawatan sepanjang hidupnya.
                    </p>
                    <a href="https://lnt.org/id/3-ways-you-and-your-pet-can-minimize-environmental-and-social-impacts/"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="af-edu-link">
                        <span>Baca panduan eksternal</span>
                        <x-lucide-icon name="arrow-up-right" size="15" />
                    </a>
                </article>

                <article class="af-edu-card af-palette-5">
                    <div class="af-edu-icon"><x-lucide-icon name="heart-pulse" size="24" /></div>
                    <span class="af-edu-kicker">ANIMAL HEALTH &amp; WELLBEING</span>
                    <h3>Memahami Kesehatan dan Kesejahteraan Hewan</h3>
                    <p>
                        Kenali berbagai informasi perawatan hewan, kesehatan, perilaku, serta cara
                        menjaga hewan tetap sehat, aman, dan nyaman.
                    </p>
                    <a href="https://disnakeswan.lamongankab.go.id/posting/1232"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="af-edu-link">
                        <span>Baca panduan eksternal</span>
                        <x-lucide-icon name="arrow-up-right" size="15" />
                    </a>
                </article>

                <article class="af-edu-card af-palette-4">
                    <div class="af-edu-icon"><x-lucide-icon name="clipboard-check" size="24" /></div>
                    <span class="af-edu-kicker">ADOPTION PREPARATION</span>
                    <h3>Persiapan Sebelum Mengadopsi Hewan</h3>
                    <p>
                        Pertimbangkan kesiapan waktu, biaya, lingkungan, kebutuhan kesehatan, dan
                        komitmen jangka panjang sebelum membawa hewan ke rumah.
                    </p>
                    <a href="https://rumahhewan.com/artikel/panduan-adopsi-hewan-peliharaan-syarat-dan-hal-yang-wajib-disiapkan-0UEU29D9JY/"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="af-edu-link">
                        <span>Baca panduan eksternal</span>
                        <x-lucide-icon name="arrow-up-right" size="15" />
                    </a>
                </article>
            </div>
        </section>

    </main>

</div>

@include('layouts.partials.public-footer')

@endsection
