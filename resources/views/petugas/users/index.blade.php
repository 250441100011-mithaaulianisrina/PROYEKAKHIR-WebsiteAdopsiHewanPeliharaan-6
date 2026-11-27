<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#8c6422]">Master Data &amp; Konten</span>
                <h1 class="text-2xl font-bold text-[#0c1b3a] font-serif mt-0.5">Manajemen Pengguna</h1>
                <p class="text-sm text-stone-600">Daftar seluruh pengguna terdaftar beserta role dan status aktifnya (mode hanya-baca).</p>
            </div>
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold bg-[#0c1b3a]/10 text-[#0c1b3a] border border-[#0c1b3a]/15">
                <x-lucide-icon name="eye" size="15" class="text-[#1d3b72]" />
                <span>Akses Hanya-Baca (Read-Only)</span>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">

        {{-- Jewel-Tone Summary Cards + Glow --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3.5">
            <div class="rounded-2xl p-4 bg-gradient-to-br from-[#1f2428] to-[#2d343a] af-glow-amber af-shimmer-card text-white border border-[#f3c87b]/25">
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#f3c87b]">Total Akun</span>
                <p class="text-2xl font-bold mt-1">{{ $counts['all'] }}</p>
            </div>
            <div class="rounded-2xl p-4 bg-gradient-to-br from-[#311b47] to-[#472966] af-glow-plum af-shimmer-card text-white border border-purple-300/20">
                <span class="text-[11px] font-bold uppercase tracking-wider text-purple-200">Super Admin</span>
                <p class="text-2xl font-bold mt-1">{{ $counts['admin'] }}</p>
            </div>
            <div class="rounded-2xl p-4 bg-gradient-to-br from-[#0c1b3a] to-[#1d3b72] af-glow-navy af-shimmer-card text-white border border-sky-300/20">
                <span class="text-[11px] font-bold uppercase tracking-wider text-sky-200">Petugas</span>
                <p class="text-2xl font-bold mt-1">{{ $counts['petugas'] }}</p>
            </div>
            <div class="rounded-2xl p-4 bg-gradient-to-br from-[#193027] to-[#234739] af-glow-emerald af-shimmer-card text-white border border-emerald-300/20">
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-200">Member</span>
                <p class="text-2xl font-bold mt-1">{{ $counts['member'] }}</p>
            </div>
            <div class="rounded-2xl p-4 bg-gradient-to-br from-[#133b42] to-[#1c545e] af-glow-teal af-shimmer-card text-white border border-teal-300/20">
                <span class="text-[11px] font-bold uppercase tracking-wider text-teal-200">Akun Aktif</span>
                <p class="text-2xl font-bold mt-1">{{ $counts['active'] }}</p>
            </div>
            <div class="rounded-2xl p-4 bg-gradient-to-br from-[#4a1525] to-[#681e34] af-glow-burgundy af-shimmer-card text-white border border-rose-300/20">
                <span class="text-[11px] font-bold uppercase tracking-wider text-rose-200">Nonaktif</span>
                <p class="text-2xl font-bold mt-1">{{ $counts['inactive'] }}</p>
            </div>
        </div>

        {{-- Role Tabs --}}
        <div class="flex flex-wrap items-center gap-2">
            @php
                $tabs = [
                    'all' => ['label' => 'Semua Role', 'count' => $counts['all']],
                    'Super Admin' => ['label' => 'Super Admin', 'count' => $counts['admin']],
                    'Petugas' => ['label' => 'Petugas', 'count' => $counts['petugas']],
                    'Member' => ['label' => 'Member', 'count' => $counts['member']],
                ];
            @endphp
            @foreach ($tabs as $key => $tab)
                <a href="{{ route('petugas.users.index', array_merge(request()->query(), ['role' => $key, 'page' => 1])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border transition
                   {{ $role === $key ? 'bg-[#0c1b3a] text-[#f3c87b] border-[#0c1b3a] shadow-md' : 'bg-white text-stone-700 border-[#d9ceb8] hover:bg-[#fcfaf5]' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $role === $key ? 'bg-[#f3c87b]/20 text-[#f3c87b]' : 'bg-stone-100 text-stone-700' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        {{-- Search & Filter Bar --}}
        <form method="GET" action="{{ route('petugas.users.index') }}" class="bg-[#0c1b3a] text-white rounded-2xl p-4 shadow-md border border-sky-300/15">
            <input type="hidden" name="role" value="{{ $role }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div class="lg:col-span-2 relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, telepon, atau kota..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder-sky-200/70 focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <x-lucide-icon name="search" size="15" class="absolute left-3 top-2.5 text-[#f3c87b]" />
                </div>

                <select name="status" class="text-xs rounded-xl bg-[#162b57] border border-white/20 text-white focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <option value="all" @selected($status === 'all')>Semua Status ({{ $counts['all'] }})</option>
                    <option value="active" @selected($status === 'active')>Aktif ({{ $counts['active'] }})</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif ({{ $counts['inactive'] }})</option>
                </select>

                <select name="sort" class="text-xs rounded-xl bg-[#162b57] border border-white/20 text-white focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <option value="role_name" @selected($sort === 'role_name')>Urutan Role (Admin → Petugas → Member)</option>
                    <option value="name_asc" @selected($sort === 'name_asc')>Nama (A - Z)</option>
                    <option value="name_desc" @selected($sort === 'name_desc')>Nama (Z - A)</option>
                    <option value="latest" @selected($sort === 'latest')>Terbaru Bergabung</option>
                    <option value="oldest" @selected($sort === 'oldest')>Terlama Bergabung</option>
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#0c1b3a] hover:bg-[#e7b863] transition shadow">
                        <x-lucide-icon name="filter" size="14" />
                        <span>Terapkan</span>
                    </button>
                    <a href="{{ route('petugas.users.index') }}" class="p-2 rounded-xl border border-white/20 text-white hover:bg-white/10 transition" title="Reset Filter">
                        <x-lucide-icon name="rotate-ccw" size="14" />
                    </a>
                </div>
            </div>
        </form>

        {{-- Table (Warm Ivory Surface + Royal Midnight Navy Header) --}}
        <div class="af-warm-card rounded-2xl border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#dfd4be] text-sm">
                    <thead class="bg-[#0c1b3a] text-[#f3c87b] uppercase tracking-wider text-xs font-bold">
                        <tr>
                            <th class="px-4 py-4 text-left">Pengguna</th>
                            <th class="px-4 py-4 text-left">Role</th>
                            <th class="px-4 py-4 text-left">Kontak &amp; Lokasi</th>
                            <th class="px-4 py-4 text-left">Status Akun</th>
                            <th class="px-4 py-4 text-left">Terdaftar</th>
                            <th class="px-4 py-4 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#e6dcc8] bg-[#fcf8f0]">
                        @forelse ($users as $user)
                            @php $uRole = $user->getRoleNames()->first() ?? 'Member'; @endphp
                            <tr class="even:bg-[#f5eee0]/60 hover:bg-[#efe6d5]/80 transition">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover border-2 border-[#d9ceb8] shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-bold text-[#0c1b3a] truncate">{{ $user->name }}</p>
                                            <p class="text-xs text-stone-500 truncate">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold shadow-xs
                                        @if($uRole === 'Super Admin') bg-[#311b47] text-[#f3c87b] border border-purple-400/30
                                        @elseif($uRole === 'Petugas') bg-[#0c1b3a] text-sky-100 border border-sky-400/30
                                        @else bg-[#193027] text-emerald-100 border border-emerald-400/30 @endif">
                                        <x-lucide-icon :name="$uRole === 'Super Admin' ? 'shield-check' : ($uRole === 'Petugas' ? 'badge-check' : 'user')" size="12" />
                                        {{ $uRole }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="text-stone-800 font-medium text-xs">{{ $user->phone ?: '-' }}</p>
                                    <p class="text-xs text-stone-500">{{ collect([$user->city, $user->province])->filter()->implode(', ') ?: 'Lokasi belum diisi' }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold
                                        {{ $user->is_active ? 'bg-emerald-700 text-white' : 'bg-[#4a1525] text-rose-100' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-200' : 'bg-rose-300' }}"></span>
                                        {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-stone-600 text-xs">
                                    {{ $user->created_at?->format('d M Y') }}
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a href="{{ route('petugas.users.show', $user) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#0c1b3a] text-[#f3c87b] hover:bg-[#1d3b72] text-xs font-semibold transition shadow-xs">
                                        <x-lucide-icon name="eye" size="13" />
                                        <span>Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-stone-500">
                                    <x-lucide-icon name="users" size="28" class="mx-auto mb-2 opacity-50" />
                                    <p>Tidak ada pengguna yang sesuai dengan filter.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="px-4 py-3 border-t border-stone-100 bg-[#fcfaf5]">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
