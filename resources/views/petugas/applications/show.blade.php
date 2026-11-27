<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('petugas.applications.index') }}"
                   class="p-2 rounded-xl bg-white border border-stone-200 text-stone-600 hover:text-[#1b4d3e] hover:border-[#1b4d3e] transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#233d32] font-serif">
                        Verifikasi Permohonan Adopsi
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-600 mt-0.5">
                        Pemohon: <strong class="text-stone-800">{{ $application->applicant->name }}</strong> • Satwa: <strong class="text-stone-800">{{ $application->announcement->animal->name }}</strong>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="POST" action="{{ route('conversations.start', $application) }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#0c1b3a] text-[#f3c87b] hover:bg-[#1d3b72] text-xs font-bold shadow-xs transition">
                        <x-lucide-icon name="message-circle" size="13" />
                        <span>Buka Chat Internal</span>
                    </button>
                </form>
                @if ($application->status === 'pending')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                        Status: Baru Diajukan
                    </span>
                @elseif ($application->status === 'in_review')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-900 border border-blue-300">
                        Status: Sedang Ditinjau
                    </span>
                @elseif ($application->status === 'approved')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300">
                        Status: Disetujui
                    </span>
                @elseif ($application->status === 'revision_requested')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                        Status: Perlu Revisi
                    </span>
                @elseif ($application->status === 'rejected')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-900 border border-rose-300">
                        Status: Ditolak
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Kolom Kiri & Tengah: Berkas, Kuesioner Kelayakan & Dokumen Pendukung --}}
                <div class="lg:col-span-2 space-y-6">

                    {{-- Ringkasan Satwa yang Dimohonkan --}}
                    @php
                        $primaryPhoto = $application->announcement->animal->photos->firstWhere('is_primary', true) ?? $application->announcement->animal->photos->first();
                    @endphp
                    <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4">
                        <div class="w-20 h-20 rounded-xl overflow-hidden bg-stone-100 flex-shrink-0 border border-stone-200">
                            @if ($primaryPhoto)
                                <img src="{{ asset('storage/' . $primaryPhoto->photo_path) }}" alt="{{ $application->announcement->animal->name }}" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="space-y-1 flex-1">
                            <span class="text-xs font-semibold text-stone-500 uppercase tracking-wider">Satwa yang Dimohonkan</span>
                            <h3 class="text-lg font-bold text-stone-900">
                                {{ $application->announcement->animal->name }} ({{ $application->announcement->animal->animalType->name ?? '-' }})
                            </h3>
                            <p class="text-xs text-stone-600">
                                Pemilik saat ini: <strong class="text-stone-800">{{ $application->announcement->animal->user->name }}</strong> ({{ $application->announcement->animal->user->phone ?? 'WA tidak ada' }}) • Lokasi: {{ $application->announcement->city }}
                            </p>
                        </div>
                        <a href="{{ route('public.announcements.show', $application->announcement->slug) }}" target="_blank"
                           class="text-xs font-semibold text-[#0c1b3a] hover:underline flex items-center gap-1 self-start sm:self-center">
                            <span>Lihat Pengumuman</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                    </div>

                    {{-- Lembar Jawaban Kuesioner Kelayakan Calon Adopter --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-5">
                        <h3 class="text-base font-bold text-[#233d32] border-b border-stone-100 pb-3 flex items-center gap-2">
                            <x-lucide-icon name="clipboard-list" size="17" />
                            <span>Penilaian Kelayakan Calon Adopter</span>
                        </h3>

                        {{-- 1. Alasan Mengadopsi --}}
                        <div class="space-y-1.5">
                            <h4 class="text-xs font-bold text-stone-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-[#0c1b3a] text-[#f3c87b] flex items-center justify-center text-[10px] font-bold">1</span>
                                Alasan & Motivasi Mengadopsi Satwa Ini
                            </h4>
                            <p class="text-xs sm:text-sm text-stone-700 whitespace-pre-line leading-relaxed bg-stone-50 p-4 rounded-xl border border-stone-100">
                                {{ $application->reason }}
                            </p>
                        </div>

                        {{-- 2. Pengalaman Memelihara --}}
                        <div class="space-y-1.5">
                            <h4 class="text-xs font-bold text-stone-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-[#0c1b3a] text-[#f3c87b] flex items-center justify-center text-[10px] font-bold">2</span>
                                Riwayat & Pengalaman Memelihara Satwa
                            </h4>
                            <p class="text-xs sm:text-sm text-stone-700 whitespace-pre-line leading-relaxed bg-stone-50 p-4 rounded-xl border border-stone-100">
                                {{ $application->experience ?: 'Tidak memiliki pengalaman memelihara hewan sebelumnya / pemula.' }}
                            </p>
                        </div>

                        {{-- 3. Lingkungan & Tempat Tinggal --}}
                        <div class="space-y-1.5">
                            <h4 class="text-xs font-bold text-stone-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-[#0c1b3a] text-[#f3c87b] flex items-center justify-center text-[10px] font-bold">3</span>
                                Kondisi Tempat Tinggal & Lingkungan Rumah
                            </h4>
                            <p class="text-xs sm:text-sm text-stone-700 whitespace-pre-line leading-relaxed bg-stone-50 p-4 rounded-xl border border-stone-100">
                                {{ $application->living_environment ?: 'Keterangan lingkungan tidak diisi.' }}
                            </p>
                        </div>

                        {{-- 4. Rencana Perawatan & Finansial --}}
                        <div class="space-y-1.5">
                            <h4 class="text-xs font-bold text-stone-800 uppercase tracking-wider flex items-center gap-2">
                                <span class="w-5 h-5 rounded-full bg-[#0c1b3a] text-[#f3c87b] flex items-center justify-center text-[10px] font-bold">4</span>
                                Rencana Perawatan, Pakan, dan Kesiapan Biaya Medis
                            </h4>
                            <p class="text-xs sm:text-sm text-stone-700 whitespace-pre-line leading-relaxed bg-stone-50 p-4 rounded-xl border border-stone-100">
                                {{ $application->care_plan ?: 'Keterangan rencana perawatan tidak diisi.' }}
                            </p>
                        </div>
                    </div>

                    {{-- Dokumen Pendukung --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-4">
                        <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                            <h3 class="text-base font-bold text-[#233d32] flex items-center gap-2">
                                <x-lucide-icon name="file-text" size="17" />
                                <span>Berkas & Dokumen Pendukung Adopsi</span>
                                <span class="text-xs font-normal text-stone-500">({{ $application->documents->count() }} file terlampir)</span>
                            </h3>
                        </div>

                        @if ($application->documents->isNotEmpty())
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($application->documents as $doc)
                                    <div class="p-3.5 rounded-xl border border-stone-200 bg-stone-50 flex items-center justify-between hover:bg-stone-100 transition-colors">
                                        <div class="space-y-0.5">
                                            <span class="text-xs font-bold text-stone-800 block">
                                                {{ match($doc->document_type) {
                                                    'ktp' => 'Kartu Tanda Penduduk (KTP)',
                                                    'kk' => 'Kartu Keluarga (KK)',
                                                    'surat_izin' => 'Surat Izin Pemilik Tempat / Keluarga',
                                                    'foto_rumah' => 'Foto Kondisi Tempat Tinggal',
                                                    default => ucfirst(str_replace('_', ' ', $doc->document_type))
                                                } }}
                                            </span>
                                            <span class="text-[11px] text-stone-400">Diunggah: {{ $doc->created_at->format('d/m/Y H:i') }}</span>
                                        </div>
                                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank"
                                           class="px-3 py-1.5 bg-[#0c1b3a] text-white text-xs font-semibold rounded-lg hover:bg-[#1d3b72] transition-all flex items-center gap-1">
                                            <span>Buka</span>
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="py-6 text-center text-xs text-stone-500 bg-stone-50 rounded-xl border border-dashed border-stone-200">
                                Calon adopter belum melampirkan berkas identitas khusus pada pengajuan ini.
                            </div>
                        @endif
                    </div>

                    {{-- Riwayat Perubahan Status / Audit Trail --}}
                    @if ($application->statusHistories->isNotEmpty())
                        <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-4">
                            <h3 class="text-base font-bold text-[#233d32] border-b border-stone-100 pb-3 flex items-center gap-2">
                                <x-lucide-icon name="history" size="17" class="text-[#1d3b72]" />
                                <span>Riwayat Keputusan Petugas</span>
                            </h3>

                            <div class="space-y-3">
                                @foreach ($application->statusHistories as $history)
                                    <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-200/70 text-xs sm:text-sm space-y-1">
                                        <div class="flex items-center justify-between">
                                            <span class="font-bold text-stone-800">{{ $history->changedBy->name ?? 'Petugas' }}</span>
                                            <span class="text-xs text-stone-400">{{ $history->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <span class="font-semibold text-stone-600">Perubahan:</span>
                                            <span class="px-2 py-0.5 rounded text-xs font-semibold bg-stone-200 text-stone-700">{{ $history->old_status ?? 'Awal' }}</span>
                                            <span>➔</span>
                                            <span class="px-2 py-0.5 rounded text-xs font-bold
                                                {{ $history->new_status === 'approved' ? 'bg-emerald-100 text-emerald-800' :
                                                   ($history->new_status === 'revision_requested' ? 'bg-amber-100 text-amber-800' :
                                                   ($history->new_status === 'in_review' ? 'bg-blue-100 text-blue-800' : 'bg-rose-100 text-rose-800')) }}">
                                                {{ ucfirst(str_replace('_', ' ', $history->new_status)) }}
                                            </span>
                                        </div>
                                        @if ($history->notes)
                                            <p class="text-stone-600 italic pt-1">
                                                "{{ $history->notes }}"
                                            </p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                {{-- Kolom Kanan: Profil Pemohon & Panel Keputusan Petugas --}}
                <div class="space-y-6">

                    {{-- Data Kontak Calon Adopter --}}
                    <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-4">
                        <h3 class="text-base font-bold text-[#233d32] border-b border-stone-100 pb-3 flex items-center gap-2">
                            <x-lucide-icon name="user" size="17" class="text-[#1d3b72]" />
                            <span>Profil Calon Adopter</span>
                        </h3>

                        <div class="flex items-center gap-3">
                            <img src="{{ $application->applicant->avatar_url }}" alt="{{ $application->applicant->name }}"
                                 class="w-12 h-12 rounded-full object-cover border border-stone-200">
                            <div>
                                <h4 class="text-sm font-bold text-stone-800">{{ $application->applicant->name }}</h4>
                                <p class="text-xs text-stone-500">{{ $application->applicant->email }}</p>
                            </div>
                        </div>

                        <div class="space-y-2 text-xs text-stone-600 pt-2 border-t border-stone-100">
                            <div class="flex justify-between">
                                <span>No. WhatsApp:</span>
                                <strong class="text-stone-800">{{ $application->applicant->phone ?? 'Belum diisi' }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>Provinsi:</span>
                                <strong class="text-stone-800">{{ $application->applicant->province ?? '-' }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>Kota / Kab:</span>
                                <strong class="text-stone-800">{{ $application->applicant->city ?? '-' }}</strong>
                            </div>
                            <div class="flex justify-between">
                                <span>Alamat Domisili:</span>
                                <strong class="text-stone-800 text-right">{{ $application->applicant->address ?? '-' }}</strong>
                            </div>
                        </div>
                    </div>

                    {{-- Status Serah Terima (Jika Sudah Ada) --}}
                    @if ($application->handover)
                        <div class="bg-white rounded-2xl shadow-sm border border-emerald-200 p-6 space-y-3">
                            <h3 class="text-sm font-bold text-emerald-900 flex items-center gap-2">
                                <x-lucide-icon name="heart-handshake" size="16" class="text-emerald-700" />
                                <span>Status Serah Terima</span>
                            </h3>
                            <p class="text-xs text-stone-600">
                                Permohonan ini telah memiliki berkas serah terima aktif dengan status:
                                <strong class="text-emerald-800">{{ ucfirst(str_replace('_', ' ', $application->handover->status)) }}</strong>.
                            </p>
                            <a href="{{ route('handovers.show', $application->handover) }}"
                               class="w-full inline-flex items-center justify-center gap-2 py-2 px-3 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-semibold rounded-xl transition-all shadow-sm">
                                <span>Lihat Berkas Serah Terima</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    @endif

                    {{-- Panel Keputusan Petugas --}}
                    <div x-data="{ decisionTab: 'approve' }" class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-4">
                        <div class="border-b border-stone-100 pb-3">
                            <h3 class="text-base font-bold text-[#233d32] flex items-center gap-2">
                                <x-lucide-icon name="scale" size="17" class="text-[#1d3b72]" />
                                <span>Tindakan Keputusan Petugas</span>
                            </h3>
                            <p class="text-xs text-stone-500 mt-0.5">Tentukan kelayakan permohonan adopsi calon adopter ini.</p>
                        </div>

                        {{-- Tab Pilihan Tindakan --}}
                        <div class="grid grid-cols-2 gap-1.5 p-1 bg-stone-100 rounded-xl text-xs font-semibold">
                            <button type="button" @click="decisionTab = 'approve'"
                                    :class="decisionTab === 'approve' ? 'bg-white text-emerald-800 shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                    class="py-2 rounded-lg transition-all text-center">
                                Setujui
                            </button>
                            <button type="button" @click="decisionTab = 'in_review'"
                                    :class="decisionTab === 'in_review' ? 'bg-white text-blue-800 shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                    class="py-2 rounded-lg transition-all text-center">
                                Tinjau
                            </button>
                            <button type="button" @click="decisionTab = 'revision'"
                                    :class="decisionTab === 'revision' ? 'bg-white text-amber-800 shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                    class="py-2 rounded-lg transition-all text-center">
                                Minta Revisi
                            </button>
                            <button type="button" @click="decisionTab = 'reject'"
                                    :class="decisionTab === 'reject' ? 'bg-white text-rose-800 shadow-sm' : 'text-stone-600 hover:text-stone-900'"
                                    class="py-2 rounded-lg transition-all text-center">
                                Tolak
                            </button>
                        </div>

                        {{-- Action 1: Setujui Permohonan --}}
                        <div x-show="decisionTab === 'approve'" x-transition class="space-y-4">
                            <div class="p-3 bg-emerald-50 rounded-xl border border-emerald-100 text-xs text-emerald-900 leading-relaxed">
                                Calon adopter dinyatakan <strong>Layak</strong>. Sistem akan menginisiasi proses serah terima satwa antara pemilik dan adopter.
                            </div>

                            <form id="form-approve-app" action="{{ route('petugas.applications.update-status', $application) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="approved">

                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1">Catatan Persetujuan (Opsional)</label>
                                    <textarea name="notes" rows="3" placeholder="Pesan kepada calon adopter terkait jadwal penjemputan satwa..."
                                              class="w-full text-xs rounded-xl border-stone-200 focus:ring-emerald-700 focus:border-emerald-700"></textarea>
                                </div>

                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Setujui Permohonan Adopsi?',
                                            message: 'Calon adopter {{ addslashes($application->applicant->name) }} akan disetujui dan diarahkan ke tahap serah terima satwa.',
                                            confirmText: 'Ya, Setujui Permohonan',
                                            confirmClass: 'bg-[#0c1b3a] hover:bg-[#1d3b72]',
                                            formId: 'form-approve-app'
                                        })"
                                        class="w-full py-2.5 px-4 bg-[#0c1b3a] hover:bg-[#1d3b72] text-white text-xs sm:text-sm font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span>Setujui Permohonan Adopsi</span>
                                </button>
                            </form>
                        </div>

                        {{-- Action 2: Sedang Ditinjau --}}
                        <div x-show="decisionTab === 'in_review'" x-transition class="space-y-4" style="display: none;">
                            <div class="p-3 bg-blue-50 rounded-xl border border-blue-100 text-xs text-blue-900 leading-relaxed">
                                Tandai permohonan dalam proses pemeriksaan mendalam atau verifikasi via wawancara WhatsApp.
                            </div>

                            <form id="form-review-app" action="{{ route('petugas.applications.update-status', $application) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="in_review">

                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1">Catatan Tinjauan (Opsional)</label>
                                    <textarea name="notes" rows="3" placeholder="Catatan proses verifikasi lapangan atau wawancara..."
                                              class="w-full text-xs rounded-xl border-stone-200 focus:ring-blue-700 focus:border-blue-700"></textarea>
                                </div>

                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Tandai Sedang Ditinjau?',
                                            message: 'Status permohonan akan diubah menjadi Sedang Ditinjau.',
                                            confirmText: 'Tandai Ditinjau',
                                            confirmClass: 'bg-blue-600 hover:bg-blue-700',
                                            formId: 'form-review-app'
                                        })"
                                        class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                                    <span>Tandai Sedang Ditinjau</span>
                                </button>
                            </form>
                        </div>

                        {{-- Action 3: Minta Revisi --}}
                        <div x-show="decisionTab === 'revision'" x-transition class="space-y-4" style="display: none;">
                            <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-900 leading-relaxed">
                                Minta calon adopter melengkapi atau mengunggah ulang dokumen KTP/KK/Surat Izin tempat tinggal yang belum sesuai.
                            </div>

                            <form id="form-revision-app" action="{{ route('petugas.applications.update-status', $application) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="revision_requested">

                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1">
                                        Hal yang Wajib Diperbaiki <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea name="notes" required rows="4" placeholder="Jelaskan kekurangan berkas atau informasi yang perlu diperbaiki..."
                                              class="w-full text-xs rounded-xl border-stone-200 focus:ring-amber-600 focus:border-amber-600"></textarea>
                                </div>

                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Kirim Permintaan Revisi?',
                                            message: 'Calon adopter akan menerima pemberitahuan untuk memperbaiki berkas permohonannya.',
                                            confirmText: 'Kirim Permintaan Revisi',
                                            confirmClass: 'bg-amber-600 hover:bg-amber-700',
                                            formId: 'form-revision-app'
                                        })"
                                        class="w-full py-2.5 px-4 bg-amber-600 hover:bg-amber-700 text-white text-xs sm:text-sm font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                                    <span>Kirim Permintaan Revisi</span>
                                </button>
                            </form>
                        </div>

                        {{-- Action 4: Tolak Permohonan --}}
                        <div x-show="decisionTab === 'reject'" x-transition class="space-y-4" style="display: none;">
                            <div class="p-3 bg-rose-50 rounded-xl border border-rose-200 text-xs text-rose-900 leading-relaxed">
                                Tolak permohonan apabila calon adopter tidak memenuhi standar kesejahteraan satwa (animal welfare).
                            </div>

                            <form id="form-reject-app" action="{{ route('petugas.applications.update-status', $application) }}" method="POST" class="space-y-3">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">

                                <div>
                                    <label class="block text-xs font-bold text-stone-700 mb-1">
                                        Alasan Penolakan <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea name="notes" required rows="4" placeholder="Tuliskan alasan penolakan secara jelas dan edukatif..."
                                              class="w-full text-xs rounded-xl border-stone-200 focus:ring-rose-600 focus:border-rose-600"></textarea>
                                </div>

                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Tolak Permohonan Adopsi?',
                                            message: 'Permohonan akan berstatus ditolak dan calon adopter tidak dapat melanjutkan adopsi satwa ini.',
                                            confirmText: 'Ya, Tolak Permohonan',
                                            confirmClass: 'bg-rose-600 hover:bg-rose-700',
                                            formId: 'form-reject-app'
                                        })"
                                        class="w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                                    <span>Tolak Permohonan</span>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
