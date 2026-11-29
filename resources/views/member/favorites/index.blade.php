<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <x-cute-animal-svg name="love-kitty" size="54" class="shrink-0 af-mbr-float" />
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#9d174d]">Koleksi Pilihan Anda</span>
                    <h2 class="text-2xl font-bold text-[#4a1428] font-serif">
                        Satwa Favorit Saya
                    </h2>
                    <p class="text-sm text-stone-600 mt-0.5">
                        Koleksi calon sahabat baru yang Anda simpan untuk dipertimbangkan diadopsi.
                    </p>
                </div>
            </div>
            <a href="{{ route('public.announcements.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-gradient-to-r from-[#631b37] to-[#9d174d] text-[#f3c87b] text-xs font-bold rounded-xl hover:brightness-110 hover:-translate-y-0.5 transition-all shadow-sm shrink-0">
                <x-lucide-icon name="paw-print" size="14" />
                <span>Jelajahi Katalog Satwa</span>
                <x-lucide-icon name="arrow-right" size="14" />
            </a>
        </div>
    </x-slot>

    <div class="py-4 space-y-6">
        <div class="space-y-6">

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse ($favorites as $fav)
                    @php
                        $ann = $fav->announcement;
                        $primaryPhoto = $ann->animal->photos->firstWhere('is_primary', true) ?? $ann->animal->photos->first();
                    @endphp
                    <div class="bg-[#fffdf9] rounded-2xl shadow-sm border border-[#e6d5da] overflow-hidden hover:border-[#9d174d]/55 af-mbr-card-glow flex flex-col justify-between group">
                        <div>
                            {{-- Foto Satwa --}}
                            <div class="relative aspect-square bg-rose-50/40 overflow-hidden">
                                @if ($primaryPhoto)
                                    <img src="{{ $primaryPhoto?->photo_url ?? asset('images/category-dog.jpg') }}" alt="{{ $ann->animal->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <x-cute-animal-svg name="cat" size="64" />
                                    </div>
                                @endif

                                {{-- Urgency Badge --}}
                                @if ($ann->urgency_level === 'urgent')
                                    <span class="absolute top-3 left-3 inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white shadow animate-pulse">
                                        <x-lucide-icon name="alert-triangle" size="11" />
                                        <span>Mendesak</span>
                                    </span>
                                @endif

                                {{-- Unfavorite Button --}}
                                <form action="{{ route('member.favorites.toggle', $ann) }}" method="POST" class="absolute top-3 right-3">
                                    @csrf
                                    <button type="submit" class="w-8 h-8 rounded-full bg-white/95 backdrop-blur-sm text-rose-500 hover:text-rose-700 hover:bg-rose-50 flex items-center justify-center shadow transition-transform hover:scale-110" title="Hapus dari Favorit">
                                        <x-lucide-icon name="heart" size="16" class="fill-current" />
                                    </button>
                                </form>
                            </div>

                            <div class="p-4 space-y-2">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-[#9d174d]">{{ $ann->animal->animalType->name ?? 'Satwa' }}</span>
                                    <span class="text-xs text-stone-500">{{ $ann->city }}</span>
                                </div>
                                <h3 class="text-base font-bold text-[#4a1428] font-serif">
                                    {{ $ann->animal->name }}
                                </h3>
                                <p class="text-xs text-stone-600 line-clamp-2">
                                    {{ $ann->story ?: $ann->animal->description }}
                                </p>
                            </div>
                        </div>

                        <div class="p-4 pt-0">
                            <a href="{{ route('public.announcements.show', $ann->slug) }}"
                               class="w-full py-2.5 px-3 bg-gradient-to-r from-[#631b37] to-[#9d174d] hover:brightness-110 text-[#f3c87b] text-xs font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-1.5">
                                <span>Lihat Profil Satwa</span>
                                <x-lucide-icon name="chevron-right" size="14" />
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-[#fffdf9] rounded-3xl border border-[#e6d5da] p-12 text-center space-y-3 shadow-sm max-w-xl mx-auto">
                        <div class="mx-auto flex justify-center">
                            <x-cute-animal-svg name="love-kitty" size="96" class="af-mbr-float" />
                        </div>
                        <h4 class="text-lg font-bold text-[#4a1428] font-serif">Belum Ada Satwa Favorit</h4>
                        <p class="text-xs sm:text-sm text-stone-500 max-w-md mx-auto leading-relaxed">
                            Jelajahi katalog adopsi dan klik ikon hati pada profil hewan yang menarik perhatian Anda untuk menyimpannya di sini.
                        </p>
                        <div class="pt-2">
                            <a href="{{ route('public.announcements.index') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-[#631b37] to-[#9d174d] text-[#f3c87b] text-xs font-bold rounded-xl shadow-sm hover:brightness-110 hover:-translate-y-0.5 transition-all">
                                <x-lucide-icon name="search" size="14" />
                                <span>Buka Katalog Sekarang</span>
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            @if ($favorites->hasPages())
                <div class="pt-4">
                    {{ $favorites->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
