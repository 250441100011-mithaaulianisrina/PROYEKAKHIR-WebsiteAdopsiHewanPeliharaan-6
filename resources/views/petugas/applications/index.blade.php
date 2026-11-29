<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#233d32] font-serif">
                    Pemeriksaan Permohonan Adopsi
                </h2>
                <p class="text-sm text-stone-600 mt-1">
                    Evaluasi kelayakan profil, kondisi tempat tinggal, dan dokumen pendukung calon adopter.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-[#0c1b3a] bg-emerald-50 border border-emerald-200 px-4 py-2 rounded-xl">
                <span>Perlu tindakan:</span>
                <span class="bg-[#0c1b3a] text-white px-2 py-0.5 rounded-full">{{ $counts['pending'] + $counts['in_review'] }} antrean</span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="space-y-6">

            {{-- Filter Status Tabs & Search --}}
            <div class="af-warm-card rounded-2xl border p-5 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    {{-- Tabs --}}
                    <div class="flex items-center gap-2 overflow-x-auto pb-2 md:pb-0 scrollbar-thin">
                        <a href="{{ route('petugas.applications.index', ['status' => 'pending', 'q' => $search]) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'pending' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                            <span>Diajukan</span>
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'pending' ? 'bg-amber-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['pending'] }}</span>
                        </a>

                        <a href="{{ route('petugas.applications.index', ['status' => 'in_review', 'q' => $search]) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'in_review' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                            <span>Sedang Ditinjau</span>
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'in_review' ? 'bg-blue-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['in_review'] }}</span>
                        </a>

                        <a href="{{ route('petugas.applications.index', ['status' => 'approved', 'q' => $search]) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'approved' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                            <span>Disetujui</span>
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'approved' ? 'bg-emerald-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['approved'] }}</span>
                        </a>

                        <a href="{{ route('petugas.applications.index', ['status' => 'revision_requested', 'q' => $search]) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'revision_requested' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                            <span>Perlu Revisi</span>
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'revision_requested' ? 'bg-amber-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['revision_requested'] }}</span>
                        </a>

                        <a href="{{ route('petugas.applications.index', ['status' => 'rejected', 'q' => $search]) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'rejected' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                            <span>Ditolak</span>
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'rejected' ? 'bg-rose-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['rejected'] }}</span>
                        </a>

                        <a href="{{ route('petugas.applications.index', ['status' => 'all', 'q' => $search]) }}"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'all' ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                            <span>Semua</span>
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'all' ? 'bg-stone-300 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['all'] }}</span>
                        </a>
                    </div>

                    {{-- Search Form --}}
                    <form action="{{ route('petugas.applications.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-72">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <div class="relative w-full">
                            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama calon, satwa, kota..."
                                   class="w-full text-xs sm:text-sm pl-9 pr-4 py-2 bg-stone-50 border border-stone-200 rounded-xl focus:ring-2 focus:ring-[#1b4d3e] focus:border-[#1b4d3e]">
                            <svg class="w-4 h-4 text-stone-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <button type="submit" class="px-4 py-2 bg-[#0c1b3a] text-white text-xs font-semibold rounded-xl hover:bg-[#1d3b72] transition-colors shrink-0">
                            Cari
                        </button>
                        <a href="{{ route('petugas.applications.index') }}"
                           title="Reset Filter"
                           aria-label="Reset Filter"
                           class="inline-flex items-center justify-center p-2 rounded-xl border border-stone-300 bg-white text-stone-600 hover:bg-stone-100 hover:text-[#0c1b3a] hover:border-[#0c1b3a]/40 transition shrink-0">
                            <x-lucide-icon name="rotate-ccw" size="15" />
                        </a>
                    </form>
                </div>
            </div>

            {{-- Application Cards Grid --}}
            <div class="space-y-4">
                @forelse ($applications as $app)
                    @php
                        $primaryPhoto = $app->announcement?->animal?->photos?->firstWhere('is_primary', true) ?? $app->announcement?->animal?->photos?->first();
                    @endphp
                    <div class="af-warm-card rounded-2xl border p-5 hover:border-[#193027]/50 transition-all">
                        <div class="flex flex-col sm:flex-row gap-5 items-start sm:items-center justify-between">
                            {{-- Info Left --}}
                            <div class="flex items-start gap-4">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-stone-100 flex-shrink-0 border border-stone-200">
                                    @if ($primaryPhoto)
                                        <img src="{{ $primaryPhoto?->photo_url ?? asset('images/category-dog.jpg') }}" alt="{{ $app->announcement->animal->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-xs text-stone-400">Tidak ada foto</div>
                                    @endif
                                </div>

                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base sm:text-lg font-bold text-stone-900">
                                            <a href="{{ route('petugas.applications.show', $app) }}" class="hover:text-[#1b4d3e]">
                                                Permohonan untuk: {{ $app->announcement->animal->name ?? 'Satwa' }}
                                            </a>
                                        </h3>

                                        {{-- Status Badge --}}
                                        @if ($app->status === 'pending')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200">
                                                Baru Diajukan
                                            </span>
                                        @elseif ($app->status === 'in_review')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-900 border border-blue-200">
                                                Sedang Ditinjau
                                            </span>
                                        @elseif ($app->status === 'approved')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-200">
                                                Disetujui
                                            </span>
                                        @elseif ($app->status === 'revision_requested')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                                                Perlu Revisi
                                            </span>
                                        @elseif ($app->status === 'rejected')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-900 border border-rose-200">
                                                Ditolak
                                            </span>
                                        @elseif ($app->status === 'cancelled')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-stone-100 text-stone-600">
                                                Dibatalkan
                                            </span>
                                        @endif
                                    </div>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-stone-600">
                                        <span class="inline-flex items-center gap-1"><x-lucide-icon name="user" size="13" class="text-[#1d3b72]" /> Calon Adopter: <strong class="text-stone-800">{{ $app->applicant->name }}</strong></span>
                                        <span>•</span>
                                        <span class="inline-flex items-center gap-1"><x-lucide-icon name="map-pin" size="13" class="text-rose-500" /> {{ $app->applicant->city ?? $app->announcement->city }}, {{ $app->applicant->province ?? $app->announcement->province }}</span>
                                        <span>•</span>
                                        <span class="inline-flex items-center gap-1"><x-lucide-icon name="file-text" size="13" class="text-[#1d3b72]" /> Dokumen: <strong class="text-stone-800">{{ $app->documents->count() }} berkas</strong></span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-stone-500 pt-1">
                                        <span class="inline-flex items-center gap-1"><x-lucide-icon name="paw-print" size="13" class="text-amber-600" /> Pemilik Hewan: {{ $app->announcement->animal->user->name ?? '-' }}</span>
                                        <span class="inline-flex items-center gap-1"><x-lucide-icon name="clock" size="13" class="text-stone-400" /> Diajukan: {{ $app->created_at->translatedFormat('d M Y, H:i') }} WIB</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Action Right --}}
                            <div class="sm:self-center w-full sm:w-auto pt-3 sm:pt-0 flex sm:flex-col items-center sm:items-end gap-2 border-t sm:border-t-0 border-stone-100">
                                <a href="{{ route('petugas.applications.show', $app) }}"
                                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-[#0c1b3a] text-white text-xs sm:text-sm font-semibold rounded-xl hover:bg-[#1d3b72] transition-all shadow-sm">
                                    <span>Periksa Kelayakan</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-stone-200/80 p-12 text-center space-y-3">
                        <div class="w-16 h-16 mx-auto rounded-2xl bg-[#e8f0fe] text-[#1d3b72] flex items-center justify-center">
                            <x-lucide-icon name="clipboard-list" size="28" />
                        </div>
                        <h4 class="text-base font-bold text-stone-800">Tidak ada permohonan adopsi</h4>
                        <p class="text-xs sm:text-sm text-stone-500 max-w-md mx-auto">
                            Tidak ada permohonan adopsi dengan kriteria filter yang Anda pilih saat ini.
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($applications->hasPages())
                <div class="pt-4">
                    {{ $applications->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
