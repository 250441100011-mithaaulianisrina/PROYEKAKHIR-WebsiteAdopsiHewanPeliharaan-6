@php
    $isOverdue = $announcement->isDeadlineOverdue();
    $deadlineWib = $announcement->deadlineAtWib();
@endphp

<div class="af-warm-card rounded-2xl border border-[#CDB58F] overflow-hidden shadow-sm">
    <div class="px-5 py-3.5 bg-[#193027] text-white flex items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <x-lucide-icon name="calendar-clock" size="17" class="text-[#f3c87b]" />
            <div>
                <h3 class="text-sm font-bold font-serif text-[#f3c87b]">Kelola Deadline &amp; Urgensi</h3>
                <p class="text-[10px] text-emerald-100/80">Perbarui deadline (dengan persetujuan pemilik) &amp; tingkat urgensi secara terpisah.</p>
            </div>
        </div>
        @if ($isOverdue)
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white border border-rose-300/40 shrink-0">
                Deadline Terlewati
            </span>
        @endif
    </div>

    <div class="p-5 bg-[#FFFDF8] space-y-5 text-xs">
        {{-- Ringkasan Deadline & Peringatan Terlewati --}}
        @if ($isOverdue)
            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 space-y-1">
                <div class="flex items-center gap-1.5 font-bold">
                    <x-lucide-icon name="alert-triangle" size="14" class="text-rose-600 shrink-0" />
                    <span>Deadline Terlewati</span>
                </div>
                <p class="text-[11px] leading-relaxed">
                    Batas waktu pengumuman ({{ $deadlineWib?->format('d M Y H:i') }} WIB) telah terlewati dan hewan belum mendapatkan adopter. Tingkat urgensi tetap dipertahankan.
                </p>
            </div>
        @endif

        {{-- Form 1: Perbarui / Perpanjang Deadline --}}
        <div x-data="{ mode: 'extend' }" class="p-4 rounded-xl bg-[#FAF0DC]/60 border border-[#CDB58F] space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h4 class="font-bold text-[#193027] flex items-center gap-1.5">
                    <x-lucide-icon name="clock" size="14" class="text-[#8B5E3C]" />
                    <span>Perbarui / Perpanjang Deadline</span>
                </h4>
                <div class="inline-flex rounded-lg bg-white border border-[#CDB58F] p-0.5 text-[10px] font-bold">
                    <button type="button" @click="mode = 'extend'"
                            :class="mode === 'extend' ? 'bg-[#193027] text-[#f3c87b]' : 'text-stone-600'"
                            class="px-2 py-1 rounded-md transition">
                        Perpanjang
                    </button>
                    <button type="button" @click="mode = 'custom'"
                            :class="mode === 'custom' ? 'bg-[#193027] text-[#f3c87b]' : 'text-stone-600'"
                            class="px-2 py-1 rounded-md transition">
                        Tanggal Kustom
                    </button>
                </div>
            </div>

            <form method="POST" action="{{ route('announcement-reviews.update-deadline', $announcement) }}" class="space-y-3">
                @csrf
                @method('PATCH')

                <template x-if="mode === 'extend'">
                    <div>
                        <label class="block text-[11px] font-bold text-[#193027] mb-1">Pilih Durasi Perpanjangan</label>
                        <select name="extend_days" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs font-semibold text-[#193027]">
                            <option value="7">+7 Hari</option>
                            <option value="14">+14 Hari</option>
                            <option value="30">+30 Hari</option>
                        </select>
                    </div>
                </template>

                <template x-if="mode === 'custom'">
                    <div>
                        <label class="block text-[11px] font-bold text-[#193027] mb-1">Tanggal Deadline Baru (WIB)</label>
                        <input type="date" name="expires_at"
                               value="{{ old('expires_at', $deadlineWib?->format('Y-m-d')) }}"
                               class="w-full rounded-xl bg-white border-[#CDB58F] text-xs text-[#193027]">
                    </div>
                </template>

                <label class="flex items-start gap-2 p-2.5 rounded-xl bg-white border border-[#CDB58F] cursor-pointer">
                    <input type="checkbox" name="owner_approved" value="1" required
                           class="mt-0.5 rounded border-[#CDB58F] text-[#193027] focus:ring-[#193027]">
                    <span class="text-[11px] text-stone-700 leading-snug">
                        <strong class="text-[#193027]">Persetujuan Pemilik Hewan:</strong> Saya mengonfirmasi bahwa pemilik hewan telah menyetujui pembaruan deadline ini.
                    </span>
                </label>

                <div>
                    <label class="block text-[11px] font-bold text-[#193027] mb-1">Alasan Perubahan Deadline <span class="text-rose-600">*</span></label>
                    <textarea name="reason" rows="2" required minlength="5"
                              placeholder="Contoh: Pemilik menyetujui perpanjangan 14 hari karena belum ada adopter yang sesuai..."
                              class="w-full rounded-xl bg-white border-[#CDB58F] text-xs p-2"></textarea>
                </div>

                <button type="submit"
                        class="w-full py-2 px-3 rounded-xl bg-[#193027] text-[#f3c87b] hover:bg-[#11221b] text-xs font-bold transition shadow-sm">
                    Simpan Pembaruan Deadline
                </button>
            </form>
        </div>

        {{-- Form 2: Perbarui Urgensi Secara Terpisah --}}
        <div class="p-4 rounded-xl bg-[#FAF0DC]/60 border border-[#CDB58F] space-y-3">
            <h4 class="font-bold text-[#193027] flex items-center gap-1.5">
                <x-lucide-icon name="flame" size="14" class="text-rose-600" />
                <span>Perbarui Tingkat Urgensi</span>
            </h4>

            <form method="POST" action="{{ route('announcement-reviews.update-urgency', $announcement) }}" class="space-y-3">
                @csrf
                @method('PATCH')

                <div>
                    <label class="block text-[11px] font-bold text-[#193027] mb-1">Tingkat Urgensi</label>
                    <select name="urgency_level" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs font-semibold text-[#193027]">
                        <option value="normal" @selected($announcement->urgency_level === 'normal')>Normal</option>
                        <option value="urgent" @selected($announcement->urgency_level === 'urgent')>Mendesak</option>
                        <option value="very_urgent" @selected($announcement->urgency_level === 'very_urgent')>Sangat Mendesak</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[11px] font-bold text-[#193027] mb-1">Alasan Perubahan Urgensi <span class="text-rose-600">*</span></label>
                    <textarea name="reason" rows="2" required minlength="5"
                              placeholder="Contoh: Hewan membutuhkan rumah sementara segera karena pemilik pindah tugas..."
                              class="w-full rounded-xl bg-white border-[#CDB58F] text-xs p-2"></textarea>
                </div>

                <button type="submit"
                        class="w-full py-2 px-3 rounded-xl bg-[#311b47] text-[#f3c87b] hover:bg-[#241236] text-xs font-bold transition shadow-sm">
                    Simpan Perubahan Urgensi
                </button>
            </form>
        </div>
    </div>
</div>

{{-- Riwayat Perubahan Deadline, Urgensi & Status --}}
<div class="af-warm-card rounded-2xl border border-[#CDB58F] p-5 space-y-3">
    <h3 class="text-sm font-bold text-[#193027] font-serif flex items-center gap-2">
        <x-lucide-icon name="history" size="16" class="text-[#8B5E3C]" />
        <span>Riwayat Perubahan Pengumuman</span>
    </h3>

    <div class="space-y-2.5 text-xs max-h-[340px] overflow-y-auto pr-1">
        @forelse ($announcement->changeHistories->sortByDesc('created_at') as $history)
            @php
                $typeBadge = match ($history->change_type) {
                    'deadline' => 'bg-sky-100 text-sky-800 border-sky-200',
                    'urgency' => 'bg-rose-100 text-rose-800 border-rose-200',
                    default => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                };
            @endphp
            <div class="p-3 rounded-xl bg-[#f3ecde] border border-[#dfd4be] space-y-1">
                <div class="flex flex-wrap items-center justify-between gap-1.5">
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $typeBadge }}">
                        {{ $history->change_type_label }}
                    </span>
                    <span class="text-[10px] text-stone-500">
                        {{ $history->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                    </span>
                </div>
                <p class="text-[11px] font-bold text-[#193027]">
                    Oleh: {{ $history->changer?->name ?? 'Tim AnimalFriends' }}
                    @if ($history->owner_approved)
                        <span class="ml-1 px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[9px]">✓ Disetujui Pemilik</span>
                    @endif
                </p>
                <p class="text-[11px] text-stone-700">
                    <span class="line-through text-stone-400">{{ $history->old_value ?? '-' }}</span>
                    <span class="mx-1">→</span>
                    <strong class="text-[#193027]">{{ $history->new_value ?? '-' }}</strong>
                </p>
                <p class="text-[11px] text-stone-600 italic">"{{ $history->reason }}"</p>
            </div>
        @empty
            <p class="text-stone-500 text-center py-3">Belum ada riwayat perubahan deadline, urgensi, atau status.</p>
        @endforelse
    </div>
</div>
