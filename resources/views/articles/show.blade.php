@extends('layouts.public')

@section('title', $article->title . ' - Artikel AnimalFriends')

@section('content')

@include('layouts.partials.public-navbar')

@php
    $readMinutes = max(1, (int) ceil(str_word_count(strip_tags($article->content)) / 180));
    $catIcon = match (strtolower($article->category)) {
        'kesehatan' => 'heart-pulse',
        'nutrisi' => 'sparkles',
        'perawatan' => 'shield-check',
        'pelatihan' => 'award',
        default => 'book-open',
    };
@endphp

{{-- Reading Progress Bar --}}
<div class="af-reading-progress-track" aria-hidden="true">
    <div class="af-reading-progress-fill" id="afReadingProgress"></div>
</div>

<div class="af-subpage af-article-detail-page">
    <main class="af-article-detail-shell">
        <div class="af-article-topbar">
            <a href="{{ route('articles.public') }}" class="af-back-pill af-back-pill-dark">
                <x-lucide-icon name="arrow-left" size="15" />
                <span>Kembali ke Semua Artikel</span>
            </a>

            <button type="button" class="af-share-btn" id="afCopyArticleLink" data-url="{{ url()->current() }}">
                <x-lucide-icon name="share-2" size="15" />
                <span id="afCopyLabel">Salin Tautan</span>
            </button>
        </div>

        <article class="af-article-paper">
            <header class="af-article-paper-head">
                <div class="af-article-badges-row">
                    <span class="af-cat-pill">
                        <x-lucide-icon :name="$catIcon" size="13" />
                        <span>{{ ucfirst($article->category) }}</span>
                    </span>
                    <span class="af-readtime-pill">
                        <x-lucide-icon name="clock" size="13" />
                        <span>Estimasi {{ $readMinutes }} menit baca</span>
                    </span>
                </div>

                <h1>{{ $article->title }}</h1>

                <div class="af-article-author-bar">
                    <div class="af-author-chip">
                        <span class="af-author-avatar">
                            <x-lucide-icon name="user-check" size="16" />
                        </span>
                        <div>
                            <strong>{{ $article->author->name ?? 'Tim Edukasi AnimalFriends' }}</strong>
                            <small>Kontributor Edukasi</small>
                        </div>
                    </div>

                    <div class="af-article-stats-chips">
                        <span>
                            <x-lucide-icon name="calendar" size="14" />
                            {{ $article->published_at ? $article->published_at->translatedFormat('d F Y') : '-' }}
                        </span>
                        <span>
                            <x-lucide-icon name="eye" size="14" />
                            {{ $article->views_count }}x dibaca
                        </span>
                    </div>
                </div>
            </header>

            @if ($article->thumbnail_path)
                <figure class="af-article-hero-figure">
                    <img src="{{ asset('storage/' . $article->thumbnail_path) }}" alt="{{ $article->title }}">
                </figure>
            @else
                <div class="af-article-hero-banner">
                    <div class="af-cover-pattern" aria-hidden="true"></div>
                    <div class="af-banner-inner">
                        <span class="af-banner-icon"><x-lucide-icon :name="$catIcon" size="28" /></span>
                        <span>Edukasi AnimalFriends &bull; {{ ucfirst($article->category) }}</span>
                    </div>
                </div>
            @endif

            @if ($article->excerpt)
                <blockquote class="af-article-lead-quote">
                    <span class="af-quote-mark" aria-hidden="true">
                        <x-lucide-icon name="sparkles" size="18" />
                    </span>
                    <p>{{ $article->excerpt }}</p>
                </blockquote>
            @endif

            <div class="af-article-prose">
                {!! strip_tags($article->content, '<p><h2><h3><h4><ul><ol><li><strong><em><b><i><br><a>') !!}
            </div>

            <div class="af-article-paper-divider" aria-hidden="true">
                <span><x-lucide-icon name="paw-print" size="18" /></span>
            </div>

            <footer class="af-article-paper-footer">
                <a href="{{ route('articles.public') }}" class="af-btn-outline-forest">
                    <x-lucide-icon name="arrow-left" size="15" />
                    <span>Kembali ke Daftar Artikel</span>
                </a>
                <a href="{{ route('public.announcements.index') }}" class="af-btn-forest">
                    <x-lucide-icon name="paw-print" size="15" />
                    <span>Cari Hewan Adopsi</span>
                    <x-lucide-icon name="arrow-up-right" size="15" />
                </a>
            </footer>
        </article>

        @if ($relatedArticles->isNotEmpty())
            <section class="af-related-section">
                <div class="af-section-title-row">
                    <div>
                        <span class="af-eyebrow-sm">BACAAN SERUPA</span>
                        <h2>Artikel Terkait Lainnya</h2>
                    </div>
                    <a href="{{ route('articles.public', ['kategori' => $article->category]) }}" class="af-link-arrow">
                        <span>Topik {{ ucfirst($article->category) }}</span>
                        <x-lucide-icon name="arrow-right" size="15" />
                    </a>
                </div>

                <div class="af-cards-grid-3">
                    @foreach ($relatedArticles as $idx => $rel)
                        @php
                            $relMin = max(1, (int) ceil(str_word_count(strip_tags($rel->content)) / 180));
                        @endphp
                        <a href="{{ route('articles.show', $rel->slug) }}" class="af-related-mini-card af-palette-{{ ($idx % 6) + 1 }}">
                            <div class="af-related-top">
                                <span class="af-type-pill">{{ ucfirst($rel->category) }}</span>
                                <span class="af-readtime-mini">
                                    <x-lucide-icon name="clock" size="11" />
                                    {{ $relMin }} mnt
                                </span>
                            </div>
                            <h3>{{ $rel->title }}</h3>
                            <p>{{ \Illuminate\Support\Str::limit($rel->excerpt, 90) }}</p>
                            <span class="af-mini-link">
                                Baca Artikel
                                <x-lucide-icon name="arrow-right" size="14" />
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

    </main>
</div>

@include('layouts.partials.public-footer')

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const progressEl = document.getElementById('afReadingProgress');
    const articlePaper = document.querySelector('.af-article-paper');

    if (progressEl && articlePaper) {
        const updateProgress = () => {
            const rect = articlePaper.getBoundingClientRect();
            const total = articlePaper.offsetHeight - window.innerHeight * 0.5;
            const scrolled = Math.max(0, -rect.top + window.innerHeight * 0.15);
            const pct = total > 0 ? Math.min(100, Math.max(0, (scrolled / total) * 100)) : 0;
            progressEl.style.width = pct.toFixed(1) + '%';
        };
        window.addEventListener('scroll', updateProgress, { passive: true });
        updateProgress();
    }

    const copyBtn = document.getElementById('afCopyArticleLink');
    const copyLabel = document.getElementById('afCopyLabel');
    if (copyBtn && copyLabel) {
        copyBtn.addEventListener('click', function () {
            const url = copyBtn.dataset.url || window.location.href;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(() => {
                    copyBtn.classList.add('is-copied');
                    copyLabel.textContent = 'Tautan Tersalin';
                    setTimeout(() => {
                        copyBtn.classList.remove('is-copied');
                        copyLabel.textContent = 'Salin Tautan';
                    }, 2200);
                });
            }
        });
    }
});
</script>
@endpush

@endsection
