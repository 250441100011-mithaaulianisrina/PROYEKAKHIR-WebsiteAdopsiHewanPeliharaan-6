<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#8c6422]">Master Data &amp; Akses</span>
                <h1 class="text-2xl font-bold text-[#193027] font-serif mt-0.5">Manajemen Pengguna</h1>
                <p class="text-sm text-stone-600">Kelola akun Super Admin, Petugas, dan Member beserta role dan status aktifnya.</p>
            </div>
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-user-create'))"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#193027] text-[#f3c87b] hover:bg-[#11221b] shadow-md transition">
                <x-lucide-icon name="plus-circle" size="17" />
                <span>Tambah Pengguna</span>
            </button>
        </div>
    </x-slot>

    <div x-data="{
        showCreateModal: false,
        showEditModal: false,
        editUser: { id: null, name: '', email: '', role: 'Member', is_active: 1 },
        openEdit(user) {
            this.editUser = {
                id: user.id,
                name: user.name,
                email: user.email,
                role: user.role,
                is_active: user.is_active ? 1 : 0
            };
            this.showEditModal = true;
        }
    }"
    @open-user-create.window="showCreateModal = true"
    class="space-y-6">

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
            <div class="rounded-2xl p-4 bg-gradient-to-br from-[#162447] to-[#1f3466] af-glow-navy af-shimmer-card text-white border border-sky-300/20">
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
                <a href="{{ route('super-admin.users.index', array_merge(request()->query(), ['role' => $key, 'page' => 1])) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border transition
                   {{ $role === $key ? 'bg-[#193027] text-[#f3c87b] border-[#193027] shadow-md' : 'bg-white text-stone-700 border-[#d9ceb8] hover:bg-[#fcfaf5]' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $role === $key ? 'bg-[#f3c87b]/20 text-[#f3c87b]' : 'bg-stone-100 text-stone-700' }}">{{ $tab['count'] }}</span>
                </a>
            @endforeach
        </div>

        {{-- Search & Filter Bar --}}
        <form method="GET" action="{{ route('super-admin.users.index') }}" class="bg-[#162447] text-white rounded-2xl p-4 shadow-md border border-sky-300/15">
            <input type="hidden" name="role" value="{{ $role }}">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div class="lg:col-span-2 relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, telepon, atau kota..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder-sky-200/70 focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <x-lucide-icon name="search" size="15" class="absolute left-3 top-2.5 text-[#f3c87b]" />
                </div>

                <select name="status" class="text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <option value="all" @selected($status === 'all')>Semua Status ({{ $counts['all'] }})</option>
                    <option value="active" @selected($status === 'active')>Aktif ({{ $counts['active'] }})</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif ({{ $counts['inactive'] }})</option>
                </select>

                <select name="sort" class="text-xs rounded-xl bg-[#0f1933] border border-white/20 text-white focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <option value="role_name" @selected($sort === 'role_name')>Urutan Role (Admin → Petugas → Member)</option>
                    <option value="name_asc" @selected($sort === 'name_asc')>Nama (A - Z)</option>
                    <option value="name_desc" @selected($sort === 'name_desc')>Nama (Z - A)</option>
                    <option value="latest" @selected($sort === 'latest')>Terbaru Bergabung</option>
                    <option value="oldest" @selected($sort === 'oldest')>Terlama Bergabung</option>
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#e7b863] transition shadow">
                        <x-lucide-icon name="filter" size="14" />
                        <span>Terapkan</span>
                    </button>
                    <a href="{{ route('super-admin.users.index') }}" class="p-2 rounded-xl border border-white/20 text-white hover:bg-white/10 transition" title="Reset Filter">
                        <x-lucide-icon name="rotate-ccw" size="14" />
                    </a>
                </div>
            </div>
        </form>

        {{-- Table (Warm Ivory Surface + Dark Emerald Header) --}}
        <div class="af-warm-card rounded-2xl border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#dfd4be] text-sm">
                    <thead class="bg-[#193027] text-[#f3c87b] uppercase tracking-wider text-xs font-bold">
                        <tr>
                            <th class="px-4 py-4 text-left">Pengguna</th>
                            <th class="px-4 py-4 text-left">Role</th>
                            <th class="px-4 py-4 text-left">Kontak &amp; Lokasi</th>
                            <th class="px-4 py-4 text-left">Status Akun</th>
                            <th class="px-4 py-4 text-left">Terdaftar</th>
                            <th class="px-4 py-4 text-right">Tindakan</th>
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
                                            <p class="font-bold text-[#193027] truncate">{{ $user->name }}</p>
                                            <p class="text-xs text-stone-500 truncate">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold shadow-xs
                                        @if($uRole === 'Super Admin') bg-[#311b47] text-[#f3c87b] border border-purple-400/30
                                        @elseif($uRole === 'Petugas') bg-[#162447] text-sky-100 border border-sky-400/30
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
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <button type="button"
                                                @click="openEdit({
                                                    id: {{ $user->id }},
                                                    name: @js($user->name),
                                                    email: @js($user->email),
                                                    role: @js($uRole),
                                                    is_active: {{ $user->is_active ? 'true' : 'false' }}
                                                })"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-[#162447] text-white hover:bg-[#0f1933] text-xs font-semibold transition shadow-xs"
                                                title="Edit Role &amp; Status Akun">
                                            <x-lucide-icon name="pencil" size="13" />
                                            <span>Edit</span>
                                        </button>

                                        @if ($user->id !== auth()->id())
                                            <form method="POST" action="{{ route('super-admin.users.toggle-active', $user) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="p-1.5 rounded-lg border {{ $user->is_active ? 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'border-emerald-300 bg-emerald-50 text-emerald-800 hover:bg-emerald-100' }} transition"
                                                        title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                                    <x-lucide-icon :name="$user->is_active ? 'user-x' : 'user-check'" size="14" />
                                                </button>
                                            </form>

                                            <form id="delete-user-{{ $user->id }}" method="POST" action="{{ route('super-admin.users.destroy', $user) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        @click="$dispatch('open-confirm-modal', {
                                                            title: 'Hapus Akun Pengguna',
                                                            identity: @js($user->name . ' (' . $user->email . ')'),
                                                            roleLabel: @js($uRole),
                                                            message: 'Jika pengguna memiliki riwayat adopsi/hewan, akun akan dinonaktifkan untuk menjaga integritas data. Lanjutkan?',
                                                            confirmText: 'Ya, Proses',
                                                            confirmType: 'danger',
                                                            targetForm: '#delete-user-{{ $user->id }}'
                                                        })"
                                                        class="p-1.5 rounded-lg bg-[#4a1525] text-rose-100 hover:bg-[#681e34] transition"
                                                        title="Hapus Akun">
                                                    <x-lucide-icon name="trash-2" size="14" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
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

        {{-- MODAL TAMBAH PENGGUNA --}}
        <div x-show="showCreateModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="showCreateModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-xl w-full overflow-hidden shadow-2xl border border-[#CDB58F] max-h-[90vh] flex flex-col">
                <div class="px-6 py-4 bg-gradient-to-r from-[#193027] to-[#234739] text-white flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="users" size="18" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Akun Baru</span>
                            <h3 class="text-lg font-bold font-serif">Tambah Pengguna Baru</h3>
                        </div>
                    </div>
                    <button type="button" @click="showCreateModal = false" class="p-1.5 rounded-lg text-emerald-100 hover:bg-white/10"><x-lucide-icon name="x" size="18" /></button>
                </div>
                <form method="POST" action="{{ route('super-admin.users.store') }}" enctype="multipart/form-data" class="p-6 space-y-4 text-xs overflow-y-auto">
                    @csrf
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="user" size="13" class="text-[#d99b26]" />
                            <span>Informasi Akun &amp; Role</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Nama Lengkap <span class="text-rose-600">*</span></label>
                                <input type="text" name="name" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Email <span class="text-rose-600">*</span></label>
                                <input type="email" name="email" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Role <span class="text-rose-600">*</span></label>
                                <select name="role" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                                    @foreach ($roles as $r)
                                        <option value="{{ $r->name }}" @selected($r->name === 'Petugas')>{{ $r->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Foto Profil (Opsional)</label>
                                <input type="file" name="avatar" accept="image/*" class="w-full text-xs text-stone-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-[#193027] file:text-[#f3c87b]">
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="map-pin" size="13" class="text-[#d99b26]" />
                            <span>Kontak &amp; Domisili</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Nomor Telepon</label>
                                <input type="text" name="phone" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Kota</label>
                                <input type="text" name="city" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Provinsi</label>
                                <input type="text" name="province" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="lock" size="13" class="text-[#d99b26]" />
                            <span>Keamanan Password</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Password <span class="text-rose-600">*</span></label>
                                <input type="password" name="password" required minlength="8" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Konfirmasi Password <span class="text-rose-600">*</span></label>
                                <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#F0E2C7] rounded-xl border border-[#CDB58F] p-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded text-[#193027] focus:ring-[#193027]">
                            <span class="font-bold text-[#193027]">Akun Langsung Aktif</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-[#CDB58F]/60">
                        <button type="button" @click="showCreateModal = false" class="px-4 py-2 rounded-xl border border-[#CDB58F] bg-white text-stone-700 font-semibold hover:bg-[#F0E2C7]">Batal</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-[#193027] text-[#f3c87b] font-bold hover:bg-[#11221b] shadow-sm">
                            <x-lucide-icon name="save" size="14" />
                            <span>Simpan Pengguna</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL EDIT PENGGUNA (HANYA ROLE & STATUS AKUN) --}}
        <div x-show="showEditModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="showEditModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-md w-full overflow-hidden shadow-2xl border border-[#CDB58F]">
                <div class="px-6 py-4 bg-gradient-to-r from-[#162447] to-[#1f3466] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="shield" size="17" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Pengaturan Akses Akun</span>
                            <h3 class="text-lg font-bold font-serif">Edit Role &amp; Status Akun</h3>
                        </div>
                    </div>
                    <button type="button" @click="showEditModal = false" class="p-1.5 rounded-lg text-sky-100 hover:bg-white/10"><x-lucide-icon name="x" size="18" /></button>
                </div>

                <form method="POST" :action="`{{ url('/super-admin/pengguna') }}/${editUser.id}`" class="p-6 space-y-4 text-xs">
                    @csrf
                    @method('PATCH')

                    {{-- Identitas Pengguna (Read-only) --}}
                    <div class="p-3.5 rounded-xl bg-[#193027] text-white flex items-center gap-3 shadow-sm">
                        <span class="w-9 h-9 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center shrink-0">
                            <x-lucide-icon name="user" size="18" />
                        </span>
                        <div class="min-w-0">
                            <p class="font-bold text-sm text-white truncate" x-text="editUser.name"></p>
                            <p class="text-[11px] text-emerald-100/80 truncate" x-text="editUser.email"></p>
                        </div>
                    </div>

                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#162447] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="key" size="13" class="text-[#d99b26]" />
                            <span>Pengaturan Role &amp; Status</span>
                        </p>
                        <div>
                            <label class="block font-bold text-stone-800 mb-1.5">Role Pengguna <span class="text-rose-600">*</span></label>
                            <select name="role" x-model="editUser.role" required class="w-full rounded-xl bg-white border-[#CDB58F] text-sm font-semibold text-[#193027] focus:border-[#162447] focus:ring-[#162447]">
                                @foreach ($roles as $r)
                                    <option value="{{ $r->name }}">{{ $r->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-stone-800 mb-1.5">Status Akun <span class="text-rose-600">*</span></label>
                            <select name="is_active" x-model="editUser.is_active" required class="w-full rounded-xl bg-white border-[#CDB58F] text-sm font-semibold text-[#193027] focus:border-[#162447] focus:ring-[#162447]">
                                <option value="1">Aktif (Dapat Masuk &amp; Menggunakan Sistem)</option>
                                <option value="0">Nonaktif (Akses Diblokir)</option>
                            </select>
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-[#F0E2C7] border border-[#CDB58F] text-[11px] text-stone-700 leading-relaxed">
                        Data pribadi (nama, email, telepon, domisili, password, dan foto profil) hanya dapat diubah oleh masing-masing pengguna melalui halaman <strong>Profil Saya</strong>.
                    </div>

                    <div class="flex justify-end gap-2 pt-2 border-t border-[#CDB58F]/60">
                        <button type="button" @click="showEditModal = false" class="px-4 py-2 rounded-xl border border-[#CDB58F] bg-white text-stone-700 font-semibold hover:bg-[#F0E2C7]">Batal</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-[#162447] text-[#f3c87b] font-bold hover:bg-[#0f1933] shadow-sm">
                            <x-lucide-icon name="save" size="14" />
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
