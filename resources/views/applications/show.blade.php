<x-app-layout>
    @php
        $announcement = $application->announcement;
        $animal = $announcement?->animal;
        $photo = $animal?->photos->firstWhere('is_primary', true) ?? $animal?->photos->first();

        $statusLabels = [
            'pending' => ['Menunggu Pemeriksaan', 'bg-amber-100 text-amber-800 border-amber-200'],
            'in_review' => ['Sedang Diperiksa', 'bg-sky-100 text-sky-800 border-sky-200'],
            'revision_requested' => ['Membutuhkan Revisi', 'bg-orange-100 text-orange-800 border-orange-200'],
            'approved' => ['Disetujui (Koordinasi Serah Terima)', 'bg-emerald-100 text-emerald-800 border-emerald-200'],
            'completed' => ['Adopsi Selesai', 'bg-purple-100 text-purple-800 border-purple-200'],
            'rejected' => ['Ditolak', 'bg-rose-100 text-rose-800 border-rose-200'],
            'cancelled' => ['Dibatalkan', 'bg-stone-100 text-stone-700 border-stone-200'],
        ];
        $badge = $statusLabels[$application->status] ?? [$application->status, 'bg-stone-100 text-stone-700 border-stone-200'];
    @endphp

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('member.applications.index') }}"
                   class="p-2 rounded-xl bg-white border border-[#e6d5da] text-[#631b37] hover:bg-rose-50 transition shadow-xs">
                    <x-lucide-icon name="arrow-left" size="18" />
                </a>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#9d174d]">Detail Pengajuan Adopsi #{{ $application->id }}</span>
                    <h1 class="text-2xl font-bold text-[#4a1428] font-serif mt-0.5">{{ $animal->name ?? 'Hewan Adopsi' }}</h1>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $badge[1] }}">
                {{ $badge[0] }}
            </span>
        </div>
    </x-slot>

    <div class="max-w-5xl space-y-6">

        {{-- REVISION ALERT & FORM --}}
        @if ($application->status === 'revision_requested')
            <div class="rounded-2xl bg-gradient-to-r from-[#7c2d12] to-[#9a3412] text-white p-5 shadow-md border border-amber-300/35">
                <div class="flex items-start gap-3">
                    <x-lucide-icon name="alert-triangle" size="22" class="text-[#f3c87b] shrink-0 mt-0.5" />
                    <div>
                        <h3 class="font-bold text-base font-serif text-[#f3c87b]">Pengajuan Anda Membutuhkan Perbaikan (Revisi)</h3>
                        <p class="text-xs text-amber-100 mt-1 leading-relaxed">
                            Catatan Petugas: <strong>{{ $application->review_notes ?: ($application->statusHistories->last()?->notes ?? 'Silakan periksa kembali data dan dokumen pendukung Anda.') }}</strong>
                        </p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('member.applications.revise', $application) }}" enctype="multipart/form-data"
                  class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm p-6 space-y-4">
                @csrf
                @method('PATCH')
                <h3 class="font-bold text-base text-[#4a1428] font-serif flex items-center gap-2 border-b border-[#f0dce2] pb-3">
                    <x-lucide-icon name="edit-3" size="17" class="text-[#be185d]" />
                    <span>Perbarui Jawaban &amp; Dokumen Pengajuan</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1 text-xs">Nomor Telepon / WhatsApp</label>
                        <input type="text" name="applicant_phone" value="{{ old('applicant_phone', $application->applicant_phone) }}" required
                               class="w-full rounded-xl border-[#e2cbd2] text-sm focus:border-[#7c2247] focus:ring-[#7c2247]">
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1 text-xs">Kota / Kabupaten</label>
                        <input type="text" name="applicant_city" value="{{ old('applicant_city', $application->applicant_city) }}" required
                               class="w-full rounded-xl border-[#e2cbd2] text-sm focus:border-[#7c2247] focus:ring-[#7c2247]">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-stone-700 mb-1 text-xs">Alamat Lengkap</label>
                        <textarea name="applicant_address" rows="2" required
                                  class="w-full rounded-xl border-[#e2cbd2] text-sm focus:border-[#7c2247] focus:ring-[#7c2247]">{{ old('applicant_address', $application->applicant_address) }}</textarea>
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1 text-xs">Tipe Tempat Tinggal</label>
                        <select name="housing_type" required class="w-full rounded-xl border-[#e2cbd2] text-sm focus:border-[#7c2247] focus:ring-[#7c2247]">
                            @foreach (['rumah_sendiri' => 'Rumah Sendiri', 'rumah_keluarga' => 'Rumah Keluarga', 'kontrak' => 'Rumah Kontrak / Sewa', 'kos_apartemen' => 'Kos / Apartemen'] as $val => $lbl)
                                <option value="{{ $val }}" @selected(old('housing_type', $application->housing_type) === $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1 text-xs">Izin Pemilik / Keluarga</label>
                        <select name="housing_permission" required class="w-full rounded-xl border-[#e2cbd2] text-sm focus:border-[#7c2247] focus:ring-[#7c2247]">
                            <option value="yes" @selected(old('housing_permission', $application->housing_permission) === 'yes')>Ya, diizinkan</option>
                            <option value="uncertain" @selected(old('housing_permission', $application->housing_permission) === 'uncertain')>Masih dipertimbangkan</option>
                            <option value="no" @selected(old('housing_permission', $application->housing_permission) === 'no')>Tidak diizinkan</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-stone-700 mb-1 text-xs">Pengalaman Merawat Hewan</label>
                        <textarea name="pet_experience" rows="2"
                                  class="w-full rounded-xl border-[#e2cbd2] text-sm focus:border-[#7c2247] focus:ring-[#7c2247]">{{ old('pet_experience', $application->pet_experience) }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block font-semibold text-stone-700 mb-1 text-xs">Alasan &amp; Komitmen Adopsi</label>
                        <textarea name="motivation" rows="3" required
                                  class="w-full rounded-xl border-[#e2cbd2] text-sm focus:border-[#7c2247] focus:ring-[#7c2247]">{{ old('motivation', $application->motivation) }}</textarea>
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1 text-xs">Unggah Dokumen Tambahan / Revisi (JPG, PNG, PDF, maks 3MB)</label>
                        <input type="file" name="document" accept=".jpg,.jpeg,.png,.pdf"
                               class="w-full text-xs text-stone-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#631b37] file:text-[#f3c87b] file:font-bold">
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1 text-xs">Catatan Perbaikan untuk Petugas</label>
                        <input type="text" name="revision_note" value="{{ old('revision_note') }}" placeholder="Contoh: Sudah melampirkan surat izin terbaru"
                               class="w-full rounded-xl border-[#e2cbd2] text-sm focus:border-[#7c2247] focus:ring-[#7c2247]">
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#631b37] text-[#f3c87b] text-xs font-bold hover:bg-[#4a1428] shadow-md transition">
                        <x-lucide-icon name="send" size="14" />
                        <span>Kirim Ulang Perbaikan</span>
                    </button>
                </div>
            </form>
        @endif

        {{-- HANDOVER COORDINATION BANNER (If approved) --}}
        @if ($application->status === 'approved' && $application->handover)
            <div class="rounded-2xl bg-gradient-to-r from-[#631b37] to-[#9d174d] text-white p-5 shadow-md border border-[#f3c87b]/35 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <x-lucide-icon name="heart-handshake" size="22" class="text-[#f3c87b] shrink-0 mt-0.5" />
                    <div>
                        <h3 class="font-bold text-base font-serif text-[#f3c87b]">Pengajuan Disetujui — Lanjutkan Serah Terima</h3>
                        <p class="text-xs text-rose-100 mt-0.5">
                            Adopsi baru dianggap selesai setelah proses serah terima dikonfirmasi oleh kedua pihak.
                        </p>
                    </div>
                </div>
                <a href="{{ route('handovers.show', $application->handover) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#f3c87b] text-[#4a1428] text-xs font-bold hover:bg-[#e8b863] transition shrink-0">
                    <span>Buka Koordinasi Serah Terima</span>
                    <x-lucide-icon name="arrow-right" size="14" />
                </a>
            </div>
        @endif

        {{-- APPLICATION DETAILS & HISTORY --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm p-6 space-y-4">
                    <h3 class="font-bold text-base text-[#4a1428] font-serif border-b border-[#f0dce2] pb-3">Data Permohonan Anda</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <dt class="text-stone-500">Telepon / WhatsApp</dt>
                            <dd class="font-bold text-[#3b1526] mt-0.5">{{ $application->applicant_phone }}</dd>
                        </div>
                        <div>
                            <dt class="text-stone-500">Kota / Domisili</dt>
                            <dd class="font-bold text-[#3b1526] mt-0.5">{{ $application->applicant_city }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-stone-500">Alamat Lengkap</dt>
                            <dd class="font-medium text-stone-700 mt-0.5">{{ $application->applicant_address }}</dd>
                        </div>
                        <div>
                            <dt class="text-stone-500">Tipe Hunian</dt>
                            <dd class="font-bold text-[#3b1526] mt-0.5">{{ ucfirst(str_replace('_', ' ', $application->housing_type)) }}</dd>
                        </div>
                        <div>
                            <dt class="text-stone-500">Izin Pemilik / Keluarga</dt>
                            <dd class="font-bold text-[#3b1526] mt-0.5">{{ $application->housing_permission === 'yes' ? 'Diizinkan' : ($application->housing_permission === 'no' ? 'Tidak Diizinkan' : 'Belum Pasti') }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-stone-500">Alasan &amp; Komitmen Adopsi</dt>
                            <dd class="font-medium text-stone-700 mt-0.5 leading-relaxed">{{ $application->motivation }}</dd>
                        </div>
                    </dl>

                    @if ($application->review_notes)
                        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-[#4a1428]">
                            <strong>Catatan Pemeriksaan Petugas:</strong>
                            <p class="mt-1">{{ $application->review_notes }}</p>
                        </div>
                    @endif
                </div>

                {{-- DOCUMENTS --}}
                <div class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm p-6 space-y-3">
                    <h3 class="font-bold text-base text-[#4a1428] font-serif border-b border-[#f0dce2] pb-3">Dokumen Pendukung Anda</h3>
                    @forelse ($application->documents as $doc)
                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-[#faf2f4] border border-[#ebd8de] text-xs">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <x-lucide-icon name="file-text" size="16" class="text-[#7c2247] shrink-0" />
                                <span class="font-semibold text-[#3b1526] truncate">{{ $doc->original_name ?? ucfirst(str_replace('_', ' ', $doc->document_type)) }}</span>
                            </div>
                            <a href="{{ route('member.applications.document', $doc) }}"
                               class="px-3 py-1.5 rounded-lg bg-[#631b37] text-[#f3c87b] font-bold hover:bg-[#4a1428] transition shrink-0">
                                Unduh / Lihat
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-stone-500">Belum ada dokumen terlampir.</p>
                    @endforelse
                </div>
            </div>

            {{-- RIGHT: TIMELINE & ANIMAL SUMMARY --}}
            <div class="space-y-6">
                <div class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm overflow-hidden">
                    <div class="aspect-video bg-rose-50 overflow-hidden">
                        @if ($photo)
                            <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="{{ $animal->name ?? 'Hewan' }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-4 space-y-2">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#9d174d]">{{ $animal?->animalType?->name ?? 'Hewan' }}</span>
                        <h4 class="font-bold text-base text-[#4a1428] font-serif">{{ $animal->name ?? $announcement->title }}</h4>
                        @if ($announcement)
                            <a href="{{ route('public.announcements.show', $announcement->slug) }}"
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-[#7c2247] hover:underline">
                                <span>Lihat Pengumuman</span>
                                <x-lucide-icon name="arrow-up-right" size="13" />
                            </a>
                        @endif
                    </div>
                </div>

                <div class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm p-5 space-y-3">
                    <h3 class="font-bold text-sm text-[#4a1428] font-serif border-b border-[#f0dce2] pb-2">Riwayat Pemeriksaan</h3>
                    <div class="space-y-3">
                        @forelse ($application->statusHistories as $hist)
                            <div class="text-xs border-l-2 border-[#be185d] pl-3 space-y-0.5">
                                <p class="font-bold text-[#4a1428]">{{ ucfirst(str_replace('_', ' ', $hist->new_status)) }}</p>
                                @if ($hist->notes)
                                    <p class="text-stone-600">{{ $hist->notes }}</p>
                                @endif
                                <span class="text-[10px] text-stone-400">{{ $hist->created_at?->format('d M Y, H:i') }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-stone-500">Menunggu pembaruan pemeriksaan.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
