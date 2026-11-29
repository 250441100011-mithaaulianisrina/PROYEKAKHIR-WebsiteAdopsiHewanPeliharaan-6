@extends('layouts.public')

@section('title', 'Cari Hewan - AnimalFriends')

@section('content')

@include('layouts.partials.public-navbar')

<style>
    .catalog-page {
        min-height: 100vh;
        background: #faf8f4;
        color: #38352f;
        font-family: 'DM Sans', sans-serif;
    }

    .catalog-hero {
        padding: 72px 7% 60px;
        background: #eeeee5;
        text-align: center;
    }

    .catalog-eyebrow {
        color: #78845e;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2.5px;
        text-transform: uppercase;
    }

    .catalog-hero h1 {
        margin: 15px 0;
        color: #393c30;
        font-family: 'Playfair Display', serif;
        font-size: clamp(34px, 5vw, 54px);
        font-weight: 500;
        line-height: 1.15;
    }

    .catalog-hero h1 em {
        color: #87936a;
    }

    .catalog-hero p {
        max-width: 620px;
        margin: 0 auto;
        color: #777568;
        font-size: 14px;
        line-height: 1.9;
    }

    .catalog-container {
        width: 86%;
        max-width: 1400px;
        margin: 0 auto;
        padding: 50px 0 85px;
    }

    .catalog-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: end;
        gap: 20px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .catalog-toolbar h2 {
        margin: 0 0 6px;
        color: #3e4035;
        font-family: 'Playfair Display', serif;
        font-size: 29px;
        font-weight: 500;
    }

    .catalog-toolbar p {
        margin: 0;
        color: #858174;
        font-size: 13px;
    }

    .catalog-count {
        color: #233d32;
        background: #e9eddf;
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .catalog-filter {
        margin-bottom: 35px;
        padding: 25px;
        background: #fff;
        border: 1px solid #eeeae2;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(60, 55, 40, .035);
    }

    .catalog-search-row {
        display: flex;
        gap: 10px;
        margin-bottom: 18px;
    }

    .catalog-filter input,
    .catalog-filter select {
        width: 100%;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #e5e1d8;
        border-radius: 8px;
        outline: none;
        background: #fff;
        color: #49483f;
        font-family: inherit;
        font-size: 13px;
    }

    .catalog-filter input:focus,
    .catalog-filter select:focus {
        border-color: #233d32;
        box-shadow: 0 0 0 3px rgba(35, 61, 50, .1);
    }

    .catalog-search-row input {
        flex: 1;
    }

    .catalog-filter-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .catalog-filter-field label {
        display: block;
        margin-bottom: 7px;
        color: #69675c;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .catalog-filter-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 20px;
        flex-wrap: wrap;
    }

    .catalog-sort-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .catalog-sort-wrap label {
        font-size: 12px;
        font-weight: 700;
        color: #69675c;
        white-space: nowrap;
    }

    .catalog-sort-wrap select {
        width: auto;
        min-width: 190px;
        padding: 10px 14px;
    }

    .catalog-filter-buttons {
        display: flex;
        gap: 10px;
    }

    .catalog-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        gap: 7px;
        padding: 12px 21px;
        border: none;
        border-radius: 8px;
        text-decoration: none;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: opacity .2s ease, transform .2s ease;
    }

    .catalog-button-primary {
        background: #233d32 !important;
        color: #fff !important;
    }

    .catalog-button-secondary {
        background: #eeeae2 !important;
        color: #5d5a50 !important;
    }

    .catalog-button:hover {
        opacity: .9;
    }

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 25px;
    }

    .catalog-card {
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid #eeeae2;
        border-radius: 14px;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .catalog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(35, 61, 50, .09);
    }

    .catalog-card-image {
        position: relative;
        height: 245px;
        overflow: hidden;
        background: #eeece5;
    }

    .catalog-card-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform .4s ease;
    }

    .catalog-card:hover .catalog-card-image img {
        transform: scale(1.045);
    }

    .catalog-no-image {
        display: flex;
        height: 100%;
        align-items: center;
        justify-content: center;
        color: #a5a18f;
        font-size: 48px;
    }

    .catalog-urgency {
        position: absolute;
        top: 14px;
        left: 14px;
        padding: 6px 11px;
        border-radius: 999px;
        background: #233d32;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .catalog-urgency.urgent {
        background: #d28a36;
    }

    .catalog-urgency.very-urgent {
        background: #b94d43;
    }

    .catalog-urgency.expired {
        background: #4b5563;
    }

    .catalog-fav-btn {
        position: absolute;
        top: 12px;
        right: 12px;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: none;
        background: rgba(255, 255, 255, 0.92);
        color: #69675c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        transition: transform .2s ease, color .2s ease, background .2s ease;
        text-decoration: none;
    }

    .catalog-fav-btn:hover {
        transform: scale(1.08);
        background: #fff;
        color: #b94d43;
    }

    .catalog-fav-btn.is-favorited {
        color: #c0392b;
        background: #fff5f5;
    }

    .catalog-card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .catalog-card-category {
        color: #687b50;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .catalog-card-title {
        margin: 8px 0 7px;
        color: #233d32;
        font-family: 'Playfair Display', serif;
        font-size: 24px;
        font-weight: 600;
    }

    .catalog-card-description {
        min-height: 42px;
        margin: 0 0 15px;
        color: #747c70;
        font-size: 13px;
        line-height: 1.65;
    }

    .catalog-card-info {
        display: flex;
        flex-wrap: wrap;
        gap: 8px 14px;
        padding: 12px 0;
        border-top: 1px solid #f0ede7;
        border-bottom: 1px solid #f0ede7;
        color: #5b6257;
        font-size: 12px;
    }

    .catalog-card-location {
        margin-top: 12px;
        margin-bottom: 16px;
        color: #747c70;
        font-size: 12px;
    }

    .catalog-card-location span {
        margin-right: 5px;
        color: #526d56;
    }

    .catalog-detail-button {
        margin-top: auto;
        display: block;
        width: 100%;
        padding: 12px;
        border: 1.5px solid #233d32;
        border-radius: 8px;
        background: #fff;
        color: #233d32;
        text-align: center;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s ease, color .2s ease;
    }

    .catalog-detail-button:hover {
        background: #233d32;
        color: #fff;
    }

    .catalog-empty {
        padding: 65px 20px;
        background: #fff;
        border: 1px solid #eeeae2;
        border-radius: 12px;
        text-align: center;
    }

    .catalog-empty-icon {
        margin-bottom: 15px;
        color: #89936e;
        font-size: 43px;
    }

    .catalog-empty h3 {
        margin: 0 0 10px;
        color: #414235;
        font-family: 'Playfair Display', serif;
        font-size: 26px;
        font-weight: 500;
    }

    .catalog-empty p {
        max-width: 480px;
        margin: 0 auto;
        color: #858174;
        font-size: 13px;
        line-height: 1.8;
    }

    .catalog-pagination {
        margin-top: 38px;
    }

    .catalog-pagination nav {
        display: flex;
        justify-content: center;
    }

    .catalog-pagination svg {
        width: 17px;
        height: 17px;
    }

    @media (max-width: 900px) {
        .catalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .catalog-container {
            width: 90%;
        }

        .catalog-filter-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .catalog-hero {
            padding: 55px 6%;
        }

        .catalog-container {
            width: 90%;
            padding: 36px 0 60px;
        }

        .catalog-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .catalog-search-row {
            flex-direction: column;
        }

        .catalog-filter-grid {
            grid-template-columns: 1fr;
        }

        .catalog-grid {
            grid-template-columns: 1fr;
        }

        .catalog-card-image {
            height: 240px;
        }

        .catalog-filter-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .catalog-filter-buttons {
            flex-direction: column;
        }

        .catalog-filter-buttons .catalog-button {
            width: 100%;
        }
    }
</style>

<div class="catalog-page">

    {{-- HERO --}}
    <section class="catalog-hero af-catalog-hero">
        <div class="af-catalog-hero-glow" aria-hidden="true"></div>
        <span class="catalog-eyebrow af-catalog-eyebrow" style="display:inline-flex;align-items:center;gap:7px;">
            <x-lucide-icon name="paw-print" size="14" />
            <span>CARI HEWAN ADOPSI</span>
        </span>

        <h1>
            Temukan sahabat<br>
            <em>yang menantimu.</em>
        </h1>

        <p>
            Setiap hewan memiliki cerita dan kesempatan untuk
            menemukan rumah yang penuh kasih. Jelajahi daftar hewan siap adopsi
            dan temukan teman baru yang sesuai dengan kesiapanmu.
        </p>

        <div class="af-catalog-quick-cats" aria-label="Filter Cepat Kategori Hewan">
            <a
                href="{{ route('public.announcements.index', request()->except(['category', 'type', 'page'])) }}"
                class="af-quick-cat-pill {{ empty($filters['category']) ? 'is-active' : '' }}"
            >
                <x-lucide-icon name="sparkles" size="14" />
                <span>Semua Hewan</span>
            </a>
            @foreach ($categories as $category)
                @php
                    $catLower = mb_strtolower($category->name);
                    $catIcon = match (true) {
                        str_contains($catLower, 'mamalia') || str_contains($catLower, 'kucing') || str_contains($catLower, 'anjing') => 'cat',
                        str_contains($catLower, 'burung') || str_contains($catLower, 'unggas') => 'bird',
                        str_contains($catLower, 'ikan') => 'fish',
                        str_contains($catLower, 'invertebrata') || str_contains($catLower, 'serangga') => 'bug',
                        str_contains($catLower, 'reptil') => 'turtle',
                        str_contains($catLower, 'amfibi') => 'frog',
                        default => 'paw-print',
                    };
                @endphp
                <a
                    href="{{ route('public.announcements.index', array_merge(request()->except(['type', 'page']), ['category' => $category->id])) }}"
                    class="af-quick-cat-pill {{ (string)($filters['category'] ?? '') === (string)$category->id ? 'is-active' : '' }}"
                >
                    <x-lucide-icon :name="$catIcon" size="14" />
                    <span>{{ $category->name }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- CONTENT --}}
    <main class="catalog-container">

        <div class="catalog-toolbar af-catalog-toolbar">
            <div>
                <span class="af-toolbar-kicker">JELAJAHI SEMUA HEWAN</span>
                <h2>Daftar Hewan Tersedia</h2>
                <p>Menampilkan pengumuman adopsi yang telah lolos pemeriksaan petugas.</p>
            </div>

            <span class="catalog-count af-catalog-count" style="display:inline-flex;align-items:center;gap:6px;">
                <x-lucide-icon name="paw-print" size="14" />
                <span>{{ $announcements->total() }} hewan ditemukan</span>
            </span>
        </div>

        {{-- FILTER & PENCARIAN --}}
        <form
            action="{{ route('public.announcements.index') }}"
            method="GET"
            class="catalog-filter"
        >
            <div class="catalog-search-row">
                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Cari nama hewan, ras, atau judul pengumuman..."
                >

                <button
                    type="submit"
                    class="catalog-button catalog-button-primary"
                >
                    Cari Hewan
                </button>
            </div>

            <div class="catalog-filter-grid">

                <div class="catalog-filter-field">
                    <label for="category">KATEGORI HEWAN</label>
                    <select name="category" id="category">
                        <option value="">Semua kategori</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(($filters['category'] ?? '') == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="catalog-filter-field">
                    <label for="type">JENIS HEWAN</label>
                    <select name="type" id="type">
                        <option value="">Semua jenis</option>

                        @foreach ($animalTypes as $type)
                            <option
                                value="{{ $type->id }}"
                                data-category-id="{{ $type->animal_category_id }}"
                                @selected(($filters['type'] ?? '') == $type->id)
                            >
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="catalog-filter-field">
                    <label for="province">PROVINSI</label>
                    <select name="province" id="province">
                        <option value="">Semua provinsi</option>

                        @foreach ($provinces as $province)
                            <option
                                value="{{ $province }}"
                                @selected(($filters['province'] ?? '') == $province)
                            >
                                {{ $province }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="catalog-filter-field">
                    <label for="city">KOTA / KABUPATEN</label>
                    <select name="city" id="city">
                        <option value="">Semua kota/kabupaten</option>

                        @foreach ($cities as $city)
                            <option
                                value="{{ $city }}"
                                @selected(($filters['city'] ?? '') == $city)
                            >
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="catalog-filter-field">
                    <label for="sex">JENIS KELAMIN</label>
                    <select name="sex" id="sex">
                        <option value="">Semua jenis kelamin</option>
                        <option value="male" @selected(($filters['sex'] ?? '') == 'male')>
                            Jantan
                        </option>
                        <option value="female" @selected(($filters['sex'] ?? '') == 'female')>
                            Betina
                        </option>
                    </select>
                </div>

                <div class="catalog-filter-field">
                    <label for="urgency">TINGKAT URGENSI</label>
                    <select name="urgency" id="urgency">
                        <option value="">Semua Urgensi</option>
                        <option value="normal" @selected(($filters['urgency'] ?? '') == 'normal')>
                            Normal
                        </option>
                        <option value="urgent" @selected(($filters['urgency'] ?? '') == 'urgent')>
                            Mendesak
                        </option>
                        <option value="very_urgent" @selected(($filters['urgency'] ?? '') == 'very_urgent')>
                            Sangat Mendesak
                        </option>
                        <option value="urgent_all" @selected(($filters['urgency'] ?? '') == 'urgent_all')>
                            Mendesak + Sangat Mendesak
                        </option>
                        <option value="expired" @selected(($filters['urgency'] ?? '') == 'expired')>
                            Terlewati
                        </option>
                    </select>
                </div>

                <div class="catalog-filter-field">
                    <label for="status">STATUS ADOPSI</label>
                    <select name="status" id="status">
                        <option value="published" @selected(($filters['status'] ?? 'published') === 'published')>Tersedia untuk Adopsi</option>
                        <option value="adopted" @selected(($filters['status'] ?? '') === 'adopted')>Sudah Diadopsi</option>
                        <option value="all" @selected(($filters['status'] ?? '') === 'all')>Semua Status</option>
                    </select>
                </div>

            </div>

            <div class="catalog-filter-actions">
                <div class="catalog-sort-wrap">
                    <label for="sort">URUTKAN:</label>
                    <select name="sort" id="sort" onchange="this.form.submit()">
                        <option value="latest" @selected(($sort ?? 'latest') === 'latest')>Terbaru</option>
                        <option value="urgent" @selected(($sort ?? '') === 'urgent')>Paling Mendesak</option>
                        <option value="name_asc" @selected(($sort ?? '') === 'name_asc')>Nama A - Z</option>
                        <option value="oldest" @selected(($sort ?? '') === 'oldest')>Terlama</option>
                    </select>
                </div>

                <div class="catalog-filter-buttons">
                    <a
                        href="{{ route('public.announcements.index') }}"
                        class="catalog-button catalog-button-secondary"
                    >
                        Reset Filter
                    </a>

                    <button
                        type="submit"
                        class="catalog-button catalog-button-primary"
                    >
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>

        {{-- ANNOUNCEMENT CARDS --}}
        @if ($announcements->count() > 0)

            <div class="catalog-grid">
                @foreach ($announcements as $announcement)
                    @include('public.announcements.partials.card', [
                        'announcement' => $announcement,
                        'favoritedIds' => $favoritedIds ?? [],
                        'cardIndex' => (($announcements->firstItem() ?? 1) - 1) + $loop->index,
                    ])
                @endforeach
            </div>

            <div class="catalog-pagination">
                {{ $announcements->links('vendor.pagination.animalfriends') }}
            </div>

        @else

            <div class="catalog-empty af-empty-cute">
                <div class="catalog-empty-icon" aria-hidden="true">
                    <x-cute-animal-svg name="sleeping-cat" size="76" />
                </div>

                <h3>Belum Ada Hewan yang Sesuai</h3>

                <p>
                    Saat ini belum ada pengumuman adopsi yang sesuai
                    dengan pencarian atau filter kamu. Coba ubah kata
                    kunci maupun pilihan filter, atau kunjungi kembali
                    halaman ini nanti.
                </p>

                @if (request()->query())
                    <div style="margin-top:22px;">
                        <a
                            href="{{ route('public.announcements.index') }}"
                            class="catalog-button catalog-button-primary"
                        >
                            Lihat Semua Hewan
                        </a>
                    </div>
                @endif
            </div>

        @endif

    </main>

</div>

@include('layouts.partials.public-footer')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('category');
    const typeSelect = document.getElementById('type');

    if (!categorySelect || !typeSelect) {
        return;
    }

    const typeOptions = Array.from(typeSelect.options);

    function filterAnimalTypes(resetSelection = false) {
        const selectedCategory = categorySelect.value;

        if (resetSelection) {
            typeSelect.value = '';
        }

        typeOptions.forEach(function (option) {
            if (option.value === '') {
                option.hidden = false;
                option.disabled = false;
                return;
            }

            const matchesCategory =
                selectedCategory === '' ||
                option.dataset.categoryId === selectedCategory;

            option.hidden = !matchesCategory;
            option.disabled = !matchesCategory;
        });

        const selectedOption = typeSelect.selectedOptions[0];

        if (selectedOption && selectedOption.disabled) {
            typeSelect.value = '';
        }
    }

    filterAnimalTypes();

    categorySelect.addEventListener('change', function () {
        filterAnimalTypes(true);
    });
});
</script>

@endsection
