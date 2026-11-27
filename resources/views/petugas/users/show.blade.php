<x-app-layout>
    @php
        $uRole = $user->getRoleNames()->first() ?? 'Member';
    @endphp

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('petugas.users.index') }}"
                   class="p-2 rounded-xl bg-white border border-[#d9ceb8] text-[#0c1b3a] hover:bg-[#FAF0DC] transition shadow-xs"
                   title="Kembali ke Daftar Pengguna">
                    <x-lucide-icon name="arrow-left" size="18" />
                </a>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#8c6422]">Detail Profil Pengguna</span>
                    <h1 class="text-2xl font-bold text-[#0c1b3a] font-serif mt-0.5">{{ $user->name }}</h1>
                </div>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#0c1b3a]/10 text-[#0c1b3a] border border-[#0c1b3a]/15">
                <x-lucide-icon name="eye" size="15" class="text-[#1d3b72]" />
                <span>Mode Hanya-Baca (Read-Only)</span>
            </div>
        </div>
    </x-slot>

    <div class="max-w-4xl space-y-6">

        {{-- Profile Hero Card --}}
        <div class="rounded-2xl overflow-hidden shadow-lg border border-[#CDB58F] bg-[#FAF0DC]">
            <div class="px-6 py-6 bg-gradient-to-r from-[#0c1b3a] via-[#152b59] to-[#1d3b72] text-white">
                <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                         class="w-20 h-20 rounded-2xl object-cover border-2 border-[#f3c87b]/60 shadow-md shrink-0 bg-white/10">
                    <div class="min-w-0 flex-1 space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl font-bold font-serif text-white truncate">{{ $user->name }}</h2>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold
                                @if($uRole === 'Super Admin') bg-[#311b47] text-[#f3c87b] border border-purple-400/30
                                @elseif($uRole === 'Petugas') bg-[#1d3b72] text-sky-100 border border-sky-300/30
                                @else bg-[#193027] text-emerald-100 border border-emerald-400/30 @endif">
                                <x-lucide-icon :name="$uRole === 'Super Admin' ? 'shield-check' : ($uRole === 'Petugas' ? 'badge-check' : 'user')" size="12" />
                                {{ $uRole }}
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold
                                {{ $user->is_active ? 'bg-emerald-600 text-white' : 'bg-[#4a1525] text-rose-100' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-200' : 'bg-rose-300' }}"></span>
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <p class="text-sm text-sky-100/90 flex items-center gap-2">
                            <x-lucide-icon name="mail" size="14" class="text-[#f3c87b] shrink-0" />
                            <span>{{ $user->email }}</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Detail Information Grid --}}
            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#0c1b3a] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                        <x-lucide-icon name="user" size="14" class="text-[#d99b26]" />
                        <span>Informasi Akun</span>
                    </p>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">ID Pengguna</dt>
                            <dd class="font-semibold text-[#0c1b3a]">#{{ $user->id }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">Nama Lengkap</dt>
                            <dd class="font-semibold text-[#0c1b3a] text-right">{{ $user->name }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">Email</dt>
                            <dd class="font-semibold text-[#0c1b3a] text-right break-all">{{ $user->email }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">Role</dt>
                            <dd class="font-semibold text-[#0c1b3a]">{{ $uRole }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">Status Akun</dt>
                            <dd class="font-semibold {{ $user->is_active ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#0c1b3a] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                        <x-lucide-icon name="map-pin" size="14" class="text-[#d99b26]" />
                        <span>Kontak &amp; Domisili</span>
                    </p>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">Telepon</dt>
                            <dd class="font-semibold text-[#0c1b3a] text-right">{{ $user->phone ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">Kota</dt>
                            <dd class="font-semibold text-[#0c1b3a] text-right">{{ $user->city ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">Provinsi</dt>
                            <dd class="font-semibold text-[#0c1b3a] text-right">{{ $user->province ?: '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">Verifikasi Email</dt>
                            <dd class="font-semibold text-[#0c1b3a] text-right">
                                {{ $user->email_verified_at ? $user->email_verified_at->format('d M Y H:i') : 'Belum terverifikasi' }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-stone-500">Tanggal Bergabung</dt>
                            <dd class="font-semibold text-[#0c1b3a] text-right">{{ $user->created_at?->format('d M Y H:i') ?: '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="px-6 pb-6">
                <div class="p-3.5 rounded-xl bg-[#F0E2C7] border border-[#CDB58F] text-xs text-stone-700 flex items-center justify-between gap-4 flex-wrap">
                    <span>Petugas memiliki akses hanya-baca untuk data pengguna. Perubahan role, status akun, maupun pengelolaan pengguna hanya dapat dilakukan oleh Super Admin.</span>
                    <a href="{{ route('petugas.users.index') }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#0c1b3a] text-[#f3c87b] font-bold hover:bg-[#1d3b72] transition shrink-0">
                        <x-lucide-icon name="arrow-left" size="14" />
                        <span>Kembali ke Daftar</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
