<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <x-cute-animal-svg name="rabbit" size="54" class="shrink-0 af-mbr-float" />
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#631b37]/10 text-[#631b37] border border-[#631b37]/20">
                            Status Adopsi
                        </span>
                        <span class="text-xs text-stone-500">Calon Adopter AnimalFriends</span>
                    </div>
                    <h1 class="text-2xl font-bold text-[#4a1428] mt-1 font-serif">
                        Riwayat Pengajuan Adopsi Saya
                    </h1>
                    <p class="text-sm text-stone-600 mt-0.5">
                        Pantau tahapan pemeriksaan permohonan adopsi yang telah kamu ajukan kepada pemilik hewan dan Petugas.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a
                    href="{{ route('public.announcements.index') }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 text-xs sm:text-sm font-bold text-[#f3c87b] bg-gradient-to-r from-[#631b37] to-[#9d174d] rounded-xl hover:brightness-110 hover:-translate-y-0.5 shadow-sm transition-all"
                >
                    <x-lucide-icon name="search" size="15" />
                    <span>Cari Hewan Lain di Katalog</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4 space-y-6">

        {{-- STATUS FILTER TABS --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-2 flex flex-wrap items-center gap-2 text-xs sm:text-sm font-semibold">
            <a href="{{ route('member.applications.index') }}"
               class="px-4 py-2 rounded-xl transition {{ empty($statusFilter) ? 'bg-[#4a1428] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                Semua Pengajuan
            </a>
            <a href="{{ route('member.applications.index', ['status' => 'pending']) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl transition {{ $statusFilter === 'pending' ? 'bg-amber-600 text-white shadow-sm' : 'text-amber-800 hover:bg-amber-50' }}">
                <x-lucide-icon name="clock" size="14" />
                <span>Menunggu Review</span>
            </a>
            <a href="{{ route('member.applications.index', ['status' => 'in_review']) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl transition {{ $statusFilter === 'in_review' ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-800 hover:bg-blue-50' }}">
                <x-lucide-icon name="search" size="14" />
                <span>Sedang Diperiksa</span>
            </a>
            <a href="{{ route('member.applications.index', ['status' => 'approved']) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl transition {{ $statusFilter === 'approved' ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-800 hover:bg-emerald-50' }}">
                <x-lucide-icon name="check-circle-2" size="14" />
                <span>Disetujui (Koordinasi)</span>
            </a>
            <a href="{{ route('member.applications.index', ['status' => 'completed']) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl transition {{ $statusFilter === 'completed' ? 'bg-purple-700 text-white shadow-sm' : 'text-purple-800 hover:bg-purple-50' }}">
                <x-lucide-icon name="award" size="14" />
                <span>Adopsi Selesai</span>
            </a>
            <a href="{{ route('member.applications.index', ['status' => 'rejected']) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl transition {{ $statusFilter === 'rejected' ? 'bg-rose-700 text-white shadow-sm' : 'text-rose-800 hover:bg-rose-50' }}">
                <x-lucide-icon name="x-circle" size="14" />
                <span>Ditolak</span>
            </a>
            <a href="{{ route('member.applications.index', ['status' => 'cancelled']) }}"
               class="px-4 py-2 rounded-xl transition {{ $statusFilter === 'cancelled' ? 'bg-gray-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                Dibatalkan
            </a>
        </div>

        @if ($applications->isEmpty())
            <div class="bg-[#fffdf9] rounded-3xl border border-[#e6d5da] shadow-sm p-12 text-center max-w-xl mx-auto">
                <div class="flex justify-center mb-3">
                    <x-cute-animal-svg name="rabbit" size="92" class="af-mbr-float" />
                </div>
                <h3 class="text-lg font-bold text-[#4a1428] font-serif">
                    Belum Ada Pengajuan Adopsi
                </h3>
                <p class="text-sm text-gray-500 mt-1 leading-relaxed">
                    @if ($statusFilter)
                        Tidak ada riwayat permohonan dengan status ini. Silakan pilih tab status lain.
                    @else
                        Kamu belum pernah mengajukan permohonan adopsi. Jelajahi katalog dan temukan satwa yang ingin kamu sayangi!
                    @endif
                </p>
                <div class="mt-6 flex items-center justify-center gap-3">
                    @if ($statusFilter)
                        <a href="{{ route('member.applications.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-50 transition">
                            Tampilkan Semua
                        </a>
                    @endif
                    <a href="{{ route('public.announcements.index') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-[#631b37] text-[#f3c87b] rounded-xl text-xs font-semibold hover:bg-[#4a1428] shadow-sm transition">
                        <x-lucide-icon name="search" size="14" />
                        <span>Buka Katalog Hewan</span>
                    </a>
                </div>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($applications as $app)
                    @php
                        $announcement = $app->announcement;
                        $animal = $announcement?->animal;
                        $photo = $animal?->photos->firstWhere('is_primary', true) ?? $animal?->photos->first();
                        $status = $app->status;
                    @endphp

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6 hover:shadow-md transition">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">

                            {{-- KIRI: FOTO & IDENTITAS HEWAN --}}
                            <div class="flex items-start gap-4 min-w-0">
                                <div class="w-20 h-20 rounded-2xl bg-gray-100 overflow-hidden shrink-0 border border-gray-200 shadow-inner">
                                    @if ($photo)
                                        <img src="{{ $photo?->photo_url ?? asset('images/category-dog.jpg') }}" alt="{{ $animal->name ?? 'Hewan' }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-[#631b37]">
                                            <x-cute-animal-svg name="paw-heart" size="34" />
                                        </div>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-semibold text-emerald-800 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100">
                                            {{ $animal->animalType->name ?? 'Hewan' }}
                                        </span>
                                        <span class="text-xs text-gray-400">Pengajuan #{{ $app->id }}</span>
                                    </div>

                                    <h3 class="text-lg font-bold text-gray-900 mt-1 font-serif">
                                        {{ $animal->name ?? 'Hewan' }}
                                        <span class="text-xs font-normal text-gray-500 font-sans">({{ $announcement->title ?? '-' }})</span>
                                    </h3>

                                    <p class="text-xs text-gray-500 mt-0.5">
                                        Pemilik: <span class="font-medium text-gray-700">{{ $animal->user->name ?? '-' }}</span> • Wilayah: <span class="font-medium text-gray-700">{{ $announcement->city ?? '-' }}</span>
                                    </p>

                                    <div class="mt-2 text-xs text-gray-600 line-clamp-1 italic">
                                        "{{ Str::limit($app->reason, 120) }}"
                                    </div>
                                </div>
                            </div>

                            {{-- KANAN: STATUS & TOMBOL TINDAKAN --}}
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3 shrink-0 lg:border-l lg:border-gray-100 lg:pl-6">
                                <div class="text-left sm:text-right">
                                    @if ($status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            <x-lucide-icon name="check-circle-2" size="12" />
                                            <span>Disetujui Petugas</span>
                                        </span>
                                        <p class="text-[11px] text-emerald-700 mt-1 font-semibold">Menunggu Koordinasi Serah Terima</p>
                                    @elseif ($status === 'completed')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                            <x-lucide-icon name="award" size="12" />
                                            <span>Selesai Diadopsi</span>
                                        </span>
                                        <p class="text-[11px] text-purple-700 mt-1 font-semibold">Hewan resmi menjadi milikmu</p>
                                    @elseif ($status === 'pending')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                            <x-lucide-icon name="clock" size="12" />
                                            <span>Menunggu Pemeriksaan</span>
                                        </span>
                                        <p class="text-[11px] text-gray-400 mt-1">Dalam antrean evaluasi Petugas</p>
                                    @elseif ($status === 'in_review')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                            <x-lucide-icon name="search" size="12" />
                                            <span>Sedang Diperiksa</span>
                                        </span>
                                        <p class="text-[11px] text-blue-700 mt-1 font-semibold">Petugas sedang mengevaluasi data</p>
                                    @elseif ($status === 'rejected')
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                            <x-lucide-icon name="x-circle" size="12" />
                                            <span>Tidak Disetujui</span>
                                        </span>
                                        <p class="text-[11px] text-rose-600 mt-1 font-semibold">Kriteria belum terpenuhi</p>
                                    @elseif ($status === 'cancelled')
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700 border border-gray-200">
                                            Dibatalkan
                                        </span>
                                    @endif

                                    <div class="text-[11px] text-gray-400 mt-1">
                                        Diajukan: {{ $app->submitted_at ? $app->submitted_at->format('d M Y, H:i') : $app->created_at->format('d M Y') }}
                                    </div>
                                </div>

                                <div class="flex flex-wrap items-center gap-2">
                                    @if (!in_array($status, ['cancelled', 'rejected'], true) || $app->conversation)
                                        <form method="POST" action="{{ route('conversations.start', $app) }}" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#193027] hover:bg-[#11221b] text-[#f3c87b] rounded-xl text-xs font-bold shadow-xs transition">
                                                <x-lucide-icon name="message-circle" size="13" />
                                                <span>Chat Internal</span>
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('member.applications.show', $app) }}"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#631b37] hover:bg-[#4a1428] text-[#f3c87b] rounded-xl text-xs font-bold shadow-xs transition">
                                        <x-lucide-icon name="eye" size="13" />
                                        <span>{{ $status === 'revision_requested' ? 'Detail & Revisi' : 'Detail Pengajuan' }}</span>
                                    </a>

                                    @if ($status === 'approved' && $app->handover)
                                        <a href="{{ route('handovers.show', $app->handover) }}"
                                           class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold shadow-xs transition">
                                            <x-lucide-icon name="heart-handshake" size="13" />
                                            <span>Serah Terima</span>
                                        </a>
                                    @endif

                                    @if ($announcement)
                                        <a
                                            href="{{ route('public.announcements.show', $announcement->slug) }}"
                                            class="px-3.5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl text-xs font-semibold transition"
                                        >
                                            Lihat Iklan
                                        </a>
                                    @endif

                                    {{-- TOMBOL BATALKAN PENGAJUAN (DENGAN MODAL KONFIRMASI) --}}
                                    @if (in_array($status, ['pending', 'in_review']))
                                        <form id="cancel-app-{{ $app->id }}" method="POST" action="{{ route('member.applications.cancel', $app) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="button"
                                                @click="$dispatch('open-confirm-modal', {
                                                    title: 'Batalkan Pengajuan Adopsi?',
                                                    message: 'Apakah Anda yakin ingin membatalkan permohonan adopsi untuk {{ $animal->name ?? 'hewan ini' }}?',
                                                    confirmText: 'Ya, Batalkan Permohonan',
                                                    confirmType: 'danger',
                                                    targetForm: '#cancel-app-{{ $app->id }}'
                                                })"
                                                class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-semibold transition"
                                            >
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                        </div>

                        {{-- DOKUMEN PENDUKUNG & CATATAN STATUS --}}
                        @if ($app->documents->isNotEmpty() || $app->review_notes)
                            <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                                @if ($app->documents->isNotEmpty())
                                    <div class="flex items-center gap-2 text-gray-500">
                                        <span>📎 Berkas Pendukung:</span>
                                        @foreach ($app->documents as $doc)
                                            <a href="{{ route('member.applications.document', $doc) }}" class="font-semibold text-[#631b37] hover:underline inline-flex items-center gap-1">
                                                <span>{{ $doc->original_name }}</span>
                                                <span class="text-[10px] text-gray-400">({{ $doc->file_size }} KB)</span>
                                            </a>
                                        @endforeach
                                    </div>
                                @endif

                                @if ($app->review_notes)
                                    <div class="text-rose-700 font-medium">
                                        Catatan Petugas: "{{ $app->review_notes }}"
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endforeach

                <div class="p-4">
                    {{ $applications->links() }}
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
