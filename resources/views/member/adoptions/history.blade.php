<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <x-cute-animal-svg name="medal-pup" size="54" class="shrink-0 af-mbr-float" />
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#9d174d]">Aktivitas Adopsi</span>
                    <h1 class="text-2xl font-bold text-[#4a1428] font-serif mt-0.5">Riwayat Adopsi Selesai</h1>
                    <p class="text-sm text-stone-600">Daftar proses adopsi yang telah resmi selesai hingga tahap serah terima satwa.</p>
                </div>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#631b37]/10 text-[#631b37] border border-[#631b37]/20 shrink-0">
                <x-lucide-icon name="award" size="15" class="text-[#be185d]" />
                <span>Arsip Baca-Saja ({{ $completedHandovers->total() }} Selesai)</span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        @if ($completedHandovers->isEmpty())
            <div class="rounded-3xl bg-[#fffdf9] border border-[#e6d5da] p-12 text-center max-w-xl mx-auto shadow-sm">
                <div class="flex justify-center mb-3">
                    <x-cute-animal-svg name="medal-pup" size="96" class="af-mbr-float" />
                </div>
                <h3 class="text-lg font-bold text-[#4a1428] font-serif">Belum Ada Adopsi Selesai</h3>
                <p class="text-sm text-stone-500 mt-1 leading-relaxed">
                    Riwayat ini hanya mencatat proses adopsi yang telah melewati persetujuan Petugas dan selesai dikonfirmasi pada tahap serah terima.
                </p>
                <div class="mt-6 flex items-center justify-center gap-3 flex-wrap">
                    <a href="{{ route('member.applications.index') }}"
                       class="px-4 py-2.5 rounded-xl border border-[#e6d5da] text-[#631b37] text-xs font-bold hover:bg-rose-50 transition">
                        Lihat Pengajuan Aktif
                    </a>
                    <a href="{{ route('public.announcements.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#631b37] to-[#9d174d] text-[#f3c87b] text-xs font-bold hover:brightness-110 shadow-sm transition">
                        Jelajahi Katalog Hewan
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                @foreach ($completedHandovers as $handover)
                    @php
                        $app = $handover->application;
                        $announcement = $app?->announcement;
                        $animal = $announcement?->animal;
                        $photo = $animal?->photos->firstWhere('is_primary', true) ?? $animal?->photos->first();
                        $roleInAdoption = ($app?->applicant_id === $user->id) ? 'Sebagai Adopter' : 'Sebagai Pemilik Awal';
                    @endphp
                    <article class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm overflow-hidden flex flex-col af-playful-card">
                        <div class="p-5 bg-gradient-to-r from-[#5b1834] to-[#86254a] text-white flex items-center gap-4">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden border-2 border-[#f3c87b]/60 shrink-0 bg-white/10 flex items-center justify-center">
                                @if ($photo)
                                    <img src="{{ $photo?->photo_url ?? asset('images/category-dog.jpg') }}" alt="{{ $animal->name ?? 'Hewan' }}" class="w-full h-full object-cover">
                                @else
                                    <x-lucide-icon name="paw-print" size="26" class="text-[#f3c87b]" />
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-[#f3c87b]/20 text-[#f3c87b] border border-[#f3c87b]/35">
                                        {{ $roleInAdoption }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/25 text-emerald-100 border border-emerald-300/35">
                                        Adopsi Selesai
                                    </span>
                                </div>
                                <h3 class="font-bold text-lg font-serif text-white truncate mt-1">
                                    {{ $animal->name ?? $announcement->title ?? 'Hewan Adopsi' }}
                                </h3>
                                <p class="text-xs text-rose-100/80 truncate">
                                    {{ $animal?->animalType?->animalCategory?->name ?? 'Hewan' }} • {{ $animal?->animalType?->name ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="p-5 space-y-3 text-xs flex-1">
                            <div class="grid grid-cols-2 gap-3 bg-[#fdf6f8] rounded-xl p-3 border border-[#f0dce2]">
                                <div>
                                    <span class="text-stone-500 block">Tanggal Selesai</span>
                                    <strong class="text-[#4a1428]">{{ $handover->completed_at?->format('d M Y, H:i') ?? '-' }} WIB</strong>
                                </div>
                                <div>
                                    <span class="text-stone-500 block">Metode Serah Terima</span>
                                    <strong class="text-[#4a1428]">{{ $handover->handover_method ? ucfirst(str_replace('_', ' ', $handover->handover_method)) : 'Koordinasi Langsung' }}</strong>
                                </div>
                            </div>

                            <div class="space-y-1.5 text-stone-600">
                                <div class="flex items-center justify-between gap-2">
                                    <span>Konfirmasi Pemilik:</span>
                                    <strong class="text-emerald-700">
                                        {{ $handover->owner_confirmed_at ? $handover->owner_confirmed_at->format('d M Y, H:i') : 'Terkonfirmasi' }}
                                    </strong>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span>Konfirmasi Adopter:</span>
                                    <strong class="text-emerald-700">
                                        {{ $handover->adopter_confirmed_at ? $handover->adopter_confirmed_at->format('d M Y, H:i') : 'Terkonfirmasi' }}
                                    </strong>
                                </div>
                                @if ($handover->handover_location)
                                    <div class="flex items-center justify-between gap-2">
                                        <span>Lokasi Serah Terima:</span>
                                        <strong class="text-[#4a1428] text-right">{{ $handover->handover_location }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="px-5 py-3.5 bg-[#faf2f4] border-t border-[#f0dce2] flex items-center justify-between gap-3">
                            <span class="text-[11px] text-stone-500">Pengumuman #{{ $announcement?->id ?? '-' }}</span>
                            <a href="{{ route('handovers.show', $handover) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#631b37] text-[#f3c87b] text-xs font-bold hover:bg-[#4a1428] transition">
                                <x-lucide-icon name="eye" size="13" />
                                <span>Detail Serah Terima</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($completedHandovers->hasPages())
                <div class="pt-2">
                    {{ $completedHandovers->links() }}
                </div>
            @endif
        @endif
    </div>
</x-app-layout>
