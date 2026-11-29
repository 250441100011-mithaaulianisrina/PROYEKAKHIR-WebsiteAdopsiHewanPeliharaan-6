<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <x-cute-animal-svg name="cat" size="54" class="shrink-0 af-mbr-float" />
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#631b37]/10 text-[#631b37] border border-[#631b37]/20">
                            Manajemen Hewan &amp; Listing
                        </span>
                        <span class="text-xs text-stone-500">Member AnimalFriends</span>
                    </div>
                    <h1 class="text-2xl font-bold text-[#4a1428] mt-1 font-serif">
                        Pengumuman Adopsi Saya
                    </h1>
                    <p class="text-sm text-stone-600 mt-0.5">
                        Pantau status verifikasi, perbaiki informasi, dan kelola calon keluarga bagi hewan yang kamu promosikan.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a
                    href="{{ route('member.animals.create') }}"
                    class="inline-flex items-center gap-1.5 justify-center px-4 py-2.5 bg-gradient-to-r from-[#631b37] to-[#9d174d] text-[#f3c87b] rounded-xl text-sm font-bold hover:brightness-110 hover:-translate-y-0.5 shadow-sm transition-all"
                >
                    <x-lucide-icon name="plus-circle" size="15" />
                    <span>Promosikan Hewan Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-4 space-y-6">

        {{-- FILTER TABS BY REVIEW STATUS & URGENCY --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-2.5 flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm font-semibold">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('member.animals.index', array_filter(['urgency' => ($urgencyFilter ?? 'all') !== 'all' ? $urgencyFilter : null])) }}"
                   class="px-4 py-2 rounded-xl transition {{ empty($statusFilter) ? 'bg-[#233d32] text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50' }}">
                    Semua Hewan
                </a>
                <a href="{{ route('member.animals.index', array_filter(['status' => 'pending', 'urgency' => ($urgencyFilter ?? 'all') !== 'all' ? $urgencyFilter : null])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl transition {{ $statusFilter === 'pending' ? 'bg-amber-600 text-white shadow-sm' : 'text-amber-800 hover:bg-amber-50' }}">
                    <x-lucide-icon name="clock" size="14" />
                    <span>Menunggu Review</span>
                </a>
                <a href="{{ route('member.animals.index', array_filter(['status' => 'revision_requested', 'urgency' => ($urgencyFilter ?? 'all') !== 'all' ? $urgencyFilter : null])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl transition {{ $statusFilter === 'revision_requested' ? 'bg-orange-600 text-white shadow-sm' : 'text-orange-800 hover:bg-orange-50' }}">
                    <x-lucide-icon name="alert-triangle" size="14" />
                    <span>Perlu Perbaikan</span>
                </a>
                <a href="{{ route('member.animals.index', array_filter(['status' => 'approved', 'urgency' => ($urgencyFilter ?? 'all') !== 'all' ? $urgencyFilter : null])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl transition {{ $statusFilter === 'approved' ? 'bg-emerald-700 text-white shadow-sm' : 'text-emerald-800 hover:bg-emerald-50' }}">
                    <x-lucide-icon name="check-circle-2" size="14" />
                    <span>Disetujui (Tayang)</span>
                </a>
                <a href="{{ route('member.animals.index', array_filter(['status' => 'rejected', 'urgency' => ($urgencyFilter ?? 'all') !== 'all' ? $urgencyFilter : null])) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl transition {{ $statusFilter === 'rejected' ? 'bg-rose-700 text-white shadow-sm' : 'text-rose-800 hover:bg-rose-50' }}">
                    <x-lucide-icon name="x-circle" size="14" />
                    <span>Ditolak</span>
                </a>
            </div>

            <form method="GET" action="{{ route('member.animals.index') }}" class="flex items-center gap-2">
                @if ($statusFilter)
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                @endif
                <select name="urgency" onchange="this.form.submit()" class="text-xs sm:text-sm rounded-xl border-gray-200 bg-gray-50 text-gray-700 focus:border-[#631b37] focus:ring-[#631b37] py-2 pl-3 pr-8">
                    <option value="all" @selected(($urgencyFilter ?? 'all') === 'all')>Semua Urgensi</option>
                    <option value="normal" @selected(($urgencyFilter ?? 'all') === 'normal')>Normal</option>
                    <option value="urgent" @selected(($urgencyFilter ?? 'all') === 'urgent')>Mendesak</option>
                    <option value="very_urgent" @selected(($urgencyFilter ?? 'all') === 'very_urgent')>Sangat Mendesak</option>
                    <option value="urgent_all" @selected(($urgencyFilter ?? 'all') === 'urgent_all')>Mendesak + Sangat Mendesak</option>
                    <option value="expired" @selected(($urgencyFilter ?? 'all') === 'expired')>Terlewati</option>
                </select>
                @if (($urgencyFilter ?? 'all') !== 'all' || $statusFilter)
                    <a href="{{ route('member.animals.index') }}"
                       title="Reset Filter"
                       aria-label="Reset Filter"
                       class="inline-flex items-center justify-center p-2 rounded-xl border border-gray-200 bg-white text-gray-600 hover:bg-gray-100 transition">
                        <x-lucide-icon name="rotate-ccw" size="15" />
                    </a>
                @endif
            </form>
        </div>

        @if ($animals->isEmpty())
            <div class="bg-[#fffdf9] rounded-3xl border border-[#e6d5da] shadow-sm p-12 text-center max-w-xl mx-auto">
                <div class="flex justify-center mb-3">
                    <x-cute-animal-svg name="happy-pets" size="104" class="af-mbr-float" />
                </div>
                <h3 class="text-lg font-bold text-[#4a1428] font-serif">
                    Belum Ada Pengumuman Adopsi
                </h3>
                <p class="text-sm text-gray-500 mt-1 leading-relaxed">
                    @if ($statusFilter)
                        Tidak ditemukan hewan dengan filter status ini. Silakan ganti filter atau lihat semua hewan.
                    @else
                        Kamu belum pernah mendaftarkan hewan untuk dicarikan keluarga baru. Buat pengumuman pertamamu sekarang!
                    @endif
                </p>
                <div class="mt-6 flex items-center justify-center gap-3">
                    @if ($statusFilter)
                        <a href="{{ route('member.animals.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-xl text-xs font-semibold hover:bg-gray-50 transition">
                            Tampilkan Semua
                        </a>
                    @endif
                    <a href="{{ route('member.animals.create') }}" class="px-5 py-2.5 bg-emerald-800 text-white rounded-xl text-xs font-semibold hover:bg-emerald-900 shadow-sm transition">
                        + Promosikan Hewan Baru
                    </a>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-900 text-base">Daftar Hewan & Pengumuman</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Total {{ $animals->total() }} hewan terdaftar pada akunmu</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead class="bg-gray-50/80 text-xs font-bold uppercase text-gray-500 tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5 text-left">Hewan</th>
                                <th class="px-6 py-3.5 text-left">Judul Pengumuman</th>
                                <th class="px-6 py-3.5 text-left">Status Verifikasi</th>
                                <th class="px-6 py-3.5 text-left">Urgensi</th>
                                <th class="px-6 py-3.5 text-left">Tanggal Diajukan</th>
                                <th class="px-6 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @foreach ($animals as $animal)
                                @php
                                    $announcement = $animal->adoptionAnnouncements->first();
                                    $status = $announcement?->review_status ?? 'pending';
                                    $photo = $animal->photos->firstWhere('is_primary', true) ?? $animal->photos->first();
                                @endphp
                                <tr class="hover:bg-gray-50/70 transition">
                                    {{-- IDENTITAS HEWAN --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            @if ($photo)
                                                <img
                                                    src="{{ $photo->photo_url }}"
                                                    alt="{{ $animal->name }}"
                                                    class="w-12 h-12 rounded-xl object-cover shrink-0 border border-gray-200"
                                                >
                                            @else
                                                <div class="w-12 h-12 rounded-xl bg-rose-50 text-[#631b37] flex items-center justify-center shrink-0">
                                                    <x-lucide-icon name="paw-print" size="20" />
                                                </div>
                                            @endif

                                            <div>
                                                <a href="{{ route('member.animals.show', $animal) }}" class="font-bold text-gray-900 hover:text-emerald-800 transition">
                                                    {{ $animal->name }}
                                                </a>
                                                <div class="text-xs text-gray-500 mt-0.5">
                                                    {{ $animal->animalType->name ?? '-' }} • {{ $animal->sex === 'male' ? 'Jantan' : 'Betina' }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- JUDUL LISTING --}}
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-800 max-w-xs truncate" title="{{ $announcement?->title }}">
                                            {{ $announcement?->title ?? '-' }}
                                        </div>
                                        <div class="text-xs text-gray-400 mt-0.5">
                                            {{ $announcement?->city }}, {{ $announcement?->province }}
                                        </div>
                                    </td>

                                    {{-- STATUS --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($status === 'approved')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                <x-lucide-icon name="check-circle-2" size="12" />
                                                <span>Disetujui</span>
                                            </span>
                                            <div class="text-[11px] text-emerald-700 mt-1 font-medium">Tayang di Katalog</div>
                                        @elseif ($status === 'pending')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                                <x-lucide-icon name="clock" size="12" />
                                                <span>Menunggu Pemeriksaan</span>
                                            </span>
                                            <div class="text-[11px] text-gray-400 mt-1">Dalam antrean Petugas</div>
                                        @elseif ($status === 'revision_requested')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-orange-100 text-orange-800 border border-orange-200 animate-pulse">
                                                <x-lucide-icon name="alert-triangle" size="12" />
                                                <span>Perlu Perbaikan</span>
                                            </span>
                                            <div class="text-[11px] text-orange-700 mt-1 font-semibold">Cek catatan Petugas</div>
                                        @elseif ($status === 'rejected')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                                <x-lucide-icon name="x-circle" size="12" />
                                                <span>Ditolak</span>
                                            </span>
                                        @endif
                                    </td>

                                    {{-- URGENSI --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if ($announcement?->urgency_level === 'very_urgent')
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-600 text-white shadow-sm">
                                                Sangat Mendesak
                                            </span>
                                        @elseif ($announcement?->urgency_level === 'urgent')
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-500 text-white shadow-sm">
                                                Mendesak
                                            </span>
                                        @else
                                            <span class="inline-flex px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-gray-100 text-gray-700">
                                                Normal
                                            </span>
                                        @endif
                                    </td>

                                    {{-- TANGGAL --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500">
                                        {{ $animal->created_at->format('d M Y') }}
                                        <div class="text-[11px] text-gray-400 mt-0.5">{{ $animal->created_at->diffForHumans() }}</div>
                                    </td>

                                    {{-- AKSI --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a
                                                href="{{ route('member.animals.show', $animal) }}"
                                                class="px-3 py-1.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-xs font-semibold transition"
                                            >
                                                Detail
                                            </a>

                                            @if ($status === 'revision_requested')
                                                <a
                                                    href="{{ route('member.animals.edit', $animal) }}"
                                                    class="px-3 py-1.5 bg-orange-600 hover:bg-orange-700 text-white rounded-lg text-xs font-semibold transition shadow-sm"
                                                >
                                                    Perbaiki
                                                </a>
                                            @endif

                                            @if ($status === 'rejected')
                                                <form id="delete-animal-{{ $animal->id }}" method="POST" action="{{ route('member.animals.destroy', $animal) }}" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        type="button"
                                                        @click="$dispatch('open-confirm-modal', {
                                                            title: 'Hapus Data Hewan?',
                                                            message: 'Apakah kamu yakin ingin menghapus data {{ $animal->name }}? Tindakan ini tidak dapat dibatalkan.',
                                                            confirmText: 'Ya, Hapus',
                                                            confirmType: 'danger',
                                                            targetForm: '#delete-animal-{{ $animal->id }}'
                                                        })"
                                                        class="px-2.5 py-1.5 text-xs text-rose-600 hover:bg-rose-50 rounded-lg transition"
                                                        title="Hapus"
                                                    >
                                                        🗑️
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-gray-100">
                    {{ $animals->links() }}
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
