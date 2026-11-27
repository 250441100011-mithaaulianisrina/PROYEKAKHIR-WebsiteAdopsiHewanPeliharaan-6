<nav x-data="{ open: false }" class="bg-[#233d32] text-white border-b border-emerald-950/40 sticky top-0 z-50 shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-4">
                <!-- Logo Brand -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 text-white font-serif text-xl font-bold tracking-wide">
                        <span class="text-amber-300 text-2xl">🐾</span>
                        <span>Animal<span class="text-amber-200">Friends</span></span>
                    </a>
                </div>

                @auth
                    @php
                        $user = Auth::user();
                        $roleName = $user->getRoleNames()->first() ?? 'Member';
                        $chatNavRoute = match ($roleName) {
                            'Super Admin' => route('super-admin.conversations.index'),
                            'Petugas' => route('petugas.conversations.index'),
                            default => route('conversations.index'),
                        };
                        $chatNavLabel = match ($roleName) {
                            'Super Admin', 'Petugas' => '💬 Chat Internal',
                            default => '💬 Pesan',
                        };
                        $chatNavActive = request()->routeIs('conversations.*') || request()->routeIs('petugas.conversations.*') || request()->routeIs('super-admin.conversations.*');
                        $unreadChatCount = \App\Models\Message::where('sender_id', '!=', $user->id)
                            ->when(!$user->hasAnyRole(['Super Admin', 'Petugas']), function ($q) use ($user) {
                                $q->whereHas('conversation', fn ($cq) => $cq->where('member_id', $user->id));
                            })
                            ->whereRaw("created_at > COALESCE((SELECT last_read_at FROM conversation_reads WHERE conversation_reads.conversation_id = messages.conversation_id AND conversation_reads.user_id = ? LIMIT 1), '1970-01-01 00:00:00')", [$user->id])
                            ->count();
                    @endphp

                    <!-- Role Badge -->
                    <span class="hidden md:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold
                        @if($roleName === 'Super Admin') bg-purple-800 text-purple-100 border border-purple-700
                        @elseif($roleName === 'Petugas') bg-amber-800 text-amber-100 border border-amber-700
                        @else bg-green-900 text-green-100 border border-green-800 @endif">
                        {{ $roleName }}
                    </span>

                    <!-- Desktop Nav Links -->
                    <div class="hidden lg:flex items-center gap-1">
                        <!-- Dashboard -->
                        <a href="{{ route('dashboard') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('dashboard*') || request()->routeIs('*.dashboard') ? 'bg-emerald-900 text-white' : 'text-emerald-100 hover:bg-emerald-800/60 hover:text-white' }}">
                            🏠 Dashboard
                        </a>

                        <!-- Katalog Hewan -->
                        <a href="{{ route('public.announcements.index') }}"
                           class="px-3 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('public.announcements.*') ? 'bg-emerald-900 text-white' : 'text-emerald-100 hover:bg-emerald-800/60 hover:text-white' }}">
                            🐾 Katalog
                        </a>

                        @if ($roleName === 'Super Admin')
                            <!-- Super Admin Dropdown -->
                            <div x-data="{ saOpen: false }" class="relative" @mouseleave="saOpen = false">
                                <button @click="saOpen = !saOpen" @mouseenter="saOpen = true"
                                    class="flex items-center gap-1 px-3 py-2 rounded-lg text-sm font-medium transition
                                    {{ request()->routeIs('super-admin.*') && !request()->routeIs('super-admin.dashboard') ? 'bg-emerald-900 text-white' : 'text-emerald-100 hover:bg-emerald-800/60 hover:text-white' }}">
                                    ⚙️ Manajemen
                                    <svg class="h-3.5 w-3.5 ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                                <div x-show="saOpen" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute left-0 top-full mt-1 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                                    <div class="px-3 py-1.5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pengguna & Akses</div>
                                    <a href="{{ route('super-admin.users.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        👥 Manajemen Pengguna
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <div class="px-3 py-1.5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Data Satwa</div>
                                    <a href="{{ route('super-admin.categories.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🏷️ Kategori & Jenis Satwa
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <div class="px-3 py-1.5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Konten</div>
                                    <a href="{{ route('super-admin.articles.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        📰 Artikel Edukasi
                                    </a>
                                    <a href="{{ route('super-admin.faqs.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        ❓ Kelola FAQ
                                    </a>
                                    <a href="{{ route('super-admin.partners.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🤝 Mitra & Shelter
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="{{ route('super-admin.reports.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-emerald-700 font-semibold hover:bg-emerald-50 transition">
                                        📊 Laporan & Statistik
                                    </a>
                                </div>
                            </div>

                            <!-- Super Admin - Pemeriksaan Dropdown -->
                            <div x-data="{ revOpen: false }" class="relative" @mouseleave="revOpen = false">
                                <button @click="revOpen = !revOpen" @mouseenter="revOpen = true"
                                    class="flex items-center gap-1 px-3 py-2 rounded-lg text-sm font-medium transition
                                    {{ request()->routeIs('announcement-reviews.*') || request()->routeIs('petugas.*') || request()->routeIs('handovers.*') ? 'bg-emerald-900 text-white' : 'text-emerald-100 hover:bg-emerald-800/60 hover:text-white' }}">
                                    🔍 Pemeriksaan
                                    <svg class="h-3.5 w-3.5 ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                                <div x-show="revOpen" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute left-0 top-full mt-1 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                                    <a href="{{ route('announcement-reviews.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        📋 Verifikasi Pengumuman
                                    </a>
                                    <a href="{{ route('petugas.applications.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        📝 Review Permohonan Adopsi
                                    </a>
                                    <a href="{{ route('petugas.type-requests.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🏷️ Usulan Jenis Satwa
                                    </a>
                                    <a href="{{ route('petugas.coordinations.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🚨 Koordinasi Satwa Mendesak
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="{{ route('handovers.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🤝 Serah Terima Adopsi
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="{{ route('super-admin.conversations.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-emerald-700 font-semibold hover:bg-emerald-50 transition">
                                        💬 Chat Internal
                                    </a>
                                </div>
                            </div>

                        @elseif ($roleName === 'Petugas')
                            <!-- Petugas Dropdown -->
                            <div x-data="{ petOpen: false }" class="relative" @mouseleave="petOpen = false">
                                <button @click="petOpen = !petOpen" @mouseenter="petOpen = true"
                                    class="flex items-center gap-1 px-3 py-2 rounded-lg text-sm font-medium transition
                                    {{ request()->routeIs('announcement-reviews.*') || request()->routeIs('petugas.*') || request()->routeIs('handovers.*') ? 'bg-emerald-900 text-white' : 'text-emerald-100 hover:bg-emerald-800/60 hover:text-white' }}">
                                    🔍 Pemeriksaan
                                    <svg class="h-3.5 w-3.5 ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                                <div x-show="petOpen" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute left-0 top-full mt-1 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                                    <a href="{{ route('announcement-reviews.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        📋 Verifikasi Pengumuman
                                    </a>
                                    <a href="{{ route('petugas.applications.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        📝 Review Permohonan Adopsi
                                    </a>
                                    <a href="{{ route('petugas.type-requests.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🏷️ Usulan Jenis Satwa
                                    </a>
                                    <a href="{{ route('petugas.coordinations.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🚨 Koordinasi Satwa Mendesak
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="{{ route('handovers.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🤝 Serah Terima Adopsi
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="{{ route('petugas.conversations.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-emerald-700 font-semibold hover:bg-emerald-50 transition">
                                        💬 Chat Internal
                                    </a>
                                </div>
                            </div>

                        @else
                            <!-- Member Links -->
                            <div x-data="{ memOpen: false }" class="relative" @mouseleave="memOpen = false">
                                <button @click="memOpen = !memOpen" @mouseenter="memOpen = true"
                                    class="flex items-center gap-1 px-3 py-2 rounded-lg text-sm font-medium transition
                                    {{ request()->routeIs('member.*') ? 'bg-emerald-900 text-white' : 'text-emerald-100 hover:bg-emerald-800/60 hover:text-white' }}">
                                    📋 Aktivitas Saya
                                    <svg class="h-3.5 w-3.5 ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                </button>
                                <div x-show="memOpen" x-cloak x-transition:enter="transition ease-out duration-100" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                                    class="absolute left-0 top-full mt-1 w-56 bg-white rounded-xl shadow-xl border border-gray-100 py-1 z-50">
                                    <a href="{{ route('member.animals.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🐾 Pengumuman Saya
                                    </a>
                                    <a href="{{ route('member.applications.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        📝 Pengajuan Adopsi Saya
                                    </a>
                                    <a href="{{ route('member.favorites.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        ❤️ Hewan Favorit
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <a href="{{ route('handovers.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-emerald-50 hover:text-emerald-800 transition">
                                        🤝 Serah Terima Adopsi
                                    </a>
                                </div>
                            </div>
                        @endif

                        <!-- Chat (terpisah sesuai role) -->
                        <a href="{{ $chatNavRoute }}"
                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-sm font-medium transition {{ $chatNavActive ? 'bg-emerald-900 text-white' : 'text-emerald-100 hover:bg-emerald-800/60 hover:text-white' }}">
                            <span>{{ $chatNavLabel }}</span>
                            @if ($unreadChatCount > 0)
                                <span class="inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-[#193027] bg-[#f3c87b] rounded-full">
                                    {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                                </span>
                            @endif
                        </a>
                    </div>
                @endauth
            </div>

            <!-- Right Side: Notif + User -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-2">
                @auth
                    @php
                        $unreadCount = Auth::user()->unreadNotifications()->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}"
                       class="relative inline-flex items-center justify-center p-2 rounded-xl transition-all {{ $unreadCount > 0 ? 'text-[#f3c87b] bg-amber-400/15 border border-amber-300/40 shadow-[0_0_14px_rgba(245,158,11,0.4)] hover:bg-amber-400/25' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}"
                       title="Notifikasi">
                        <x-lucide-icon name="bell" size="18" />
                        @if ($unreadCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 min-w-[20px] h-[20px] px-1 inline-flex items-center justify-center text-[10px] font-bold leading-none text-white bg-rose-600 rounded-full border-2 border-[#152820] shadow-[0_0_10px_rgba(225,29,72,0.7)]">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </a>

                    <!-- User Dropdown -->
                    <x-dropdown align="right" width="56">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center gap-2.5 px-3 py-1.5 border border-emerald-800 text-sm font-medium rounded-xl text-emerald-100 bg-emerald-900/60 hover:bg-emerald-800 hover:text-white focus:outline-none transition">
                                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-7 h-7 rounded-full object-cover border border-emerald-600">
                                <div class="text-left leading-tight hidden lg:block">
                                    <div class="font-semibold text-white text-xs">{{ Str::limit(Auth::user()->name, 16) }}</div>
                                    <div class="text-[10px] text-emerald-300">{{ $roleName }}</div>
                                </div>
                                <svg class="fill-current h-4 w-4 text-emerald-300" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-xs text-gray-500">Masuk sebagai</p>
                                <p class="text-sm font-bold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-emerald-700 font-semibold">{{ $roleName }}</p>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2">
                                <span>👤</span> Profil Saya
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('notifications.index')" class="flex items-center gap-2">
                                <span>🔔</span> Notifikasi
                                @if($unreadCount > 0)
                                    <span class="ml-auto inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-white bg-rose-500 rounded-full">{{ $unreadCount }}</span>
                                @endif
                            </x-dropdown-link>

                            <x-dropdown-link :href="$chatNavRoute" class="flex items-center gap-2">
                                <span>💬</span> {{ $roleName === 'Member' ? 'Pesan Internal' : 'Chat Internal' }}
                                @if($unreadChatCount > 0)
                                    <span class="ml-auto inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold text-[#193027] bg-[#f3c87b] rounded-full">{{ $unreadChatCount }}</span>
                                @endif
                            </x-dropdown-link>

                            <div class="border-t border-gray-100 my-1"></div>

                            <!-- Halaman Publik -->
                            <x-dropdown-link :href="route('articles.public')" class="flex items-center gap-2">
                                <span>📰</span> Artikel Edukasi
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('faqs.public')" class="flex items-center gap-2">
                                <span>❓</span> FAQ
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('partners.public')" class="flex items-center gap-2">
                                <span>🤝</span> Mitra Shelter
                            </x-dropdown-link>

                            <div class="border-t border-gray-100 my-1"></div>

                            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                                @csrf
                            </form>
                            @php
                                $logoutIdentity = match ($roleName) {
                                    'Super Admin' => 'Super Admin AnimalFriends (' . Auth::user()->name . ')',
                                    'Petugas' => 'Petugas AnimalFriends (' . Auth::user()->name . ')',
                                    default => Auth::user()->name,
                                };
                            @endphp
                            <button
                                type="button"
                                @click="$dispatch('open-confirm-modal', {
                                    title: 'Konfirmasi Keluar',
                                    identity: @js($logoutIdentity),
                                    roleLabel: @js($roleName),
                                    iconName: 'log-out',
                                    message: 'Apakah Anda yakin ingin keluar dari akun ini?',
                                    confirmText: 'Ya, Keluar',
                                    cancelText: 'Batal',
                                    confirmType: 'danger',
                                    targetForm: '#logout-form'
                                })"
                                class="w-full text-left flex items-center gap-2 px-4 py-2 text-sm text-rose-700 hover:text-rose-800 hover:bg-rose-50 transition"
                            >
                                <x-lucide-icon name="log-out" size="15" />
                                <span>Keluar</span>
                            </button>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm text-emerald-100 hover:text-white transition">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-amber-500 hover:bg-amber-400 text-white text-sm font-semibold rounded-lg transition">Daftar</a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-emerald-200 hover:text-white hover:bg-emerald-800 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-emerald-950 border-t border-emerald-900">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')" class="text-white">🏠 Beranda</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard*') || request()->routeIs('*.dashboard')" class="text-white">📊 Dashboard</x-responsive-nav-link>
            <x-responsive-nav-link :href="route('public.announcements.index')" :active="request()->routeIs('public.announcements.*')" class="text-white">🐾 Katalog Hewan</x-responsive-nav-link>

            @auth
                @if (Auth::user()->hasAnyRole(['Super Admin', 'Petugas']))
                    <x-responsive-nav-link :href="route('announcement-reviews.index')" :active="request()->routeIs('announcement-reviews.*')" class="text-white">📋 Verifikasi Pengumuman</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('petugas.applications.index')" :active="request()->routeIs('petugas.applications.*')" class="text-white">📝 Review Permohonan</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('petugas.type-requests.index')" :active="request()->routeIs('petugas.type-requests.*')" class="text-white">🏷️ Usulan Jenis Satwa</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('petugas.coordinations.index')" :active="request()->routeIs('petugas.coordinations.*')" class="text-white">🚨 Koordinasi Mitra</x-responsive-nav-link>
                @endif

                @if (Auth::user()->hasRole('Super Admin'))
                    <x-responsive-nav-link :href="route('super-admin.users.index')" :active="request()->routeIs('super-admin.users.*')" class="text-white">👥 Manajemen Pengguna</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('super-admin.categories.index')" :active="request()->routeIs('super-admin.categories.*')" class="text-white">🏷️ Kategori & Jenis</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('super-admin.articles.index')" :active="request()->routeIs('super-admin.articles.*')" class="text-white">📰 Artikel</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('super-admin.faqs.index')" :active="request()->routeIs('super-admin.faqs.*')" class="text-white">❓ FAQ</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('super-admin.partners.index')" :active="request()->routeIs('super-admin.partners.*')" class="text-white">🤝 Mitra</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('super-admin.reports.index')" :active="request()->routeIs('super-admin.reports.*')" class="text-white">📊 Laporan</x-responsive-nav-link>
                @endif

                @if (Auth::user()->hasRole('Member'))
                    <x-responsive-nav-link :href="route('member.animals.index')" :active="request()->routeIs('member.animals.*')" class="text-white">🐾 Pengumuman Saya</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('member.applications.index')" :active="request()->routeIs('member.applications.*')" class="text-white">📝 Pengajuan Saya</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('member.favorites.index')" :active="request()->routeIs('member.favorites.*')" class="text-white">❤️ Favorit</x-responsive-nav-link>
                @endif

                <x-responsive-nav-link :href="route('handovers.index')" :active="request()->routeIs('handovers.*')" class="text-white">🤝 Serah Terima</x-responsive-nav-link>
                <x-responsive-nav-link :href="$chatNavRoute" :active="$chatNavActive" class="text-white">
                    {{ $chatNavLabel }} @if ($unreadChatCount > 0) ({{ $unreadChatCount }}) @endif
                </x-responsive-nav-link>

                <div class="border-t border-emerald-900 my-2"></div>
                <x-responsive-nav-link :href="route('articles.public')" class="text-white">📰 Artikel</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('faqs.public')" class="text-white">❓ FAQ</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('partners.public')" class="text-white">🤝 Mitra</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('notifications.index')" :active="request()->routeIs('notifications.*')" class="text-white">
                    🔔 Notifikasi ({{ Auth::user()->unreadNotifications()->count() }})
                </x-responsive-nav-link>
            @endauth
        </div>

        @auth
            <div class="pt-4 pb-3 border-t border-emerald-900 px-4">
                <div class="flex items-center gap-3">
                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-xs text-emerald-300">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="text-white">👤 Profil Saya</x-responsive-nav-link>

                    <button
                        type="button"
                        @click="$dispatch('open-confirm-modal', {
                            title: 'Konfirmasi Keluar',
                            identity: @js($logoutIdentity ?? Auth::user()->name),
                            roleLabel: @js($roleName ?? 'Member'),
                            iconName: 'log-out',
                            message: 'Apakah Anda yakin ingin keluar dari akun ini?',
                            confirmText: 'Ya, Keluar',
                            cancelText: 'Batal',
                            confirmType: 'danger',
                            targetForm: '#logout-form'
                        })"
                        class="w-full text-left px-4 py-2 text-sm text-rose-300 hover:text-white transition flex items-center gap-2"
                    >
                        <x-lucide-icon name="log-out" size="15" />
                        <span>Keluar</span>
                    </button>
                </div>
            </div>
        @endauth
    </div>
</nav>
