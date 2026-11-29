@php
    $isMemberRole = auth()->check() && auth()->user()->hasRole('Member');
    $isPetugasRole = auth()->check() && auth()->user()->hasRole('Petugas');
    $hoTitle = $isMemberRole ? 'text-[#4a1428]' : ($isPetugasRole ? 'text-[#0c1b3a]' : 'text-[#233d32]');
    $hoSearchGrad = $isMemberRole ? 'from-[#4a1428] to-[#9d174d] border-rose-300/30' : ($isPetugasRole ? 'from-[#0c1b3a] to-[#1d3b72] border-sky-400/25' : 'from-[#193027] to-[#233d32] border-emerald-400/25');
    $hoTabActive = $isMemberRole ? 'bg-[#631b37] text-white shadow-md' : ($isPetugasRole ? 'bg-[#0c1b3a] text-white shadow-md' : 'bg-[#193027] text-white shadow-md');
    $hoBtn = $isMemberRole ? 'bg-[#631b37] text-white hover:bg-[#9d174d]' : ($isPetugasRole ? 'bg-[#0c1b3a] text-white hover:bg-[#1d3b72]' : 'bg-[#193027] text-white hover:bg-[#233d32]');
    $currentUserId = auth()->id();
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold {{ $hoTitle }} font-serif">
                    Serah Terima Adopsi
                </h2>
                <p class="text-sm text-stone-600 mt-1">
                    @if ($isMemberRole)
                        Pantau koordinasi dan lakukan konfirmasi serah terima untuk hewan milik Anda maupun pengajuan adopsi yang disetujui.
                    @else
                        Pemantauan konfirmasi dua arah (pemilik dan adopter) serta validasi akhir serah terima adopsi.
                    @endif
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold {{ $hoTitle }} {{ $isMemberRole ? 'bg-[#fcebf0] border-[#e6d5da]' : 'bg-emerald-50 border-emerald-200' }} border px-4 py-2 rounded-xl">
                <span>Menunggu proses:</span>
                <span class="{{ $isMemberRole ? 'bg-[#631b37]' : 'bg-[#0c1b3a]' }} text-[#f3c87b] px-2 py-0.5 rounded-full font-bold">{{ $counts['waiting'] + ($counts['partial'] ?? 0) }} transaksi</span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="space-y-6">

            {{-- Filter Pencarian --}}
            <form method="GET" action="{{ route('handovers.index') }}" class="bg-gradient-to-r {{ $hoSearchGrad }} rounded-2xl border p-4 text-white shadow-md">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                    <div class="flex-1 relative">
                        <input type="text" name="q" value="{{ $search ?? '' }}"
                               placeholder="Cari nama satwa, nama pemilik, atau nama adopter..."
                               class="w-full pl-9 pr-3 py-2.5 text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder-green-100/70 focus:border-[#4ade80] focus:ring-[#4ade80]">
                        <x-lucide-icon name="search" size="15" class="absolute left-3 top-3 text-[#f3c87b]" />
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#f3c87b] text-[#0c1b3a] text-xs font-bold hover:bg-[#eab862] transition shadow-sm">
                            <x-lucide-icon name="search" size="14" />
                            <span>Cari Serah Terima</span>
                        </button>
                        <a href="{{ route('handovers.index') }}"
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
                <a href="{{ route('handovers.index', array_filter(['status' => 'all', 'q' => $search ?? null])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'all' ? $hoTabActive : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    <span>Semua Proses</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'all' ? 'bg-stone-300 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['all'] }}</span>
                </a>

                <a href="{{ route('handovers.index', array_filter(['status' => 'waiting_confirmation', 'q' => $search ?? null])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'waiting_confirmation' ? $hoTabActive : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    <span>Menunggu Konfirmasi</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'waiting_confirmation' ? 'bg-amber-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['waiting'] }}</span>
                </a>

                <a href="{{ route('handovers.index', array_filter(['status' => 'partially_confirmed', 'q' => $search ?? null])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'partially_confirmed' ? $hoTabActive : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    <span>Dalam Proses / Validasi</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'partially_confirmed' ? 'bg-blue-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['partial'] ?? 0 }}</span>
                </a>

                <a href="{{ route('handovers.index', array_filter(['status' => 'completed', 'q' => $search ?? null])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap {{ $status === 'completed' ? $hoTabActive : 'bg-stone-100 text-stone-600 hover:bg-stone-200' }}">
                    <span>Resmi Teradopsi</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $status === 'completed' ? 'bg-emerald-400 text-stone-900 font-bold' : 'bg-stone-200 text-stone-700' }}">{{ $counts['completed'] }}</span>
                </a>
            </div>

            {{-- Handover Cards --}}
            <div class="space-y-4">
                @forelse ($handovers as $item)
                    @php
                        $animal = $item->application->announcement->animal;
                        $primaryPhoto = $animal?->photos?->firstWhere('is_primary', true) ?? $animal?->photos?->first();
                        $ownerConfirmed = !is_null($item->owner_confirmed_at);
                        $adopterConfirmed = !is_null($item->adopter_confirmed_at);
                        $isMyOwner = $animal && $animal->user_id === $currentUserId;
                        $isMyAdopter = $item->application->applicant_id === $currentUserId;

                        if ($item->status === 'completed') {
                            $statusBadge = ['label' => '✓ Resmi Teradopsi', 'class' => 'bg-emerald-100 text-emerald-900 border-emerald-200'];
                            $neededAction = 'Proses serah terima telah selesai dan divalidasi.';
                        } elseif ($ownerConfirmed && $adopterConfirmed) {
                            $statusBadge = ['label' => 'Menunggu Validasi Petugas', 'class' => 'bg-indigo-100 text-indigo-900 border-indigo-200'];
                            $neededAction = $isStaff ? 'Tindakan Anda: Validasi akhir serah terima.' : 'Kedua pihak sudah konfirmasi, menunggu validasi akhir Petugas.';
                        } elseif ($ownerConfirmed && !$adopterConfirmed) {
                            $statusBadge = ['label' => 'Menunggu Konfirmasi Adopter', 'class' => 'bg-blue-100 text-blue-900 border-blue-200'];
                            $neededAction = $isMyAdopter ? 'Tindakan Anda: Konfirmasi hewan telah diterima.' : 'Menunggu adopter mengonfirmasi penerimaan hewan.';
                        } elseif (!$ownerConfirmed && $adopterConfirmed) {
                            $statusBadge = ['label' => 'Menunggu Konfirmasi Pemilik', 'class' => 'bg-amber-100 text-amber-900 border-amber-200'];
                            $neededAction = $isMyOwner ? 'Tindakan Anda: Konfirmasi hewan telah diserahkan.' : 'Menunggu pemilik mengonfirmasi penyerahan hewan.';
                        } else {
                            $statusBadge = ['label' => 'Menunggu Konfirmasi Pemilik', 'class' => 'bg-amber-100 text-amber-900 border-amber-200'];
                            $neededAction = $isMyOwner
                                ? 'Tindakan Anda: Serahkan hewan & konfirmasi penyerahan.'
                                : ($isMyAdopter ? 'Menunggu pemilik mengonfirmasi penyerahan hewan (atau konfirmasi penerimaan jika sudah diterima).' : 'Menunggu konfirmasi pemilik dan adopter.');
                        }
                    @endphp
                    <div class="af-warm-card rounded-2xl border p-5 hover:border-[#1b4d3e]/40 transition-all">
                        <div class="flex flex-col md:flex-row gap-5 items-start md:items-center justify-between">
                            {{-- Info Left --}}
                            <div class="flex items-start gap-4">
                                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-stone-100 flex-shrink-0 border border-stone-200">
                                    @if ($primaryPhoto)
                                        <img src="{{ $primaryPhoto->photo_url }}" alt="{{ $animal->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-xs text-stone-400">Tidak ada foto</div>
                                    @endif
                                </div>

                                <div class="space-y-1.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base sm:text-lg font-bold text-stone-900">
                                            <a href="{{ route('handovers.show', $item) }}" class="hover:text-[#1b4d3e]">
                                                {{ $animal->name ?? 'Satwa' }}
                                            </a>
                                        </h3>

                                        @if (!$isStaff)
                                            @if ($isMyOwner)
                                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#fcebf0] text-[#631b37] border border-[#ecc4d0]">
                                                    Peran: Pemilik
                                                </span>
                                            @elseif ($isMyAdopter)
                                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-900 border border-sky-200">
                                                    Peran: Adopter
                                                </span>
                                            @endif
                                        @endif

                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $statusBadge['class'] }}">
                                            {{ $statusBadge['label'] }}
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-stone-600">
                                        <span class="inline-flex items-center gap-1"><x-lucide-icon name="user" size="13" class="text-[#1d3b72]" /> Pemilik: <strong class="text-stone-800">{{ $animal->user->name ?? '-' }}</strong></span>
                                        <x-lucide-icon name="arrow-right" size="12" class="text-stone-400" />
                                        <span class="inline-flex items-center gap-1"><x-lucide-icon name="home" size="13" class="text-emerald-700" /> Adopter: <strong class="text-stone-800">{{ $item->application->applicant->name }}</strong></span>
                                        <span class="text-stone-400">• Diajukan: {{ ($item->application->submitted_at ?? $item->application->created_at)?->translatedFormat('d M Y') }}</span>
                                    </div>

                                    <p class="text-xs font-medium {{ ($isMyOwner && !$ownerConfirmed) || ($isMyAdopter && !$adopterConfirmed) || ($isStaff && $ownerConfirmed && $adopterConfirmed && $item->status !== 'completed') ? 'text-amber-800' : 'text-stone-500' }}">
                                        {{ $neededAction }}
                                    </p>

                                    {{-- Dual Confirmation Badges --}}
                                    <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                        <span class="inline-flex items-center gap-1 text-[11px] px-2.5 py-0.5 rounded-md font-semibold {{ $ownerConfirmed ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-stone-100 text-stone-500' }}">
                                            <span>{{ $ownerConfirmed ? '✓' : '○' }} Pemilik</span>
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-[11px] px-2.5 py-0.5 rounded-md font-semibold {{ $adopterConfirmed ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-stone-100 text-stone-500' }}">
                                            <span>{{ $adopterConfirmed ? '✓' : '○' }} Adopter</span>
                                        </span>
                                        <span class="inline-flex items-center gap-1 text-[11px] px-2.5 py-0.5 rounded-md font-semibold {{ $item->status === 'completed' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-stone-100 text-stone-500' }}">
                                            <span>{{ $item->status === 'completed' ? '✓' : '○' }} Validasi Petugas</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Action Right --}}
                            <div class="self-stretch md:self-center pt-3 md:pt-0 flex md:flex-col items-center md:items-end justify-between md:justify-center gap-2 border-t md:border-t-0 border-stone-100">
                                <span class="text-xs text-stone-400">
                                    {{ $item->updated_at->translatedFormat('d M Y, H:i') }} WIB
                                </span>
                                <a href="{{ route('handovers.show', $item) }}"
                                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 text-xs sm:text-sm font-semibold rounded-xl transition-all shadow-sm {{ $hoBtn }}">
                                    <span>Detail Koordinasi</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-stone-200/80 p-12 text-center space-y-3">
                        <div class="w-16 h-16 mx-auto rounded-full bg-[#eef3ea] text-[#233d32] flex items-center justify-center">
                            <x-lucide-icon name="heart-handshake" size="28" />
                        </div>
                        <h4 class="text-base font-bold text-stone-800">Tidak ada proses serah terima</h4>
                        <p class="text-xs sm:text-sm text-stone-500 max-w-md mx-auto">
                            Proses serah terima akan otomatis muncul di sini setelah permohonan adopsi disetujui oleh Petugas atau Super Admin.
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- Pagination --}}
            @if ($handovers->hasPages())
                <div class="pt-4">
                    {{ $handovers->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
