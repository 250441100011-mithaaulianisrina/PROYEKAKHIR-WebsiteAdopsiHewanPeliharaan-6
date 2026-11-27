<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#233d32] font-serif">
                    Pemeriksaan Usulan Jenis Satwa
                </h2>
                <p class="text-sm text-stone-600 mt-1">
                    Verifikasi permohonan penambahan jenis/ras hewan baru ("Lainnya") yang diajukan oleh Member.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-[#0c1b3a] bg-emerald-50 border border-emerald-200 px-4 py-2 rounded-xl">
                <span>Menunggu persetujuan:</span>
                <span class="bg-[#0c1b3a] text-white px-2 py-0.5 rounded-full">{{ $counts['pending'] }} usulan</span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="space-y-6">

            {{-- Filter Pencarian (Petugas Emerald Green) --}}
            <form method="GET" action="{{ route('petugas.type-requests.index') }}" class="bg-gradient-to-r from-[#0c1b3a] to-[#1d3b72] rounded-2xl border border-sky-400/25 p-4 text-white shadow-md">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                    <div class="flex-1 relative">
                        <input type="text" name="q" value="{{ $search ?? '' }}"
                               placeholder="Cari nama jenis satwa yang diusulkan, kategori, alasan, atau nama pengusul..."
                               class="w-full pl-9 pr-3 py-2.5 text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder-green-100/70 focus:border-[#4ade80] focus:ring-[#4ade80]">
                        <x-lucide-icon name="search" size="15" class="absolute left-3 top-3 text-[#f3c87b]" />
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#f3c87b] text-[#0c1b3a] text-xs font-bold hover:bg-[#eab862] transition shadow-sm">
                            <x-lucide-icon name="search" size="14" />
                            <span>Cari Usulan</span>
                        </button>
                        <a href="{{ route('petugas.type-requests.index') }}"
                           title="Reset Filter"
                           aria-label="Reset Filter"
                           class="inline-flex items-center justify-center p-2.5 rounded-xl border border-white/25 text-white hover:bg-white/15 hover:border-[#f3c87b]/60 hover:text-[#f3c87b] transition">
                            <x-lucide-icon name="rotate-ccw" size="15" />
                        </a>
                    </div>
                </div>
            </form>

            {{-- Tabs --}}
            <div class="af-warm-card rounded-2xl border p-5 flex items-center gap-2 overflow-x-auto scrollbar-thin">
                <a href="{{ route('petugas.type-requests.index', array_filter(['status' => 'pending', 'q' => $search ?? null])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'pending' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    <span>Menunggu</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'pending' ? 'bg-amber-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['pending'] }}</span>
                </a>

                <a href="{{ route('petugas.type-requests.index', array_filter(['status' => 'approved', 'q' => $search ?? null])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'approved' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    <span>Disetujui</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'approved' ? 'bg-emerald-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['approved'] }}</span>
                </a>

                <a href="{{ route('petugas.type-requests.index', array_filter(['status' => 'rejected', 'q' => $search ?? null])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'rejected' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    <span>Ditolak</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'rejected' ? 'bg-rose-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['rejected'] }}</span>
                </a>

                <a href="{{ route('petugas.type-requests.index', array_filter(['status' => 'all', 'q' => $search ?? null])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'all' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    <span>Semua</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'all' ? 'bg-stone-300 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['all'] }}</span>
                </a>
            </div>

            {{-- Table / Cards of Requests --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-[#0c1b3a] text-[#f3c87b] uppercase text-xs tracking-wider font-bold">
                                <th class="py-4 px-6">Nama Jenis yang Diusulkan</th>
                                <th class="py-4 px-6">Kategori</th>
                                <th class="py-4 px-6">Pengusul (Member)</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6">Catatan / Pemeriksa</th>
                                <th class="py-4 px-6 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @forelse ($requests as $item)
                                <tr class="hover:bg-stone-50/60 transition-colors">
                                    <td class="py-4 px-6 font-bold text-stone-900">
                                        {{ $item->requested_name }}
                                        @if ($item->reason)
                                            <p class="text-[11px] font-normal text-stone-500 mt-0.5">{{ $item->reason }}</p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-stone-700">
                                        <span class="px-2.5 py-1 rounded-lg bg-stone-100 text-stone-800 font-medium text-xs">
                                            {{ $item->category->name ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="font-bold text-stone-800 block">{{ $item->requester->name ?? 'Member' }}</span>
                                        <span class="text-[11px] text-stone-400">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</span>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if ($item->status === 'pending')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200">
                                                Menunggu
                                            </span>
                                        @elseif ($item->status === 'approved')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                                                Disetujui
                                            </span>
                                        @elseif ($item->status === 'rejected')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-900 border border-rose-200">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-xs text-stone-600 max-w-xs">
                                        @if ($item->reviewer)
                                            <span class="text-[11px] text-stone-400 block">Oleh: {{ $item->reviewer->name }}</span>
                                        @endif
                                        <span class="italic">{{ $item->reviewer_notes ?: '-' }}</span>
                                    </td>
                                    <td class="py-4 px-6 text-right">
                                        @if ($item->status === 'pending')
                                            <div class="flex items-center justify-end gap-2">
                                                {{-- Form Setujui --}}
                                                <form id="form-approve-tr-{{ $item->id }}" action="{{ route('petugas.type-requests.approve', $item) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="button"
                                                            @click="$dispatch('open-confirm-modal', {
                                                                title: 'Setujui Jenis Satwa Baru?',
                                                                message: 'Jenis satwa \'{{ addslashes($item->requested_name) }}\' akan otomatis masuk ke Master Data Jenis Satwa di bawah kategori {{ addslashes($item->category->name ?? '') }}.',
                                                                confirmText: 'Ya, Setujui',
                                                                confirmType: 'primary',
                                                                targetForm: '#form-approve-tr-{{ $item->id }}'
                                                            })"
                                                            class="px-3 py-1.5 bg-[#0c1b3a] hover:bg-[#1d3b72] text-white text-xs font-bold rounded-lg transition-all shadow-sm">
                                                        Setujui
                                                    </button>
                                                </form>

                                                {{-- Form Tolak --}}
                                                <div x-data="{ openRejectModal: false }">
                                                    <button type="button" @click="openRejectModal = true"
                                                            class="px-3 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-100 text-xs font-bold rounded-lg transition-all border border-rose-200">
                                                        Tolak
                                                    </button>

                                                    {{-- Modal Input Catatan Penolakan --}}
                                                    <div x-show="openRejectModal" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm" style="display: none;">
                                                        <div @click.away="openRejectModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 text-left shadow-2xl space-y-4">
                                                            <h3 class="text-base font-bold text-stone-900">Tolak Usulan Jenis Satwa</h3>
                                                            <p class="text-xs text-stone-600">Berikan alasan mengapa usulan "{{ $item->requested_name }}" ditolak (misal: satwa dilindungi, atau sudah ada nama jenis yang sama):</p>
                                                            <form action="{{ route('petugas.type-requests.reject', $item) }}" method="POST" class="space-y-3">
                                                                @csrf
                                                                @method('PATCH')
                                                                <textarea name="notes" required minlength="5" rows="3" placeholder="Alasan penolakan..."
                                                                          class="w-full text-xs rounded-xl border-stone-200 focus:ring-rose-600 focus:border-rose-600"></textarea>

                                                                <div class="flex items-center justify-end gap-2 pt-2">
                                                                    <button type="button" @click="openRejectModal = false" class="px-4 py-2 text-xs font-semibold text-stone-600 hover:bg-stone-100 rounded-xl">Batal</button>
                                                                    <button type="submit" class="px-4 py-2 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-xl">Tolak Usulan</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <span class="text-xs text-stone-400">Telah Diperiksa</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-xs sm:text-sm text-stone-400">
                                        Tidak ada permohonan jenis satwa pada filter status ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($requests->hasPages())
                    <div class="p-4 border-t border-stone-100">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
