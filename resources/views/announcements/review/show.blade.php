<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('announcement-reviews.index') }}"
                   class="p-2 rounded-xl bg-white border border-stone-200 text-stone-600 hover:text-[#1b4d3e] hover:border-[#1b4d3e] transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#233d32] font-serif">
                        Pemeriksaan Pengumuman: {{ $announcement->animal->name }}
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-600 mt-0.5">
                        Diposting oleh <strong class="text-stone-800">{{ $announcement->animal->user->name }}</strong> • {{ $announcement->created_at->translatedFormat('d F Y, H:i') }} WIB
                    </p>
                </div>
            </div>

            @php
                $computedUrgency = $announcement->computedUrgencyStatus();
            @endphp
            <div class="flex items-center gap-2">
                @if ($computedUrgency === 'expired')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-gray-600 text-white shadow-sm">
                        <x-lucide-icon name="clock" size="13" />
                        <span>Terlewati</span>
                    </span>
                @elseif ($computedUrgency === 'very_urgent')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-700 text-white shadow-sm">
                        <x-lucide-icon name="alert-octagon" size="13" />
                        <span>Prioritas Sangat Mendesak</span>
                    </span>
                @elseif ($computedUrgency === 'urgent')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-500 text-[#193027] shadow-sm">
                        <x-lucide-icon name="alert-triangle" size="13" />
                        <span>Prioritas Mendesak</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-800 text-emerald-50 shadow-sm">
                        <x-lucide-icon name="check-circle-2" size="13" />
                        <span>Normal</span>
                    </span>
                @endif
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold
                    {{ $announcement->review_status === 'pending' ? 'bg-amber-600 text-white' :
                       ($announcement->review_status === 'approved' ? 'bg-emerald-800 text-white' :
                       ($announcement->review_status === 'revision_requested' ? 'bg-orange-600 text-white' : 'bg-rose-700 text-white')) }}">
                    Status: {{ ucfirst(str_replace('_', ' ', $announcement->review_status)) }}
                </span>
                @if ($announcement->isDeadlineOverdue())
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-600 text-white">
                        Deadline Terlewati
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Kolom Kiri & Tengah: Detail Hewan, Galeri & Cerita Pengumuman --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Galeri Foto Hewan --}}
                    <div class="rounded-2xl bg-gradient-to-br from-[#0c1b3a] to-[#1d3b72] af-shimmer-card text-white border border-sky-400/25 p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-white/10 pb-3">
                            <h3 class="text-base font-bold text-[#f3c87b] flex items-center gap-2 font-serif">
                                <x-lucide-icon name="camera" size="18" />
                                <span>Galeri Satwa</span>
                                <span class="text-xs font-sans font-normal text-stone-300">({{ $announcement->animal->photos->count() }} foto terlampir)</span>
                            </h3>
                            <span class="text-xs text-stone-300">Klik foto untuk melihat ukuran penuh</span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                            @forelse ($announcement->animal->photos as $photo)
                                <a href="{{ $photo->photo_url }}" target="_blank"
                                   class="group relative aspect-square rounded-xl overflow-hidden bg-stone-100 border border-stone-200 block">
                                    <img src="{{ $photo->photo_url }}" alt="{{ $announcement->animal->name }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    @if ($photo->is_primary)
                                        <span class="absolute top-2 left-2 px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#1b4d3e] text-white shadow">
                                            Foto Utama
                                        </span>
                                    @endif
                                    <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </div>
                                </a>
                            @empty
                                <div class="col-span-full py-8 text-center text-stone-400 text-xs">
                                    Tidak ada foto yang diunggah.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Informasi Biometrik & Spesifikasi Hewan --}}
                    <div class="af-warm-card rounded-2xl border p-6 space-y-4">
                        <h3 class="text-base font-bold text-[#233d32] border-b border-stone-100 pb-3 flex items-center gap-2">
                            <x-lucide-icon name="paw-print" size="17" />
                            <span>Data Karakteristik Satwa</span>
                        </h3>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-100">
                                <span class="text-[11px] font-medium text-stone-500 uppercase tracking-wider block">Kategori</span>
                                <span class="text-sm font-bold text-stone-800">{{ $announcement->animal->animalType->animalCategory->name ?? '-' }}</span>
                            </div>
                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-100">
                                <span class="text-[11px] font-medium text-stone-500 uppercase tracking-wider block">Jenis / Ras</span>
                                <span class="text-sm font-bold text-stone-800">
                                    {{ ($announcement->animal->animalType->name ?? null) === 'Lainnya' && !empty($announcement->animal->breed) ? $announcement->animal->breed : ($announcement->animal->animalType->name ?? '-') }}
                                </span>
                                @if (($announcement->animal->animalType->name ?? null) === 'Lainnya' && !empty($announcement->animal->breed))
                                    <span class="text-[11px] text-amber-700 font-medium block mt-0.5">Jenis kustom (Lainnya)</span>
                                @elseif (!empty($announcement->animal->breed))
                                    <span class="text-xs text-stone-500 block mt-0.5">{{ $announcement->animal->breed }}</span>
                                @endif
                            </div>
                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-100">
                                <span class="text-[11px] font-medium text-stone-500 uppercase tracking-wider block">Kelamin</span>
                                <span class="text-sm font-bold text-stone-800">
                                    {{ $announcement->animal->sex === 'male' ? 'Jantan ♂' : ($announcement->animal->sex === 'female' ? 'Betina ♀' : 'Belum Diketahui') }}
                                </span>
                            </div>
                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-100">
                                <span class="text-[11px] font-medium text-stone-500 uppercase tracking-wider block">Estimasi Usia</span>
                                <span class="text-sm font-bold text-stone-800">{{ $announcement->animal->age_description ?? '-' }}</span>
                            </div>
                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-100">
                                <span class="text-[11px] font-medium text-stone-500 uppercase tracking-wider block">Vaksinasi</span>
                                <span class="text-sm font-bold text-stone-800">{{ $announcement->animal->vaccination_status ?? 'Belum divaksin' }}</span>
                            </div>
                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-100">
                                <span class="text-[11px] font-medium text-stone-500 uppercase tracking-wider block">Sterilisasi</span>
                                <span class="text-sm font-bold text-stone-800">{{ $announcement->animal->sterilization_status ?? 'Belum' }}</span>
                            </div>
                            <div class="p-3 bg-stone-50 rounded-xl border border-stone-100 col-span-2">
                                <span class="text-[11px] font-medium text-stone-500 uppercase tracking-wider block">Tanggal Lahir</span>
                                <span class="text-sm font-bold text-stone-800">{{ $announcement->animal->birth_date ? $announcement->animal->birth_date->translatedFormat('d F Y') : 'Perkiraan / Tidak diketahui' }}</span>
                            </div>
                        </div>

                        {{-- Kondisi Kesehatan & Kebutuhan Khusus --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            <div class="p-4 rounded-xl bg-emerald-50/50 border border-emerald-100">
                                <h4 class="text-xs font-bold text-emerald-900 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Kondisi Kesehatan
                                </h4>
                                <p class="text-xs sm:text-sm text-stone-700 whitespace-pre-line leading-relaxed">
                                    {{ $announcement->animal->health_condition ?: 'Kondisi sehat dan tidak ada keluhan penyakit terpantau.' }}
                                </p>
                            </div>

                            <div class="p-4 rounded-xl bg-amber-50/50 border border-amber-100">
                                <h4 class="text-xs font-bold text-amber-900 uppercase tracking-wider mb-1 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                    Kebutuhan Khusus
                                </h4>
                                <p class="text-xs sm:text-sm text-stone-700 whitespace-pre-line leading-relaxed">
                                    {{ $announcement->animal->special_needs ?: 'Tidak ada kebutuhan khusus.' }}
                                </p>
                            </div>
                        </div>

                        {{-- Deskripsi Karakter --}}
                        <div class="pt-2">
                            <h4 class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-1">Kepribadian & Perilaku Satwa</h4>
                            <p class="text-xs sm:text-sm text-stone-700 whitespace-pre-line bg-stone-50 p-4 rounded-xl border border-stone-100 leading-relaxed">
                                {{ $announcement->animal->description ?: 'Tidak ada deskripsi tambahan.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Detail Pengumuman & Persyaratan --}}
                    <div class="af-warm-card rounded-2xl border p-6 space-y-4">
                        <h3 class="text-base font-bold text-[#233d32] border-b border-stone-100 pb-3 flex items-center gap-2">
                            <x-lucide-icon name="file-text" size="17" />
                            <span>Narasi & Persyaratan Adopsi</span>
                        </h3>

                        <div class="space-y-4 text-xs sm:text-sm text-stone-700">
                            <div>
                                <h4 class="font-bold text-stone-800 mb-1">Cerita Latar Belakang</h4>
                                <p class="whitespace-pre-line leading-relaxed bg-stone-50/70 p-4 rounded-xl border border-stone-100">
                                    {{ $announcement->story ?: '-' }}
                                </p>
                            </div>

                            <div>
                                <h4 class="font-bold text-stone-800 mb-1">Alasan Mencari Adopter Baru</h4>
                                <p class="whitespace-pre-line leading-relaxed bg-stone-50/70 p-4 rounded-xl border border-stone-100">
                                    {{ $announcement->adoption_reason ?: '-' }}
                                </p>
                            </div>

                            <div>
                                <h4 class="font-bold text-stone-800 mb-1">Syarat & Kriteria Adopter yang Diharapkan</h4>
                                <p class="whitespace-pre-line leading-relaxed bg-stone-50/70 p-4 rounded-xl border border-stone-100">
                                    {{ $announcement->adoption_requirements ?: '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Riwayat Keputusan / Log Pemeriksaan Sebelumnya --}}
                    @if ($announcement->reviews->isNotEmpty())
                        <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-4">
                            <h3 class="text-base font-bold text-[#233d32] border-b border-stone-100 pb-3 flex items-center gap-2">
                                <x-lucide-icon name="history" size="17" class="text-[#1d3b72]" />
                                <span>Riwayat Keputusan Pemeriksa</span>
                            </h3>

                            <div class="space-y-3">
                                @foreach ($announcement->reviews as $review)
                                    <div class="p-4 rounded-xl bg-stone-50 border border-stone-200/70 text-xs sm:text-sm space-y-1">
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold text-stone-800">{{ $review->reviewer->name ?? 'Petugas' }}</span>
                                            <span class="text-xs text-stone-400">{{ $review->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-stone-600">Keputusan:</span>
                                            <span class="px-2 py-0.5 rounded text-xs font-bold
                                                {{ $review->decision === 'approved' ? 'bg-emerald-100 text-emerald-800' :
                                                   ($review->decision === 'revision_requested' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                                {{ ucfirst(str_replace('_', ' ', $review->decision)) }}
                                            </span>
                                        </div>
                                        <p class="text-stone-600 italic whitespace-pre-line pt-1">
                                            "{{ $review->notes }}"
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                {{-- Kolom Kanan: Profil Pemilik, Kelola Pengumuman & Panel Keputusan Petugas --}}
                <div class="space-y-6">

                    @if (session('success'))
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800 space-y-1">
                            @foreach ($errors->all() as $err)
                                <p>• {{ $err }}</p>
                            @endforeach
                        </div>
                    @endif

                    {{-- Profil Pemilik Hewan --}}
                    <div class="bg-white rounded-2xl shadow-sm border-l-4 border border-stone-200/80 p-6 space-y-4" style="border-left-color:#1d3b72;">
                        <h3 class="text-base font-bold text-[#0c1b3a] border-b border-stone-100 pb-3 flex items-center gap-2">
                            <x-lucide-icon name="user" size="17" class="text-[#1d3b72]" />
                            <span>Profil Pemilik Satwa</span>
                        </h3>

                        <div class="flex items-center gap-3">
                            <img src="{{ $announcement->animal->user->avatar_url }}" alt="{{ $announcement->animal->user->name }}"
                                 class="w-12 h-12 rounded-full object-cover border border-stone-200">
                            <div>
                                <h4 class="text-sm font-bold text-stone-800">{{ $announcement->animal->user->name }}</h4>
                                <p class="text-xs text-stone-500">{{ $announcement->animal->user->email }}</p>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs text-stone-600 pt-2 border-t border-stone-100">
                            <div class="flex justify-between">
                                <span>No. WhatsApp:</span>
                                <strong class="text-stone-800">{{ $announcement->animal->user->phone ?? 'Belum diisi' }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>Kota / Wilayah:</span>
                                <strong class="text-stone-800">{{ $announcement->city }}, {{ $announcement->province }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>Kecamatan:</span>
                                <strong class="text-stone-800">{{ $announcement->district ?? '-' }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>Alamat Domisili:</span>
                                <strong class="text-stone-800 text-right">{{ $announcement->animal->user->address ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Panel Keputusan Pemeriksaan (Alpine.js State) --}}
                    <div x-data="{ decisionTab: 'approve' }" class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-4">
                        <div class="border-b border-stone-100 pb-3">
                            <h3 class="text-base font-bold text-[#0c1b3a] flex items-center gap-2">
                                <x-lucide-icon name="scale" size="17" class="text-[#1d3b72]" />
                                <span>Tindakan Pemeriksa</span>
                            </h3>
                            <p class="text-xs text-stone-500 mt-0.5">Pilih keputusan verifikasi untuk pengumuman ini.</p>
                        </div>

                        {{-- Tab Pilihan Tindakan --}}
                        <div class="grid grid-cols-3 gap-1.5 p-1 bg-stone-100 rounded-xl text-xs font-semibold">
                            <button type="button" @click="decisionTab = 'approve'"
                                    :class="decisionTab === 'approve' ? 'bg-white text-emerald-800 shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                    class="py-2 rounded-lg transition-all text-center">
                                Setujui
                            </button>
                            <button type="button" @click="decisionTab = 'revision'"
                                    :class="decisionTab === 'revision' ? 'bg-white text-amber-800 shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                    class="py-2 rounded-lg transition-all text-center">
                                Revisi
                            </button>
                            <button type="button" @click="decisionTab = 'reject'"
                                    :class="decisionTab === 'reject' ? 'bg-white text-rose-800 shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                    class="py-2 rounded-lg transition-all text-center">
                                Tolak
                            </button>
                        </div>

                        {{-- Form 1: Setujui & Publikasikan --}}
                        <div x-show="decisionTab === 'approve'" x-transition class="space-y-4">
                            <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-100 text-xs text-emerald-900 leading-relaxed">
                                Pengumuman akan langsung berstatus <strong>Diterbitkan</strong> dan dapat dilihat oleh calon adopter di katalog publik.
                            </div>

                            <form id="form-approve" action="{{ route('announcement-reviews.approve', $announcement) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1">Catatan Persetujuan (Opsional)</label>
                                    <textarea name="notes" rows="3" placeholder="Informasi tambahan atau rekomendasi perawatan untuk pemilik..."
                                              class="w-full text-xs rounded-xl border-stone-200 focus:ring-emerald-700 focus:border-emerald-700"></textarea>
                                </div>

                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Setujui Pengumuman Adopsi?',
                                            message: 'Pengumuman untuk {{ addslashes($announcement->animal->name) }} akan langsung tayang di katalog publik AnimalFriends.',
                                            confirmText: 'Ya, Setujui & Terbitkan',
                                            confirmType: 'primary',
                                            targetForm: '#form-approve'
                                        })"
                                        class="w-full py-2.5 px-4 bg-[#1b4d3e] hover:bg-[#143d31] text-white text-xs sm:text-sm font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span>Setujui & Publikasikan</span>
                                </button>
                            </form>
                        </div>

                        {{-- Form 2: Minta Perbaikan --}}
                        <div x-show="decisionTab === 'revision'" x-transition class="space-y-4" style="display: none;">
                            <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-900 leading-relaxed">
                                Pengumuman akan berstatus <strong>Perlu Perbaikan</strong>. Pemilik akan menerima notifikasi dan dapat memperbarui data tanpa menghapus pengumuman.
                            </div>

                            <form id="form-revision" action="{{ route('announcement-reviews.request-revision', $announcement) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1">
                                        Hal yang Wajib Diperbaiki <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea name="notes" required minlength="5" rows="4" placeholder="Contoh: Foto hewan kurang jelas, mohon lampirkan bukti kartu vaksinasi terbaru..."
                                              class="w-full text-xs rounded-xl border-stone-200 focus:ring-amber-600 focus:border-amber-600"></textarea>
                                </div>

                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Kirim Permintaan Perbaikan?',
                                            message: 'Pemilik satwa akan diminta memperbarui informasi pengumuman ini sesuai catatan yang Anda tulis.',
                                            confirmText: 'Kirim Permintaan Revisi',
                                            confirmType: 'warning',
                                            targetForm: '#form-revision'
                                        })"
                                        class="w-full py-2.5 px-4 bg-amber-600 hover:bg-amber-700 text-white text-xs sm:text-sm font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <span>Kirim Catatan Perbaikan</span>
                                </button>
                            </form>
                        </div>

                        {{-- Form 3: Tolak Pengumuman --}}
                        <div x-show="decisionTab === 'reject'" x-transition class="space-y-4" style="display: none;">
                            <div class="p-3 bg-rose-50 rounded-xl border border-rose-200 text-xs text-rose-900 leading-relaxed">
                                Pengumuman akan <strong>Ditolak Permanen</strong> jika melanggar ketentuan hukum, merupakan satwa dilindungi tanpa izin, atau indikasi komersialisasi hewan.
                            </div>

                            <form id="form-reject" action="{{ route('announcement-reviews.reject', $announcement) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1">
                                        Alasan Penolakan <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea name="notes" required minlength="5" rows="4" placeholder="Jelaskan alasan penolakan secara spesifik dan edukatif..."
                                              class="w-full text-xs rounded-xl border-stone-200 focus:ring-rose-600 focus:border-rose-600"></textarea>
                                </div>

                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Konfirmasi Penolakan Pengumuman',
                                            message: 'Tindakan ini akan menolak pengumuman dan menghentikan proses adopsi untuk pengajuan ini. Lanjutkan?',
                                            confirmText: 'Ya, Tolak Pengumuman',
                                            confirmType: 'danger',
                                            targetForm: '#form-reject'
                                        })"
                                        class="w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    <span>Tolak Pengumuman</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    @include('announcements.partials.manage-deadline-urgency', ['announcement' => $announcement])

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
