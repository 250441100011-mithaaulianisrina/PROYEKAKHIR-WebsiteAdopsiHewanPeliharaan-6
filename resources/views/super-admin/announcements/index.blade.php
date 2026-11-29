<x-app-layout>
    @php
        $routePrefix = auth()->user()->hasRole('Super Admin') ? 'super-admin' : 'petugas';
    @endphp
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#526d56]">Katalog Pusat</span>
                <h1 class="text-2xl font-bold text-[#1e2d26] font-serif mt-0.5">Katalog Pengumuman Adopsi</h1>
                <p class="text-sm text-stone-600">Pengawasan penuh terhadap seluruh pengumuman adopsi satwa di platform.</p>
            </div>
            <a href="{{ route('announcement-reviews.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#233d32] text-white hover:bg-[#193027] shadow-sm transition">
                <x-lucide-icon name="file-check" size="16" />
                <span>Antrean Verifikasi ({{ $summary['pending'] }})</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Summary Cards (Jewel Tones + Glow) --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
            <div class="bg-gradient-to-br from-[#1f2428] to-[#2d343a] af-glow-amber af-shimmer-card text-white rounded-2xl p-4 border border-white/15">
                <p class="text-[11px] font-bold uppercase tracking-wider text-stone-300">Total Pengumuman</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $summary['total'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#4d3312] to-[#6b4819] af-glow-amber af-shimmer-card text-white rounded-2xl p-4 border border-amber-400/25">
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-200">Menunggu Review</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $summary['pending'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#193027] to-[#234739] af-glow-emerald af-shimmer-card text-white rounded-2xl p-4 border border-emerald-400/25">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200">Disetujui</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $summary['approved'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#162447] to-[#1f3466] af-glow-navy af-shimmer-card text-white rounded-2xl p-4 border border-sky-400/25">
                <p class="text-[11px] font-bold uppercase tracking-wider text-sky-200">Published</p>
                <p class="text-2xl font-bold text-[#f3c87b] mt-1">{{ $summary['published'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#311b47] to-[#472866] af-glow-plum af-shimmer-card text-white rounded-2xl p-4 border border-purple-400/25">
                <p class="text-[11px] font-bold uppercase tracking-wider text-purple-200">Sudah Diadopsi</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $summary['adopted'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#4a1525] to-[#681e34] af-glow-burgundy af-shimmer-card text-white rounded-2xl p-4 border border-rose-400/25">
                <p class="text-[11px] font-bold uppercase tracking-wider text-rose-200">Mendesak Aktif</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $summary['urgent'] }}</p>
            </div>
        </div>

        {{-- Active Special Filter Banner --}}
        @if(!empty($deadlineFilter) && $deadlineFilter === 'h5')
            <div class="flex items-center gap-3 px-4 py-3 bg-orange-50 border border-orange-200 rounded-2xl text-sm text-orange-800">
                <x-lucide-icon name="clock" size="16" class="shrink-0 text-orange-600" />
                <span><strong>Filter Aktif:</strong> Menampilkan hanya pengumuman yang mendekati deadline dalam rentang <strong>H-5</strong> (5 hari ke depan).</span>
                <a href="{{ route($routePrefix . '.announcements.index') }}" class="ml-auto text-xs font-bold text-orange-700 hover:underline shrink-0">Reset Filter</a>
            </div>
        @elseif($urgency === 'urgent_all')
            <div class="flex items-center gap-3 px-4 py-3 bg-rose-50 border border-rose-200 rounded-2xl text-sm text-rose-800">
                <x-lucide-icon name="alert-octagon" size="16" class="shrink-0 text-rose-600" />
                <span><strong>Filter Aktif:</strong> Menampilkan pengumuman dengan urgensi <strong>Mendesak</strong> dan <strong>Sangat Mendesak</strong>. Diurutkan: Sangat Mendesak teratas, lalu deadline terdekat.</span>
                <a href="{{ route($routePrefix . '.announcements.index') }}" class="ml-auto text-xs font-bold text-rose-700 hover:underline shrink-0">Reset Filter</a>
            </div>
        @endif

        {{-- Filter Bar (Dark Navy Luxury) --}}
        <form method="GET" action="{{ route($routePrefix . '.announcements.index') }}" class="bg-[#162447] af-glow-navy text-white rounded-2xl border border-sky-400/20 p-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7 gap-3">
                <div class="xl:col-span-2 relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama hewan, judul, kota, pemilik..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder-sky-200/70 focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <x-lucide-icon name="search" size="15" class="absolute left-3 top-2.5 text-[#f3c87b]" />
                </div>

                <select name="category" class="text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <option value="all">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string)$categoryId === (string)$cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>

                <select name="urgency" class="text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <option value="all">Semua Urgensi</option>
                    <option value="normal" @selected($urgency === 'normal')>Normal</option>
                    <option value="urgent" @selected($urgency === 'urgent')>Mendesak</option>
                    <option value="very_urgent" @selected($urgency === 'very_urgent')>Sangat Mendesak</option>
                    <option value="urgent_all" @selected($urgency === 'urgent_all')>Mendesak + Sangat Mendesak</option>
                    <option value="expired" @selected($urgency === 'expired')>Terlewati</option>
                </select>

                <select name="review_status" class="text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <option value="all">Semua Status Review</option>
                    <option value="pending" @selected($reviewStatus === 'pending')>Menunggu</option>
                    <option value="in_review" @selected($reviewStatus === 'in_review')>Sedang Diperiksa</option>
                    <option value="revision_requested" @selected($reviewStatus === 'revision_requested')>Perlu Perbaikan</option>
                    <option value="approved" @selected($reviewStatus === 'approved')>Disetujui</option>
                    <option value="rejected" @selected($reviewStatus === 'rejected')>Ditolak</option>
                </select>

                <select name="publication_status" class="text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <option value="all">Semua Publikasi</option>
                    <option value="published" @selected($pubStatus === 'published')>Published</option>
                    <option value="unpublished" @selected($pubStatus === 'unpublished')>Nonaktif</option>
                    <option value="waiting_handover" @selected($pubStatus === 'waiting_handover')>Menunggu Penyerahan</option>
                    <option value="adopted" @selected($pubStatus === 'adopted')>Sudah Diadopsi</option>
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#e7b863] af-glow-gold-btn transition">
                        <x-lucide-icon name="filter" size="14" />
                        <span>Filter</span>
                    </button>
                    <a href="{{ route($routePrefix . '.announcements.index') }}" class="inline-flex items-center justify-center p-2 rounded-xl border border-white/20 text-white hover:bg-white/15 hover:border-[#f3c87b]/60 hover:text-[#f3c87b] transition" title="Reset Filter" aria-label="Reset Filter">
                        <x-lucide-icon name="rotate-ccw" size="14" />
                    </a>
                </div>
            </div>
        </form>

        {{-- Table (Warm Ivory Surface + Dark Emerald Header) --}}
        <div class="af-warm-card rounded-2xl border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#dfd4be] text-sm">
                    <thead class="bg-[#193027] text-[#f3c87b] uppercase tracking-wider text-xs font-bold">
                        <tr>
                            <th class="px-4 py-4 text-left">Satwa &amp; Pengumuman</th>
                            <th class="px-4 py-4 text-left">Kategori / Jenis</th>
                            <th class="px-4 py-4 text-left">Pemilik &amp; Lokasi</th>
                            <th class="px-4 py-4 text-left">Urgensi &amp; Deadline</th>
                            <th class="px-4 py-4 text-left">Status</th>
                            <th class="px-4 py-4 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e6dcc8] bg-[#fcf8f0]">
                        @forelse ($announcements as $item)
                            @php
                                $photo = $item->animal?->photos?->firstWhere('is_primary', true) ?? $item->animal?->photos?->first();
                                $daysLeft = $item->daysUntilDeadlineWib();
                            @endphp
                            <tr class="even:bg-[#f5eee0]/60 hover:bg-[#efe6d5]/80 transition">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $photo ? $photo->photo_url : asset('images/default-pet.jpg') }}"
                                             alt="{{ $item->animal->name ?? 'Satwa' }}"
                                             class="w-12 h-12 rounded-xl object-cover border border-stone-200 shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-bold text-[#1e2d26] truncate max-w-[210px]">{{ $item->animal->name ?? '-' }}</p>
                                            <p class="text-[11px] text-stone-500 truncate max-w-[210px]">{{ $item->title }}</p>
                                            <p class="text-[10px] text-stone-400 mt-0.5">
                                                {{ $item->animal->gender === 'male' ? 'Jantan' : 'Betina' }} • {{ $item->animal->age_text ?? '-' }} • {{ $item->animal->vaccination_status ?? 'Belum Vaksin' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="font-semibold text-[#233d32]">{{ $item->animal->animalType->animalCategory->name ?? '-' }}</span>
                                    <p class="text-[11px] text-stone-500">{{ $item->animal->animalType->name ?? '-' }} {{ $item->animal->breed ? '('.$item->animal->breed.')' : '' }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-stone-800">{{ $item->animal->user->name ?? '-' }}</p>
                                    <p class="text-[11px] text-stone-500">{{ $item->city }}, {{ $item->province }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($item->urgency_level === 'very_urgent')
                                        <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold leading-none bg-rose-700 text-white shadow-xs">
                                            Sangat Mendesak
                                        </span>
                                    @elseif ($item->urgency_level === 'urgent')
                                        <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold leading-none bg-amber-500 text-[#193027] shadow-xs">
                                            Mendesak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold leading-none bg-emerald-800 text-emerald-50 shadow-xs">
                                            Normal
                                        </span>
                                    @endif

                                    <p class="text-xs text-stone-600 mt-1.5">
                                        @if ($item->expires_at)
                                            {{ $item->expires_at->timezone('Asia/Jakarta')->format('d M Y') }}
                                            @if ($daysLeft !== null && $daysLeft >= 0)
                                                <span class="{{ $daysLeft <= 5 ? 'text-amber-700 font-bold' : 'text-stone-500' }}">({{ $daysLeft }}h lagi)</span>
                                            @elseif($daysLeft !== null && $daysLeft < 0)
                                                <span class="text-rose-700 font-bold">(Lewat)</span>
                                            @endif
                                        @else
                                            Tanpa batas waktu
                                        @endif
                                    </p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-col items-start gap-1.5">
                                        <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold leading-none whitespace-nowrap
                                            @if($item->review_status === 'approved') bg-emerald-800 text-emerald-50
                                            @elseif($item->review_status === 'pending') bg-amber-600 text-white
                                            @elseif($item->review_status === 'in_review') bg-sky-700 text-white
                                            @elseif($item->review_status === 'revision_requested') bg-orange-600 text-white
                                            @else bg-rose-700 text-white @endif">
                                            Review: {{ ucfirst(str_replace('_', ' ', $item->review_status)) }}
                                        </span>
                                        @php
                                            $pubLabel = match ($item->publication_status) {
                                                'published' => 'Published',
                                                'unpublished' => 'Nonaktif',
                                                'waiting_handover' => 'Menunggu Penyerahan',
                                                'adopted' => 'Sudah Diadopsi',
                                                default => ucfirst(str_replace('_', ' ', $item->publication_status)),
                                            };
                                            $pubBadgeClass = match ($item->publication_status) {
                                                'published' => 'bg-emerald-100 text-emerald-900 border border-emerald-300',
                                                'adopted' => 'bg-[#311b47] text-[#f3c87b]',
                                                'waiting_handover' => 'bg-amber-100 text-amber-900 border border-amber-300',
                                                default => 'bg-stone-600 text-stone-100',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center justify-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold leading-none whitespace-nowrap {{ $pubBadgeClass }}">
                                            Publikasi: {{ $pubLabel }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="{{ route($routePrefix . '.announcements.show', $item) }}"
                                       class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#193027] text-[#f3c87b] hover:bg-[#11221b] shadow-sm transition whitespace-nowrap">
                                        <x-lucide-icon name="eye" size="14" />
                                        <span>Detail &amp; Kelola</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-stone-400">
                                    <x-lucide-icon name="inbox" size="28" class="mx-auto mb-2 opacity-50" />
                                    <p>Tidak ada pengumuman adopsi yang sesuai dengan filter.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($announcements->hasPages())
                <div class="px-4 py-3 border-t border-stone-100">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
