<x-app-layout>
    @php
        $member = Auth::user();
    @endphp

    <div class="space-y-6">

        {{-- HERO WELCOME BANNER (Deep Pink & Berry-Rose Elegance + Cute Mascot Parade) --}}
        <div class="relative rounded-3xl overflow-hidden shadow-2xl border-2 border-[#f3c87b]/55 af-shimmer-card"
             style="background: linear-gradient(135deg, #3b0d1e 0%, #631b37 52%, #8b224c 100%);">
            <img src="{{ asset('images/hero-animalfriends.jpg') }}"
                 alt="AnimalFriends Member"
                 class="absolute inset-0 w-full h-full object-cover object-center opacity-55 pointer-events-none">
            <div class="absolute inset-0 pointer-events-none"
                 style="background: linear-gradient(100deg, rgba(46,9,23,0.94) 0%, rgba(74,20,40,0.84) 48%, rgba(124,34,71,0.52) 78%, rgba(46,9,23,0.28) 100%);"></div>

            {{-- Floating Cute Decorative Ornaments --}}
            <div class="absolute top-4 right-8 text-[#f3c87b]/65 af-twinkle pointer-events-none hidden sm:block" aria-hidden="true">
                <x-lucide-icon name="sparkles" size="26" />
            </div>
            <div class="absolute bottom-3 left-1/3 opacity-15 text-[#f3c87b] pointer-events-none hidden lg:block af-float-slow" aria-hidden="true">
                <x-cute-animal-svg name="paw-heart" size="96" />
            </div>

            <div class="relative z-10 p-6 sm:p-8 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-6">
                <div class="flex flex-col sm:flex-row sm:items-center gap-5 max-w-3xl">
                    {{-- Cute Mascot Trio Parade --}}
                    <div class="shrink-0 mx-auto sm:mx-0 bg-white/10 backdrop-blur-sm border border-[#f3c87b]/40 rounded-3xl p-2.5 shadow-lg af-float-slow">
                        <x-cute-animal-svg name="welcome-parade" size="148" />
                    </div>

                    <div class="space-y-2.5 text-center sm:text-left">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-widest bg-[#f3c87b]/20 text-[#f3c87b] border border-[#f3c87b]/45 shadow-xs backdrop-blur-xs">
                            <x-lucide-icon name="heart" size="13" class="af-heartbeat text-rose-300" />
                            <span>Ruang Member AnimalFriends</span>
                            <x-lucide-icon name="sparkles" size="13" />
                        </div>
                        <h1 class="text-2xl sm:text-3xl lg:text-[2.1rem] font-bold text-white font-serif leading-tight drop-shadow-sm">
                            Selamat Datang, <span class="text-[#f3c87b]">{{ $member->name }}</span>!
                        </h1>
                        <p class="text-sm text-rose-50/95 leading-relaxed drop-shadow-xs max-w-xl">
                            Sahabat kecil menantikan perhatianmu hari ini! Pantau pengajuan adopsi, kelola promosi satwa, simpan hewan favorit, dan terhubung langsung dengan tim AnimalFriends.
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-center xl:justify-end gap-3 shrink-0">
                    <a href="{{ route('public.announcements.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#2d0916]/70 text-white border border-white/35 hover:bg-[#4a1428] hover:border-[#f3c87b]/70 hover:-translate-y-0.5 backdrop-blur-sm shadow-md transition-all duration-200">
                        <x-lucide-icon name="search" size="16" class="text-[#f3c87b]" />
                        <span>Cari Hewan di Katalog</span>
                    </a>
                    <a href="{{ route('member.animals.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold bg-gradient-to-r from-[#f3c87b] to-[#eab862] text-[#4a1428] hover:brightness-105 hover:-translate-y-0.5 hover:shadow-[0_10px_25px_rgba(243,200,123,0.45)] shadow-lg transition-all duration-200">
                        <x-lucide-icon name="plus-circle" size="16" />
                        <span>Promosikan Hewan</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- PLAYFUL QUICK SHORTCUT STRIP --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="{{ route('public.announcements.index') }}"
               class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#fffdf9] border border-[#e6d5da] hover:border-[#9d174d] shadow-xs af-playful-card group">
                <x-cute-animal-svg name="dog" size="42" class="shrink-0 af-wiggle-hover" />
                <div class="min-w-0">
                    <p class="text-xs font-bold text-[#4a1428] truncate">Jelajahi Katalog</p>
                    <p class="text-[11px] text-[#9d174d] truncate">Temukan sahabat baru</p>
                </div>
            </a>
            <a href="{{ route('member.favorites.index') }}"
               class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#fffdf9] border border-[#e6d5da] hover:border-rose-400 shadow-xs af-playful-card group">
                <x-cute-animal-svg name="love-kitty" size="42" class="shrink-0 af-wiggle-hover" />
                <div class="min-w-0">
                    <p class="text-xs font-bold text-[#4a1428] truncate">Favorit Saya</p>
                    <p class="text-[11px] text-rose-600 truncate">{{ $stats['my_favorites'] }} satwa disimpan</p>
                </div>
            </a>
            <a href="{{ route('conversations.index') }}"
               class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#fffdf9] border border-[#e6d5da] hover:border-sky-400 shadow-xs af-playful-card group">
                <x-cute-animal-svg name="bird" size="42" class="shrink-0 af-wiggle-hover" />
                <div class="min-w-0">
                    <p class="text-xs font-bold text-[#4a1428] truncate">Chat &amp; Konsultasi</p>
                    <p class="text-[11px] text-sky-700 truncate">Ngobrol dengan pemilik</p>
                </div>
            </a>
            <a href="{{ route('member.adoptions.history') }}"
               class="flex items-center gap-3 p-3.5 rounded-2xl bg-[#fffdf9] border border-[#e6d5da] hover:border-purple-400 shadow-xs af-playful-card group">
                <x-cute-animal-svg name="medal-pup" size="42" class="shrink-0 af-wiggle-hover" />
                <div class="min-w-0">
                    <p class="text-xs font-bold text-[#4a1428] truncate">Riwayat Adopsi</p>
                    <p class="text-[11px] text-purple-700 truncate">Arsip serah terima</p>
                </div>
            </a>
        </div>

        {{-- COLORFUL VIBRANT PERSONAL KPI CARDS (Deep Pink + Colorful Palette) --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            <a href="{{ route('member.applications.index') }}"
               class="relative overflow-hidden rounded-2xl p-4 bg-gradient-to-br from-[#631b37] to-[#9d174d] text-white border border-rose-300/30 shadow-md af-mbr-card-glow group">
                <div class="absolute -right-2 -bottom-2 opacity-20 group-hover:opacity-35 group-hover:scale-110 transition-all pointer-events-none">
                    <x-cute-animal-svg name="dog" size="48" />
                </div>
                <div class="flex items-center justify-between relative z-10">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-rose-200">Pengajuan Aktif</span>
                    <x-lucide-icon name="clipboard-list" size="17" class="text-[#f3c87b]" />
                </div>
                <p class="text-2xl font-bold mt-2 relative z-10">{{ number_format($stats['running_applications']) }}</p>
                <p class="text-[11px] text-rose-100/85 mt-1 relative z-10">Total {{ $stats['my_applications'] }} pengajuan</p>
            </a>

            <a href="{{ route('member.animals.index') }}"
               class="relative overflow-hidden rounded-2xl p-4 bg-gradient-to-br from-[#5b21b6] to-[#7c3aed] text-white border border-violet-300/30 shadow-md af-mbr-card-glow group">
                <div class="absolute -right-2 -bottom-2 opacity-20 group-hover:opacity-35 group-hover:scale-110 transition-all pointer-events-none">
                    <x-cute-animal-svg name="cat" size="48" />
                </div>
                <div class="flex items-center justify-between relative z-10">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-violet-200">Promosi Saya</span>
                    <x-lucide-icon name="megaphone" size="17" class="text-[#f3c87b]" />
                </div>
                <p class="text-2xl font-bold mt-2 relative z-10">{{ number_format($stats['my_animals']) }}</p>
                <p class="text-[11px] text-violet-100/85 mt-1 relative z-10">{{ $stats['active_listings'] }} tayang di katalog</p>
            </a>

            <a href="{{ route('member.animals.index', ['status' => 'pending']) }}"
               class="relative overflow-hidden rounded-2xl p-4 bg-gradient-to-br from-[#0369a1] to-[#0284c7] text-white border border-sky-300/30 shadow-md af-mbr-card-glow group">
                <div class="absolute -right-2 -bottom-2 opacity-20 group-hover:opacity-35 group-hover:scale-110 transition-all pointer-events-none">
                    <x-cute-animal-svg name="bird" size="48" />
                </div>
                <div class="flex items-center justify-between relative z-10">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-sky-200">Menunggu Cek</span>
                    <x-lucide-icon name="clock" size="17" class="text-[#f3c87b]" />
                </div>
                <p class="text-2xl font-bold mt-2 relative z-10">{{ number_format($stats['pending_listings']) }}</p>
                <p class="text-[11px] text-sky-100/85 mt-1 relative z-10">Antrean verifikasi</p>
            </a>

            <a href="{{ route('member.animals.index', ['status' => 'revision_requested']) }}"
               class="relative overflow-hidden rounded-2xl p-4 bg-gradient-to-br from-[#c2410c] to-[#ea580c] text-white border border-orange-300/30 shadow-md af-mbr-card-glow group">
                <div class="absolute -right-2 -bottom-2 opacity-20 group-hover:opacity-35 group-hover:scale-110 transition-all pointer-events-none">
                    <x-cute-animal-svg name="rabbit" size="48" />
                </div>
                <div class="flex items-center justify-between relative z-10">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-orange-200">Perlu Revisi</span>
                    <x-lucide-icon name="alert-circle" size="17" class="text-[#f3c87b]" />
                </div>
                <p class="text-2xl font-bold mt-2 relative z-10">{{ number_format($stats['revision_listings']) }}</p>
                <p class="text-[11px] text-orange-100/85 mt-1 relative z-10">Butuh perbaikan Anda</p>
            </a>

            <a href="{{ route('member.favorites.index') }}"
               class="relative overflow-hidden rounded-2xl p-4 bg-gradient-to-br from-[#be185d] to-[#e11d48] text-white border border-pink-300/30 shadow-md af-mbr-card-glow group">
                <div class="absolute -right-2 -bottom-2 opacity-20 group-hover:opacity-35 group-hover:scale-110 transition-all pointer-events-none">
                    <x-cute-animal-svg name="love-kitty" size="48" />
                </div>
                <div class="flex items-center justify-between relative z-10">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-pink-200">Favorit Saya</span>
                    <x-lucide-icon name="heart" size="17" class="text-pink-200" />
                </div>
                <p class="text-2xl font-bold mt-2 relative z-10">{{ number_format($stats['my_favorites']) }}</p>
                <p class="text-[11px] text-pink-100/85 mt-1 relative z-10">Satwa disimpan</p>
            </a>

            <a href="{{ route('notifications.index') }}"
               class="relative overflow-hidden rounded-2xl p-4 bg-gradient-to-br from-[#0f766e] to-[#0d9488] text-white border border-teal-300/35 shadow-md af-mbr-card-glow group">
                <div class="absolute -right-2 -bottom-2 opacity-20 group-hover:opacity-35 group-hover:scale-110 transition-all pointer-events-none text-[#f3c87b]">
                    <x-cute-animal-svg name="turtle" size="46" />
                </div>
                <div class="flex items-center justify-between relative z-10">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-teal-100">Notifikasi</span>
                    <x-lucide-icon name="bell" size="17" class="text-[#f3c87b]" />
                </div>
                <p class="text-2xl font-bold mt-2 relative z-10">{{ number_format($stats['unread_notifications']) }}</p>
                <p class="text-[11px] text-teal-100/85 mt-1 relative z-10">Belum dibaca</p>
            </a>
        </div>

        {{-- DEADLINE ALERT BANNER (If Member has listings approaching deadline) --}}
        @if ($approachingDeadlineListings->isNotEmpty())
            <div class="rounded-2xl bg-gradient-to-r from-[#5b1834] to-[#86254a] text-white p-5 shadow-md border border-[#f3c87b]/40">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-start gap-3">
                        <span class="w-10 h-10 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center shrink-0">
                            <x-lucide-icon name="calendar-clock" size="20" />
                        </span>
                        <div>
                            <h3 class="font-bold text-sm sm:text-base font-serif text-[#f3c87b]">Pengumuman Mendekati Tenggat Waktu</h3>
                            <p class="text-xs text-rose-100/90 mt-0.5">
                                {{ $approachingDeadlineListings->count() }} pengumuman Anda akan segera berakhir dalam 7 hari ke depan atau sudah melewati batas waktu.
                            </p>
                        </div>
                    </div>
                    <a href="{{ route('member.animals.index') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#f3c87b] text-[#4a1428] text-xs font-bold hover:bg-[#f7d494] transition shrink-0">
                        <span>Kelola Pengumuman</span>
                        <x-lucide-icon name="arrow-right" size="14" />
                    </a>
                </div>
                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($approachingDeadlineListings as $dlItem)
                        @php
                            $daysLeft = $dlItem->daysUntilDeadlineWib();
                        @endphp
                        <a href="{{ route('member.animals.show', $dlItem->animal_id) }}"
                           class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 transition">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-white truncate">{{ $dlItem->animal->name ?? $dlItem->title }}</p>
                                <p class="text-[11px] text-rose-100/80">Batas: {{ $dlItem->deadlineAtWib()?->format('d M Y') ?? '-' }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold shrink-0 {{ ($daysLeft !== null && $daysLeft < 0) ? 'bg-rose-500 text-white' : 'bg-[#f3c87b] text-[#4a1428]' }}">
                                {{ $daysLeft !== null && $daysLeft < 0 ? 'Terlewati' : 'H-' . max(0, (int) $daysLeft) }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- MAIN 2-COLUMN OPERATIONAL SECTION --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- LEFT: Pengajuan Adopsi Terbaru --}}
            <div class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm overflow-hidden af-playful-card">
                <div class="px-5 py-4 bg-gradient-to-r from-[#5b1834] to-[#86254a] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <x-cute-animal-svg name="dog" size="34" class="shrink-0" />
                        <div>
                            <h3 class="font-bold text-sm">Pengajuan Adopsi Terbaru</h3>
                            <p class="text-[11px] text-rose-100/85">Status permohonan yang Anda ajukan</p>
                        </div>
                    </div>
                    <a href="{{ route('member.applications.index') }}" class="text-xs font-bold text-[#f3c87b] hover:underline">
                        Lihat Semua
                    </a>
                </div>

                <div class="divide-y divide-[#f2e6ea]">
                    @forelse ($myRecentApplications as $app)
                        @php
                            $animal = $app->announcement?->animal;
                            $photo = $animal?->photos->firstWhere('is_primary', true) ?? $animal?->photos->first();
                            $badgeMap = [
                                'pending' => ['Menunggu', 'bg-amber-100 text-amber-800'],
                                'in_review' => ['Diperiksa', 'bg-sky-100 text-sky-800'],
                                'revision_requested' => ['Perlu Revisi', 'bg-orange-100 text-orange-800'],
                                'approved' => ['Disetujui', 'bg-emerald-100 text-emerald-800'],
                                'completed' => ['Selesai', 'bg-purple-100 text-purple-800'],
                                'rejected' => ['Ditolak', 'bg-rose-100 text-rose-800'],
                                'cancelled' => ['Dibatalkan', 'bg-stone-100 text-stone-600'],
                            ];
                            $b = $badgeMap[$app->status] ?? [$app->status, 'bg-stone-100 text-stone-700'];
                        @endphp
                        <a href="{{ route('member.applications.show', $app) }}"
                           class="p-4 flex items-center justify-between gap-4 hover:bg-[#fdf5f7] transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-rose-50 border border-[#e6d5da] shrink-0 flex items-center justify-center">
                                    @if ($photo)
                                        <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="{{ $animal->name ?? 'Hewan' }}" class="w-full h-full object-cover">
                                    @else
                                        <x-lucide-icon name="paw-print" size="20" class="text-[#862b4e]" />
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-[#4a1428] truncate">{{ $animal->name ?? 'Hewan Adopsi' }}</p>
                                    <p class="text-xs text-stone-500 truncate">Diajukan {{ $app->submitted_at?->diffForHumans() ?? $app->created_at?->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0 {{ $b[1] }}">
                                {{ $b[0] }}
                            </span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-sm text-stone-500">
                            <x-cute-animal-svg name="happy-pets" size="92" class="mx-auto mb-2 af-mbr-float" />
                            <p class="font-medium text-[#4a1428]">Belum ada pengajuan adopsi.</p>
                            <a href="{{ route('public.announcements.index') }}" class="inline-flex items-center gap-1 mt-2 text-xs font-bold text-[#9d174d] hover:underline">
                                <span>Jelajahi Katalog Hewan</span>
                                <x-lucide-icon name="arrow-right" size="13" />
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- RIGHT: Aktivitas & Notifikasi Terbaru --}}
            <div class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm overflow-hidden af-playful-card">
                <div class="px-5 py-4 bg-gradient-to-r from-[#5b21b6] to-[#7c3aed] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <x-cute-animal-svg name="bird" size="34" class="shrink-0" />
                        <div>
                            <h3 class="font-bold text-sm">Aktivitas &amp; Notifikasi Terbaru</h3>
                            <p class="text-[11px] text-violet-100/85">Pembaruan langsung dari sistem AnimalFriends</p>
                        </div>
                    </div>
                    <a href="{{ route('notifications.index') }}" class="text-xs font-bold text-[#f3c87b] hover:underline">
                        Buka Pusat Notifikasi
                    </a>
                </div>

                <div class="divide-y divide-[#f2e6ea]">
                    @forelse ($recentNotifications as $notif)
                        @php
                            $data = $notif->data ?? [];
                            $isUnread = is_null($notif->read_at);
                        @endphp
                        <a href="{{ $data['action_url'] ?? route('notifications.index') }}"
                           class="p-4 flex items-start gap-3 hover:bg-[#fdf5f7] transition {{ $isUnread ? 'bg-rose-50/50' : '' }}">
                            <span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0 {{ $isUnread ? 'bg-[#631b37] text-[#f3c87b]' : 'bg-stone-100 text-stone-500' }}">
                                <x-lucide-icon name="bell" size="15" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="text-xs font-bold text-[#4a1428] truncate">{{ $data['title'] ?? 'Notifikasi Sistem' }}</p>
                                    @if ($isUnread)
                                        <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>
                                    @endif
                                </div>
                                <p class="text-xs text-stone-600 line-clamp-2 mt-0.5">{{ $data['message'] ?? '-' }}</p>
                                <span class="text-[10px] text-stone-400 mt-1 block">{{ $notif->created_at?->diffForHumans() }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-8 text-center text-sm text-stone-500">
                            <x-cute-animal-svg name="sleeping-cat" size="82" class="mx-auto mb-2 af-mbr-float" />
                            <p class="font-medium text-[#4a1428]">Belum ada notifikasi terbaru.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- PROMOSI HEWAN SAYA & REKOMENDASI KATALOG --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Promosi Hewan Saya --}}
            <div class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm overflow-hidden af-playful-card">
                <div class="px-5 py-4 bg-gradient-to-r from-[#0369a1] to-[#0284c7] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <x-cute-animal-svg name="cat" size="34" class="shrink-0" />
                        <div>
                            <h3 class="font-bold text-sm">Promosi Hewan Saya</h3>
                            <p class="text-[11px] text-sky-100/85">Daftar pengumuman yang Anda daftarkan</p>
                        </div>
                    </div>
                    <a href="{{ route('member.animals.index') }}" class="text-xs font-bold text-[#f3c87b] hover:underline">
                        Kelola Semua
                    </a>
                </div>

                <div class="divide-y divide-[#f2e6ea]">
                    @forelse ($myRecentAnimals as $animal)
                        @php
                            $photo = $animal->photos->firstWhere('is_primary', true) ?? $animal->photos->first();
                            $ann = $animal->adoptionAnnouncements->first();
                            $revStatus = $ann?->review_status ?? 'pending';
                        @endphp
                        <a href="{{ route('member.animals.show', $animal) }}"
                           class="p-4 flex items-center justify-between gap-4 hover:bg-[#fdf5f7] transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-sky-50 border border-[#e6d5da] shrink-0 flex items-center justify-center">
                                    @if ($photo)
                                        <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="{{ $animal->name }}" class="w-full h-full object-cover">
                                    @else
                                        <x-lucide-icon name="paw-print" size="20" class="text-[#0369a1]" />
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-[#4a1428] truncate">{{ $animal->name }}</p>
                                    <p class="text-xs text-stone-500 truncate">{{ $animal->animalType->name ?? 'Hewan' }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0
                                {{ $revStatus === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($revStatus === 'revision_requested' ? 'bg-orange-100 text-orange-800' : ($revStatus === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800')) }}">
                                {{ $revStatus === 'approved' ? 'Disetujui' : ($revStatus === 'revision_requested' ? 'Perlu Revisi' : ($revStatus === 'rejected' ? 'Ditolak' : 'Menunggu')) }}
                            </span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-sm text-stone-500">
                            <x-cute-animal-svg name="turtle" size="76" class="mx-auto mb-2 af-mbr-float" />
                            <p class="font-medium text-[#4a1428]">Anda belum mempromosikan hewan.</p>
                            <a href="{{ route('member.animals.create') }}" class="inline-flex items-center gap-1 mt-2 text-xs font-bold text-[#9d174d] hover:underline">
                                <span>Buat Pengumuman Adopsi</span>
                                <x-lucide-icon name="arrow-right" size="13" />
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Rekomendasi Katalog --}}
            <div class="rounded-2xl bg-[#fffdf9] border border-[#e6d5da] shadow-sm overflow-hidden af-playful-card">
                <div class="px-5 py-4 bg-gradient-to-r from-[#9d174d] to-[#be185d] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <x-cute-animal-svg name="rabbit" size="34" class="shrink-0" />
                        <div>
                            <h3 class="font-bold text-sm">Siap Diadopsi di Katalog</h3>
                            <p class="text-[11px] text-rose-100/85">Sahabat kecil yang menantikan keluarga baru</p>
                        </div>
                    </div>
                    <a href="{{ route('public.announcements.index') }}" class="text-xs font-bold text-[#f3c87b] hover:underline">
                        Buka Katalog
                    </a>
                </div>

                <div class="divide-y divide-[#f2e6ea]">
                    @forelse ($recommendedAnnouncements as $rec)
                        @php
                            $recAnimal = $rec->animal;
                            $recPhoto = $recAnimal?->photos->firstWhere('is_primary', true) ?? $recAnimal?->photos->first();
                        @endphp
                        <a href="{{ route('public.announcements.show', $rec->slug) }}"
                           class="p-4 flex items-center justify-between gap-4 hover:bg-[#fdf5f7] transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-12 h-12 rounded-xl overflow-hidden bg-rose-50 border border-[#e6d5da] shrink-0 flex items-center justify-center">
                                    @if ($recPhoto)
                                        <img src="{{ asset('storage/' . $recPhoto->photo_path) }}" alt="{{ $recAnimal->name ?? 'Hewan' }}" class="w-full h-full object-cover">
                                    @else
                                        <x-lucide-icon name="paw-print" size="20" class="text-[#9d174d]" />
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-[#4a1428] truncate">{{ $recAnimal->name ?? $rec->title }}</p>
                                    <p class="text-xs text-stone-500 truncate">{{ $recAnimal->animalType->name ?? 'Hewan' }} • {{ $rec->city }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#631b37] text-[#f3c87b] text-xs font-bold shrink-0 hover:bg-[#4a1428] transition">
                                <span>Lihat</span>
                                <x-lucide-icon name="arrow-right" size="13" />
                            </span>
                        </a>
                    @empty
                        <div class="p-8 text-center text-sm text-stone-500">
                            <p>Belum ada rekomendasi hewan tersedia saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
