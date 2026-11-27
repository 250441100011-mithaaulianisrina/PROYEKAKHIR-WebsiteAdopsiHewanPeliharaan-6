<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-start gap-3.5">
                {{-- Cute Paw & Dog Emblem --}}
                <div class="hidden sm:flex w-14 h-14 rounded-2xl bg-gradient-to-br from-[#0c1b3a] to-[#1d3b72] text-[#f3c87b] items-center justify-center shrink-0 border border-[#f3c87b]/40 shadow-md">
                    <svg class="w-8 h-8" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M12 19L10 9l8 5c2-.6 4-.9 6-.9s4 .3 6 .9l8-5-2 10c2 2.5 3 5.5 3 9 0 8.5-6.7 14-15 14S9 36.5 9 28c0-3.5 1-6.5 3-9z" fill="currentColor" fill-opacity="0.2" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/>
                        <circle cx="19" cy="26" r="1.8" fill="currentColor"/>
                        <circle cx="29" cy="26" r="1.8" fill="currentColor"/>
                        <path d="M22.2 30.5L24 32l1.8-1.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M21 34.2c1 1 2 1.3 3 .5 1 .8 2 .5 3-.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#0c1b3a] text-[#f3c87b]">
                            <x-lucide-icon name="badge-check" size="12" />
                            <span>Operasional Petugas</span>
                        </span>
                        <span class="text-xs text-stone-700 font-medium">Pusat Verifikasi, Adopsi &amp; Pengawasan Harian</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#0c1b3a] mt-1.5 font-serif tracking-tight">
                        Dashboard Petugas
                    </h1>
                    <p class="text-sm text-stone-700 mt-0.5">
                        Pantau antrean verifikasi pengumuman, evaluasi calon adopter, kasus mendesak, dan statistik adopsi.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold text-[#0c1b3a] bg-[#f3c87b] hover:bg-[#eab862] shadow-xs transition">
                    <x-lucide-icon name="globe" size="16" />
                    <span>Lihat Website</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- HERO BANNER --}}
        <div class="relative rounded-3xl overflow-hidden shadow-2xl border border-[#f3c87b]/35 af-shimmer-card af-glow-navy">
            <div class="absolute inset-0 bg-cover"
                 style="background-image: url('{{ asset('images/mission-animals.jpg') }}'); background-position: 50% 24%; filter: brightness(0.72) saturate(1.15);"></div>
            <div class="absolute inset-0"
                 style="background: linear-gradient(125deg, rgba(12,27,58,0.82) 0%, rgba(29,59,114,0.58) 55%, rgba(19,111,99,0.44) 100%);"></div>

            <div class="relative z-10 p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                    <div class="shrink-0 hidden sm:flex w-16 h-16 rounded-2xl bg-white/10 border border-[#f3c87b]/40 items-center justify-center backdrop-blur-xs shadow-lg af-float-slow">
                        <x-cute-animal-svg name="dog" size="48" />
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse shadow-[0_0_10px_rgba(52,211,153,0.9)]"></span>
                            <span class="text-xs font-bold uppercase tracking-widest text-[#f3c87b]">Siaga Operasional</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-serif font-bold text-white leading-tight drop-shadow-sm">
                            Selamat bertugas, <span class="text-[#f3c87b] whitespace-nowrap">{{ Auth::user()->name }}!<span class="inline-flex items-center justify-center w-8 h-8 ml-2 align-middle rounded-xl bg-[#f3c87b]/25 border border-[#f3c87b]/50 text-[#f3c87b] shadow-[0_0_12px_rgba(243,200,123,0.45)]"><x-lucide-icon name="paw-print" size="18" /></span></span>
                        </h2>
                        <p class="text-sm text-sky-50/90 mt-1.5 drop-shadow-xs">
                            {{ now()->translatedFormat('l, d F Y') }} — Setiap verifikasi Anda membantu satwa menemukan rumah yang aman dan penuh kasih.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap gap-2.5">
                    <a href="{{ route('petugas.announcements.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#0c1b3a] hover:bg-[#eab862] af-glow-gold-btn transition">
                        <x-lucide-icon name="megaphone" size="15" />
                        <span>Katalog Pengumuman</span>
                    </a>
                    <a href="{{ route('petugas.applications.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-white/15 text-white border border-white/25 hover:bg-white/25 backdrop-blur-xs transition">
                        <x-lucide-icon name="clipboard-list" size="15" />
                        <span>Review Permohonan</span>
                    </a>
                    <a href="{{ route('petugas.conversations.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-white/15 text-white border border-white/25 hover:bg-white/25 backdrop-blur-xs transition">
                        <x-lucide-icon name="messages-square" size="15" />
                        <span>Chat Internal</span>
                    </a>
                    <a href="{{ route('handovers.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-white/15 text-white border border-white/25 hover:bg-white/25 backdrop-blur-xs transition">
                        <x-lucide-icon name="heart-handshake" size="15" />
                        <span>Serah Terima</span>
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
                    'grad' => 'from-[#5c3409] to-[#854d0e]',
                ],
                [
                    'count' => $alerts['unprocessed_applications'],
                    'label' => 'Permohonan Belum Diproses',
                    'route' => route('petugas.applications.index', ['status' => 'pending']),
                    'icon' => 'clipboard-list',
                    'grad' => 'from-[#162447] to-[#1f4f9c]',
                ],
                [
                    'count' => $alerts['very_urgent_animals'],
                    'label' => 'Satwa Mendesak Aktif',
                    'route' => route('petugas.announcements.index', ['urgency' => 'urgent_all']),
                    'icon' => 'alert-octagon',
                    'grad' => 'from-[#5c1926] to-[#882038]',
                ],
                [
                    'count' => $alerts['approaching_deadline'],
                    'label' => 'Mendekati Deadline (H-5)',
                    'route' => route('petugas.announcements.index', ['deadline_filter' => 'h5']),
                    'icon' => 'clock',
                    'grad' => 'from-[#7a3a1e] to-[#9b4628]',
                ],
                [
                    'count' => $alerts['pending_type_requests'],
                    'label' => 'Usulan Jenis Satwa Baru',
                    'route' => route('petugas.type-requests.index', ['status' => 'pending']),
                    'icon' => 'tag',
                    'grad' => 'from-[#311b47] to-[#5b3482]',
                ],
                [
                    'count' => $alerts['pending_handovers'],
                    'label' => 'Serah Terima Berlangsung',
                    'route' => route('handovers.index', ['status' => 'waiting_confirmation']),
                    'icon' => 'heart-handshake',
                    'grad' => 'from-[#133b42] to-[#136f63]',
                ],
            ];
            $totalAlerts = collect($alertItems)->sum('count');
        @endphp

        <section class="af-warm-card rounded-2xl border p-5">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div class="flex items-center gap-2.5">
                    <span class="w-8 h-8 rounded-xl bg-[#0c1b3a] text-[#f3c87b] flex items-center justify-center">
                        <x-lucide-icon name="bell-ring" size="16" />
                    </span>
                    <div>
                        <h2 class="text-base font-bold text-[#0c1b3a] font-serif">Antrean Prioritas Operasional</h2>
                        <p class="text-xs text-stone-600">Klik kartu untuk langsung menuju daftar yang perlu ditangani</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $totalAlerts > 0 ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $totalAlerts }} item perlu perhatian
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach ($alertItems as $item)
                    <a href="{{ $item['route'] }}"
                       class="group rounded-2xl p-4 bg-gradient-to-br {{ $item['grad'] }} af-shimmer-card text-white border border-white/20 shadow-[0_8px_20px_rgba(12,27,58,0.18)] hover:shadow-[0_12px_28px_rgba(243,200,123,0.32)] hover:-translate-y-1 transition-all duration-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="w-8 h-8 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center text-[#f3c87b] shadow-inner">
                                <x-lucide-icon :name="$item['icon']" size="16" />
                            </span>
                            <span class="text-2xl font-bold font-serif">{{ $item['count'] }}</span>
                        </div>
                        <p class="text-[11px] font-semibold text-white/90 leading-snug group-hover:text-[#f3c87b] transition">
                            {{ $item['label'] }}
                        </p>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- SECTION 2: KPI RINGKAS PLATFORM --}}
        <section class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <a href="{{ route('petugas.announcements.index') }}"
               class="rounded-2xl p-4 bg-gradient-to-br from-[#0c1b3a] to-[#1d3b72] af-shimmer-card af-glow-navy text-white border border-sky-400/25 hover:-translate-y-1 transition-all duration-200">
                <p class="text-[11px] font-bold uppercase tracking-wider text-sky-200">Total Pengumuman</p>
                <p class="text-2xl font-bold font-serif mt-1">{{ $stats['total_announcements'] }}</p>
                <p class="text-[11px] text-[#f3c87b] mt-1.5 font-semibold">{{ $stats['published_announcements'] }} aktif tayang</p>
            </a>

            <a href="{{ route('petugas.applications.index') }}"
               class="rounded-2xl p-4 bg-gradient-to-br from-[#1f4f9c] to-[#2c68c9] af-shimmer-card af-glow-navy text-white border border-sky-300/30 hover:-translate-y-1 transition-all duration-200">
                <p class="text-[11px] font-bold uppercase tracking-wider text-sky-100">Permohonan Aktif</p>
                <p class="text-2xl font-bold font-serif mt-1">{{ $stats['processing_applications'] }}</p>
                <p class="text-[11px] text-sky-100/85 mt-1.5 font-semibold">{{ $stats['in_review_applications'] }} sedang ditinjau</p>
            </a>

            <a href="{{ route('handovers.index', ['status' => 'completed']) }}"
               class="rounded-2xl p-4 bg-gradient-to-br from-[#136f63] to-[#1a8f80] af-shimmer-card af-glow-teal text-white border border-teal-300/30 hover:-translate-y-1 transition-all duration-200">
                <p class="text-[11px] font-bold uppercase tracking-wider text-teal-100">Adopsi Selesai</p>
                <p class="text-2xl font-bold font-serif text-[#f3c87b] mt-1">{{ $stats['completed_adoptions'] }}</p>
                <p class="text-[11px] text-teal-50 mt-1.5 font-semibold">Serah terima resmi</p>
            </a>

            <a href="{{ route('petugas.coordinations.index') }}"
               class="rounded-2xl p-4 bg-gradient-to-br from-[#5c1926] to-[#882038] af-shimmer-card af-glow-burgundy text-white border border-rose-300/30 hover:-translate-y-1 transition-all duration-200">
                <p class="text-[11px] font-bold uppercase tracking-wider text-rose-100">Koordinasi (7 Hari)</p>
                <p class="text-2xl font-bold font-serif mt-1">{{ $stats['recent_coordinations'] }}</p>
                <p class="text-[11px] text-rose-100/85 mt-1.5 font-semibold">{{ $stats['active_partners'] }} mitra aktif</p>
            </a>

            <a href="{{ route('petugas.categories.index') }}"
               class="rounded-2xl p-4 bg-gradient-to-br from-[#311b47] to-[#5b3482] af-shimmer-card af-glow-plum text-white border border-purple-300/30 hover:-translate-y-1 transition-all duration-200">
                <p class="text-[11px] font-bold uppercase tracking-wider text-purple-200">Usulan Jenis Satwa</p>
                <p class="text-2xl font-bold font-serif mt-1">{{ $stats['pending_type_requests'] }}</p>
                <p class="text-[11px] text-purple-100/85 mt-1.5 font-semibold">Menunggu review</p>
            </a>

            <a href="{{ route('petugas.reports.index') }}"
               class="rounded-2xl p-4 bg-gradient-to-br from-[#2d343a] to-[#434c54] af-shimmer-card af-glow-amber text-white border border-[#f3c87b]/25 hover:-translate-y-1 transition-all duration-200">
                <p class="text-[11px] font-bold uppercase tracking-wider text-stone-300">Laporan &amp; PDF</p>
                <p class="text-2xl font-bold font-serif text-[#f3c87b] mt-1">Siap</p>
                <p class="text-[11px] text-stone-200 mt-1.5 font-semibold">Cetak &amp; unduh laporan →</p>
            </a>
        </section>

        {{-- SECTION 3: GRAFIK OPERASIONAL --}}
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="af-warm-card rounded-2xl border p-5 shadow-md hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between gap-3 mb-1">
                    <h3 class="text-base font-bold text-[#0c1b3a] font-serif">Tren Pengumuman, Permohonan &amp; Adopsi</h3>
                    <span class="inline-flex items-center justify-center text-center px-3 py-1 rounded-full text-[10px] font-bold leading-none bg-[#0c1b3a] text-[#f3c87b] shadow-[0_0_10px_rgba(12,27,58,0.2)] shrink-0">6 Bulan Terakhir</span>
                </div>
                <p class="text-xs text-stone-600 mb-4">Perkembangan aktivitas adopsi pada periode 6 bulan terakhir</p>
                <div class="h-64"><canvas id="ptgTrendChart"></canvas></div>
            </div>

            <div class="af-warm-card rounded-2xl border p-5 shadow-md hover:shadow-lg transition-shadow">
                <div class="flex items-center justify-between gap-3 mb-1">
                    <h3 class="text-base font-bold text-[#0c1b3a] font-serif">Distribusi Satwa per Kategori</h3>
                    <span class="inline-flex items-center justify-center text-center px-3 py-1 rounded-full text-[10px] font-bold leading-none bg-[#1d3b72] text-[#f3c87b] shrink-0">Data Aktual</span>
                </div>
                <p class="text-xs text-stone-600 mb-3">Jumlah satwa terdaftar di database per kategori (termasuk yang bernilai 0)</p>
                <div class="h-56"><canvas id="ptgCategoryChart"></canvas></div>
                @php
                    $catLegendPalette = [
                        'Amfibi' => '#e11d48',
                        'Burung' => '#f59e0b',
                        'Ikan' => '#0284c7',
                        'Invertebrata' => '#7c3aed',
                        'Mamalia' => '#1e3a8a',
                        'Reptil' => '#059669',
                    ];
                @endphp
                <div class="mt-3 pt-3 border-t border-[#EADFCB] flex flex-wrap gap-2">
                    @foreach ($chartData['categoryLabels'] as $idx => $catLabel)
                        @php
                            $dotColor = $catLegendPalette[$catLabel] ?? '#1d3b72';
                            $catVal = $chartData['categoryCounts'][$idx] ?? 0;
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-[#FFFDF8] border border-[#CDB58F]/70 text-[11px] font-semibold text-[#162447]">
                            <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $dotColor }};"></span>
                            <span>{{ $catLabel }}:</span>
                            <strong class="text-[#0c1b3a]">{{ $catVal }}</strong>
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="af-warm-card rounded-2xl border p-5">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-base font-bold text-[#0c1b3a] font-serif">Status Verifikasi Pengumuman</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#311b47] text-[#f3c87b]">Review</span>
                </div>
                <p class="text-xs text-stone-600 mb-4">Proporsi keputusan pemeriksaan pengumuman</p>
                <div class="h-60"><canvas id="ptgReviewChart"></canvas></div>
            </div>

            <div class="af-warm-card rounded-2xl border p-5">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-base font-bold text-[#0c1b3a] font-serif">Tingkat Urgensi Pengumuman</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#5c1926] text-[#f3c87b]">Prioritas</span>
                </div>
                <p class="text-xs text-stone-600 mb-4">Sebaran kasus Normal, Mendesak, dan Sangat Mendesak</p>
                <div class="h-60"><canvas id="ptgUrgencyChart"></canvas></div>
            </div>
        </section>

        {{-- SECTION 4: ANTREAN OPERASIONAL LANGSUNG --}}
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Antrean Verifikasi Pengumuman --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden flex flex-col">
                <div class="px-5 py-3.5 bg-gradient-to-r from-[#0c1b3a] to-[#1d3b72] text-white flex items-center justify-between">
                    <h3 class="text-sm font-bold font-serif flex items-center gap-2">
                        <x-lucide-icon name="file-check" size="16" class="text-[#f3c87b]" />
                        <span>Antrean Verifikasi</span>
                    </h3>
                    <a href="{{ route('announcement-reviews.index') }}" class="text-[11px] font-bold text-[#f3c87b] hover:underline">Lihat Semua</a>
                </div>
                <div class="divide-y divide-[#EADFCB] flex-1">
                    @forelse ($pendingAnnouncementsList as $ann)
                        <a href="{{ route('announcement-reviews.show', $ann) }}" class="p-4 flex items-center justify-between gap-3 hover:bg-white/70 transition">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#0c1b3a] truncate">{{ $ann->animal->name ?? $ann->title }}</p>
                                <p class="text-xs text-stone-500 truncate">{{ $ann->animal->user->name ?? '-' }} • {{ $ann->city }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-amber-100 text-amber-900 shrink-0">Periksa</span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-500">Semua pengumuman telah diverifikasi.</div>
                    @endforelse
                </div>
            </div>

            {{-- Permohonan Adopsi Masuk --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden flex flex-col">
                <div class="px-5 py-3.5 bg-gradient-to-r from-[#1f4f9c] to-[#2c68c9] text-white flex items-center justify-between">
                    <h3 class="text-sm font-bold font-serif flex items-center gap-2">
                        <x-lucide-icon name="clipboard-list" size="16" class="text-[#f3c87b]" />
                        <span>Permohonan Adopsi</span>
                    </h3>
                    <a href="{{ route('petugas.applications.index') }}" class="text-[11px] font-bold text-[#f3c87b] hover:underline">Lihat Semua</a>
                </div>
                <div class="divide-y divide-[#EADFCB] flex-1">
                    @forelse ($pendingApplicationsList as $app)
                        <a href="{{ route('petugas.applications.show', $app) }}" class="p-4 flex items-center justify-between gap-3 hover:bg-white/70 transition">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#0c1b3a] truncate">{{ $app->applicant->name ?? 'Pemohon' }}</p>
                                <p class="text-xs text-stone-500 truncate">Satwa: {{ $app->announcement->animal->name ?? '-' }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-sky-100 text-sky-900 shrink-0">
                                {{ $app->status === 'in_review' ? 'Ditinjau' : 'Baru' }}
                            </span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-500">Belum ada permohonan aktif yang menunggu.</div>
                    @endforelse
                </div>
            </div>

            {{-- Satwa Mendesak --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden flex flex-col">
                <div class="px-5 py-3.5 bg-gradient-to-r from-[#5c1926] to-[#882038] text-white flex items-center justify-between">
                    <h3 class="text-sm font-bold font-serif flex items-center gap-2">
                        <x-lucide-icon name="alert-octagon" size="16" class="text-[#f3c87b]" />
                        <span>Satwa Mendesak</span>
                    </h3>
                    <a href="{{ route('petugas.coordinations.index') }}" class="text-[11px] font-bold text-[#f3c87b] hover:underline">Koordinasi</a>
                </div>
                <div class="divide-y divide-[#EADFCB] flex-1">
                    @forelse ($urgentAnnouncementsList as $urg)
                        <a href="{{ route('petugas.announcements.show', $urg) }}" class="p-4 flex items-center justify-between gap-3 hover:bg-white/70 transition">
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-[#0c1b3a] truncate">{{ $urg->animal->name ?? $urg->title }}</p>
                                <p class="text-xs text-stone-500 truncate">{{ $urg->city }} • {{ $urg->animal->user->name ?? '-' }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold {{ $urg->urgency_level === 'very_urgent' ? 'bg-rose-600 text-white' : 'bg-amber-100 text-amber-900' }} shrink-0">
                                {{ $urg->urgency_level === 'very_urgent' ? 'Sangat Mendesak' : 'Mendesak' }}
                            </span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-500">Tidak ada kasus satwa mendesak aktif.</div>
                    @endforelse
                </div>
            </div>
        </section>

    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const data = @json($chartData);

            // 1. Trend Chart
            new Chart(document.getElementById('ptgTrendChart'), {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Pengumuman',
                            data: data.announcements,
                            borderColor: '#1d3b72',
                            backgroundColor: 'rgba(29,59,114,0.12)',
                            tension: 0.35,
                            fill: true,
                        },
                        {
                            label: 'Permohonan',
                            data: data.applications,
                            borderColor: '#d99b26',
                            backgroundColor: 'rgba(217,155,38,0.12)',
                            tension: 0.35,
                            fill: true,
                        },
                        {
                            label: 'Adopsi Selesai',
                            data: data.adoptions,
                            borderColor: '#136f63',
                            backgroundColor: 'rgba(19,111,99,0.12)',
                            tension: 0.35,
                            fill: true,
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

            // 2. Category Bar Chart (Distinct Jewel Tones per Category)
            const catColorMap = {
                'Amfibi': '#e11d48',
                'Burung': '#f59e0b',
                'Ikan': '#0284c7',
                'Invertebrata': '#7c3aed',
                'Mamalia': '#1e3a8a',
                'Reptil': '#059669',
            };
            const catColors = (data.categoryLabels || []).map((lbl, idx) => catColorMap[lbl] || ['#e11d48', '#f59e0b', '#0284c7', '#7c3aed', '#1e3a8a', '#059669'][idx % 6]);

            new Chart(document.getElementById('ptgCategoryChart'), {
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
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0c1b3a',
                            titleColor: '#f3c87b',
                            bodyColor: '#ffffff',
                            borderColor: '#f3c87b',
                            borderWidth: 1,
                            padding: 10,
                            callbacks: {
                                label: function(ctx) {
                                    return ` ${ctx.parsed.y ?? 0} satwa terdaftar`;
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

            // 3. Review Status Doughnut
            new Chart(document.getElementById('ptgReviewChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Menunggu', 'Disetujui', 'Perlu Revisi', 'Ditolak'],
                    datasets: [{
                        data: data.reviewStatus,
                        backgroundColor: ['#f59e0b', '#136f63', '#fb923c', '#e11d48'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });

            // 4. Urgency Pie
            new Chart(document.getElementById('ptgUrgencyChart'), {
                type: 'pie',
                data: {
                    labels: ['Normal', 'Mendesak', 'Sangat Mendesak'],
                    datasets: [{
                        data: data.urgency,
                        backgroundColor: ['#1d3b72', '#f59e0b', '#e11d48'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
