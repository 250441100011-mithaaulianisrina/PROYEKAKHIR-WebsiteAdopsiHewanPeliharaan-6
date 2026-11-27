{{-- ANNOUNCEMENT BAR --}}
<div class="announcement-bar af-announcement">
    <span class="announcement-ornament announcement-paw" aria-hidden="true">
        <x-lucide-icon name="paw-print" size="13" />
    </span>
    <span class="announcement-ornament announcement-spark" aria-hidden="true">
        <x-lucide-icon name="sparkles" size="13" />
    </span>
    <span class="announcement-text">Setiap Kehidupan Berharga, Setiap Rumah Punya Cerita.</span>
    <span class="announcement-ornament announcement-heart" aria-hidden="true">
        <x-lucide-icon name="heart" size="13" />
    </span>
    <span class="announcement-ornament announcement-paw" aria-hidden="true">
        <x-lucide-icon name="paw-print" size="13" />
    </span>
</div>

{{-- PUBLIC NAVBAR --}}
<header class="navbar af-public-navbar">
    <div class="af-navbar-inner">
        {{-- KELOMPOK KIRI: LOGO --}}
        <a href="{{ route('home') }}" class="brand af-brand" aria-label="Beranda AnimalFriends">
            <span class="brand-symbol af-brand-mark" aria-hidden="true">
                <x-cute-animal-svg name="paw-heart" size="24" />
            </span>
            <span class="brand-wordmark">
                <span class="brand-animal">Animal</span><span class="brand-friends">Friends</span>
            </span>
        </a>

        {{-- KELOMPOK TENGAH & KANAN --}}
        <div class="nav-panel" id="navPanel">
            {{-- KELOMPOK TENGAH: MENU NAVIGASI --}}
            <nav class="nav-links" id="navLinks" aria-label="Navigasi Publik">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Beranda
                </a>
                <a href="{{ route('public.announcements.index') }}" class="{{ request()->routeIs('public.announcements.*') ? 'active' : '' }}">
                    Cari Hewan
                </a>
                <a href="{{ route('partners.public') }}" class="{{ request()->routeIs('partners.*') ? 'active' : '' }}">
                    Mitra
                </a>
                <a href="{{ route('articles.public') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}">
                    Artikel
                </a>
                <a href="{{ route('faqs.public') }}" class="{{ request()->routeIs('faqs.public') ? 'active' : '' }}">
                    FAQ
                </a>
                <a href="{{ route('home') }}#kontak">
                    Kontak
                </a>
            </nav>

            {{-- KELOMPOK KANAN: TOMBOL AKUN & CTA --}}
            <div class="nav-actions">
                @auth
                    @role('Member')
                        <a href="{{ route('member.animals.create') }}" class="btn btn-nav btn-promote">
                            <x-lucide-icon name="paw-print" size="15" />
                            <span>Promosikan Hewan</span>
                            <x-lucide-icon name="arrow-up-right" size="14" />
                        </a>
                    @endrole
                @else
                    <a href="{{ route('login') }}" class="login-link">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="login-link register-pill">
                        Daftar
                    </a>
                    <a href="{{ route('member.animals.create') }}" class="btn btn-nav btn-promote">
                        <x-lucide-icon name="paw-print" size="15" />
                        <span>Promosikan Hewan</span>
                        <x-lucide-icon name="arrow-up-right" size="14" />
                    </a>
                @endauth
            </div>
        </div>

        <button
            class="mobile-menu"
            id="mobileMenu"
            type="button"
            aria-label="Buka navigasi"
            aria-expanded="false"
            aria-controls="navPanel"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</header>
