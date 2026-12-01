<x-app-layout>
    @php
        $routePrefix = auth()->user()->hasRole('Super Admin') ? 'super-admin' : 'petugas';
    @endphp
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#526d56]">Pelaporan & Analitik</span>
                <h1 class="text-2xl font-bold text-[#1e2d26] font-serif mt-0.5">Laporan & Statistik Platform</h1>
                <p class="text-sm text-stone-600">Periode aktif: <strong>{{ $periodLabel }}</strong> — mencakup data adopsi, permohonan, satwa mendesak, pengguna, mitra, dan artikel.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route($routePrefix . '.reports.print', request()->query()) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-white border border-[#dfd6c5] text-[#233d32] hover:bg-[#fcfaf5]">
                    <x-lucide-icon name="printer" size="15" />
                    <span>Cetak</span>
                </a>
                <a href="{{ route($routePrefix . '.reports.pdf', request()->query()) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#233d32] text-white hover:bg-[#193027] shadow-sm">
                    <x-lucide-icon name="download" size="16" />
                    <span>Unduh Laporan PDF</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Filter Periode & Kategori (Dark Luxury) --}}
        <form method="GET" action="{{ route($routePrefix . '.reports.index') }}" class="bg-[#162447] text-white rounded-2xl border border-sky-400/20 p-4 shadow-md">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                <select name="month" class="text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white">
                    @for ($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected((int)$month === $m)>{{ \Carbon\Carbon::createFromDate(2026, $m, 1)->translatedFormat('F') }}</option>
                    @endfor
                </select>
                <select name="year" class="text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white">
                    @for ($y = now()->year - 1; $y <= now()->year + 1; $y++)
                        <option value="{{ $y }}" @selected((int)$year === $y)>{{ $y }}</option>
                    @endfor
                </select>
                <select name="category" class="text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white">
                    <option value="all">Semua Kategori Satwa</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 px-4 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#e7b863] transition shadow">
                        Terapkan Filter Laporan
                    </button>
                    <a href="{{ route($routePrefix . '.reports.index') }}"
                       title="Reset Filter"
                       aria-label="Reset Filter"
                       class="inline-flex items-center justify-center p-2.5 rounded-xl border border-white/25 text-white hover:bg-white/15 hover:border-[#f3c87b]/60 hover:text-[#f3c87b] transition shrink-0">
                        <x-lucide-icon name="rotate-ccw" size="15" />
                    </a>
                </div>
            </div>
        </form>

        {{-- 1 & 2 & 3: Ringkasan Pengumuman, Permohonan, Adopsi (Jewel Tones) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-[#1f2428] to-[#2d343a] text-white rounded-2xl border border-white/15 p-5 shadow-md">
                <p class="text-[11px] font-bold uppercase tracking-wider text-stone-300">Pengumuman Baru ({{ $periodLabel }})</p>
                <p class="text-3xl font-bold text-white font-serif mt-1">{{ $announcementStats['new_in_period'] }}</p>
                <p class="text-xs text-stone-300 mt-2">Total Keseluruhan: {{ $announcementStats['total_all'] }} • Published: {{ $announcementStats['published'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#311b47] to-[#472866] text-white rounded-2xl border border-purple-400/25 p-5 shadow-md">
                <p class="text-[11px] font-bold uppercase tracking-wider text-purple-200">Permohonan Masuk</p>
                <p class="text-3xl font-bold text-white font-serif mt-1">{{ $applicationStats['total'] }}</p>
                <p class="text-xs text-purple-100/80 mt-2">Disetujui: {{ $applicationStats['approved'] }} • Ditolak: {{ $applicationStats['rejected'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#193027] to-[#234739] text-white rounded-2xl border border-emerald-400/25 p-5 shadow-md">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200">Adopsi Berhasil Selesai</p>
                <p class="text-3xl font-bold text-[#f3c87b] font-serif mt-1">{{ $applicationStats['completed'] }}</p>
                <p class="text-xs text-emerald-100/80 mt-2">Rasio Konversi Periode: {{ $adoptionRate }}%</p>
            </div>
            <div class="bg-gradient-to-br from-[#4a1525] to-[#681e34] text-white rounded-2xl border border-rose-400/25 p-5 shadow-md">
                <p class="text-[11px] font-bold uppercase tracking-wider text-rose-200">Satwa Mendesak Aktif</p>
                <p class="text-3xl font-bold text-[#f3c87b] font-serif mt-1">{{ $urgentReport['very_urgent_active'] + $urgentReport['urgent_active'] }}</p>
                <p class="text-xs text-rose-100/80 mt-2">Sangat Mendesak: {{ $urgentReport['very_urgent_active'] }} • H-5: {{ $urgentReport['approaching_deadline'] }}</p>
            </div>
        </div>

        @php
            $applicationStatusChartData = [
                (int) $applicationStats['pending'],
                (int) $applicationStats['in_review'],
                (int) $applicationStats['approved'],
                (int) $applicationStats['revision_requested'],
                (int) $applicationStats['rejected'],
                (int) $applicationStats['completed'],
            ];
            $hasApplicationStatusData = array_sum($applicationStatusChartData) > 0;
        @endphp

        {{-- Grafik Laporan --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="af-warm-card rounded-2xl border p-5 relative overflow-hidden">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-base font-bold text-[#1e2d26] font-serif">Perkembangan Pengumuman &amp; Adopsi Selesai</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#193027] text-[#f3c87b]">6 Bulan</span>
                </div>
                <p class="text-xs text-stone-600 mb-4">Perbandingan 6 bulan terakhir hingga {{ $periodLabel }}</p>
                <div class="h-64"><canvas id="reportMonthlyChart"></canvas></div>
            </div>
            <div class="af-warm-card rounded-2xl border p-5 relative overflow-hidden">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-base font-bold text-[#1e2d26] font-serif">Distribusi Satwa &amp; Keberhasilan per Kategori</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#162447] text-[#f3c87b]">Per Kategori</span>
                </div>
                <p class="text-xs text-stone-600 mb-4">Jumlah satwa terdaftar (warna khas kategori) vs berhasil diadopsi</p>
                <div class="h-64"><canvas id="reportCategoryChart"></canvas></div>
            </div>
            <div class="af-warm-card rounded-2xl border p-5 relative overflow-hidden">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-base font-bold text-[#1e2d26] font-serif">Artikel Edukasi Paling Banyak Dibaca</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#472866] text-[#f3c87b]">Top Artikel</span>
                </div>
                <p class="text-xs text-stone-600 mb-4">Peringkat artikel berdasarkan jumlah tayangan pembaca</p>
                <div class="h-64"><canvas id="reportTopArticlesChart"></canvas></div>
            </div>
            <div class="af-warm-card rounded-2xl border p-5 relative overflow-hidden">
                <div class="flex items-center justify-between mb-1">
                    <h3 class="text-base font-bold text-[#1e2d26] font-serif">Status Permohonan Adopsi</h3>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#4a1525] text-[#f3c87b]">Proporsi</span>
                </div>
                <p class="text-xs text-stone-600 mb-4">Perbandingan status permohonan adopsi pada periode {{ $periodLabel }}</p>
                <div class="h-64 relative">
                    <canvas id="reportApplicationStatusChart"></canvas>
                    @unless ($hasApplicationStatusData)
                        <div role="status" class="absolute inset-0 flex flex-col items-center justify-center rounded-xl bg-[#fff8e9] px-5 text-center">
                            <p class="text-sm font-bold text-stone-700">Belum ada data status permohonan</p>
                            <p class="mt-1 text-xs text-stone-500">Tidak ada status permohonan yang dapat ditampilkan pada {{ $periodLabel }}. Pilih periode lain untuk melihat diagram.</p>
                        </div>
                    @endunless
                </div>
            </div>
        </div>

        {{-- Ringkasan 7 Sektor Laporan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-xs">
            {{-- Pengguna --}}
            <div class="af-warm-card rounded-2xl border p-5 space-y-2.5">
                <h3 class="text-sm font-bold text-[#1e2d26] font-serif border-b border-stone-100 pb-2">Laporan Pengguna</h3>
                <div class="flex justify-between"><span class="text-stone-500">Total Pengguna:</span><strong>{{ $userStats['total'] }}</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Super Admin:</span><strong>{{ $userStats['super_admin'] }}</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Petugas:</span><strong>{{ $userStats['petugas'] }}</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Member:</span><strong>{{ $userStats['member'] }}</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Member Baru ({{ $periodLabel }}):</span><strong class="text-emerald-700">+{{ $userStats['new_members_in_period'] }}</strong></div>
            </div>

            {{-- Mitra & Koordinasi --}}
            <div class="bg-white rounded-2xl border border-[#e6dfd1] p-5 space-y-2.5">
                <h3 class="text-sm font-bold text-[#1e2d26] font-serif border-b border-stone-100 pb-2">Laporan Mitra & Koordinasi</h3>
                <div class="flex justify-between"><span class="text-stone-500">Total Mitra:</span><strong>{{ $partnerStats['total'] }} ({{ $partnerStats['active'] }} aktif)</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Mitra Terverifikasi:</span><strong>{{ $partnerStats['verified'] }}</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Koordinasi Periode Ini:</span><strong>{{ $urgentReport['coordinations_in_period'] }}</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Koordinasi Selesai:</span><strong class="text-emerald-700">{{ $urgentReport['coordinations_resolved'] }}</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Perlu Tindak Lanjut:</span><strong class="text-amber-700">{{ $urgentReport['coordinations_pending'] }}</strong></div>
            </div>

            {{-- Artikel --}}
            <div class="af-warm-card rounded-2xl border p-5 space-y-2.5">
                <h3 class="text-sm font-bold text-[#1e2d26] font-serif border-b border-stone-100 pb-2">Laporan Artikel Edukasi</h3>
                <div class="flex justify-between"><span class="text-stone-500">Total Artikel:</span><strong>{{ $articleStats['total'] }}</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Diterbitkan:</span><strong class="text-emerald-700">{{ $articleStats['published'] }}</strong></div>
                <div class="flex justify-between"><span class="text-stone-500">Total Tayangan:</span><strong class="text-[#233d32]">{{ number_format($articleStats['total_views']) }}</strong></div>
            </div>
        </div>

        {{-- Tabel Adopsi Berhasil --}}
        <div class="af-warm-card rounded-2xl border overflow-hidden">
            <div class="px-5 py-4 bg-[#193027] text-white flex items-center justify-between">
                <h3 class="text-base font-bold text-[#f3c87b] font-serif">Daftar Adopsi Selesai ({{ $periodLabel }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#dfd4be] text-xs">
                    <thead class="bg-[#233d32] text-[#f3c87b] uppercase tracking-wider text-[11px] font-bold">
                        <tr>
                            <th class="px-4 py-3 text-left">Satwa</th>
                            <th class="px-4 py-3 text-left">Jenis & Kategori</th>
                            <th class="px-4 py-3 text-left">Pemilik Asal</th>
                            <th class="px-4 py-3 text-left">Adopter</th>
                            <th class="px-4 py-3 text-left">Tanggal Selesai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($completedHandovers as $ho)
                            <tr>
                                <td class="px-4 py-3 font-bold text-[#1e2d26]">{{ $ho->application->announcement->animal->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $ho->application->announcement->animal->animalType->name ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $ho->application->announcement->animal->user->name ?? '-' }}</td>
                                <td class="px-4 py-3 font-semibold text-emerald-800">{{ $ho->application->applicant->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-stone-500">{{ $ho->completed_at ? $ho->completed_at->format('d M Y H:i') : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-stone-400">Belum ada adopsi yang selesai pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Kesimpulan Otomatis --}}
        <div class="bg-[#fcfaf5] rounded-2xl border border-[#e2d8c5] p-5">
            <h3 class="text-sm font-bold text-[#233d32] font-serif mb-2">Ringkasan Kesimpulan Data</h3>
            <ul class="list-disc pl-5 space-y-1 text-xs text-stone-700">
                @foreach ($summaryNotes as $note)
                    <li>{{ $note }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            const darkTooltip = {
                backgroundColor: '#152820',
                titleColor: '#f3c87b',
                bodyColor: '#ffffff',
                borderColor: '#f3c87b',
                borderWidth: 1,
                padding: 10
            };

            // 1. Grafik Perkembangan 6 Bulan
            new Chart(document.getElementById('reportMonthlyChart'), {
                type: 'bar',
                data: {
                    labels: @json($monthlyLabels),
                    datasets: [
                        {
                            label: 'Pengumuman Baru',
                            data: @json($monthlyAnnouncements),
                            backgroundColor: '#193027',
                            hoverBackgroundColor: '#234739',
                            borderRadius: 8
                        },
                        {
                            label: 'Adopsi Selesai',
                            data: @json($monthlyAdoptions),
                            backgroundColor: '#d99b26',
                            hoverBackgroundColor: '#f3c87b',
                            borderRadius: 8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 900, easing: 'easeOutQuart' },
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14 } },
                        tooltip: darkTooltip
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(139,94,60,0.12)' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // 2. Grafik Distribusi Kategori Satwa (Warna Konsisten)
            const repCatColors = {
                'Mamalia': '#193027',
                'Burung': '#1f4f9c',
                'Reptil': '#2d6a4f',
                'Ikan': '#136f63',
                'Amfibi': '#5b3482',
                'Invertebrata': '#7a3a1e',
            };
            const repCatLabels = @json($categoryStats->pluck('name'));
            const repCatBg = repCatLabels.map((lbl, idx) => repCatColors[lbl] || ['#193027', '#1f4f9c', '#2d6a4f', '#136f63', '#5b3482', '#7a3a1e'][idx % 6]);

            new Chart(document.getElementById('reportCategoryChart'), {
                type: 'bar',
                data: {
                    labels: repCatLabels,
                    datasets: [
                        {
                            label: 'Total Satwa',
                            data: @json($categoryStats->pluck('animals_count')),
                            backgroundColor: repCatBg,
                            hoverBackgroundColor: '#f3c87b',
                            borderRadius: 8
                        },
                        {
                            label: 'Berhasil Diadopsi',
                            data: @json($categoryStats->pluck('adopted_count')),
                            backgroundColor: '#d99b26',
                            hoverBackgroundColor: '#b99a62',
                            borderRadius: 8
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 900, easing: 'easeOutQuart' },
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, padding: 14 } },
                        tooltip: darkTooltip
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(139,94,60,0.12)' } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // 3. Grafik Artikel Paling Banyak Dibaca (Warna Konsisten dengan Dashboard)
            const articlePalette = [
                '#193027', '#162447', '#3b6998', '#681e34',
                '#472866', '#d99b26', '#9b4628', '#b99a62', '#136f63'
            ];
            @php
                $topArticlesData = $articleStats['top_articles']->map(function ($a) {
                    return [
                        'title' => $a->title,
                        'short' => \Illuminate\Support\Str::limit($a->title, 26),
                        'views' => (int) $a->views_count,
                    ];
                })->values();
            @endphp
            const topArticlesRaw = @json($topArticlesData);
            const topArtColors = topArticlesRaw.map((_, idx) => articlePalette[idx % articlePalette.length]);

            new Chart(document.getElementById('reportTopArticlesChart'), {
                type: 'bar',
                data: {
                    labels: topArticlesRaw.map(a => a.short),
                    datasets: [{
                        label: 'Tayangan',
                        data: topArticlesRaw.map(a => a.views),
                        backgroundColor: topArtColors,
                        hoverBackgroundColor: '#f3c87b',
                        borderRadius: 8
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 950, easing: 'easeOutQuart' },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            ...darkTooltip,
                            callbacks: {
                                title: function(items) {
                                    return topArticlesRaw[items[0].dataIndex]?.title || items[0].label;
                                },
                                label: function(ctx) {
                                    return ` ${ctx.parsed.x.toLocaleString('id-ID')} kali dibaca`;
                                }
                            }
                        }
                    },
                    scales: {
                        x: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: 'rgba(139,94,60,0.12)' } },
                        y: { grid: { display: false } }
                    }
                }
            });

            // 4. Grafik Status Permohonan Adopsi (Multi-color Doughnut)
            new Chart(document.getElementById('reportApplicationStatusChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Menunggu', 'Diproses', 'Disetujui', 'Perlu Perbaikan', 'Ditolak', 'Adopsi Selesai'],
                    datasets: [{
                        data: @json($applicationStatusChartData),
                        backgroundColor: ['#d99b26', '#1f4f9c', '#193027', '#9b4628', '#8c2d46', '#136f63'],
                        hoverOffset: 8,
                        borderWidth: 2,
                        borderColor: '#FAF0DC'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '62%',
                    animation: { duration: 950, easing: 'easeOutQuart' },
                    plugins: {
                        legend: {
                            display: @json($hasApplicationStatusData),
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 12, font: { size: 11 } }
                        },
                        tooltip: darkTooltip
                    }
                }
            });
        });
    </script>
    @endpush
</x-app-layout>
