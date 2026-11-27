@php
    $saUser = Auth::user();
    $unreadNotifCount = $saUser ? $saUser->unreadNotifications()->count() : 0;

    $navGroups = [
        [
            'title' => 'Utama',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'super-admin.dashboard', 'active' => 'super-admin.dashboard', 'icon' => 'layout-dashboard'],
                ['label' => 'Katalog Pengumuman', 'route' => 'super-admin.announcements.index', 'active' => 'super-admin.announcements.*', 'icon' => 'megaphone'],
            ],
        ],
        [
            'title' => 'Operasional & Pengawasan',
            'items' => [
                ['label' => 'Verifikasi Pengumuman', 'route' => 'announcement-reviews.index', 'active' => 'announcement-reviews.*', 'icon' => 'file-check'],
                ['label' => 'Review Permohonan', 'route' => 'petugas.applications.index', 'active' => 'petugas.applications.*', 'icon' => 'clipboard-list'],
                ['label' => 'Chat Internal', 'route' => 'super-admin.conversations.index', 'active' => 'super-admin.conversations.*', 'icon' => 'messages-square'],
                ['label' => 'Usulan Jenis Satwa', 'route' => 'petugas.type-requests.index', 'active' => 'petugas.type-requests.*', 'icon' => 'tag'],
                ['label' => 'Satwa Mendesak & Mitra', 'route' => 'petugas.coordinations.index', 'active' => 'petugas.coordinations.*', 'icon' => 'alert-octagon'],
                ['label' => 'Serah Terima Adopsi', 'route' => 'handovers.index', 'active' => 'handovers.*', 'icon' => 'heart-handshake'],
            ],
        ],
        [
            'title' => 'Master Data & Konten',
            'items' => [
                ['label' => 'Manajemen Pengguna', 'route' => 'super-admin.users.index', 'active' => 'super-admin.users.*', 'icon' => 'users'],
                ['label' => 'Role & Permission', 'route' => 'super-admin.roles.index', 'active' => 'super-admin.roles.*', 'icon' => 'shield'],
                ['label' => 'Kategori & Jenis Satwa', 'route' => 'super-admin.categories.index', 'active' => 'super-admin.categories.*', 'icon' => 'layers'],
                ['label' => 'Mitra & Shelter', 'route' => 'super-admin.partners.index', 'active' => 'super-admin.partners.*', 'icon' => 'building-2'],
                ['label' => 'Artikel Edukasi', 'route' => 'super-admin.articles.index', 'active' => 'super-admin.articles.*', 'icon' => 'book-open'],
                ['label' => 'Manajemen FAQ', 'route' => 'super-admin.faqs.index', 'active' => 'super-admin.faqs.*', 'icon' => 'help-circle'],
            ],
        ],
        [
            'title' => 'Laporan & Audit',
            'items' => [
                ['label' => 'Laporan & Statistik', 'route' => 'super-admin.reports.index', 'active' => 'super-admin.reports.*', 'icon' => 'bar-chart-3'],
                ['label' => 'Notifikasi Sistem', 'route' => 'notifications.index', 'active' => 'notifications.*', 'icon' => 'bell', 'badge' => $unreadNotifCount],
                ['label' => 'Riwayat Aktivitas', 'route' => 'super-admin.activity-logs.index', 'active' => 'super-admin.activity-logs.*', 'icon' => 'history'],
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

<div x-data="{ sidebarOpen: false }" class="min-h-screen flex bg-[#E6D5B8] af-paw-pattern text-[#1e2d26]" style="overflow-x: clip;">

    {{-- Mobile Backdrop --}}
    <div x-show="sidebarOpen" x-cloak x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 bg-black/60 backdrop-blur-xs z-40 lg:hidden"></div>

    {{-- SIDEBAR (Solid Forest Green) --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           style="background-color: #193027;"
           class="fixed inset-y-0 left-0 z-50 w-72 shrink-0 bg-[#193027] text-[#f7f4ec] flex flex-col border-r border-[#2b493d] shadow-xl transition-transform duration-300 ease-out lg:translate-x-0">

        {{-- Brand Header --}}
        <div class="h-16 px-5 flex items-center justify-between border-b border-white/10 shrink-0 bg-[#152820]">
            <a href="{{ route('super-admin.dashboard') }}" class="flex items-center gap-3 group">
                <span class="w-9 h-9 rounded-xl bg-[#f3c87b] text-[#152820] flex items-center justify-center shadow-sm shrink-0 group-hover:scale-105 af-wiggle-hover transition">
                    <x-lucide-icon name="paw-print" size="20" />
                </span>
                <div>
                    <div class="font-serif text-lg font-bold tracking-tight leading-none">
                        <span class="text-white">Animal</span><span class="text-[#f3c87b]">Friends</span>
                    </div>
                    <span class="text-[11px] uppercase tracking-widest text-emerald-200/80 font-semibold block mt-0.5">Super Admin</span>
                </div>
            </a>
            <button type="button" @click="sidebarOpen = false" class="lg:hidden p-2 rounded-lg text-emerald-100 hover:bg-white/10" aria-label="Tutup Menu">
                <x-lucide-icon name="x" size="20" />
            </button>
        </div>

        {{-- Cute Super Admin Mascot Card --}}
        <div class="mx-3.5 mt-4 p-3 rounded-2xl bg-gradient-to-r from-[#234436]/80 to-[#2e5846]/60 border border-[#f3c87b]/25 flex items-center gap-3 shadow-inner">
            <x-cute-animal-svg name="cat" size="42" class="shrink-0 af-float-slow" />
            <div class="min-w-0">
                <p class="text-[10px] font-bold text-[#f3c87b] uppercase tracking-wider">Kendali Penuh</p>
                <p class="text-xs text-emerald-50/95 font-medium truncate">{{ $saUser->name }}</p>
            </div>
        </div>

        {{-- Navigation Groups --}}
        <nav id="sa-sidebar-nav" class="flex-1 overflow-y-auto px-3.5 py-4 space-y-5">
            @foreach ($navGroups as $group)
                <div>
                    <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-emerald-200/65">
                        {{ $group['title'] }}
                    </div>
                    <div class="space-y-1">
                        @foreach ($group['items'] as $item)
                            @php $isActive = request()->routeIs($item['active']); @endphp
                            <a href="{{ route($item['route']) }}"
                               class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-colors duration-150
                               {{ $isActive
                                    ? 'bg-[#2a4c3e] text-[#f3c87b] border border-[#f3c87b]/40 shadow-sm font-semibold'
                                    : 'text-[#e8efe9] hover:bg-white/10 hover:text-white border border-transparent' }}">
                                <span class="flex items-center gap-3 min-w-0">
                                    <x-lucide-icon :name="$item['icon']" size="18" class="shrink-0 {{ $isActive ? 'text-[#f3c87b]' : 'text-emerald-200/80' }}" />
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </span>
                                @if (!empty($item['badge']) && $item['badge'] > 0)
                                    <span class="px-2 py-0.5 text-[11px] font-bold rounded-full bg-rose-600 text-white shrink-0">
                                        {{ $item['badge'] > 99 ? '99+' : $item['badge'] }}
                                    </span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- Sidebar Footer --}}
        <div class="p-4 border-t border-white/10 bg-[#152820] shrink-0">
            <a href="{{ route('home') }}"
               class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#eab862] shadow-sm transition">
                <x-lucide-icon name="external-link" size="16" />
                <span>Lihat Website Publik</span>
            </a>
        </div>
    </aside>

    {{-- MAIN WORKSPACE --}}
    <div class="flex-1 flex flex-col min-w-0 lg:pl-72">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 h-16 bg-[#F0E2C7]/95 backdrop-blur-md border-b border-[#CDB58F] px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" @click="sidebarOpen = true"
                        class="lg:hidden p-2 rounded-xl border border-stone-300 bg-white text-[#233d32] hover:bg-stone-100" aria-label="Buka Menu">
                    <x-lucide-icon name="menu" size="20" />
                </button>
                <div class="hidden sm:flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs bg-[#eef3ea] text-[#233d32] font-semibold border border-[#cddbc5]">
                        <x-lucide-icon name="shield-check" size="14" />
                        <span>Kendali Penuh Super Admin</span>
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}"
                   class="hidden md:inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-[#233d32] bg-[#f4efe6] hover:bg-[#e8dfd0] border border-[#d9ceb8] transition">
                    <x-lucide-icon name="globe" size="15" />
                    <span>Lihat Website</span>
                </a>

                <a href="{{ route('notifications.index') }}"
                   class="relative inline-flex items-center justify-center p-2.5 rounded-xl border transition-all {{ $unreadNotifCount > 0 ? 'border-amber-300 bg-amber-50/80 text-amber-700 shadow-[0_0_16px_rgba(245,158,11,0.42)] ring-2 ring-amber-400/25 hover:bg-amber-100' : 'border-[#e2d8c5] bg-white text-[#233d32] hover:bg-[#f6f3eb]' }}"
                   title="Notifikasi">
                    <x-lucide-icon name="bell" size="18" class="{{ $unreadNotifCount > 0 ? 'drop-shadow-[0_0_6px_rgba(245,158,11,0.55)]' : '' }}" />
                    @if ($unreadNotifCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-[20px] px-1 inline-flex items-center justify-center text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full border-2 border-white shadow-[0_0_12px_rgba(225,29,72,0.7)]">
                            {{ $unreadNotifCount > 9 ? '9+' : $unreadNotifCount }}
                        </span>
                    @endif
                </a>

                {{-- User Dropdown --}}
                <x-dropdown align="right" width="64" contentClasses="py-0 bg-[#152820] border border-[#f3c87b]/25 shadow-2xl rounded-2xl overflow-hidden">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-xl border border-[#2b493d] bg-[#193027] text-white hover:bg-[#233d32] hover:border-[#f3c87b]/50 shadow-sm transition-all duration-150">
                            <img src="{{ $saUser->avatar_url }}" alt="{{ $saUser->name }}" class="w-8 h-8 rounded-full object-cover border-2 border-[#f3c87b]/70 shrink-0">
                            <div class="text-left hidden sm:block leading-tight">
                                <div class="text-xs font-bold text-white">{{ Str::limit($saUser->name, 18) }}</div>
                                <div class="text-[10px] text-[#f3c87b] font-semibold tracking-wide uppercase">Super Admin</div>
                            </div>
                            <x-lucide-icon name="chevron-down" size="15" class="text-[#f3c87b]/80" />
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3.5 bg-gradient-to-br from-[#193027] to-[#11221b] border-b border-white/10">
                            <div class="flex items-center gap-3">
                                <img src="{{ $saUser->avatar_url }}" alt="{{ $saUser->name }}" class="w-10 h-10 rounded-full object-cover border-2 border-[#f3c87b] shrink-0">
                                <div class="min-w-0">
                                    <p class="text-[10px] uppercase tracking-wider text-emerald-200/70 font-semibold">Super Admin AnimalFriends</p>
                                    <p class="text-sm font-bold text-white truncate">{{ $saUser->name }}</p>
                                    <span class="inline-flex items-center gap-1 mt-0.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#f3c87b]/20 text-[#f3c87b] border border-[#f3c87b]/30">
                                        <x-lucide-icon name="shield-check" size="11" />
                                        Kendali Penuh
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="py-1.5 bg-[#152820]">
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-emerald-50 hover:bg-white/10 hover:text-[#f3c87b] transition">
                                <x-lucide-icon name="user" size="16" class="text-[#f3c87b]" />
                                <span>Profil Saya</span>
                            </a>

                            <a href="{{ route('super-admin.activity-logs.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-emerald-50 hover:bg-white/10 hover:text-[#f3c87b] transition">
                                <x-lucide-icon name="history" size="16" class="text-sky-300" />
                                <span>Riwayat Aktivitas</span>
                            </a>

                            <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-emerald-50 hover:bg-white/10 hover:text-[#f3c87b] transition">
                                <x-lucide-icon name="globe" size="16" class="text-emerald-300" />
                                <span>Lihat Website Publik</span>
                            </a>

                            <div class="border-t border-white/10 my-1.5"></div>

                            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                                @csrf
                            </form>
                            <button type="button"
                                    @click="$dispatch('open-confirm-modal', {
                                        title: 'Konfirmasi Keluar',
                                        identity: 'Super Admin AnimalFriends ({{ $saUser->name }})',
                                        roleLabel: 'Super Admin',
                                        iconName: 'log-out',
                                        message: 'Apakah Anda yakin ingin keluar dari akun ini dan mengakhiri sesi Super Admin?',
                                        confirmText: 'Ya, Keluar',
                                        cancelText: 'Batal',
                                        confirmType: 'danger',
                                        roleTheme: 'super-admin',
                                        targetForm: '#logout-form'
                                    })"
                                    class="w-full text-left flex items-center gap-2.5 px-4 py-2.5 text-sm font-semibold text-rose-300 hover:bg-rose-500/20 hover:text-rose-200 transition">
                                <x-lucide-icon name="log-out" size="16" />
                                <span>Keluar</span>
                            </button>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>
        </header>

        {{-- Page Header Slot --}}
        @isset($header)
            <div class="bg-[#EADFCB]/90 border-b border-[#CDB58F] relative overflow-hidden">
                <div class="max-w-[1440px] mx-auto py-6 px-4 sm:px-6 lg:px-8 relative z-10">
                    {{ $header }}
                </div>
            </div>
        @endisset

        {{-- Main Content Slot --}}
        <main class="flex-1 max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 w-full py-7">
            {{ $slot }}
        </main>

        <footer class="mt-auto border-t border-[#e2d8c5] bg-[#193027] text-[#f7f4ec]">
            {{-- Top footer bar: brand + contact + social --}}
            <div class="max-w-[1440px] mx-auto px-6 sm:px-8 py-7 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">

                {{-- Brand + description --}}
                <div class="flex flex-col gap-3">
                    <a href="{{ route('super-admin.dashboard') }}" class="inline-flex items-center gap-2.5 group">
                        <span class="w-9 h-9 rounded-xl bg-[#f3c87b] text-[#152820] flex items-center justify-center shadow shrink-0">
                            <x-lucide-icon name="paw-print" size="20" />
                        </span>
                        <span class="font-serif text-xl font-bold tracking-tight">
                            <span class="text-white">Animal</span><span class="text-[#f3c87b]">Friends</span>
                        </span>
                    </a>
                    <p class="text-[13px] text-emerald-100/75 leading-relaxed max-w-xs">
                        Platform perantara adopsi hewan peliharaan. Setiap adopsi yang berhasil dimulai dari satu langkah kecil yang penuh kasih.
                    </p>
                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#f3c87b]/80 mt-1">
                        <x-lucide-icon name="shield-check" size="13" />
                        Panel Kendali Super Admin
                    </span>
                </div>

                {{-- Contact info --}}
                <div class="flex flex-col gap-3">
                    <div class="text-[11px] font-bold uppercase tracking-widest text-emerald-200/60 mb-1">Kontak</div>
                    @if(config('animalfriends.contact_email'))
                        <a href="mailto:{{ config('animalfriends.contact_email') }}"
                           class="inline-flex items-center gap-2.5 text-sm text-emerald-100/85 hover:text-[#f3c87b] transition group">
                            <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#f3c87b]/20 transition">
                                <x-lucide-icon name="mail" size="14" />
                            </span>
                            {{ config('animalfriends.contact_email') }}
                        </a>
                    @endif
                    @if(config('animalfriends.whatsapp'))
                        <a href="https://wa.me/{{ config('animalfriends.whatsapp') }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2.5 text-sm text-emerald-100/85 hover:text-[#f3c87b] transition group">
                            <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#f3c87b]/20 transition">
                                <x-lucide-icon name="message-circle" size="14" />
                            </span>
                            {{ config('animalfriends.whatsapp_label') ?: '+62 823-2297-0113' }}
                        </a>
                    @endif
                    <a href="{{ route('home') }}"
                       class="inline-flex items-center gap-2.5 text-sm text-emerald-100/85 hover:text-[#f3c87b] transition group">
                        <span class="w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#f3c87b]/20 transition">
                            <x-lucide-icon name="globe" size="14" />
                        </span>
                        {{ config('animalfriends.website_label', 'animalfriends.id') }}
                    </a>
                </div>

                {{-- Social media --}}
                <div class="flex flex-col gap-3">
                    <div class="text-[11px] font-bold uppercase tracking-widest text-emerald-200/60 mb-1">Media Sosial &amp; Saluran Resmi</div>
                    <div class="grid grid-cols-4 sm:w-fit gap-2.5">
                        @php
                            $adminSocials = [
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
                        @foreach($adminSocials as $s)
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
            <div class="border-t border-white/10 px-6 sm:px-8 py-3 flex flex-col sm:flex-row items-center justify-between gap-1.5 text-[11px] text-emerald-200/50">
                <span>&copy; {{ date('Y') }} <strong class="text-[#f3c87b]">AnimalFriends</strong>. Platform Perantara Adopsi Hewan Peliharaan.</span>
                <span class="font-semibold tracking-wide">EVERY PAW MATTERS.</span>
            </div>
        </footer>
    </div>
</div>


{{-- Sidebar scroll position persistence --}}
<script>
    (function () {
        const KEY = 'sa_sidebar_scroll';
        const nav = document.getElementById('sa-sidebar-nav');
        if (!nav) return;
        // Restore saved scroll position
        const saved = parseInt(localStorage.getItem(KEY) || '0', 10);
        if (saved > 0) nav.scrollTop = saved;
        // Persist on scroll
        nav.addEventListener('scroll', function () {
            localStorage.setItem(KEY, nav.scrollTop);
        }, { passive: true });
        // Also persist before each internal navigation
        document.querySelectorAll('#sa-sidebar-nav a').forEach(function (link) {
            link.addEventListener('click', function () {
                localStorage.setItem(KEY, nav.scrollTop);
            });
        });
    })();
</script>
