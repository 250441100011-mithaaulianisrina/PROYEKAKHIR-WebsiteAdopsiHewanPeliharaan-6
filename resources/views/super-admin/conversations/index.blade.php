<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#526d56]">Pengawasan &amp; Konfigurasi</span>
                <h1 class="text-2xl font-bold text-[#193027] font-serif mt-0.5">Manajemen Chat Internal</h1>
                <p class="text-sm text-stone-600 mt-0.5">
                    Pantau seluruh konsultasi Member dengan tim AnimalFriends dan kelola konfigurasi Chat Internal.
                </p>
            </div>
        </div>
    </x-slot>

    <div x-data="{ showConfig: false }" class="space-y-6">
        @if (session('error'))
            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800">
                {{ session('error') }}
            </div>
        @endif
        @if (session('success'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        {{-- KPI Cards (hanya total) --}}
        <div class="grid grid-cols-2 gap-3">
            <div class="bg-gradient-to-br from-[#1f2428] to-[#2d343a] af-glow-amber af-shimmer-card text-white rounded-2xl p-4 border border-white/10">
                <p class="text-[11px] text-stone-300 font-bold uppercase tracking-wider">Total Konsultasi</p>
                <p class="text-2xl font-bold text-white mt-1">{{ number_format($stats['total_conversations']) }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#193027] to-[#234739] af-glow-emerald af-shimmer-card text-white rounded-2xl p-4 border border-emerald-400/20">
                <p class="text-[11px] text-emerald-200 font-bold uppercase tracking-wider">Total Pesan Chat</p>
                <p class="text-2xl font-bold text-white mt-1">{{ number_format($stats['total_messages']) }}</p>
            </div>
        </div>

        {{-- Konfigurasi Fitur Chat Internal --}}
        <div class="af-warm-card rounded-2xl border overflow-hidden">
            <div class="px-5 py-3.5 bg-[#311b47] text-white flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <x-lucide-icon name="sliders" size="17" class="text-[#f3c87b]" />
                    <div>
                        <h2 class="text-sm font-bold font-serif">Konfigurasi Fitur Chat Internal</h2>
                        <p class="text-[11px] text-purple-200">
                            Status Fitur: <strong>{{ $chatSetting->is_enabled ? 'Aktif' : 'Dinonaktifkan' }}</strong>
                            • Mode Pesan: <strong>Teks Konsultasi</strong>
                            • Polling: <strong>{{ $chatSetting->polling_interval_seconds }} detik</strong>
                        </p>
                    </div>
                </div>
                <button type="button" @click="showConfig = !showConfig"
                        class="px-3 py-1.5 rounded-xl bg-[#f3c87b] text-[#193027] text-xs font-bold hover:bg-[#e7b863] transition">
                    <span x-text="showConfig ? 'Tutup Pengaturan' : 'Ubah Pengaturan'"></span>
                </button>
            </div>

            <form x-show="showConfig" x-cloak method="POST" action="{{ route('super-admin.conversations.settings') }}" class="p-5 bg-[#FFFDF8] space-y-4 text-xs">
                @csrf
                @method('PATCH')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex items-center gap-2.5 p-3 rounded-xl bg-[#FAF0DC] border border-[#CDB58F] cursor-pointer">
                        <input type="checkbox" name="is_enabled" value="1" @checked($chatSetting->is_enabled) class="rounded border-[#CDB58F] text-[#193027]">
                        <span class="font-bold text-[#193027]">Aktifkan Chat Internal Konsultasi</span>
                    </label>
                    <div>
                        <label class="block font-bold text-[#193027] mb-1">Interval Polling (Detik)</label>
                        <input type="number" name="polling_interval_seconds" min="2" max="30" value="{{ $chatSetting->polling_interval_seconds }}"
                               class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-[#193027] mb-1">Pesan Banner Panduan Ruang Chat</label>
                    <input type="text" name="welcome_banner_text" value="{{ $chatSetting->welcome_banner_text }}"
                           class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#193027] text-[#f3c87b] font-bold hover:bg-[#11221b] shadow-sm transition">
                        Simpan Konfigurasi
                    </button>
                </div>
            </form>
        </div>

        {{-- Filter Pencarian --}}
        <form method="GET" action="{{ route('super-admin.conversations.index') }}" class="bg-[#193027] af-glow-emerald rounded-2xl border border-emerald-400/20 p-4">
            <div class="flex flex-col sm:flex-row gap-3 items-center">
                <div class="relative flex-1">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama Member..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-[#FFFDF8] text-[#193027] placeholder-stone-500 border border-[#CDB58F] focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <x-lucide-icon name="search" size="15" class="absolute left-3 top-2.5 text-[#8B5E3C]" />
                </div>
                <div class="flex gap-2 shrink-0">
                    <button type="submit" class="py-2 px-4 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#e7b863] transition shadow-sm">Cari Member</button>
                    <a href="{{ route('super-admin.conversations.index') }}" class="inline-flex items-center justify-center p-2 rounded-xl border border-white/25 text-white hover:bg-white/15 hover:border-[#f3c87b]/60 hover:text-[#f3c87b] transition" title="Reset Filter" aria-label="Reset Filter">
                        <x-lucide-icon name="rotate-ccw" size="14" />
                    </a>
                </div>
            </div>
        </form>

        {{-- Tabel Pengawasan Konsultasi --}}
        <div class="bg-white rounded-2xl border border-[#CDB58F] shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-xs">
                    <thead class="bg-[#FAF0DC] text-[#193027] uppercase tracking-wider font-bold">
                        <tr>
                            <th class="px-4 py-3.5 text-left">Satwa &amp; Pengumuman</th>
                            <th class="px-4 py-3.5 text-left">Member</th>
                            <th class="px-4 py-3.5 text-left">Pesan Konsultasi Terakhir</th>
                            <th class="px-4 py-3.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($conversations as $conv)
                            @php
                                $animal = $conv->announcement?->animal ?? $conv->application?->announcement?->animal;
                                $primaryPhoto = $animal?->photos?->firstWhere('is_primary', true) ?? $animal?->photos?->first();
                                $lastMsg = $conv->latestMessage;
                                $lastSenderRole = $lastMsg?->sender?->getRoleNames()->first() ?? 'Member';
                                $lastSenderIsStaff = in_array($lastSenderRole, ['Super Admin', 'Petugas'], true);
                            @endphp
                            <tr class="hover:bg-[#FFFDF8] transition">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-xl overflow-hidden border border-[#CDB58F] shrink-0 bg-[#FAF0DC]">
                                            @if ($primaryPhoto)
                                                <img src="{{ $primaryPhoto?->photo_url ?? asset('images/category-dog.jpg') }}" alt="{{ $animal->name ?? 'Satwa' }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-[#8B5E3C]">
                                                    <x-lucide-icon name="paw-print" size="18" />
                                                </div>
                                            @endif
                                        </div>
                                        <div>
                                            <p class="font-bold text-[#193027]">{{ $animal ? $animal->name : 'Konsultasi Umum' }}</p>
                                            <p class="text-[11px] text-stone-500">
                                                {{ $animal ? (($animal->animalType?->animalCategory?->name ?? 'Satwa') . ' • ' . ($animal->animalType?->name ?? 'Hewan Adopsi')) : 'Layanan & Informasi Umum' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 space-y-0.5">
                                    <p class="font-bold text-stone-800">{{ $conv->member?->name ?? 'Member' }}</p>
                                    <p class="text-[11px] text-stone-500">{{ $conv->member?->email ?? '-' }}</p>
                                </td>
                                <td class="px-4 py-3.5 max-w-[280px] space-y-1">
                                    @if ($lastMsg)
                                        <div class="flex items-center gap-1.5 text-[10px]">
                                            <span class="px-1.5 py-0.5 rounded font-bold {{ $lastSenderIsStaff ? 'bg-[#193027] text-[#f3c87b]' : 'bg-[#FAF0DC] text-[#8B5E3C] border border-[#CDB58F]' }}">
                                                {{ $lastSenderIsStaff ? 'Tim' : 'Member' }}
                                            </span>
                                            <span class="text-stone-400">
                                                {{ $conv->last_message_at ? $conv->last_message_at->translatedFormat('d M Y, H:i') : $lastMsg->created_at->translatedFormat('d M Y, H:i') }}
                                            </span>
                                        </div>
                                        <p class="text-stone-700 truncate">{{ $lastMsg->message }}</p>
                                        <p class="text-[10px] text-stone-400">Total {{ $conv->messages_count }} pesan chat</p>
                                    @else
                                        <span class="text-stone-400 italic">Belum ada pesan chat</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('conversations.show', [$conv, 'from' => 'admin']) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#193027] text-[#f3c87b] font-bold hover:bg-[#11221b] transition">
                                            <x-lucide-icon name="eye" size="13" />
                                            <span>Buka &amp; Pantau</span>
                                        </a>
                                        <form method="POST"
                                              action="{{ route('conversations.destroy', $conv) }}"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus konsultasi ini? Seluruh riwayat pesan akan dihapus secara permanen.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 font-bold hover:bg-rose-600 hover:text-white transition"
                                                    title="Hapus Konsultasi">
                                                <x-lucide-icon name="trash-2" size="13" />
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-12 text-center">
                                    <div class="w-32 h-32 mx-auto rounded-2xl overflow-hidden border border-[#CDB58F] mb-3">
                                        <img src="{{ asset('images/chat/chat-empty-pets.jpg') }}" alt="Kosong" class="w-full h-full object-cover">
                                    </div>
                                    <p class="font-bold text-[#193027]">
                                        @if ($search !== '')
                                            Tidak ada Member dengan nama "{{ $search }}".
                                        @else
                                            Belum ada data konsultasi.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($conversations->hasPages())
                <div class="px-4 py-3 border-t border-stone-100">{{ $conversations->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
