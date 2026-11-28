<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#8B5E3C]">Inbox Konsultasi Member</span>
                <h1 class="text-2xl font-bold text-[#193027] font-serif mt-0.5">Panel Chat Internal Petugas</h1>
                <p class="text-sm text-stone-600 mt-0.5">
                    Terima pertanyaan konsultasi dari Member, balas dengan cepat, dan bantu proses adopsi satwa.
                </p>
            </div>
            <a href="{{ route('petugas.applications.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold bg-[#0c1b3a] text-[#f3c87b] hover:bg-[#1d3b72] shadow-sm transition">
                <x-lucide-icon name="clipboard-check" size="15" />
                <span>Review Permohonan Adopsi</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Filter Pencarian Member --}}
        <form method="GET" action="{{ route('petugas.conversations.index') }}" class="bg-gradient-to-r from-[#0c1b3a] to-[#1d3b72] rounded-2xl border border-sky-400/25 p-4">
            <div class="flex flex-col sm:flex-row gap-3 items-center">
                <div class="relative flex-1">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama Member..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-[#FFFDF8] text-[#193027] placeholder-stone-500 border border-[#CDB58F] focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <x-lucide-icon name="search" size="15" class="absolute left-3 top-2.5 text-[#8B5E3C]" />
                </div>
                <div class="flex gap-2 shrink-0">
                    <button type="submit" class="py-2 px-4 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#0c1b3a] hover:bg-[#eab862] transition shadow-sm">
                        Cari Member
                    </button>
                    <a href="{{ route('petugas.conversations.index') }}" class="inline-flex items-center justify-center p-2 rounded-xl border border-white/25 text-white hover:bg-white/15 hover:border-[#f3c87b]/60 hover:text-[#f3c87b] transition" title="Reset Filter" aria-label="Reset Filter">
                        <x-lucide-icon name="rotate-ccw" size="14" />
                    </a>
                </div>
            </div>
        </form>

        {{-- Daftar Konsultasi --}}
        <div class="af-warm-card rounded-3xl border overflow-hidden divide-y divide-[#E4D5BC]">
            @forelse ($conversations as $conv)
                @php
                    $user = auth()->user();
                    $unreadCount = $conv->unreadCountFor($user);
                    $latestMsg = $conv->messages->sortByDesc('id')->first();
                    $animal = $conv->announcement?->animal ?? $conv->application?->announcement?->animal;
                    $primaryPhoto = $animal?->photos?->firstWhere('is_primary', true) ?? $animal?->photos?->first();
                    $hasUnread = $unreadCount > 0;
                @endphp
                <div class="p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 {{ $hasUnread ? 'bg-sky-50/40' : 'bg-[#FFFDF8]/80' }} hover:bg-[#FFFDF8] transition">
                    <div class="flex items-start gap-4 min-w-0">
                        <div class="w-14 h-14 rounded-2xl overflow-hidden border-2 {{ $hasUnread ? 'border-sky-400' : 'border-[#CDB58F]' }} shrink-0 bg-[#F0E2C7]">
                            @if ($primaryPhoto)
                                <img src="{{ $primaryPhoto?->photo_url ?? asset('images/category-dog.jpg') }}" alt="{{ $animal->name ?? 'Satwa' }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-[#1d3b72]">
                                    <x-lucide-icon name="paw-print" size="22" />
                                </div>
                            @endif
                        </div>

                        <div class="space-y-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($hasUnread)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-600 text-white">
                                        <x-lucide-icon name="mail" size="10" />
                                        <span>Pesan Baru</span>
                                    </span>
                                @endif
                                <h3 class="text-sm sm:text-base font-bold text-[#193027] font-serif">
                                    {{ $conv->member?->name ?? 'Member' }}
                                    <span class="text-xs font-normal text-stone-500">
                                        — {{ $animal ? $animal->name : 'Konsultasi Umum' }}
                                    </span>
                                </h3>
                            </div>

                            <p class="text-xs text-stone-600">
                                Member: <strong class="text-[#193027]">{{ $conv->member?->name ?? 'Member' }}</strong>
                                <span class="mx-1.5 text-stone-300">•</span>
                                Topik: <span class="text-stone-700 font-medium">{{ $animal ? ($animal->animalType?->name ?? 'Satwa Adopsi') : 'Konsultasi Umum Tim AnimalFriends' }}</span>
                                @if ($conv->adoption_application_id)
                                    <span class="mx-1.5 text-stone-300">•</span>
                                    <span class="text-emerald-700 font-semibold">Sudah Mengajukan Adopsi (#{{ $conv->adoption_application_id }})</span>
                                @endif
                            </p>

                            <p class="text-xs text-stone-500 truncate max-w-2xl">
                                @if ($latestMsg)
                                    <strong class="text-[#8B5E3C]">{{ $latestMsg->sender->name ?? 'User' }}:</strong>
                                    {{ $latestMsg->message }}
                                @else
                                    <span class="italic">Belum ada pesan.</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between lg:justify-end gap-3 shrink-0">
                        <div class="text-left lg:text-right">
                            <p class="text-[11px] text-stone-400">
                                {{ $conv->last_message_at ? $conv->last_message_at->translatedFormat('d M Y, H:i') : '-' }}
                            </p>
                            @if ($unreadCount > 0)
                                <span class="inline-flex mt-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#193027] text-[#f3c87b]">
                                    {{ $unreadCount }} pesan baru
                                </span>
                            @endif
                        </div>
                        <a href="{{ route('conversations.show', $conv) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold bg-[#0c1b3a] text-[#f3c87b] hover:bg-[#1d3b72] shadow-sm transition">
                            <x-lucide-icon name="message-circle" size="14" />
                            <span>Buka &amp; Tangani</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center bg-[#FFFDF8] space-y-3">
                    <div class="w-40 h-40 mx-auto rounded-3xl overflow-hidden border-2 border-[#CDB58F] shadow-md bg-[#FAF0DC]">
                        <img src="{{ asset('images/chat/chat-empty-pets.jpg') }}" alt="Belum ada konsultasi" class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-base font-bold text-[#193027] font-serif">Tidak Ada Konsultasi yang Perlu Ditangani</h3>
                    <p class="text-xs text-stone-500 max-w-md mx-auto">
                        @if ($search !== '')
                            Tidak ada Member dengan nama "<strong>{{ $search }}</strong>". Coba kata kunci lain.
                        @else
                            Semua pertanyaan konsultasi Member sudah ditangani atau belum ada percakapan.
                        @endif
                    </p>
                </div>
            @endforelse
        </div>

        @if ($conversations->hasPages())
            <div>{{ $conversations->links() }}</div>
        @endif
    </div>
</x-app-layout>
