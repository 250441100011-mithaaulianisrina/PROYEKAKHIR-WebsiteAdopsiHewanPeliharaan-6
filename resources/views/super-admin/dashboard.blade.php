<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-start gap-3.5">
                {{-- Cute Cat & Paw Emblem --}}
                <div class="hidden sm:flex w-14 h-14 rounded-2xl bg-gradient-to-br from-[#193027] to-[#244739] af-glow-emerald text-[#f3c87b] items-center justify-center shrink-0 border border-[#f3c87b]/35 shadow-md">
                    <svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M12 19L10 9l8 5c2-.6 4-.9 6-.9s4 .3 6 .9l8-5-2 10c2 2.5 3 5.5 3 9 0 8.5-6.7 14-15 14S9 36.5 9 28c0-3.5 1-6.5 3-9z" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/>
                        <circle cx="19" cy="26" r="1.8" fill="currentColor"/>
                        <circle cx="29" cy="26" r="1.8" fill="currentColor"/>
                        <path d="M22.2 30.5L24 32l1.8-1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 34.2c1 1 2 1.3 3 .5 1 .8 2 .5 3-.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#193027] text-[#f3c87b]">
                            <x-lucide-icon name="shield-check" size="12" />
                            <span>Level 1 — Kendali Penuh</span>
                        </span>
                        <span class="text-xs text-stone-700 font-medium">Pusat Pengawasan Platform AnimalFriends</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#193027] mt-1.5 font-serif tracking-tight">
                        Dashboard Super Admin
                    </h1>
                    <p class="text-sm text-stone-700 mt-0.5">
                        Ringkasan operasional real-time, analitik pertumbuhan, peringatan prioritas, dan log audit sistem.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-[#162b23] bg-[#f3c87b] hover:bg-[#eab862] shadow-xs transition">
                    <x-lucide-icon name="globe" size="16" />
                    <span>Lihat Website</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- HERO WELCOME BANNER (Forest Green & Champagne Gold with Clear Animal Photo) --}}
        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-[#f3c87b]/35 af-glow-emerald af-shimmer-card">
            <div class="absolute inset-0 bg-cover"
                 style="background-image: url('{{ asset('images/hero-animalfriends.jpg') }}'); background-position: 75% 32%; filter: brightness(0.88) saturate(1.1);"></div>
            <div class="absolute inset-0"
                 style="background: linear-gradient(105deg, rgba(21,40,32,0.92) 0%, rgba(25,48,39,0.78) 46%, rgba(25,48,39,0.28) 78%, rgba(25,48,39,0.12) 100%);"></div>

            <div class="relative z-10 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4 max-w-2xl">
                    <div class="shrink-0 hidden sm:flex w-16 h-16 rounded-2xl bg-white/10 border border-[#f3c87b]/40 items-center justify-center backdrop-blur-xs shadow-lg af-float-slow">
                        <x-cute-animal-svg name="cat" size="48" />
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#152820]/75 border border-[#f3c87b]/35 backdrop-blur-xs mb-3">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_8px_rgba(52,211,153,0.9)]"></span>
                            <span class="text-[11px] font-bold uppercase tracking-widest text-[#f3c87b]">Pusat Kendali Super Admin</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-white leading-tight drop-shadow-sm">
                            Selamat datang kembali, <span class="text-[#f3c87b] whitespace-nowrap">{{ Auth::user()->name }}!<span class="inline-flex items-center justify-center w-8 h-8 ml-2 align-middle rounded-xl bg-[#f3c87b]/25 border border-[#f3c87b]/50 text-[#f3c87b] shadow-[0_0_12px_rgba(243,200,123,0.4)]"><x-lucide-icon name="paw-print" size="18" /></span></span>
                        </h2>
                        <p class="text-sm text-emerald-50/90 mt-1.5 drop-shadow-xs">
                            {{ now()->translatedFormat('l, d F Y') }} — Awasi seluruh ekosistem adopsi, tim operasional, mitra shelter, dan kesejahteraan satwa AnimalFriends.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2.5 lg:justify-end">
                    <a href="{{ route('super-admin.announcements.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#eab862] af-glow-gold-btn transition shadow-md">
                        <x-lucide-icon name="megaphone" size="15" />
                        <span>Katalog Pengumuman</span>
                    </a>
                    <a href="{{ route('super-admin.users.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#152820]/75 text-white border border-white/25 hover:bg-[#193027] backdrop-blur-sm transition shadow-sm">
                        <x-lucide-icon name="users" size="15" class="text-[#f3c87b]" />
                        <span>Manajemen Pengguna</span>
                    </a>
                    <a href="{{ route('super-admin.reports.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#152820]/75 text-white border border-white/25 hover:bg-[#193027] backdrop-blur-sm transition shadow-sm">
                        <x-lucide-icon name="bar-chart-3" size="15" class="text-[#f3c87b]" />
                        <span>Laporan &amp; PDF</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- SECTION 1: PERINGATAN & PRIORITAS TINDAKAN --}}
        @php
            $alertItems = [
                [
                    'count' => $alerts['pending_announcements'],
                    'label' => 'Pengumuman Menunggu Verifikasi',
                    'route' => route('announcement-reviews.index', ['status' => 'pending']),
                    'icon' => 'file-check',
                    'tone' => 'amber',
                ],
                [
                    'count' => $alerts['unprocessed_applications'],
                    'label' => 'Permohonan Belum Diproses',
                    'route' => route('petugas.applications.index', ['status' => 'pending']),
                    'icon' => 'clipboard-list',
                    'tone' => 'sky',
                ],
                [
                    'count' => $alerts['very_urgent_animals'],
                    'label' => 'Satwa Mendesak & Sangat Mendesak',
                    'route' => route('super-admin.announcements.index', ['urgency' => 'urgent_all']),
                    'icon' => 'alert-octagon',
                    'tone' => 'rose',
                ],
                [
                    'count' => $alerts['approaching_deadline'],
                    'label' => 'Mendekati Deadline (H-5)',
                    'route' => route('super-admin.announcements.index', ['deadline_filter' => 'h5']),
                    'icon' => 'clock',
                    'tone' => 'orange',
                ],
                [
                    'count' => $alerts['pending_type_requests'],
                    'label' => 'Usulan Jenis Satwa Baru',
                    'route' => route('petugas.type-requests.index', ['status' => 'pending']),
                    'icon' => 'tag',
                    'tone' => 'purple',
                ],
                [
                    'count' => $alerts['pending_handovers'],
                    'label' => 'Serah Terima Berlangsung',
                    'route' => route('handovers.index', ['status' => 'waiting_confirmation']),
                    'icon' => 'heart-handshake',
                    'tone' => 'emerald',
                ],
            ];
            $totalAlerts = collect($alertItems)->sum('count');
        @endphp

        @if ($totalAlerts > 0)
            <div class="bg-[#1f2428] af-glow-amber rounded-2xl border border-[#f3c87b]/30 p-5 text-white">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2.5">
                        <span class="w-9 h-9 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="bell" size="18" />
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-white">Perlu Perhatian Segera</h2>
                            <p class="text-xs text-stone-300">Klik kartu untuk langsung menindaklanjuti antrean operasional</p>
                        </div>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-[#f3c87b] text-[#152820]">
                        {{ $totalAlerts }} item aktif
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-3">
                    @foreach ($alertItems as $item)
                        @php
                            $toneClasses = match ($item['tone']) {
                                'rose' => 'bg-gradient-to-br from-[#4a1525] to-[#681e34] border-rose-400/30 text-white hover:from-[#5a1a2e] hover:to-[#78233c]',
                                'amber' => 'bg-gradient-to-br from-[#4d3312] to-[#6b4819] border-amber-400/30 text-white hover:from-[#5e3f16] hover:to-[#7d541e]',
                                'orange' => 'bg-gradient-to-br from-[#522411] to-[#733318] border-orange-400/30 text-white hover:from-[#632c15] hover:to-[#853c1c]',
                                'sky' => 'bg-gradient-to-br from-[#162447] to-[#1f3466] border-sky-400/30 text-white hover:from-[#1d2f5c] hover:to-[#284280]',
                                'purple' => 'bg-gradient-to-br from-[#311b47] to-[#472866] border-purple-400/30 text-white hover:from-[#3d2259] hover:to-[#56317a]',
                                default => 'bg-gradient-to-br from-[#133b42] to-[#1c545e] border-teal-400/30 text-white hover:from-[#184952] hover:to-[#236773]',
                            };
                        @endphp
                        <a href="{{ $item['route'] }}"
                           class="group rounded-xl border p-3.5 transition-all duration-150 flex flex-col justify-between shadow-sm hover:-translate-y-0.5 {{ $toneClasses }}">
                            <div class="flex items-center justify-between">
                                <x-lucide-icon :name="$item['icon']" size="17" class="text-[#f3c87b]" />
                                <span class="text-xl font-bold tracking-tight text-white">{{ $item['count'] }}</span>
                            </div>
                            <p class="text-[11px] font-semibold mt-2.5 leading-snug text-white/90 group-hover:text-[#f3c87b] transition">
                                {{ $item['label'] }}
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- SECTION 2: KPI RINGKASAN UTAMA (VARIASI JEWEL TONES) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            {{-- Card 1: Pengguna (Midnight Blue) --}}
            <div class="bg-gradient-to-br from-[#162447] to-[#1f3466] af-glow-navy af-shimmer-card text-white rounded-2xl p-5 border border-sky-400/25 transition duration-200 hover:-translate-y-0.5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-sky-200/80">Total Pengguna</p>
                        <h3 class="text-3xl font-bold text-white mt-1 font-serif">{{ number_format($stats['total_users']) }}</h3>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-white/10 text-[#f3c87b] flex items-center justify-center">
                        <x-lucide-icon name="users" size="21" />
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-white/15 flex flex-wrap items-center gap-2 text-[11px]">
                    <span class="px-2 py-0.5 rounded-md bg-white/15 text-[#f3c87b] font-semibold">{{ $stats['total_super_admins'] }} Admin</span>
                    <span class="px-2 py-0.5 rounded-md bg-white/15 text-sky-100 font-semibold">{{ $stats['total_petugas'] }} Petugas</span>
                    <span class="px-2 py-0.5 rounded-md bg-white/15 text-white font-semibold">{{ $stats['total_members'] }} Member</span>
                </div>
            </div>

            {{-- Card 2: Pengumuman Adopsi (Burgundy) --}}
            <div class="bg-gradient-to-br from-[#4a1525] to-[#681e34] af-glow-burgundy af-shimmer-card text-white rounded-2xl p-5 border border-rose-400/25 transition duration-200 hover:-translate-y-0.5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-rose-200/80">Pengumuman Adopsi</p>
                        <h3 class="text-3xl font-bold text-white mt-1 font-serif">{{ number_format($stats['total_announcements']) }}</h3>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-white/10 text-[#f3c87b] flex items-center justify-center">
                        <x-lucide-icon name="megaphone" size="21" />
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-white/15 flex flex-wrap items-center gap-2 text-[11px]">
                    <span class="px-2 py-0.5 rounded-md bg-white/15 text-emerald-200 font-semibold">{{ $stats['published_announcements'] }} Aktif</span>
                    <span class="px-2 py-0.5 rounded-md bg-white/15 text-amber-200 font-semibold">{{ $stats['pending_announcements'] }} Menunggu</span>
                    <span class="px-2 py-0.5 rounded-md bg-white/15 text-orange-200 font-semibold">{{ $stats['revision_announcements'] }} Revisi</span>
                </div>
            </div>

            {{-- Card 3: Permohonan & Adopsi Selesai (Deep Plum) --}}
            <div class="bg-gradient-to-br from-[#311b47] to-[#472866] af-glow-plum af-shimmer-card text-white rounded-2xl p-5 border border-purple-400/25 transition duration-200 hover:-translate-y-0.5">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-purple-200/80">Permohonan Adopsi</p>
                        <h3 class="text-3xl font-bold text-white mt-1 font-serif">{{ number_format($stats['total_applications']) }}</h3>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-white/10 text-[#f3c87b] flex items-center justify-center">
                        <x-lucide-icon name="heart-handshake" size="21" />
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-white/15 flex flex-wrap items-center gap-2 text-[11px]">
                    <span class="px-2 py-0.5 rounded-md bg-white/15 text-sky-200 font-semibold">{{ $stats['processing_applications'] }} Diproses</span>
                    <span class="px-2 py-0.5 rounded-md bg-white/15 text-[#f3c87b] font-semibold">{{ $stats['completed_adoptions'] }} Adopsi Selesai</span>
                </div>
            </div>

            {{-- Card 4: Konten & Mitra (Deep Emerald) --}}
            <div class="bg-gradient-to-br from-[#193027] to-[#234739] text-white rounded-2xl p-5 border border-[#f3c87b]/30 shadow-lg hover:shadow-xl transition">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200/80">Ekosistem Platform</p>
                        <h3 class="text-3xl font-bold text-[#f3c87b] mt-1 font-serif">{{ number_format($stats['total_partners']) }} <span class="text-sm font-sans font-normal text-emerald-100/80">Mitra</span></h3>
                    </div>
                    <span class="w-11 h-11 rounded-xl bg-white/10 text-[#f3c87b] flex items-center justify-center">
                        <x-lucide-icon name="building-2" size="21" />
                    </span>
                </div>
                <div class="mt-4 pt-3 border-t border-white/15 flex flex-wrap items-center gap-2 text-[11px] text-emerald-100">
                    <span class="px-2 py-0.5 rounded-md bg-white/15">{{ $stats['published_articles'] }}/{{ $stats['total_articles'] }} Artikel</span>
                    <span class="px-2 py-0.5 rounded-md bg-white/15">{{ $stats['active_faqs'] }}/{{ $stats['total_faqs'] }} FAQ Aktif</span>
                </div>
            </div>
        </div>

        {{-- SECTION 3: GRAFIK ANALITIK DINAMIS (CHART.JS) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Chart 1: Tren Bulanan --}}
            <div class="lg:col-span-2 af-warm-card rounded-2xl border p-5 relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-base font-bold text-[#193027] font-serif">Tren Operasional &amp; Pertumbuhan Member</h3>
                        <p class="text-xs text-stone-600">Pengumuman, permohonan adopsi, keberhasilan serah terima, dan pendaftar baru</p>
                    </div>
                    <span class="text-xs font-bold px-3 py-1 rounded-xl bg-[#193027] text-[#f3c87b]">
                        6 Bulan Terakhir
                    </span>
                </div>
                <div class="h-72">
                    <canvas id="monthlyTrendsChart"></canvas>
                </div>
            </div>

            {{-- Chart 2: Distribusi Status Pengumuman --}}
            <div class="af-warm-card rounded-2xl border p-5 relative overflow-hidden">
                <div class="mb-4">
                    <h3 class="text-base font-bold text-[#193027] font-serif">Status Verifikasi Pengumuman</h3>
                    <p class="text-xs text-stone-600">Proporsi status seluruh pengumuman masuk</p>
                </div>
                <div class="h-56 flex items-center justify-center">
                    <canvas id="reviewStatusChart"></canvas>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-2 text-xs">
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-[#F0E2C7] border border-[#CDB58F]">
                        <span class="text-stone-700 font-semibold">Disetujui</span>
                        <span class="font-bold text-emerald-800">{{ $stats['approved_announcements'] }}</span>
                    </div>
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-[#F0E2C7] border border-[#CDB58F]">
                        <span class="text-stone-700 font-semibold">Ditolak</span>
                        <span class="font-bold text-rose-800">{{ $stats['rejected_announcements'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Chart 3: Distribusi Kategori Satwa --}}
            <div class="af-warm-card rounded-2xl border p-5 relative overflow-hidden">
                {{-- Cute paw corner ornament --}}
                <svg class="absolute -right-3 -top-3 w-20 h-20 text-[#8b5e3c]/10 pointer-events-none" viewBox="0 0 100 100" fill="currentColor" aria-hidden="true">
                    <circle cx="28" cy="30" r="8"/><circle cx="48" cy="20" r="8.5"/><circle cx="68" cy="30" r="8"/>
                    <path d="M48 36c-12 0-21 9-21 19 0 8 8 13 21 17 13-4 21-9 21-17 0-10-9-19-21-19z"/>
                </svg>
                <div class="mb-3 relative z-10 flex items-start justify-between gap-2">
                    <div>
                        <h3 class="text-base font-bold text-[#193027] font-serif flex items-center gap-2">
                            <x-lucide-icon name="paw-print" size="16" class="text-[#8c6422]" />
                            <span>Distribusi Kategori Satwa</span>
                        </h3>
                        <p class="text-xs text-stone-600">Jumlah satwa terdaftar per kategori</p>
                    </div>
                </div>
                <div class="h-52 relative z-10">
                    <canvas id="categoryDistributionChart"></canvas>
                </div>
                {{-- Interactive Category Legend Pills --}}
                <div class="mt-3 pt-3 border-t border-[#d8c4a0] flex flex-wrap gap-1.5 relative z-10">
                    @php
                        $catColorMap = [
                            'Mamalia' => '#193027',
                            'Burung' => '#d99b26',
                            'Reptil' => '#136f63',
                            'Ikan' => '#1f4f9c',
                            'Amfibi' => '#8c2d46',
                            'Invertebrata' => '#5b3482',
                        ];
                    @endphp
                    @foreach ($chartData['categoryLabels'] as $idx => $catLabel)
                        @php $dotColor = $catColorMap[$catLabel] ?? '#233d32'; @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#F0E2C7] text-[#193027] border border-[#CDB58F]">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $dotColor }};"></span>
                            <span>{{ $catLabel }}:</span>
                            <span class="text-[#8c6422]">{{ $chartData['categoryCounts'][$idx] ?? 0 }}</span>
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Chart 4: Distribusi Urgensi --}}
            <div class="af-warm-card rounded-2xl border p-5 relative overflow-hidden">
                <div class="mb-4">
                    <h3 class="text-base font-bold text-[#193027] font-serif">Tingkat Urgensi Pengumuman</h3>
                    <p class="text-xs text-stone-600">Normal, Mendesak, dan Sangat Mendesak</p>
                </div>
                <div class="h-60 flex items-center justify-center">
                    <canvas id="urgencyChart"></canvas>
                </div>
            </div>

            {{-- Chart 5: Tayangan Artikel Teratas --}}
            <div class="af-warm-card rounded-2xl border p-5 relative overflow-hidden">
                <div class="mb-4">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="text-base font-bold text-[#193027] font-serif">Artikel Paling Banyak Dibaca</h3>
                            <p class="text-xs text-stone-600 mt-0.5">Berdasarkan jumlah tayangan unik</p>
                        </div>
                        <a href="{{ route('super-admin.articles.index') }}" class="px-2.5 py-1 rounded-lg bg-[#193027] text-[#f3c87b] text-xs font-bold hover:bg-[#11221b] transition shrink-0">Kelola</a>
                    </div>
                </div>
                <div class="h-60">
                    <canvas id="articleViewsChart"></canvas>
                </div>
            </div>
        </div>

        {{-- SECTION 4: DATA TERBARU & ACTIVITY LOG --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Pengumuman Terbaru --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden flex flex-col">
                <div class="p-5 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-[#1e2d26] text-sm">Pengumuman Adopsi Terbaru</h3>
                        <p class="text-xs text-stone-500">Antrean masuk & status terkini</p>
                    </div>
                    <a href="{{ route('super-admin.announcements.index') }}" class="text-xs font-semibold text-[#233d32] hover:underline">Semua</a>
                </div>
                <div class="divide-y divide-stone-100 flex-1">
                    @forelse ($recentAnnouncements as $announcement)
                        <a href="{{ route('super-admin.announcements.show', $announcement) }}" class="p-4 flex items-center justify-between hover:bg-[#fcfaf5] transition">
                            <div class="min-w-0 pr-3">
                                <p class="text-sm font-semibold text-[#1e2d26] truncate">{{ $announcement->title }}</p>
                                <p class="text-xs text-stone-500 mt-0.5 truncate">
                                    {{ $announcement->animal->name ?? '-' }} • {{ $announcement->animal->user->name ?? '-' }}
                                </p>
                            </div>
                            <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[11px] font-semibold
                                @if($announcement->review_status === 'approved') bg-emerald-100 text-emerald-800
                                @elseif($announcement->review_status === 'pending') bg-amber-100 text-amber-800
                                @elseif($announcement->review_status === 'revision_requested') bg-orange-100 text-orange-800
                                @else bg-rose-100 text-rose-800 @endif">
                                {{ $announcement->review_status === 'approved' ? 'Disetujui' : ($announcement->review_status === 'pending' ? 'Menunggu' : ($announcement->review_status === 'revision_requested' ? 'Revisi' : 'Ditolak')) }}
                            </span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-400">Belum ada pengumuman adopsi.</div>
                    @endforelse
                </div>
            </div>

            {{-- Permohonan Adopsi Terbaru --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden flex flex-col">
                <div class="p-5 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-[#1e2d26] text-sm">Permohonan Adopsi Terbaru</h3>
                        <p class="text-xs text-stone-500">Pengajuan calon adopter</p>
                    </div>
                    <a href="{{ route('petugas.applications.index') }}" class="text-xs font-semibold text-[#233d32] hover:underline">Semua</a>
                </div>
                <div class="divide-y divide-stone-100 flex-1">
                    @forelse ($recentApplications as $app)
                        <a href="{{ route('petugas.applications.show', $app) }}" class="p-4 flex items-center justify-between hover:bg-[#fcfaf5] transition">
                            <div class="min-w-0 pr-3">
                                <p class="text-sm font-semibold text-[#1e2d26] truncate">{{ $app->applicant->name ?? 'Calon Adopter' }}</p>
                                <p class="text-xs text-stone-500 mt-0.5 truncate">
                                    {{ $app->announcement->animal->name ?? '-' }} • {{ $app->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[11px] font-semibold
                                @if($app->status === 'approved') bg-emerald-100 text-emerald-800
                                @elseif($app->status === 'pending') bg-amber-100 text-amber-800
                                @elseif($app->status === 'rejected') bg-rose-100 text-rose-800
                                @else bg-sky-100 text-sky-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                            </span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-400">Belum ada permohonan adopsi.</div>
                    @endforelse
                </div>
            </div>

            {{-- Riwayat Aktivitas Terbaru --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden flex flex-col">
                <div class="p-5 border-b border-stone-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-[#1e2d26] text-sm">Aktivitas Sistem Terbaru</h3>
                        <p class="text-xs text-stone-500">Audit trail tindakan penting</p>
                    </div>
                    <a href="{{ route('super-admin.activity-logs.index') }}" class="text-xs font-semibold text-[#233d32] hover:underline">Semua</a>
                </div>
                <div class="divide-y divide-stone-100 flex-1">
                    @forelse ($recentActivityLogs as $log)
                        <div class="p-3.5 hover:bg-[#fcfaf5] transition">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-[#233d32]">{{ $log->user_name }}</span>
                                <span class="text-[10px] text-stone-400">{{ $log->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-stone-600 mt-0.5 line-clamp-2">{{ $log->description }}</p>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-400">Belum ada catatan aktivitas.</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            const data = @json($chartData);
            Chart.defaults.font.family = "'Figtree', sans-serif";
            Chart.defaults.color = '#57534e';

            // 1. Monthly Trends
            new Chart(document.getElementById('monthlyTrendsChart'), {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Pengumuman Baru',
                            data: data.announcements,
                            borderColor: '#233d32',
                            backgroundColor: 'rgba(35, 61, 50, 0.1)',
                            tension: 0.35,
                            fill: true,
                            borderWidth: 2.5
                        },
                        {
                            label: 'Permohonan Adopsi',
                            data: data.applications,
                            borderColor: '#b99a62',
                            backgroundColor: 'rgba(185, 154, 98, 0.1)',
                            tension: 0.35,
                            fill: false,
                            borderWidth: 2.5
                        },
                        {
                            label: 'Adopsi Selesai',
                            data: data.adoptions,
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5, 150, 105, 0.1)',
                            tension: 0.35,
                            fill: false,
                            borderWidth: 2.5
                        },
                        {
                            label: 'Member Baru',
                            data: data.members,
                            borderColor: '#0284c7',
                            borderDash: [5, 5],
                            tension: 0.35,
                            fill: false,
                            borderWidth: 2
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });

            // 2. Review Status Doughnut
            new Chart(document.getElementById('reviewStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Menunggu', 'Disetujui', 'Perlu Perbaikan', 'Ditolak'],
                    datasets: [{
                        data: data.reviewStatus,
                        backgroundColor: ['#f59e0b', '#10b981', '#f97316', '#ef4444'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            // 3. Category Distribution (Consistent Jewel Palette + Rich Tooltip + Animation)
            const catColorMap = {
                'Mamalia': '#193027',
                'Burung': '#d99b26',
                'Reptil': '#136f63',
                'Ikan': '#1f4f9c',
                'Amfibi': '#8c2d46',
                'Invertebrata': '#5b3482',
            };
            const catColors = data.categoryLabels.map((lbl, idx) => catColorMap[lbl] || ['#193027', '#d99b26', '#136f63', '#1f4f9c', '#8c2d46', '#5b3482'][idx % 6]);
            const catTotal = data.categoryCounts.reduce((a, b) => a + b, 0) || 1;

            new Chart(document.getElementById('categoryDistributionChart'), {
                type: 'bar',
                data: {
                    labels: data.categoryLabels,
                    datasets: [{
                        label: 'Jumlah Satwa',
                        data: data.categoryCounts,
                        backgroundColor: catColors,
                        hoverBackgroundColor: '#f3c87b',
                        borderRadius: 10,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 900, easing: 'easeOutQuart' },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#152820',
                            titleColor: '#f3c87b',
                            bodyColor: '#ffffff',
                            borderColor: '#f3c87b',
                            borderWidth: 1,
                            padding: 10,
                            callbacks: {
                                label: function(ctx) {
                                    const val = ctx.parsed.y || 0;
                                    const pct = ((val / catTotal) * 100).toFixed(1);
                                    return ` ${val} satwa terdaftar (${pct}%)`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(139,94,60,0.12)' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // 4. Urgency Distribution
            new Chart(document.getElementById('urgencyChart'), {
                type: 'pie',
                data: {
                    labels: ['Normal', 'Mendesak', 'Sangat Mendesak'],
                    datasets: [{
                        data: data.urgency,
                        backgroundColor: ['#526d56', '#f59e0b', '#e11d48'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            // 5. Top Article Views (Multi-color Harmonious Palette)
            const articlePalette = [
                '#193027', // Deep Emerald
                '#162447', // Midnight Navy
                '#3b6998', // Dusty Blue
                '#681e34', // Burgundy
                '#472866', // Plum
                '#d99b26', // Antique Gold
                '#9b4628', // Terracotta
                '#b99a62', // Warm Caramel
                '#136f63', // Muted Teal
            ];
            const articleColors = (data.articleLabels || []).map((_, idx) => articlePalette[idx % articlePalette.length]);

            new Chart(document.getElementById('articleViewsChart'), {
                type: 'bar',
                data: {
                    labels: data.articleLabels,
                    datasets: [{
                        label: 'Tayangan',
                        data: data.articleViews,
                        backgroundColor: articleColors,
                        hoverBackgroundColor: '#f3c87b',
                        hoverBorderColor: '#193027',
                        hoverBorderWidth: 2,
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 950, easing: 'easeOutQuart' },
                    layout: { padding: { left: 0, right: 12 } },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#152820',
                            titleColor: '#f3c87b',
                            bodyColor: '#ffffff',
                            borderColor: '#f3c87b',
                            borderWidth: 1,
                            padding: 10,
                            callbacks: {
                                title: function(items) {
                                    return data.articleFullLabels
                                        ? data.articleFullLabels[items[0].dataIndex]
                                        : items[0].label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                font: { size: 11 },
                                callback: function(value, index) {
                                    const label = this.getLabelForValue(value);
                                    return label && label.length > 30 ? label.substring(0, 30) + '…' : label;
                                },
                                crossAlign: 'far',
                                align: 'start'
                            }
                        },
                        x: { beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
