@php
    $isMemberRole = auth()->check() && auth()->user()->hasRole('Member');
    $isPetugasRole = auth()->check() && auth()->user()->hasRole('Petugas');
    $titleColor = $isMemberRole ? 'text-[#4a1428]' : ($isPetugasRole ? 'text-[#0c1b3a]' : 'text-[#193027]');
    $labelColor = $isMemberRole ? 'text-[#9d174d]' : ($isPetugasRole ? 'text-[#1d3b72]' : 'text-[#8B5E3C]');
    $btnStyle = $isMemberRole
        ? 'bg-gradient-to-r from-[#631b37] to-[#9d174d] text-white hover:opacity-95'
        : ($isPetugasRole ? 'bg-[#0c1b3a] text-[#f3c87b] hover:bg-[#1d3b72]' : 'bg-[#193027] text-[#f3c87b] hover:bg-[#11221b]');
    $bannerGrad = $isMemberRole
        ? 'from-[#4a1428] via-[#631b37] to-[#9d174d] border-[#f3c87b]/35'
        : ($isPetugasRole ? 'from-[#0c1b3a] via-[#10244d] to-[#1d3b72] border-sky-400/30' : 'from-[#193027] via-[#214135] to-[#2c5344] border-[#d99b26]/30 af-glow-emerald');
    $bannerSubColor = $isMemberRole ? 'text-rose-100/90' : ($isPetugasRole ? 'text-sky-100/90' : 'text-emerald-100/90');
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest {{ $labelColor }}">Konsultasi Satwa</span>
                <h1 class="text-2xl font-bold {{ $titleColor }} font-serif mt-0.5">
                    Pesan &amp; Konsultasi AnimalFriends
                </h1>
                <p class="text-sm text-stone-600 mt-0.5">
                    Tanyakan kondisi kesehatan, vaksinasi, karakter, atau informasi hewan kepada tim AnimalFriends sebelum mengajukan adopsi.
                </p>
            </div>
            <a href="{{ route('public.announcements.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm transition {{ $btnStyle }}">
                <x-lucide-icon name="paw-print" size="15" />
                <span>Jelajahi Katalog Hewan</span>
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        {{-- Luxury Welcome Banner with Cute Helper Dog Illustration --}}
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r {{ $bannerGrad }} text-white p-5 sm:p-6 border af-shimmer-card shadow-lg">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-5 relative z-10">
                <div class="space-y-2 max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#f3c87b]/15 border border-[#f3c87b]/30 text-[#f3c87b] text-[11px] font-bold uppercase tracking-wider">
                        <x-lucide-icon name="paw-print" size="13" />
                        <span>Layanan Konsultasi Tim AnimalFriends</span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-bold font-serif text-[#FFFDF8]">
                        Tanya Jawab Langsung dengan Tim Pendamping Adopsi
                    </h2>
                    <p class="text-xs sm:text-sm {{ $bannerSubColor }} leading-relaxed">
                        Setiap ruang konsultasi otomatis terhubung dengan informasi hewan yang Anda pilih. Tim Petugas kami akan menjawab pertanyaan Anda dan membantu konfirmasi ke pemilik hewan bila diperlukan.
                    </p>
                </div>
                <div class="shrink-0 flex items-center gap-3">
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-2xl overflow-hidden border-2 border-[#f3c87b]/60 shadow-xl bg-[#FAF0DC]">
                        <img src="{{ asset('images/chat/chat-helper-dog.jpg') }}" alt="Sahabat AnimalFriends" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>

        {{-- Direct Chat CTA: Chat langsung dengan Tim tanpa konteks pengumuman --}}
        @auth
            @if(auth()->user()->hasRole('Member'))
            <div class="rounded-2xl bg-gradient-to-r from-[#5b1834] via-[#7c2247] to-[#5b1834] text-white p-5 border border-[#f3c87b]/30 shadow-md">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center shrink-0 mt-0.5">
                            <x-lucide-icon name="message-circle" size="20" />
                        </span>
                        <div>
                            <h3 class="font-bold text-sm sm:text-base font-serif text-[#f3c87b]">Butuh Bantuan dari Tim AnimalFriends?</h3>
                            <p class="text-xs text-rose-100/85 mt-0.5 leading-relaxed">
                                Memiliki pertanyaan mengenai proses adopsi, cara menggunakan website, persyaratan pengajuan, atau informasi umum lainnya? Hubungi tim AnimalFriends melalui percakapan langsung.
                            </p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('conversations.start-direct') }}" class="shrink-0">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#f3c87b] text-[#4a1428] text-xs font-bold hover:bg-[#e8b863] transition shadow-md whitespace-nowrap">
                            <x-lucide-icon name="send" size="14" />
                            <span>Chat dengan Tim AnimalFriends</span>
                        </button>
                    </form>
                </div>
            </div>
            @endif
        @endauth

        {{-- Empty state: belum ada percakapan (tidak akan redirect karena conv belum ada) --}}
        <div class="af-warm-card rounded-3xl border overflow-hidden">
            <div class="p-10 sm:p-14 text-center bg-[#FFFDF8] space-y-4">
                <div class="w-44 h-44 mx-auto rounded-3xl overflow-hidden border-2 border-[#CDB58F] shadow-lg bg-[#FAF0DC]">
                    <img src="{{ asset('images/chat/chat-empty-pets.jpg') }}" alt="Belum ada konsultasi" class="w-full h-full object-cover">
                </div>
                <div class="space-y-1.5 max-w-md mx-auto">
                    <h3 class="text-lg font-bold {{ $titleColor }} font-serif">Belum Ada Riwayat Konsultasi</h3>
                    <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                        Buka detail hewan yang Anda minati di Katalog Hewan, lalu klik tombol <strong>Tanyakan Hewan Ini</strong> untuk berkonsultasi langsung dengan tim AnimalFriends.
                        Atau gunakan tombol <strong>Chat dengan Tim AnimalFriends</strong> di atas untuk pertanyaan umum.
                    </p>
                </div>
                <div class="pt-2">
                    <a href="{{ route('public.announcements.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold shadow-sm transition {{ $btnStyle }}">
                        <x-lucide-icon name="search" size="14" />
                        <span>Jelajahi Katalog Hewan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
