@php
    $mbrUser = Auth::user();
    $unreadNotifCount = $mbrUser ? $mbrUser->unreadNotifications()->count() : 0;
    $pendingHandoverCount = $mbrUser ? \App\Models\AdoptionHandover::where('status', '!=', 'completed')
        ->where(function ($q) use ($mbrUser) {
            $q->where(function ($qOwner) use ($mbrUser) {
                $qOwner->whereNull('owner_confirmed_at')
                    ->whereHas('application.announcement.animal', fn ($qa) => $qa->where('user_id', $mbrUser->id));
            })->orWhere(function ($qAdopter) use ($mbrUser) {
                $qAdopter->whereNull('adopter_confirmed_at')
                    ->whereHas('application', fn ($qapp) => $qapp->where('applicant_id', $mbrUser->id));
            });
        })
        ->count() : 0;

    $navGroups = [
        [
            'title' => 'Utama',
            'items' => [
                ['label' => 'Dashboard Saya', 'route' => 'member.dashboard', 'active' => 'member.dashboard', 'icon' => 'layout-dashboard'],
                ['label' => 'Katalog Pengumuman', 'route' => 'public.announcements.index', 'active' => 'public.announcements.*', 'icon' => 'search'],
                ['label' => 'Favorit Saya', 'route' => 'member.favorites.index', 'active' => 'member.favorites.*', 'icon' => 'heart'],
            ],
        ],
        [
            'title' => 'Aktivitas Adopsi',
            'items' => [
                ['label' => 'Pengajuan Adopsi Saya', 'route' => 'member.applications.index', 'active' => 'member.applications.*', 'icon' => 'clipboard-list'],
                ['label' => 'Serah Terima Adopsi', 'route' => 'handovers.index', 'active' => 'handovers.*', 'icon' => 'heart-handshake', 'badge' => $pendingHandoverCount],
                ['label' => 'Riwayat Adopsi', 'route' => 'member.adoptions.history', 'active' => 'member.adoptions.*', 'icon' => 'award'],
            ],
        ],
        [
            'title' => 'Pengelolaan Pengumuman',
            'items' => [
                ['label' => 'Promosi Hewan Saya', 'route' => 'member.animals.index', 'active' => 'member.animals.*', 'icon' => 'megaphone'],
            ],
        ],
        [
            'title' => 'Komunikasi & Informasi',
            'items' => [
                ['label' => 'Konsultasi / Chat Internal', 'route' => 'conversations.index', 'active' => 'conversations.*', 'icon' => 'messages-square'],
                ['label' => 'Notifikasi', 'route' => 'notifications.index', 'active' => 'notifications.*', 'icon' => 'bell', 'badge' => $unreadNotifCount],
                ['label' => 'Mitra AnimalFriends', 'route' => 'partners.public', 'active' => 'partners.*', 'icon' => 'building-2'],
                ['label' => 'Artikel Edukasi', 'route' => 'articles.public', 'active' => 'articles.*', 'icon' => 'book-open'],
                ['label' => 'FAQ & Bantuan', 'route' => 'faqs.public', 'active' => 'faqs.*', 'icon' => 'help-circle'],
            ],
        ],
        [
            'title' => 'Akun',
            'items' => [
                ['label' => 'Profil Saya', 'route' => 'profile.edit', 'active' => 'profile.*', 'icon' => 'user'],
            ],
        ],
    ];
@endphp

<div x-data="{ sidebarOpen: false }"
     class="min-h-screen flex bg-[#fdf6f8] af-member-pattern text-[#3b1526] relative"
     style="overflow-x: clip;">

    {{-- Cheerful Deep Pink, Champagne Gold & Colorful Pastel Glow Backdrop --}}
    <div class="pointer-events-none fixed inset-0 z-0 opacity-75"
         style="background: radial-gradient(circle at 14% 12%, rgba(219, 39, 119, 0.10), transparent 42%), radial-gradient(circle at 86% 20%, rgba(243, 200, 123, 0.24), transparent 46%), radial-gradient(circle at 72% 85%, rgba(168, 85, 247, 0.08), transparent 45%);"></div>

    {{-- Mobile Backdrop --}}
    <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 bg-[#2a0a18]/65 backdrop-blur-xs z-40 lg:hidden"></div>

    {{-- SIDEBAR (Deep Pink & Berry-Rose Playful Theme) --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           style="background: linear-gradient(180deg, #4a1428 0%, #6b1d3c 52%, #451225 100%);"
           class="fixed inset-y-0 left-0 z-50 w-72 shrink-0 text-[#fdf6f8] flex flex-col border-r border-[#8f2d54] shadow-2xl transition-transform duration-300 ease-out lg:translate-x-0">

        {{-- Brand Header --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-white/10 shrink-0 bg-[#3a0f1f]">
            <a href="{{ route('member.dashboard') }}" class="flex items-center gap-3 group">
                <span class="w-10 h-10 rounded-2xl bg-gradient-to-br from-[#f3c87b] to-[#e5ae52] text-[#4a1428] flex items-center justify-center shadow-md shrink-0 group-hover:scale-105 af-wiggle-hover transition">
                    <x-lucide-icon name="paw-print" size="21" />
                </span>
                <div>
                    <div class="font-serif text-lg font-bold tracking-tight leading-none">
                        <span class="text-white">Animal</span><span class="text-[#f3c87b]">Friends</span>
                    </div>
                    <span class="text-[11px] uppercase tracking-widest text-rose-200/85 font-semibold block mt-0.5">Member Area</span>
                </div>
            </a>
            <button type="button" @click="sidebarOpen = false" class="lg:hidden p-2 rounded-lg text-rose-100 hover:bg-white/10" aria-label="Tutup Menu">
                <x-lucide-icon name="x" size="20" />
            </button>
        </div>

        {{-- Cute Mini Mascot Welcome Card in Sidebar --}}
        <div class="mx-3.5 mt-4 p-3 rounded-2xl bg-gradient-to-r from-[#7c2247]/80 to-[#9d174d]/60 border border-[#f3c87b]/35 flex items-center gap-3 shadow-inner">
            <x-cute-animal-svg name="happy-pets" size="52" class="shrink-0 af-float-slow" />
            <div class="min-w-0">
                <p class="text-[11px] font-bold text-[#f3c87b] uppercase tracking-wider">Halo Sahabat!</p>
                <p class="text-xs text-rose-50/95 font-medium truncate">{{ $mbrUser->name }}</p>
            </div>
        </div>

        {{-- Navigation Groups --}}
        <nav id="mbr-sidebar-nav" class="flex-1 overflow-y-auto px-3.5 py-4 space-y-5">
            @foreach ($navGroups as $group)
                <div>
                    <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-rose-200/65">
                        {{ $group['title'] }}
                    </div>
                    <div class="space-y-1">
                        @foreach ($group['items'] as $item)
                            @php $isActive = request()->routeIs($item['active']); @endphp
                            <a href="{{ route($item['route']) }}"
                               class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 group
                               {{ $isActive
                                    ? 'bg-gradient-to-r from-[#86254a] to-[#a62c5b] text-[#f3c87b] border border-[#f3c87b]/55 shadow-sm font-semibold'
                                    : 'text-[#fceff3] hover:bg-white/10 hover:text-white border border-transparent' }}">
                                <span class="flex items-center gap-3 min-w-0">
                                    <x-lucide-icon :name="$item['icon']" size="18" class="shrink-0 transition-transform group-hover:scale-110 {{ $isActive ? 'text-[#f3c87b]' : 'text-rose-200/85' }}" />
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </span>
                                @if (!empty($item['badge']) && $item['badge'] > 0)
                                    <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-amber-400 text-[#4a1428] shrink-0 shadow-xs">
                                        {{ $item['badge'] > 99 ? '99+' : $item['badge'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- Sidebar Footer (Same Tab Public Access) --}}
        <div class="p-4 border-t border-white/10 bg-[#3a0f1f] shrink-0">
            <a href="{{ route('home') }}"
               class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#f3c87b] text-[#4a1428] hover:bg-[#f7d494] shadow-sm transition">
                <x-lucide-icon name="globe" size="16" />
                <span>Lihat Website Publik</span>
            </a>
        </div>
    </aside>

    {{-- MAIN WORKSPACE --}}
    <div class="flex-1 flex flex-col min-w-0 lg:pl-72 relative z-10">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 h-16 bg-[#fbf4f6]/95 backdrop-blur-md border-b border-[#e8ced6] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" @click="sidebarOpen = true"
                        class="lg:hidden p-2 rounded-xl border border-[#e8ced6] bg-white text-[#631b37] hover:bg-rose-50" aria-label="Buka Menu">
                    <x-lucide-icon name="menu" size="20" />
                </button>
                <div class="hidden sm:flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs bg-[#fcebf0] text-[#631b37] font-semibold border border-[#ecc4d0] shadow-2xs">
                        <x-lucide-icon name="heart" size="14" class="text-[#be185d]" />
                        <span>Member AnimalFriends</span>
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <a href="{{ route('member.animals.create') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-gradient-to-r from-[#631b37] to-[#9d174d] text-[#f3c87b] hover:brightness-110 hover:-translate-y-0.5 shadow-xs transition-all">
                    <x-lucide-icon name="plus-circle" size="14" />
                    <span>Promosikan Hewan</span>
                </a>

                <a href="{{ route('home') }}"
                   class="hidden md:inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold text-[#631b37] bg-white hover:bg-rose-50 border border-[#e8ced6] transition">
                    <x-lucide-icon name="globe" size="15" class="text-[#9d174d]" />
                    <span>Website Publik</span>
                </a>

                <a href="{{ route('notifications.index') }}"
                   class="relative inline-flex items-center justify-center p-2.5 rounded-xl border transition-all {{ $unreadNotifCount > 0 ? 'border-amber-300 bg-amber-50/90 text-amber-700 shadow-[0_0_16px_rgba(245,158,11,0.38)] ring-2 ring-amber-400/25 hover:bg-amber-100' : 'border-[#e8ced6] bg-white text-[#631b37] hover:bg-rose-50' }}"
                   title="Notifikasi">
                    <x-lucide-icon name="bell" size="18" class="{{ $unreadNotifCount > 0 ? 'drop-shadow-[0_0_6px_rgba(245,158,11,0.55)]' : '' }}" />
                    @if ($unreadNotifCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-[20px] px-1 inline-flex items-center justify-center text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full border-2 border-white shadow-[0_0_12px_rgba(225,29,72,0.7)]">
                            {{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}
                        </span>
                    @endif
                </a>

                {{-- User Dropdown --}}
                <x-dropdown align="right" width="64" contentClasses="py-0 bg-[#3a0f1f] border border-[#f3c87b]/25 shadow-2xl rounded-2xl overflow-hidden">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-xl border border-[#862b4e] bg-[#4a1428] text-white hover:bg-[#631b37] hover:border-[#f3c87b]/60 shadow-sm transition-all duration-150">
                            <img src="{{ $mbrUser->avatar_url }}" alt="{{ $mbrUser->name }}" class="w-8 h-8 rounded-full object-cover border-2 border-[#f3c87b]/85 shrink-0">
                            <div class="text-left hidden sm:block leading-tight">
                                <div class="text-xs font-bold text-white">{{ Str::limit($mbrUser->name, 18) }}</div>
                                <div class="text-[10px] text-[#f3c87b] font-semibold tracking-wide uppercase">Member</div>
                            </div>
                            <x-lucide-icon name="chevron-down" size="15" class="text-[#f3c87b]/80" />
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3.5 bg-gradient-to-br from-[#6b1d3c] to-[#3a0f1f] border-b border-white/10">
                            <div class="flex items-center gap-3">
                                <img src="{{ $mbrUser->avatar_url }}" alt="{{ $mbrUser->name }}" class="w-10 h-10 rounded-full object-cover border-2 border-[#f3c87b] shrink-0">
                                <div class="min-w-0">
                                    <p class="text-[10px] uppercase tracking-wider text-rose-200/75 font-semibold">Member AnimalFriends</p>
                                    <p class="text-sm font-bold text-white truncate">{{ $mbrUser->name }}</p>
                                    <span class="inline-flex items-center gap-1 mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#f3c87b]/20 text-[#f3c87b] border border-[#f3c87b]/30">
                                        <x-lucide-icon name="heart" size="11" />
                                        Pemilik &amp; Adopter
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="py-1.5 bg-[#3a0f1f]">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-rose-50 hover:bg-white/10 hover:text-[#f3c87b] transition">
                                <x-lucide-icon name="user" size="16" class="text-[#f3c87b]" />
                                <span>Profil Saya</span>
                            </a>

                            <a href="{{ route('member.favorites.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-rose-50 hover:bg-white/10 hover:text-[#f3c87b] transition">
                                <x-lucide-icon name="heart" size="16" class="text-rose-300" />
                                <span>Favorit Saya</span>
                            </a>

                            <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-rose-50 hover:bg-white/10 hover:text-[#f3c87b] transition">
                                <x-lucide-icon name="globe" size="16" class="text-sky-300" />
                                <span>Lihat Website Publik</span>
                            </a>

                            <div class="my-1 border-t border-white/10"></div>

                            <form id="member-logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                                @csrf
                            </form>
                            <button type="button"
                                @click="$dispatch('open-confirm-modal', {
                                    title: 'Konfirmasi Keluar',
                                    identity: '{{ addslashes($mbrUser->name) }}',
                                    roleLabel: 'Member AnimalFriends',
                                    iconName: 'log-out',
                                    message: 'Apakah Anda yakin ingin keluar dari akun ini dan mengakhiri sesi Anda?',
                                    confirmText: 'Ya, Keluar',
                                    cancelText: 'Batal',
                                    confirmType: 'danger',
                                    roleTheme: 'member',
                                    targetForm: '#member-logout-form'
                                })"
                                class="w-full flex items-center gap-2.5 px-4 py-2.5 text-sm text-rose-300 hover:bg-rose-500/15 hover:text-rose-200 transition text-left">
                                <x-lucide-icon name="log-out" size="16" />
                                <span>Keluar</span>
                            </button>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
        </header>

        {{-- PAGE HEADER --}}
        <style>
            @keyframes afMbrFloat {
                0%, 100% { transform: translateY(0px); }
                50% { transform: translateY(-5px); }
            }
            .af-mbr-float {
                animation: afMbrFloat 4.2s ease-in-out infinite;
            }
            .af-mbr-card-glow {
                transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, border-color 0.25s ease;
            }
            .af-mbr-card-glow:hover {
                transform: translateY(-4px);
                box-shadow: 0 14px 28px rgba(99, 27, 55, 0.18), 0 0 18px rgba(243, 200, 123, 0.32);
            }
        </style>
        @isset($header)
            <div class="bg-gradient-to-r from-[#fdf8f9] via-[#fffafc] to-[#fdf3f6] border-b border-[#ead6dc] relative overflow-hidden">
                <div class="absolute right-8 -top-3 opacity-[0.08] text-[#631b37] pointer-events-none select-none hidden md:block" aria-hidden="true">
                    <x-cute-animal-svg name="paw-heart" size="92" />
                </div>
                <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8 relative z-10">
                    {{ $header }}
                </div>
            </div>
        @endisset

        {{-- MAIN CONTENT --}}
        <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6">
            {{ $slot }}
        </main>

        {{-- FOOTER (Deep Pink & Berry-Rose) --}}
        <footer class="mt-auto text-[#f7f4ec] border-t border-[#7a2445]"
                style="background: linear-gradient(180deg, #4a1428 0%, #360d1c 100%);">
            <div class="max-w-7xl mx-auto px-6 sm:px-8 py-7 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                {{-- Brand + description --}}
                <div class="flex flex-col gap-3">
                    <a href="{{ route('member.dashboard') }}" class="inline-flex items-center gap-2.5 group">
                        <span class="w-9 h-9 rounded-xl bg-[#f3c87b] text-[#4a1428] flex items-center justify-center shadow shrink-0">
                            <x-lucide-icon name="paw-print" size="20" />
                        </span>
                        <span class="font-serif text-xl font-bold tracking-tight">
                            <span class="text-white">Animal</span><span class="text-[#f3c87b]">Friends</span>
                        </span>
                    </a>
                    <p class="text-[13px] text-rose-100/80 leading-relaxed max-w-xs">
                        Platform perantara adopsi hewan peliharaan. Setiap adopsi yang berhasil dimulai dari satu langkah kecil yang penuh kasih.
                    </p>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#f3c87b]/90 mt-1">
                        <x-lucide-icon name="heart" size="13" />
                        Ruang Member AnimalFriends
                    </span>
                </div>

                {{-- Contact info --}}
                <div class="flex flex-col gap-3">
                    <div class="text-[11px] font-bold uppercase tracking-widest text-rose-200/60 mb-1">Kontak</div>
                    @if(config('animalfriends.contact_email'))
                        <a href="mailto:{{ config('animalfriends.contact_email') }}"
                           class="inline-flex items-center gap-2.5 text-sm text-rose-100/85 hover:text-[#f3c87b] transition group">
                            <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#f3c87b]/20 transition">
                                <x-lucide-icon name="mail" size="14" />
                            </span>
                            {{ config('animalfriends.contact_email') }}
                        </a>
                    @endif
                    @if(config('animalfriends.whatsapp'))
                        <a href="https://wa.me/{{ config('animalfriends.whatsapp') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2.5 text-sm text-rose-100/85 hover:text-[#f3c87b] transition group">
                            <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#f3c87b]/20 transition">
                                <x-lucide-icon name="message-circle" size="14" />
                            </span>
                            {{ config('animalfriends.whatsapp_label') ?: '+62 823-2297-0113' }}
                        </a>
                    @endif
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2.5 text-sm text-rose-100/85 hover:text-[#f3c87b] transition group">
                        <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#f3c87b]/20 transition">
                            <x-lucide-icon name="globe" size="14" />
                        </span>
                        {{ config('animalfriends.website_label', 'animalfriends.id') }}
                    </a>
                </div>

                {{-- Social media --}}
                <div class="flex flex-col gap-3">
                    <div class="text-[11px] font-bold uppercase tracking-widest text-rose-200/60 mb-1">Media Sosial &amp; Saluran Resmi</div>
                    <div class="grid grid-cols-4 sm:w-fit gap-2.5">
                        @php
                            $mbrSocials = [
                                [
                                    'key' => 'instagram',
                                    'icon' => 'instagram',
                                    'label' => 'Instagram AnimalFriends',
                                    'style' => 'bg-gradient-to-tr from-[#f9ce34] via-[#ee2a7b] to-[#6228d7] text-white border-white/20 shadow-[0_4px_12px_rgba(238,42,123,0.3)] hover:shadow-[0_8px_22px_rgba(238,42,123,0.55)]',
                                ],
                                [
                                    'key' => 'facebook',
                                    'icon' => 'facebook',
                                    'label' => 'Facebook AnimalFriends',
                                    'style' => 'bg-[#1877f2] text-white border-white/20 shadow-[0_4px_12px_rgba(24,119,242,0.3)] hover:bg-[#1a84ff] hover:shadow-[0_8px_22px_rgba(24,119,242,0.55)]',
                                ],
                                [
                                    'key' => 'twitter',
                                    'icon' => 'twitter',
                                    'label' => 'X (Twitter) AnimalFriends',
                                    'style' => 'bg-[#0f1419] text-white border-white/25 shadow-[0_4px_12px_rgba(0,0,0,0.35)] hover:bg-black hover:border-white/50 hover:shadow-[0_8px_20px_rgba(255,255,255,0.2)]',
                                ],
                                [
                                    'key' => 'tiktok',
                                    'icon' => 'tiktok',
                                    'label' => 'TikTok AnimalFriends',
                                    'style' => 'bg-[#010101] text-[#25f4ee] border-[#fe2c55]/50 shadow-[0_4px_12px_rgba(37,244,238,0.22)] hover:border-[#25f4ee] hover:shadow-[0_8px_22px_rgba(37,244,238,0.45)]',
                                ],
                                [
                                    'key' => 'youtube',
                                    'icon' => 'youtube',
                                    'label' => 'YouTube AnimalFriends',
                                    'style' => 'bg-[#ff0000] text-white border-white/20 shadow-[0_4px_12px_rgba(255,0,0,0.3)] hover:bg-[#ff1f1f] hover:shadow-[0_8px_22px_rgba(255,0,0,0.55)]',
                                ],
                            ];
                        @endphp
                        @foreach($mbrSocials as $s)
                            @if(config('animalfriends.' . $s['key']))
                                <a href="{{ config('animalfriends.' . $s['key']) }}"
                                   target="_blank" rel="noopener noreferrer"
                                   aria-label="{{ $s['label'] }}"
                                   title="{{ $s['label'] }}"
                                   class="w-10 h-10 rounded-xl border {{ $s['style'] }} flex items-center justify-center transition-all duration-200 hover:-translate-y-1 hover:scale-105 hover:brightness-110">
                                    <x-social-brand-icon :name="$s['icon']" size="18" />
                                </a>
                            @endif
                        @endforeach
                        @if(config('animalfriends.whatsapp'))
                            <a href="https://wa.me/{{ config('animalfriends.whatsapp') }}"
                               target="_blank" rel="noopener noreferrer"
                               aria-label="WhatsApp AnimalFriends"
                               title="WhatsApp AnimalFriends"
                               class="w-10 h-10 rounded-xl border border-white/20 bg-[#25d366] text-white shadow-[0_4px_12px_rgba(37,211,102,0.3)] hover:bg-[#2be06f] hover:shadow-[0_8px_22px_rgba(37,211,102,0.55)] flex items-center justify-center transition-all duration-200 hover:-translate-y-1 hover:scale-105">
                                <x-social-brand-icon name="whatsapp" size="18" />
                            </a>
                        @endif
                        @if(config('animalfriends.contact_email'))
                            <a href="mailto:{{ config('animalfriends.contact_email') }}"
                               aria-label="Email AnimalFriends"
                               title="Email AnimalFriends"
                               class="w-10 h-10 rounded-xl border border-white/20 bg-[#ea4335] text-white shadow-[0_4px_12px_rgba(234,67,53,0.3)] hover:bg-[#f25244] hover:shadow-[0_8px_22px_rgba(234,67,53,0.55)] flex items-center justify-center transition-all duration-200 hover:-translate-y-1 hover:scale-105">
                                <x-social-brand-icon name="email" size="18" />
                            </a>
                        @endif
                    </div>
                    <p class="text-[11px] text-emerald-200/60 mt-1">Ikuti kami untuk informasi adopsi terbaru.</p>
                </div>
            </div>

            {{-- Bottom bar --}}
            <div class="border-t border-white/10 px-6 sm:px-8 py-3 flex flex-col sm:flex-row items-center justify-between gap-1.5 text-[11px] text-emerald-200/60">
                <span>&copy; {{ date('Y') }} <strong class="text-[#f3c87b]">AnimalFriends</strong>. Platform Perantara Adopsi Hewan Peliharaan.</span>
                <span class="font-semibold tracking-wide">EVERY PAW MATTERS.</span>
            </div>
        </footer>
    </div>
</div>
