<x-app-layout>
    @php
        $isSuperAdmin = auth()->user()->hasRole('Super Admin');
        $routePrefix = $isSuperAdmin ? 'super-admin' : 'petugas';
        $animal = $announcement->animal;
        $urgency = $announcement->urgency_level;
        $urgencyLabel = match ($urgency) {
            'very_urgent' => 'Sangat Mendesak',
            'urgent' => 'Mendesak',
            default => 'Normal',
        };
        $urgencyBadgeClass = match ($urgency) {
            'very_urgent' => 'bg-rose-700 text-white border border-rose-400/40',
            'urgent' => 'bg-amber-500 text-[#193027] border border-amber-300',
            default => 'bg-emerald-800 text-emerald-50 border border-emerald-400/30',
        };
        $pubLabel = match ($announcement->publication_status) {
            'published' => 'Published',
            'unpublished' => 'Nonaktif (Unpublished)',
            'waiting_handover' => 'Menunggu Penyerahan',
            'adopted' => 'Sudah Diadopsi',
            default => ucfirst(str_replace('_', ' ', $announcement->publication_status)),
        };
        $pubBadgeClass = match ($announcement->publication_status) {
            'published' => 'bg-emerald-700 text-white',
            'adopted' => 'bg-[#311b47] text-[#f3c87b]',
            'waiting_handover' => 'bg-amber-600 text-white',
            default => 'bg-stone-600 text-stone-100',
        };
        $daysLeft = $announcement->daysUntilDeadlineWib();
    @endphp

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route($routePrefix . '.announcements.index') }}"
                   class="p-2.5 rounded-xl bg-[#193027] text-[#f3c87b] hover:bg-[#11221b] shadow-sm transition">
                    <x-lucide-icon name="arrow-left" size="18" />
                </a>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-[11px] font-bold uppercase tracking-widest text-[#8c6422]">Detail Pengumuman Adopsi</span>
                        <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $urgencyBadgeClass }}">
                            {{ $urgencyLabel }}
                        </span>
                        <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $pubBadgeClass }}">
                            {{ $pubLabel }}
                        </span>
                        @if ($announcement->isDeadlineOverdue())
                            <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-600 text-white">
                                Deadline Terlewati
                            </span>
                        @endif
                    </div>
                    <h1 class="text-2xl font-bold text-[#193027] font-serif mt-0.5">{{ $animal->name ?? $announcement->title }}</h1>
                </div>
            </div>
            @if (in_array($announcement->publication_status, ['published', 'adopted']) && $announcement->review_status === 'approved')
                <a href="{{ route('public.announcements.show', $announcement->slug) }}" target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#162447] text-[#f3c87b] hover:bg-[#0f1933] af-glow-navy transition">
                    <x-lucide-icon name="external-link" size="15" />
                    <span>Lihat Halaman Publik</span>
                </a>
            @endif
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800 space-y-1">
            @foreach ($errors->all() as $err)
                <p>• {{ $err }}</p>
            @endforeach
        </div>
    @endif

    <style>
        @media (min-width: 1024px) {
            .af-sa-detail-grid {
                align-items: start;
            }
            .af-sa-detail-left {
                position: sticky;
                top: 5.5rem;
                max-height: calc(100vh - 7rem);
                overflow-y: auto;
                padding-right: 0.25rem;
            }
        }
    </style>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 af-sa-detail-grid">
        {{-- Left Column: Galeri, Identitas Satwa, & Permohonan --}}
        <div class="lg:col-span-2 space-y-6 af-sa-detail-left af-chat-scroll">

            {{-- Galeri Foto Satwa (Dark Luxury Frame) --}}
            <div class="rounded-2xl bg-gradient-to-br from-[#1f2428] to-[#2c3338] af-glow-amber af-shimmer-card text-white border border-[#f3c87b]/25 p-5 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-base font-bold text-[#f3c87b] font-serif flex items-center gap-2">
                        <x-lucide-icon name="camera" size="18" />
                        <span>Galeri Foto Satwa ({{ $animal?->photos?->count() ?? 0 }})</span>
                    </h2>
                    <span class="text-xs text-stone-300">Klik foto untuk ukuran penuh</span>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                    @forelse ($animal->photos ?? [] as $photo)
                        <a href="{{ $photo->photo_url }}" target="_blank"
                           class="group relative rounded-2xl overflow-hidden border-2 border-white/15 hover:border-[#f3c87b] aspect-square block shadow-md transition">
                            <img src="{{ $photo->photo_url }}" alt="Foto {{ $animal->name ?? 'satwa' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            @if ($photo->is_primary)
                                <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#193027] text-[#f3c87b] border border-[#f3c87b]/40 shadow">Foto Utama</span>
                            @endif
                        </a>
                    @empty
                        <p class="text-xs text-stone-300 col-span-full py-8 text-center">Tidak ada foto terunggah.</p>
                    @endforelse
                </div>
            </div>

            {{-- Informasi Lengkap Satwa --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-[#193027] to-[#234739] text-white flex items-center justify-between">
                    <h2 class="text-base font-bold font-serif flex items-center gap-2">
                        <x-lucide-icon name="paw-print" size="18" class="text-[#f3c87b]" />
                        <span>Identitas &amp; Spesifikasi Satwa</span>
                    </h2>
                    <span class="text-xs text-emerald-100/80">{{ $animal->animalType->animalCategory->name ?? '-' }} • {{ $animal->animalType->name ?? '-' }}</span>
                </div>

                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5 text-xs">
                        <div class="p-3.5 rounded-xl bg-[#f3ecde] border border-[#dfd4be]">
                            <span class="text-stone-600 font-semibold block">Kategori</span>
                            <strong class="text-[#193027] text-sm mt-0.5 block">{{ $animal->animalType->animalCategory->name ?? '-' }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#f3ecde] border border-[#dfd4be]">
                            <span class="text-stone-600 font-semibold block">Jenis Satwa</span>
                            <strong class="text-[#193027] text-sm mt-0.5 block">{{ $animal->animalType->name ?? '-' }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#f3ecde] border border-[#dfd4be]">
                            <span class="text-stone-600 font-semibold block">Ras</span>
                            <strong class="text-[#193027] text-sm mt-0.5 block">{{ $animal->breed ?? '-' }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#f3ecde] border border-[#dfd4be]">
                            <span class="text-stone-600 font-semibold block">Jenis Kelamin</span>
                            <strong class="text-[#193027] text-sm mt-0.5 block">{{ ($animal->sex ?? $animal->gender) === 'male' ? 'Jantan' : 'Betina' }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#f3ecde] border border-[#dfd4be]">
                            <span class="text-stone-600 font-semibold block">Usia</span>
                            <strong class="text-[#193027] text-sm mt-0.5 block">{{ $animal->age_description ?? $animal->age_text ?? '-' }}</strong>
                        </div>
                        <div class="p-3.5 rounded-xl bg-[#f3ecde] border border-[#dfd4be]">
                            <span class="text-stone-600 font-semibold block">Lokasi</span>
                            <strong class="text-[#193027] text-sm mt-0.5 block">{{ $announcement->city }}, {{ $announcement->province }}</strong>
                        </div>
                    </div>

                    {{-- Kesehatan & Kebutuhan Khusus --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-4 rounded-xl bg-gradient-to-br from-[#133b42] to-[#1c545e] text-white">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-200 flex items-center gap-1.5">
                                <x-lucide-icon name="heart-pulse" size="14" />
                                Kondisi Kesehatan &amp; Vaksin
                            </span>
                            <p class="mt-2 font-semibold text-white">Kesehatan: {{ $animal->health_condition ?? $animal->health_status ?? '-' }}</p>
                            <p class="mt-1 text-teal-100/90">Vaksinasi: {{ $animal->vaccination_status ?? '-' }} • Steril: {{ ($animal->sterilization_status ?? null) ?: ($animal->is_sterilized ? 'Sudah' : 'Belum') }}</p>
                        </div>

                        <div class="p-4 rounded-xl bg-gradient-to-br from-[#4d3312] to-[#6b4819] text-white">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[#f3c87b] flex items-center gap-1.5">
                                <x-lucide-icon name="alert-circle" size="14" />
                                Kebutuhan Khusus
                            </span>
                            <p class="mt-2 text-amber-50 leading-relaxed">
                                {{ $animal->special_needs ?: 'Tidak ada kebutuhan khusus yang tercatat.' }}
                            </p>
                        </div>
                    </div>

                    <div class="p-4 rounded-xl bg-[#f3ecde] border border-[#dfd4be] text-xs space-y-2.5">
                        <div>
                            <span class="font-bold text-[#193027] uppercase tracking-wider text-[11px]">Judul Pengumuman</span>
                            <p class="text-sm font-bold text-[#1e2d26] mt-0.5">{{ $announcement->title }}</p>
                        </div>
                        <div>
                            <span class="font-bold text-[#193027] uppercase tracking-wider text-[11px]">Alasan Adopsi</span>
                            <p class="text-stone-700 mt-0.5 leading-relaxed">{{ $announcement->adoption_reason ?? '-' }}</p>
                        </div>
                        <div>
                            <span class="font-bold text-[#193027] uppercase tracking-wider text-[11px]">Cerita / Deskripsi</span>
                            <p class="text-stone-700 mt-0.5 leading-relaxed whitespace-pre-line">{{ $announcement->story ?? $animal->description ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Daftar Permohonan Masuk --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-[#311b47] to-[#472866] text-white flex items-center justify-between">
                    <h2 class="text-base font-bold font-serif flex items-center gap-2">
                        <x-lucide-icon name="clipboard-list" size="18" class="text-[#f3c87b]" />
                        <span>Permohonan Adopsi Masuk ({{ $announcement->applications->count() }})</span>
                    </h2>
                </div>
                <div class="divide-y divide-[#e6dcc8] text-xs p-5">
                    @forelse ($announcement->applications as $app)
                        <div class="py-3 flex items-center justify-between gap-3">
                            <div>
                                <p class="font-bold text-sm text-[#193027]">{{ $app->applicant->name ?? '-' }}</p>
                                <p class="text-stone-600 mt-0.5">Diajukan {{ $app->created_at->format('d M Y') }} • Status: <strong>{{ ucfirst(str_replace('_', ' ', $app->status)) }}</strong></p>
                            </div>
                            <a href="{{ route('petugas.applications.show', $app) }}" class="px-3.5 py-2 rounded-xl bg-[#193027] text-[#f3c87b] font-bold hover:bg-[#11221b] transition">Periksa</a>
                        </div>
                    @empty
                        <p class="text-xs text-stone-600 py-4 text-center">Belum ada permohonan adopsi untuk satwa ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Kendali Status Super Admin --}}
        <div class="space-y-6">
            <div class="rounded-2xl bg-gradient-to-br from-[#162447] to-[#1f3466] af-glow-navy af-shimmer-card text-white border border-sky-400/25 p-5 space-y-4">
                <h2 class="text-base font-bold text-[#f3c87b] font-serif flex items-center gap-2">
                    <x-lucide-icon name="sliders-horizontal" size="17" />
                    <span>Kendali Status {{ $isSuperAdmin ? 'Super Admin' : 'Petugas' }}</span>
                </h2>

                <div class="p-3.5 rounded-xl bg-black/25 border border-white/10 text-xs space-y-2">
                    <div class="flex justify-between"><span class="text-sky-200/80">Status Review:</span><strong class="text-[#f3c87b]">{{ ucfirst(str_replace('_', ' ', $announcement->review_status)) }}</strong></div>
                    <div class="flex justify-between"><span class="text-sky-200/80">Status Publikasi:</span><strong class="text-white">{{ $pubLabel }}</strong></div>
                    <div class="flex justify-between">
                        <span class="text-sky-200/80">Deadline:</span>
                        <strong class="{{ $daysLeft !== null && $daysLeft < 0 ? 'text-rose-300' : ($daysLeft !== null && $daysLeft <= 5 ? 'text-[#f3c87b]' : 'text-white') }}">
                            {{ $announcement->expires_at ? $announcement->expires_at->timezone('Asia/Jakarta')->format('d M Y H:i') . ' WIB' : '-' }}
                        </strong>
                    </div>
                </div>

                <form method="POST" action="{{ route($routePrefix . '.announcements.update-status', $announcement) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label class="block text-xs font-bold text-sky-100 mb-1">Ubah Status / Tindakan</label>
                        <select name="action_type" class="w-full text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                            <option value="approve">Setujui &amp; Terbitkan ke Publik</option>
                            <option value="in_review">Tandai Sedang Diperiksa</option>
                            <option value="request_revision">Minta Perbaikan (Wajib Catatan)</option>
                            <option value="reject">Tolak Pengumuman (Wajib Alasan)</option>
                            <option value="waiting_handover">Tandai Menunggu Penyerahan</option>
                            <option value="adopted">Tandai Selesai / Sudah Diadopsi</option>
                            <option value="unpublish">Sembunyikan Sementara (Unpublish)</option>
                            <option value="republish">Tayangkan Kembali</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-sky-100 mb-1">Catatan / Alasan (Wajib untuk Revisi/Tolak)</label>
                        <textarea name="notes" rows="3" placeholder="Tuliskan catatan pemeriksaan atau alasan..."
                                  class="w-full text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder-sky-200/60 focus:border-[#f3c87b] focus:ring-[#f3c87b]"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#e7b863] af-glow-gold-btn transition">
                        Simpan Perubahan Status
                    </button>
                </form>
            </div>

            @include('announcements.partials.manage-deadline-urgency', ['announcement' => $announcement])

            {{-- Pemilik Satwa --}}
            <div class="rounded-2xl bg-gradient-to-br from-[#4a1525] to-[#681e34] af-glow-burgundy text-white border border-rose-400/25 p-5 space-y-2 text-xs">
                <h3 class="text-sm font-bold text-[#f3c87b] font-serif flex items-center gap-2">
                    <x-lucide-icon name="user" size="16" />
                    <span>Pemilik / Penyelamat</span>
                </h3>
                <p class="font-bold text-sm text-white">{{ $animal->user->name ?? '-' }}</p>
                <p class="text-rose-100/85">{{ $animal->user->email ?? '-' }}</p>
                <p class="text-rose-100/85">{{ $animal->user->phone ?? '-' }}</p>
            </div>

            {{-- Riwayat Pemeriksaan --}}
            <div class="af-warm-card rounded-2xl border p-5">
                <h3 class="text-sm font-bold text-[#193027] font-serif mb-3 flex items-center gap-2">
                    <x-lucide-icon name="history" size="16" />
                    <span>Riwayat Pemeriksaan</span>
                </h3>
                <div class="space-y-3 text-xs">
                    @forelse ($announcement->reviews->sortByDesc('created_at') as $rev)
                        <div class="p-3 rounded-xl bg-[#f3ecde] border border-[#dfd4be]">
                            <div class="flex justify-between font-bold text-[#193027]">
                                <span>{{ $rev->reviewer->name ?? 'Petugas' }}</span>
                                <span class="text-stone-600">{{ $rev->created_at->format('d M Y') }}</span>
                            </div>
                            <p class="text-emerald-800 font-bold mt-0.5">{{ ucfirst(str_replace('_', ' ', $rev->decision)) }}</p>
                            @if ($rev->notes)
                                <p class="text-stone-700 mt-1">{{ $rev->notes }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-stone-600 text-center py-3">Belum ada riwayat pemeriksaan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
