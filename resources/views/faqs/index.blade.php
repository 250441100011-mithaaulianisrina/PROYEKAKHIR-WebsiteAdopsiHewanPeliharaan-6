@extends('layouts.public')

@section('title', 'FAQ - Pertanyaan Umum AnimalFriends')

@section('content')

@include('layouts.partials.public-navbar')

@php
    $totalFaqCount = $faqs->flatten()->count();
    $totalCategories = $faqs->count();
@endphp

<div class="af-subpage af-faq-page">

    {{-- HERO SECTION (Mempertahankan aksen Deep Forest Green & Champagne Gold) --}}
    <section class="af-subhero af-subhero-faq">
        <div class="af-faq-hero-bg" aria-hidden="true"></div>
        <div class="af-hero-glow af-hero-glow-gold" aria-hidden="true"></div>
        <div class="af-hero-paw-ornament af-ornament-left" aria-hidden="true">
            <x-lucide-icon name="help-circle" size="115" />
        </div>
        <div class="af-hero-paw-ornament af-ornament-right" aria-hidden="true">
            <x-lucide-icon name="paw-print" size="110" />
        </div>

        <div class="af-subhero-inner">
            <span class="af-eyebrow-pill af-eyebrow-gold">
                <x-lucide-icon name="help-circle" size="14" />
                <span>PUSAT INFORMASI &amp; TANYA JAWAB</span>
            </span>

            <h1>Pertanyaan yang Sering <em>Diajukan.</em></h1>

            <p>
                Temukan penjelasan lengkap mengenai cara kerja AnimalFriends, pendaftaran Member,
                promosi hewan, pengajuan adopsi, pemeriksaan petugas, hingga serah terima hewan.
            </p>

            <div class="af-hero-stats-row af-stats-dark">
                <div class="af-hero-stat">
                    <span class="af-stat-icon"><x-lucide-icon name="help-circle" size="18" /></span>
                    <div>
                        <strong>{{ $totalFaqCount }}</strong>
                        <span>Pertanyaan Terjawab</span>
                    </div>
                </div>
                <div class="af-hero-stat">
                    <span class="af-stat-icon"><x-lucide-icon name="layers" size="18" /></span>
                    <div>
                        <strong>{{ $totalCategories }}</strong>
                        <span>Kategori Topik</span>
                    </div>
                </div>
                <div class="af-hero-stat">
                    <span class="af-stat-icon"><x-lucide-icon name="shield-check" size="18" /></span>
                    <div>
                        <strong>Publik</strong>
                        <span>Akses Tanpa Login</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="af-faq-container">

        {{-- PENCARIAN FAQ & FILTER KATEGORI --}}
        <section class="af-faq-tools-card">
            <div class="af-faq-search-row">
                <div class="af-faq-search-input-wrap">
                    <x-lucide-icon name="search" size="18" />
                    <input
                        type="text"
                        id="faqSearchInput"
                        placeholder="Ketik kata kunci pertanyaan (contoh: vaksin, serah terima, favorit, login)..."
                        aria-label="Cari pertanyaan FAQ"
                    >
                    <button type="button" id="faqClearSearch" class="af-faq-clear-btn" hidden aria-label="Hapus pencarian">
                        <x-lucide-icon name="x" size="15" />
                    </button>
                </div>

                <div class="af-faq-tools-right">
                    <span class="af-faq-count-pill" id="faqVisibleCount">
                        {{ $totalFaqCount }} pertanyaan
                    </span>
                    <button type="button" class="af-faq-toggle-all" id="faqToggleAllBtn" data-expanded="false">
                        <x-lucide-icon name="chevron-down" size="15" />
                        <span>Buka Semua</span>
                    </button>
                    <button type="button"
                            id="faqResetFilterBtn"
                            title="Reset Filter"
                            aria-label="Reset Filter"
                            class="af-faq-toggle-all hover:bg-[#193027] hover:text-[#f3c87b] transition"
                            style="padding: 8px 11px;">
                        <x-lucide-icon name="rotate-ccw" size="15" />
                    </button>
                </div>
            </div>

            @if ($faqs->isNotEmpty())
                <div class="af-faq-chips" id="faqCatChips">
                    <button type="button" class="af-faq-chip active" data-category="all">
                        <x-lucide-icon name="layers" size="13" />
                        <span>Semua Kategori ({{ $totalFaqCount }})</span>
                    </button>
                    @foreach ($faqs as $categoryName => $faqList)
                        <button type="button" class="af-faq-chip" data-category="{{ \Illuminate\Support\Str::slug($categoryName) }}">
                            <span>{{ $categoryName }}</span>
                            <span class="af-chip-badge">{{ $faqList->count() }}</span>
                        </button>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- DAFTAR ACCORDION FAQ PER KATEGORI --}}
        <div class="af-faq-groups-wrap" id="faqGroupsWrap">
            @forelse ($faqs as $categoryName => $faqList)
                @php $catSlug = \Illuminate\Support\Str::slug($categoryName); @endphp
                <section class="af-faq-group" data-category="{{ $catSlug }}">
                    <div class="af-faq-group-head">
                        <div class="af-faq-group-title-wrap">
                            <span class="af-faq-group-icon">
                                <x-lucide-icon name="bookmark" size="17" />
                            </span>
                            <h2>{{ $categoryName }}</h2>
                        </div>
                        <span class="af-faq-group-count">{{ $faqList->count() }} pertanyaan</span>
                    </div>

                    <div class="af-faq-accordion-list">
                        @foreach ($faqList as $faq)
                            <div class="af-faq-item" data-search-text="{{ mb_strtolower($faq->question . ' ' . $faq->answer . ' ' . $categoryName) }}">
                                <button type="button" class="af-faq-trigger" aria-expanded="false">
                                    <span class="af-faq-q-icon" aria-hidden="true">
                                        <x-lucide-icon name="help-circle" size="17" />
                                    </span>
                                    <span class="af-faq-q-text">{{ $faq->question }}</span>
                                    <span class="af-faq-state-icon" aria-hidden="true">
                                        <span class="af-icon-plus"><x-lucide-icon name="plus" size="16" /></span>
                                        <span class="af-icon-minus"><x-lucide-icon name="minus" size="16" /></span>
                                    </span>
                                </button>
                                <div class="af-faq-panel" aria-hidden="true">
                                    <div class="af-faq-panel-inner">
                                        <p>{{ $faq->answer }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @empty
                <div class="af-empty-state">
                    <div class="af-empty-icon-circle">
                        <x-lucide-icon name="help-circle" size="30" />
                    </div>
                    <h3>Belum Ada Pertanyaan FAQ</h3>
                    <p>Daftar tanya jawab sedang disiapkan oleh tim AnimalFriends.</p>
                </div>
            @endforelse
        </div>

        <div class="af-empty-state" id="faqNoMatchBox" style="display:none; margin-top:24px;">
            <div class="af-empty-icon-circle">
                <x-lucide-icon name="search" size="30" />
            </div>
            <h3>Pertanyaan Tidak Ditemukan</h3>
            <p>Coba gunakan kata kunci lain atau pilih "Semua Kategori".</p>
        </div>

        {{-- INFORMASI PERBEDAAN FAQ & CHAT INTERNAL --}}
        <section class="af-faq-chat-banner">
            <div class="af-faq-banner-glow" aria-hidden="true"></div>
            <div class="af-faq-banner-content">
                <span class="af-eyebrow-pill af-eyebrow-gold">
                    <x-lucide-icon name="message-circle" size="14" />
                    <span>BUTUH BANTUAN LEBIH LANJUT?</span>
                </span>
                <h3>Perbedaan FAQ dan Chat Internal</h3>
                <p>
                    Halaman <strong>FAQ</strong> ini menyediakan informasi umum yang dapat diakses siapa saja tanpa login.
                    Apabila Anda sudah memiliki akun Member dan perlu berkomunikasi langsung dengan Petugas terkait
                    pengumuman atau pengajuan adopsi Anda, silakan gunakan fitur <strong>Chat Internal</strong> setelah login.
                </p>
            </div>
            <div class="af-faq-banner-actions">
                @auth
                    <a href="{{ route('conversations.index') }}" class="af-btn-gold">
                        <x-lucide-icon name="message-circle" size="16" />
                        <span>Buka Chat Internal</span>
                        <x-lucide-icon name="arrow-right" size="15" />
                    </a>
                @else
                    <a href="{{ route('login') }}" class="af-btn-gold">
                        <x-lucide-icon name="message-circle" size="16" />
                        <span>Masuk untuk Chat Petugas</span>
                        <x-lucide-icon name="arrow-right" size="15" />
                    </a>
                @endauth
                <a href="{{ route('home') }}#kontak" class="af-btn-glass-light">
                    <x-lucide-icon name="phone" size="15" />
                    <span>Lihat Kontak Kami</span>
                </a>
            </div>
        </section>

    </main>

</div>

@include('layouts.partials.public-footer')

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const triggers = document.querySelectorAll('.af-faq-trigger');
    const searchInput = document.getElementById('faqSearchInput');
    const clearBtn = document.getElementById('faqClearSearch');
    const catChips = document.querySelectorAll('.af-faq-chip');
    const groupSections = document.querySelectorAll('.af-faq-group');
    const visibleCountEl = document.getElementById('faqVisibleCount');
    const noMatchBox = document.getElementById('faqNoMatchBox');
    const toggleAllBtn = document.getElementById('faqToggleAllBtn');
    const resetFilterBtn = document.getElementById('faqResetFilterBtn');

    let activeCategory = 'all';

    function setItemOpen(item, open) {
        const trigger = item.querySelector('.af-faq-trigger');
        const panel = item.querySelector('.af-faq-panel');
        trigger.setAttribute('aria-expanded', String(open));
        panel.setAttribute('aria-hidden', String(!open));
        item.classList.toggle('is-open', open);
    }

    triggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            const item = trigger.closest('.af-faq-item');
            const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
            setItemOpen(item, !isExpanded);
        });
    });

    if (toggleAllBtn) {
        toggleAllBtn.addEventListener('click', function () {
            const expand = toggleAllBtn.dataset.expanded !== 'true';
            toggleAllBtn.dataset.expanded = String(expand);
            const label = toggleAllBtn.querySelector('span');
            if (label) {
                label.textContent = expand ? 'Tutup Semua' : 'Buka Semua';
            }
            toggleAllBtn.classList.toggle('is-expanded', expand);

            document.querySelectorAll('.af-faq-item').forEach(function (item) {
                if (item.style.display !== 'none') {
                    setItemOpen(item, expand);
                }
            });
        });
    }

    function applyFaqFilter() {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        if (clearBtn) {
            clearBtn.hidden = query.length === 0;
        }

        let totalVisible = 0;

        groupSections.forEach(function (section) {
            const sectionCat = section.dataset.category;
            const matchesCategory = activeCategory === 'all' || sectionCat === activeCategory;
            let sectionVisibleCount = 0;

            section.querySelectorAll('.af-faq-item').forEach(function (item) {
                const text = item.dataset.searchText || '';
                const matchesQuery = query === '' || text.includes(query);
                const show = matchesCategory && matchesQuery;

                item.style.display = show ? '' : 'none';
                if (show) {
                    sectionVisibleCount++;
                    totalVisible++;
                }
            });

            section.style.display = sectionVisibleCount > 0 ? '' : 'none';
        });

        if (visibleCountEl) {
            visibleCountEl.textContent = totalVisible + ' pertanyaan';
        }

        if (noMatchBox) {
            noMatchBox.style.display = totalVisible === 0 ? 'block' : 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFaqFilter);
    }

    if (clearBtn && searchInput) {
        clearBtn.addEventListener('click', function () {
            searchInput.value = '';
            applyFaqFilter();
            searchInput.focus();
        });
    }

    if (resetFilterBtn) {
        resetFilterBtn.addEventListener('click', function () {
            if (searchInput) {
                searchInput.value = '';
            }
            activeCategory = 'all';
            catChips.forEach(function (c) {
                c.classList.toggle('active', c.dataset.category === 'all');
            });
            applyFaqFilter();
        });
    }

    catChips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            catChips.forEach(c => c.classList.remove('active'));
            chip.classList.add('active');
            activeCategory = chip.dataset.category;
            applyFaqFilter();
        });
    });
});
</script>
@endpush

@endsection
