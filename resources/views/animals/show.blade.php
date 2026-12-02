<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#fcebf0] text-[#631b37] border border-[#e6d5da]">
                        {{ $animal->animalType->animalCategory->name ?? 'Kategori' }} / {{ $animal->animalType->name ?? 'Jenis' }}
                    </span>
                    <span class="text-xs text-gray-500">ID Satwa: #{{ $animal->id }}</span>
                </div>
                <h1 class="text-2xl font-bold text-[#4a1428] mt-1 font-serif">
                    Detail Hewan: {{ $animal->name }}
                </h1>
                <p class="text-sm text-gray-600 mt-0.5">
                    Informasi lengkap data hewan dan perkembangan proses pengumuman adopsinya.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('member.animals.index') }}"
                    class="inline-flex items-center px-3.5 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 shadow-sm transition"
                >
                    ← Kembali ke Daftar
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $announcement = $animal->adoptionAnnouncements->first();
        $photos = $animal->photos->sortBy('sort_order')->values();
        $primaryPhoto = $photos->firstWhere('is_primary', true) ?? $photos->first();
        $primaryIndex = $primaryPhoto ? max(0, $photos->search(fn ($p) => $p->id === $primaryPhoto->id)) : 0;
        $photoUrls = $photos->map(fn ($photo) => $photo->photo_url)->values();
    @endphp

    <div
        x-data="{
            activeIndex: {{ $primaryIndex }},
            photos: @js($photoUrls),
            touchStartX: 0,
            touchStartY: 0,
            get activePhoto() {
                return this.photos[this.activeIndex] ?? null;
            },
            selectPhoto(idx) {
                if (idx < 0 || idx >= this.photos.length) return;
                this.activeIndex = idx;
                this.$nextTick(() => {
                    const btn = this.$refs['thumb_' + idx];
                    if (btn && typeof btn.scrollIntoView === 'function') {
                        btn.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
                    }
                });
            },
            stepPhoto(delta) {
                if (this.photos.length <= 1) return;
                const next = (this.activeIndex + delta + this.photos.length) % this.photos.length;
                this.selectPhoto(next);
            },
            scrollThumbs(dir) {
                const strip = this.$refs.thumbStrip;
                if (!strip) return;
                const step = Math.max(140, Math.floor(strip.clientWidth * 0.75));
                strip.scrollBy({ left: dir * step, behavior: 'smooth' });
            }
        }"
        class="py-4 space-y-6 max-w-5xl mx-auto"
    >
        {{-- BANNER STATUS PENGUMUMAN --}}
        @if ($announcement)
            <div class="rounded-2xl border p-5 sm:p-6 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4
                @if($announcement->review_status === 'approved') bg-emerald-50 border-emerald-200 text-emerald-900
                @elseif($announcement->review_status === 'revision_requested') bg-orange-50 border-orange-200 text-orange-900
                @elseif($announcement->review_status === 'rejected') bg-rose-50 border-rose-200 text-rose-900
                @else bg-amber-50 border-amber-200 text-amber-900 @endif">

                <div>
                    <div class="flex items-center gap-2 font-bold text-sm sm:text-base">
                        @if($announcement->review_status === 'approved')
                            <x-lucide-icon name="check-circle-2" size="18" class="text-emerald-700" />
                            <span>Pengumuman Telah Disetujui &amp; Diterbitkan</span>
                        @elseif($announcement->review_status === 'revision_requested')
                            <x-lucide-icon name="alert-triangle" size="18" class="text-orange-700" />
                            <span>Pengumuman Membutuhkan Perbaikan Data</span>
                        @elseif($announcement->review_status === 'rejected')
                            <x-lucide-icon name="x-circle" size="18" class="text-rose-700" />
                            <span>Pengumuman Ditolak oleh Petugas</span>
                        @else
                            <x-lucide-icon name="clock" size="18" class="text-amber-700" />
                            <span>Pengumuman Menunggu Pemeriksaan Petugas</span>
                        @endif
                    </div>
                    <p class="text-xs sm:text-sm mt-1 opacity-90 leading-relaxed">
                        @if($announcement->review_status === 'approved')
                            Hewan ini sekarang aktif tayang di katalog publik dan dapat ditemukan oleh calon adopter.
                        @elseif($announcement->review_status === 'revision_requested')
                            Petugas meminta perbaikan pada pengumuman ini. Silakan periksa catatan di bawah dan kirim ulang perbaikan.
                        @elseif($announcement->review_status === 'rejected')
                            Pengumuman ini tidak memenuhi kebijakan adopsi platform.
                        @else
                            Petugas operasional AnimalFriends sedang memverifikasi data dan foto hewan ini sebelum diterbitkan ke katalog.
                        @endif
                    </p>
                </div>

                <div class="shrink-0 flex items-center gap-2">
                    @if ($announcement->review_status === 'revision_requested')
                        <a href="{{ route('member.animals.edit', $animal) }}"
                           class="inline-flex items-center px-4 py-2 bg-orange-600 text-white rounded-xl text-xs font-bold hover:bg-orange-700 shadow transition">
                            ✏️ Perbaiki Pengumuman
                        </a>
                    @elseif ($announcement->review_status === 'approved')
                        <a href="{{ route('public.announcements.show', $announcement->slug) }}" target="_blank"
                           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-[#631b37] to-[#9d174d] text-white rounded-xl text-xs font-bold hover:opacity-95 shadow transition">
                            🌐 Buka Halaman Publik ↗
                        </a>
                    @endif
                </div>
            </div>

            {{-- CATATAN REVIEW TERAKHIR DARI PETUGAS --}}
            @php
                $latestReview = $announcement->reviews->last();
            @endphp
            @if ($latestReview && $latestReview->notes)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Catatan Verifikasi Petugas</h3>
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 text-sm text-gray-800 whitespace-pre-line leading-relaxed">
                        {{ $latestReview->notes }}
                    </div>
                    <div class="mt-2 text-[11px] text-gray-400">
                        Oleh: {{ $latestReview->reviewer->name ?? 'Petugas Operasional' }} • {{ $latestReview->created_at->format('d M Y, H:i') }}
                    </div>
                </div>
            @endif
        @endif

        {{-- MAIN DETAIL 2 COLUMNS --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- LEFT: PHOTO CAROUSEL & GALLERY (5 COLS) --}}
            <div class="lg:col-span-5 min-w-0 bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-5 space-y-4">
                <!-- Main Display Photo -->
                <div
                    class="w-full aspect-[4/3] min-h-[220px] max-h-[420px] rounded-2xl bg-[#f6f3eb] overflow-hidden border border-gray-200 relative shadow-inner flex items-center justify-center touch-pan-y select-none"
                    @touchstart.passive="if ($event.touches.length === 1) { touchStartX = $event.touches[0].clientX; touchStartY = $event.touches[0].clientY; }"
                    @touchend.passive="if ($event.changedTouches.length === 1) { const dx = $event.changedTouches[0].clientX - touchStartX; const dy = $event.changedTouches[0].clientY - touchStartY; if (Math.abs(dx) >= 40 && Math.abs(dx) > Math.abs(dy) * 1.2) { stepPhoto(dx < 0 ? 1 : -1); } }"
                >
                    <template x-if="activePhoto">
                        <img :src="activePhoto" alt="{{ $animal->name }}" class="w-full h-full object-contain transition duration-300">
                    </template>
                    <template x-if="!activePhoto">
                        <div class="w-full h-full flex items-center justify-center text-4xl text-gray-400">🐾</div>
                    </template>

                    @if ($photos->count() > 1)
                        <button type="button" @click="stepPhoto(-1)" aria-label="Foto sebelumnya"
                                class="absolute left-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 text-[#4a1428] border border-gray-200 shadow-md flex items-center justify-center hover:bg-white transition">
                            <x-lucide-icon name="chevron-left" size="18" />
                        </button>
                        <button type="button" @click="stepPhoto(1)" aria-label="Foto berikutnya"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/90 text-[#4a1428] border border-gray-200 shadow-md flex items-center justify-center hover:bg-white transition">
                            <x-lucide-icon name="chevron-right" size="18" />
                        </button>
                        <span class="absolute bottom-2.5 right-2.5 px-2.5 py-1 rounded-full bg-[#4a1428]/80 text-white text-[11px] font-bold">
                            <span x-text="activeIndex + 1"></span> / {{ $photos->count() }}
                        </span>
                    @endif
                </div>

                <!-- Thumbnail Switcher -->
                @if ($photos->count() > 1)
                    <div class="flex items-center gap-2 min-w-0 w-full">
                        <button type="button" @click="scrollThumbs(-1)" aria-label="Geser thumbnail ke kiri"
                                class="w-7 h-7 rounded-full border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 flex items-center justify-center shrink-0 shadow-xs">
                            <x-lucide-icon name="chevron-left" size="15" />
                        </button>
                        <div x-ref="thumbStrip" class="flex-1 min-w-0 flex items-center gap-2 overflow-x-auto scroll-smooth snap-x snap-mandatory touch-pan-x pb-1">
                            @foreach ($photos as $idx => $photo)
                                @php $pUrl = $photo->photo_url; @endphp
                                <button
                                    type="button"
                                    x-ref="thumb_{{ $idx }}"
                                    @click="selectPhoto({{ $idx }})"
                                    class="w-16 h-16 rounded-xl overflow-hidden border-2 shrink-0 snap-start transition bg-[#f6f3eb]"
                                    :class="activeIndex === {{ $idx }} ? 'border-[#9d174d] ring-2 ring-[#9d174d]/30 opacity-100' : 'border-gray-200 opacity-70 hover:opacity-100'"
                                >
                                    <img src="{{ $pUrl }}" alt="Foto {{ $idx + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                        <button type="button" @click="scrollThumbs(1)" aria-label="Geser thumbnail ke kanan"
                                class="w-7 h-7 rounded-full border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 flex items-center justify-center shrink-0 shadow-xs">
                            <x-lucide-icon name="chevron-right" size="15" />
                        </button>
                    </div>
                @endif
                <p class="text-xs text-gray-500 text-center">
                    Terdapat total {{ $photos->count() }} foto{{ $photos->count() > 1 ? ' • Geser atau pilih thumbnail untuk melihat semua foto' : '' }}.
                </p>
            </div>

            {{-- RIGHT: ANIMAL INFORMATION (7 COLS) --}}
            <div class="lg:col-span-7 space-y-6">

                <!-- Identitas Hewan -->
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-7 space-y-4">
                    <div class="flex items-start justify-between">
                        <div>
                            <span class="text-xs font-semibold text-[#631b37] bg-[#fcebf0] px-2.5 py-1 rounded-full border border-[#e6d5da]">
                                {{ $animal->animalType->name ?? 'Hewan' }}
                            </span>
                            <h2 class="text-2xl font-bold text-[#4a1428] mt-2 font-serif">{{ $animal->name }}</h2>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Ras: <span class="font-medium text-gray-700">{{ $animal->breed ?? 'Tidak disebutkan' }}</span> • Usia: <span class="font-medium text-gray-700">{{ $animal->age_description }}</span>
                            </p>
                        </div>
                        <span class="text-2xl" title="{{ $animal->sex === 'male' ? 'Jantan' : 'Betina' }}">
                            {{ $animal->sex === 'male' ? '♂' : '♀' }}
                        </span>
                    </div>

                    <div class="pt-3 border-t border-gray-100 text-sm text-gray-700 leading-relaxed whitespace-pre-line">
                        {{ $animal->description }}
                    </div>

                    <!-- Health & Medical Badges -->
                    <div class="pt-3 border-t border-gray-100 grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-xl bg-gray-50">
                            <span class="text-gray-400 block mb-0.5">Vaksinasi:</span>
                            <span class="font-bold text-gray-800">
                                @if($animal->vaccination_status === 'complete') 💉 Sudah Lengkap
                                @elseif($animal->vaccination_status === 'incomplete') ⏳ Belum Lengkap
                                @else ❓ Belum Diketahui @endif
                            </span>
                        </div>
                        <div class="p-3 rounded-xl bg-gray-50">
                            <span class="text-gray-400 block mb-0.5">Sterilisasi:</span>
                            <span class="font-bold text-gray-800">
                                @if($animal->sterilization_status === 'sterilized') ✂️ Sudah Disteril
                                @elseif($animal->sterilization_status === 'not_sterilized') ❌ Belum Disteril
                                @else ❓ Belum Diketahui @endif
                            </span>
                        </div>
                        <div class="col-span-2 p-3 rounded-xl bg-gray-50">
                            <span class="text-gray-400 block mb-0.5">Kondisi Kesehatan:</span>
                            <span class="font-semibold text-gray-800">{{ $animal->health_condition }}</span>
                        </div>
                    </div>
                </div>

                <!-- Detail Pengumuman Adopsi -->
                @if ($announcement)
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-7 space-y-4">
                        <h3 class="font-bold text-gray-900 text-base font-serif">Informasi Penayangan Iklan</h3>

                        <div class="space-y-3 text-xs sm:text-sm">
                            <div>
                                <span class="text-gray-400 block text-xs">Judul Iklan:</span>
                                <span class="font-bold text-gray-900">{{ $announcement->title }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-xs">Alasan Adopsi:</span>
                                <span class="text-gray-700">{{ $announcement->adoption_reason }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400 block text-xs">Ketentuan &amp; Syarat Calon Adopter:</span>
                                <span class="text-gray-700 whitespace-pre-line">{{ $announcement->adoption_requirements }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3 pt-2">
                                <div>
                                    <span class="text-gray-400 block text-xs">Lokasi:</span>
                                    <span class="font-semibold text-gray-800">{{ $announcement->city }}, {{ $announcement->province }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-400 block text-xs">Batas Waktu Tayang:</span>
                                    <span class="font-semibold text-gray-800">{{ $announcement->expires_at?->format('d M Y') ?? 'Tidak terbatas' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>
