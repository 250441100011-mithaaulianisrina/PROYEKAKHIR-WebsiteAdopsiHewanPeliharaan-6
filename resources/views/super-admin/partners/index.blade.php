<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#526d56]">Jejaring Kemitraan</span>
                <h1 class="text-2xl font-bold text-[#1e2d26] font-serif mt-0.5">Manajemen Mitra & Shelter</h1>
                <p class="text-sm text-stone-600">Kelola organisasi mitra pendukung adopsi yang tersinkron dengan halaman Mitra publik.</p>
            </div>
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-partner-create'))"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#233d32] text-white hover:bg-[#193027] shadow-sm transition">
                <x-lucide-icon name="plus-circle" size="17" />
                <span>Tambah Mitra Baru</span>
            </button>
        </div>
    </x-slot>

    <div x-data="{
        createModal: false,
        editModal: false,
        editPartner: {
            id: null, name: '', type: 'shelter', contact_person: '', phone: '', whatsapp: '',
            email: '', website: '', address: '', city: '', province: '', description: '',
            services_description: '', partnership_status: 'active', is_verified: true,
            social_links: { instagram: '', facebook: '', x: '', tiktok: '', youtube: '' }
        },
        openEdit(p) {
            this.editPartner = {
                ...p,
                social_links: Object.assign({ instagram: '', facebook: '', x: '', tiktok: '', youtube: '' }, p.social_links || {})
            };
            this.editModal = true;
        }
    }"
    @open-partner-create.window="createModal = true"
    class="space-y-6">

        {{-- Filter Bar (Dark Teal) --}}
        <form method="GET" action="{{ route('super-admin.partners.index') }}" class="bg-[#133b42] text-white rounded-2xl border border-teal-400/20 p-4 shadow-md">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama mitra, kota, narahubung..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder-teal-100/70">
                    <x-lucide-icon name="search" size="15" class="absolute left-3 top-2.5 text-[#f3c87b]" />
                </div>
                <select name="status" class="text-xs rounded-xl bg-[#0d282d] border border-white/20 text-white">
                    <option value="all" @selected($status === 'all')>Semua Status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                    <option value="pending" @selected($status === 'pending')>Menunggu</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#e7b863] transition">Filter</button>
                    <a href="{{ route('super-admin.partners.index') }}" title="Reset Filter" aria-label="Reset Filter" class="inline-flex items-center justify-center p-2 rounded-xl border border-white/20 text-white hover:bg-white/15 hover:border-[#f3c87b]/60 hover:text-[#f3c87b] transition">
                        <x-lucide-icon name="rotate-ccw" size="14" />
                    </a>
                </div>
            </div>
        </form>

        {{-- Table (Warm Ivory Surface + Dark Teal Header) --}}
        <div class="af-warm-card rounded-2xl border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#dfd4be] text-sm">
                    <thead class="bg-[#133b42] text-[#f3c87b] uppercase tracking-wider text-xs font-bold">
                        <tr>
                            <th class="px-4 py-3.5 text-left">Organisasi Mitra</th>
                            <th class="px-4 py-3.5 text-left">Kategori</th>
                            <th class="px-4 py-3.5 text-left">Lokasi & Kontak</th>
                            <th class="px-4 py-3.5 text-left">Koordinasi</th>
                            <th class="px-4 py-3.5 text-left">Status</th>
                            <th class="px-4 py-3.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($partners as $partner)
                            <tr class="hover:bg-[#fcfaf5]/70 transition">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <x-partner-initials :name="$partner->name" size="md" shape="rounded-xl" />
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5">
                                                <p class="font-bold text-[#1e2d26] truncate max-w-[200px]">{{ $partner->name }}</p>
                                                @if ($partner->is_verified)
                                                    <x-lucide-icon name="shield-check" size="14" class="text-emerald-600 shrink-0" />
                                                @endif
                                            </div>
                                            @if (filled($partner->contact_person))
                                                <p class="text-[11px] text-stone-500 truncate max-w-[220px]" title="PIC: {{ $partner->contact_person }}">
                                                    PIC: <span class="font-medium text-stone-700">{{ $partner->contact_person }}</span>
                                                </p>
                                            @else
                                                <p class="text-[11px] text-stone-400 italic truncate max-w-[220px]">
                                                    PIC: Belum tersedia
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#eef3ea] text-[#233d32]">{{ ucfirst($partner->type) }}</span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-medium text-stone-700">{{ $partner->city }}, {{ $partner->province }}</p>
                                    <p class="text-[11px] text-stone-400">{{ $partner->phone }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-[#233d32]">{{ $partner->coordinations_count }} kasus</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold
                                        @if($partner->partnership_status === 'active') bg-emerald-100 text-emerald-800
                                        @elseif($partner->partnership_status === 'pending') bg-amber-100 text-amber-800
                                        @else bg-stone-200 text-stone-600 @endif">
                                        {{ $partner->partnership_status === 'active' ? 'Aktif' : ($partner->partnership_status === 'pending' ? 'Menunggu' : 'Nonaktif') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        @if ($partner->partnership_status === 'active')
                                            <a href="{{ route('partners.show', $partner->slug) }}" target="_blank"
                                               class="p-1.5 rounded-lg border border-stone-200 text-stone-600 hover:bg-stone-50" title="Lihat Profil Publik">
                                                <x-lucide-icon name="external-link" size="13" />
                                            </a>
                                        @endif
                                        <button type="button"
                                                @click="openEdit({
                                                    id: {{ $partner->id }},
                                                    name: @js($partner->name),
                                                    type: @js($partner->type),
                                                    contact_person: @js($partner->contact_person),
                                                    phone: @js($partner->phone),
                                                    whatsapp: @js($partner->whatsapp ?? ''),
                                                    email: @js($partner->email ?? ''),
                                                    website: @js($partner->website ?? ''),
                                                    address: @js($partner->address),
                                                    city: @js($partner->city),
                                                    province: @js($partner->province),
                                                    description: @js($partner->description),
                                                    services_description: @js($partner->services_description ?? ''),
                                                    partnership_status: @js($partner->partnership_status),
                                                    is_verified: {{ $partner->is_verified ? 'true' : 'false' }},
                                                    social_links: @js($partner->social_links ?? [])
                                                })"
                                                class="p-1.5 rounded-lg border border-stone-200 text-stone-600 hover:bg-[#f4efe6]" title="Edit">
                                            <x-lucide-icon name="edit-3" size="13" />
                                        </button>
                                        <form method="POST" action="{{ route('super-admin.partners.toggle', $partner) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="p-1.5 rounded-lg border border-stone-200 text-amber-700 hover:bg-amber-50" title="Toggle Aktif/Nonaktif">
                                                <x-lucide-icon name="power" size="13" />
                                            </button>
                                        </form>
                                        <form id="del-partner-{{ $partner->id }}" method="POST" action="{{ route('super-admin.partners.destroy', $partner) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    @click="$dispatch('open-confirm-modal', {
                                                        title: 'Hapus Mitra',
                                                        message: 'Hapus mitra {{ $partner->name }}? Jika memiliki riwayat koordinasi, mitra akan dinonaktifkan otomatis.',
                                                        confirmText: 'Lanjutkan',
                                                        confirmType: 'danger',
                                                        targetForm: '#del-partner-{{ $partner->id }}'
                                                    })"
                                                    class="p-1.5 rounded-lg border border-stone-200 text-rose-600 hover:bg-rose-50" title="Hapus">
                                                <x-lucide-icon name="trash-2" size="13" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-stone-400">Belum ada data mitra terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($partners->hasPages())
                <div class="px-4 py-3 border-t border-stone-100">{{ $partners->links() }}</div>
            @endif
        </div>

        {{-- Modal Tambah Mitra --}}
        <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="createModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl border border-[#CDB58F] max-h-[92vh] flex flex-col">
                <div class="px-6 py-4 bg-gradient-to-r from-[#133b42] to-[#1a4e57] text-white flex items-center justify-between shrink-0 relative overflow-hidden">
                    <div class="flex items-center gap-3 relative z-10">
                        <span class="w-9 h-9 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="heart-handshake" size="18" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Kemitraan Baru</span>
                            <h3 class="text-lg font-bold font-serif">Tambah Mitra &amp; Shelter Baru</h3>
                        </div>
                    </div>
                    <button type="button" @click="createModal = false" class="p-1.5 rounded-lg text-teal-100 hover:bg-white/10 relative z-10"><x-lucide-icon name="x" size="18" /></button>
                </div>
                <form method="POST" action="{{ route('super-admin.partners.store') }}" enctype="multipart/form-data" class="p-6 space-y-4 text-xs overflow-y-auto">
                    @csrf
                    {{-- Section 1: Identitas Mitra --}}
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#133b42] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="building-2" size="13" class="text-[#d99b26]" />
                            <span>Identitas Mitra</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block font-semibold text-stone-700 mb-1">Nama Organisasi <span class="text-rose-600">*</span></label><input type="text" name="name" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#133b42] focus:ring-[#133b42]"></div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Kategori Mitra <span class="text-rose-600">*</span></label>
                                <select name="type" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#133b42] focus:ring-[#133b42]">
                                    <option value="shelter">Shelter</option>
                                    <option value="klinik">Klinik Hewan</option>
                                    <option value="komunitas">Komunitas Penyelamat</option>
                                    <option value="organisasi">Organisasi Kesejahteraan</option>
                                </select>
                            </div>
                            <div class="sm:col-span-2"><label class="block font-semibold text-stone-700 mb-1">Logo Organisasi</label><input type="file" name="logo" accept="image/*" class="w-full text-xs text-stone-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#133b42] file:text-[#f3c87b] file:font-semibold"></div>
                        </div>
                    </div>

                    {{-- Section 2: Informasi Kontak --}}
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#133b42] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="phone" size="13" class="text-[#d99b26]" />
                            <span>Informasi Kontak &amp; Media Sosial</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block font-semibold text-stone-700 mb-1">Narahubung (PIC) <span class="text-rose-600">*</span></label><input type="text" name="contact_person" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#133b42] focus:ring-[#133b42]"></div>
                            <div><label class="block font-semibold text-stone-700 mb-1">Telepon <span class="text-rose-600">*</span></label><input type="text" name="phone" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#133b42] focus:ring-[#133b42]"></div>
                            <div><label class="block font-semibold text-stone-700 mb-1">WhatsApp</label><input type="text" name="whatsapp" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#133b42] focus:ring-[#133b42]"></div>
                            <div><label class="block font-semibold text-stone-700 mb-1">Email</label><input type="email" name="email" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#133b42] focus:ring-[#133b42]"></div>
                            <div class="sm:col-span-2"><label class="block font-semibold text-stone-700 mb-1">Website</label><input type="url" name="website" placeholder="https://..." class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#133b42] focus:ring-[#133b42]"></div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1">
                            <input type="url" name="social_links[instagram]" placeholder="URL Instagram" class="rounded-xl bg-white border-[#CDB58F] text-xs">
                            <input type="url" name="social_links[facebook]" placeholder="URL Facebook" class="rounded-xl bg-white border-[#CDB58F] text-xs">
                            <input type="url" name="social_links[tiktok]" placeholder="URL TikTok" class="rounded-xl bg-white border-[#CDB58F] text-xs">
                        </div>
                    </div>

                    {{-- Section 3: Alamat & Lokasi --}}
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#133b42] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="map-pin" size="13" class="text-[#d99b26]" />
                            <span>Alamat &amp; Lokasi</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block font-semibold text-stone-700 mb-1">Kota <span class="text-rose-600">*</span></label><input type="text" name="city" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                            <div><label class="block font-semibold text-stone-700 mb-1">Provinsi <span class="text-rose-600">*</span></label><input type="text" name="province" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                            <div class="sm:col-span-2"><label class="block font-semibold text-stone-700 mb-1">Alamat Lengkap <span class="text-rose-600">*</span></label><input type="text" name="address" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                        </div>
                    </div>

                    {{-- Section 4: Informasi Kerja Sama & Layanan --}}
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#133b42] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="clipboard-list" size="13" class="text-[#d99b26]" />
                            <span>Informasi Kerja Sama &amp; Layanan</span>
                        </p>
                        <div><label class="block font-semibold text-stone-700 mb-1">Deskripsi Organisasi <span class="text-rose-600">*</span></label><textarea name="description" rows="2" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></textarea></div>
                        <div><label class="block font-semibold text-stone-700 mb-1">Layanan yang Tersedia</label><textarea name="services_description" rows="2" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></textarea></div>
                    </div>

                    <div class="bg-[#F0E2C7] rounded-xl border border-[#CDB58F] p-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_verified" value="1" checked class="rounded text-[#133b42] focus:ring-[#133b42]">
                            <span class="font-bold text-[#133b42]">Tandai sebagai Mitra Terverifikasi AnimalFriends</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-[#CDB58F]/60">
                        <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-[#CDB58F] bg-white text-stone-700 font-semibold hover:bg-[#F0E2C7]">Batal</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-[#133b42] text-[#f3c87b] font-bold hover:bg-[#0d282d] shadow-sm">
                            <x-lucide-icon name="save" size="14" />
                            <span>Simpan Mitra</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Mitra --}}
        <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="editModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-2xl w-full overflow-hidden shadow-2xl border border-[#CDB58F] max-h-[92vh] flex flex-col">
                <div class="px-6 py-4 bg-gradient-to-r from-[#193027] to-[#234739] text-white flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="pencil" size="17" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Pembaruan Data Mitra</span>
                            <h3 class="text-lg font-bold font-serif">Edit Data Mitra &amp; Shelter</h3>
                        </div>
                    </div>
                    <button type="button" @click="editModal = false" class="p-1.5 rounded-lg text-emerald-100 hover:bg-white/10"><x-lucide-icon name="x" size="18" /></button>
                </div>
                <form method="POST" :action="`{{ url('/super-admin/mitra') }}/${editPartner.id}`" enctype="multipart/form-data" class="p-6 space-y-4 text-xs overflow-y-auto">
                    @csrf
                    @method('PATCH')
                    {{-- Section 1: Identitas Mitra --}}
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="building-2" size="13" class="text-[#d99b26]" />
                            <span>Identitas Mitra</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block font-semibold text-stone-700 mb-1">Nama Organisasi <span class="text-rose-600">*</span></label><input type="text" name="name" x-model="editPartner.name" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Kategori Mitra <span class="text-rose-600">*</span></label>
                                <select name="type" x-model="editPartner.type" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                                    <option value="shelter">Shelter</option>
                                    <option value="klinik">Klinik Hewan</option>
                                    <option value="komunitas">Komunitas Penyelamat</option>
                                    <option value="organisasi">Organisasi Kesejahteraan</option>
                                </select>
                            </div>
                            <div><label class="block font-semibold text-stone-700 mb-1">Ganti Logo</label><input type="file" name="logo" accept="image/*" class="w-full text-xs text-stone-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-[#193027] file:text-[#f3c87b]"></div>
                            <div><label class="block font-semibold text-stone-700 mb-1">Foto Sampul</label><input type="file" name="cover_photo" accept="image/*" class="w-full text-xs text-stone-600 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:bg-[#193027] file:text-[#f3c87b]"></div>
                        </div>
                    </div>

                    {{-- Section 2: Informasi Kontak --}}
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="phone" size="13" class="text-[#d99b26]" />
                            <span>Informasi Kontak &amp; Media Sosial</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block font-semibold text-stone-700 mb-1">Narahubung <span class="text-rose-600">*</span></label><input type="text" name="contact_person" x-model="editPartner.contact_person" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                            <div><label class="block font-semibold text-stone-700 mb-1">Telepon <span class="text-rose-600">*</span></label><input type="text" name="phone" x-model="editPartner.phone" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                            <div><label class="block font-semibold text-stone-700 mb-1">WhatsApp</label><input type="text" name="whatsapp" x-model="editPartner.whatsapp" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                            <div><label class="block font-semibold text-stone-700 mb-1">Email</label><input type="email" name="email" x-model="editPartner.email" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                            <div class="sm:col-span-2"><label class="block font-semibold text-stone-700 mb-1">Website</label><input type="url" name="website" x-model="editPartner.website" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 pt-1">
                            <input type="url" name="social_links[instagram]" x-model="editPartner.social_links.instagram" placeholder="URL Instagram" class="rounded-xl bg-white border-[#CDB58F] text-xs">
                            <input type="url" name="social_links[facebook]" x-model="editPartner.social_links.facebook" placeholder="URL Facebook" class="rounded-xl bg-white border-[#CDB58F] text-xs">
                            <input type="url" name="social_links[tiktok]" x-model="editPartner.social_links.tiktok" placeholder="URL TikTok" class="rounded-xl bg-white border-[#CDB58F] text-xs">
                        </div>
                    </div>

                    {{-- Section 3: Alamat & Lokasi --}}
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="map-pin" size="13" class="text-[#d99b26]" />
                            <span>Alamat &amp; Lokasi</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div><label class="block font-semibold text-stone-700 mb-1">Kota <span class="text-rose-600">*</span></label><input type="text" name="city" x-model="editPartner.city" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                            <div><label class="block font-semibold text-stone-700 mb-1">Provinsi <span class="text-rose-600">*</span></label><input type="text" name="province" x-model="editPartner.province" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                            <div class="sm:col-span-2"><label class="block font-semibold text-stone-700 mb-1">Alamat Lengkap <span class="text-rose-600">*</span></label><input type="text" name="address" x-model="editPartner.address" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></div>
                        </div>
                    </div>

                    {{-- Section 4: Informasi Kerja Sama & Status --}}
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="shield-check" size="13" class="text-[#d99b26]" />
                            <span>Status Kemitraan &amp; Keterangan</span>
                        </p>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Status Kemitraan <span class="text-rose-600">*</span></label>
                            <select name="partnership_status" x-model="editPartner.partnership_status" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                                <option value="active">Aktif</option>
                                <option value="inactive">Nonaktif</option>
                                <option value="pending">Menunggu</option>
                            </select>
                        </div>
                        <div><label class="block font-semibold text-stone-700 mb-1">Deskripsi <span class="text-rose-600">*</span></label><textarea name="description" x-model="editPartner.description" rows="2" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></textarea></div>
                        <div><label class="block font-semibold text-stone-700 mb-1">Layanan</label><textarea name="services_description" x-model="editPartner.services_description" rows="2" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></textarea></div>
                    </div>

                    <div class="bg-[#F0E2C7] rounded-xl border border-[#CDB58F] p-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_verified" value="1" x-model="editPartner.is_verified" class="rounded text-[#193027] focus:ring-[#193027]">
                            <span class="font-bold text-[#193027]">Mitra Terverifikasi AnimalFriends</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-[#CDB58F]/60">
                        <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-[#CDB58F] bg-white text-stone-700 font-semibold hover:bg-[#F0E2C7]">Batal</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-[#193027] text-[#f3c87b] font-bold hover:bg-[#11221b] shadow-sm">
                            <x-lucide-icon name="save" size="14" />
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
