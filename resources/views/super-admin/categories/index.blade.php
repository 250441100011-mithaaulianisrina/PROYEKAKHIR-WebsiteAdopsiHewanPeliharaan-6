<x-app-layout>
    @php
        $routePrefix = auth()->user()->hasRole('Super Admin') ? 'super-admin' : 'petugas';
    @endphp
    <x-slot name="header">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#526d56]">Master Data Satwa</span>
            <h1 class="text-2xl font-bold text-[#1e2d26] font-serif mt-0.5">Kategori & Jenis Satwa</h1>
            <p class="text-sm text-stone-600">Perubahan kategori dan jenis satwa langsung tersinkron ke formulir promosi dan filter katalog publik.</p>
        </div>
    </x-slot>

    <div x-data="{
        editCatModal: false,
        editCat: { id: null, name: '', description: '', is_active: true },
        editTypeModal: false,
        editType: { id: null, animal_category_id: '', name: '', description: '', is_active: true }
    }" class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- PANEL KIRI: FORM TAMBAH --}}
        <div class="space-y-6">
            {{-- Tambah Kategori --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden">
                <div class="px-5 py-3.5 bg-gradient-to-r from-[#193027] to-[#234739] af-shimmer-card text-white flex items-center gap-2">
                    <x-lucide-icon name="layers" size="17" class="text-[#f3c87b]" />
                    <h2 class="text-base font-bold font-serif">Tambah Kategori Baru</h2>
                </div>
                <form method="POST" action="{{ route($routePrefix . '.categories.store') }}" class="p-5 space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Nama Kategori *</label>
                        <input type="text" name="name" required placeholder="Contoh: Mamalia, Burung, Reptil..." class="w-full rounded-xl border-[#dfd6c5] text-xs focus:border-[#193027] focus:ring-[#193027]">
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Deskripsi</label>
                        <textarea name="description" rows="2" class="w-full rounded-xl border-[#dfd6c5] text-xs focus:border-[#193027] focus:ring-[#193027]"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#193027] text-[#f3c87b] font-bold hover:bg-[#11221b] shadow-sm transition-colors duration-150">
                        Tambah Kategori
                    </button>
                </form>
            </div>

            {{-- Tambah Jenis Satwa --}}
            <div class="af-warm-card rounded-2xl border overflow-hidden">
                <div class="px-5 py-3.5 bg-gradient-to-r from-[#162447] to-[#1f3466] af-shimmer-card text-white flex items-center gap-2">
                    <x-lucide-icon name="tag" size="17" class="text-[#f3c87b]" />
                    <h2 class="text-base font-bold font-serif">Tambah Jenis Satwa Baru</h2>
                </div>
                <form method="POST" action="{{ route($routePrefix . '.types.store') }}" class="p-5 space-y-3 text-xs">
                    @csrf
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Kategori Induk *</label>
                        <select name="animal_category_id" required class="w-full rounded-xl border-[#dfd6c5] text-xs focus:border-[#162447] focus:ring-[#162447]">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Nama Jenis Satwa *</label>
                        <input type="text" name="name" required placeholder="Contoh: Kucing, Anjing, Sugar Glider..." class="w-full rounded-xl border-[#dfd6c5] text-xs focus:border-[#162447] focus:ring-[#162447]">
                    </div>
                    <div>
                        <label class="block font-semibold text-stone-700 mb-1">Deskripsi</label>
                        <textarea name="description" rows="2" class="w-full rounded-xl border-[#dfd6c5] text-xs focus:border-[#162447] focus:ring-[#162447]"></textarea>
                    </div>
                    <button type="submit" class="w-full py-2.5 rounded-xl bg-[#162447] text-white font-bold hover:bg-[#0f1933] hover:text-[#f3c87b] shadow-sm transition-colors duration-150">
                        Tambah Jenis Satwa
                    </button>
                </form>
            </div>
        </div>

        {{-- PANEL KANAN: DAFTAR KATEGORI & JENIS --}}
        <div class="lg:col-span-2 space-y-5">
            @php
                $catPalette = [
                    'Mamalia' => ['grad' => 'from-[#193027] to-[#234739]', 'glow' => 'af-glow-emerald', 'badge' => 'bg-[#f3c87b] text-[#152820]', 'border' => 'border-emerald-400/25', 'accent' => 'border-l-4 border-l-[#193027]', 'icon' => 'paw-print'],
                    'Burung' => ['grad' => 'from-[#162447] to-[#1f4f9c]', 'glow' => 'af-glow-navy', 'badge' => 'bg-sky-300 text-[#162447]', 'border' => 'border-sky-400/25', 'accent' => 'border-l-4 border-l-[#1f4f9c]', 'icon' => 'sparkles'],
                    'Reptil' => ['grad' => 'from-[#1b4332] to-[#2d6a4f]', 'glow' => 'af-glow-emerald', 'badge' => 'bg-lime-300 text-[#1b4332]', 'border' => 'border-lime-400/25', 'accent' => 'border-l-4 border-l-[#2d6a4f]', 'icon' => 'shield'],
                    'Ikan' => ['grad' => 'from-[#133b42] to-[#136f63]', 'glow' => 'af-glow-teal', 'badge' => 'bg-cyan-300 text-[#133b42]', 'border' => 'border-cyan-400/25', 'accent' => 'border-l-4 border-l-[#136f63]', 'icon' => 'compass'],
                    'Amfibi' => ['grad' => 'from-[#311b47] to-[#5b3482]', 'glow' => 'af-glow-plum', 'badge' => 'bg-purple-200 text-[#311b47]', 'border' => 'border-purple-400/25', 'accent' => 'border-l-4 border-l-[#5b3482]', 'icon' => 'heart'],
                    'Invertebrata' => ['grad' => 'from-[#5c2c16] to-[#7a3a1e]', 'glow' => 'af-glow-amber', 'badge' => 'bg-amber-300 text-[#4d2310]', 'border' => 'border-amber-400/25', 'accent' => 'border-l-4 border-l-[#7a3a1e]', 'icon' => 'tag'],
                ];
            @endphp

            @forelse ($categories as $category)
                @php
                    $theme = $catPalette[$category->name] ?? ['grad' => 'from-[#2d343a] to-[#434c54]', 'glow' => 'af-glow-amber', 'badge' => 'bg-[#f3c87b] text-[#1f2428]', 'border' => 'border-white/20', 'accent' => 'border-l-4 border-l-[#2d343a]', 'icon' => 'layers'];
                @endphp
                <div class="af-warm-card rounded-2xl border overflow-hidden transition-all duration-200 hover:-translate-y-0.5 {{ $theme['glow'] }}">
                    <div class="p-4 sm:p-5 bg-gradient-to-r {{ $theme['grad'] }} af-shimmer-card text-white border-b {{ $theme['border'] }} flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 relative overflow-hidden">
                        {{-- Cute Paw Ornament --}}
                        <svg class="absolute right-3 -bottom-2 w-16 h-16 text-white/10 pointer-events-none" viewBox="0 0 64 64" fill="currentColor">
                            <ellipse cx="20" cy="20" rx="5" ry="7"/><ellipse cx="32" cy="15" rx="5" ry="7"/><ellipse cx="44" cy="20" rx="5" ry="7"/><ellipse cx="14" cy="33" rx="4.5" ry="6"/><path d="M22 44c0-7 5-12 10-12s10 5 10 12c0 4-3 7-10 7s-10-3-10-7z"/>
                        </svg>

                        <div class="relative z-10 flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0 text-[#f3c87b]">
                                <x-lucide-icon :name="$theme['icon']" size="20" />
                            </span>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-bold text-white font-serif">{{ $category->name }}</h3>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $theme['badge'] }}">
                                        {{ $category->animal_types_count }} Jenis Satwa
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $category->is_active ? 'bg-emerald-400/20 text-emerald-100 border border-emerald-300/30' : 'bg-rose-400/20 text-rose-100 border border-rose-300/30' }}">
                                        {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                @if ($category->description)
                                    <p class="text-xs text-white/80 mt-1">{{ $category->description }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="relative z-10 flex items-center gap-1.5">
                            <button type="button"
                                    @click="editCat = { id: {{ $category->id }}, name: @js($category->name), description: @js($category->description ?? ''), is_active: {{ $category->is_active ? 'true' : 'false' }} }; editCatModal = true"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-white/15 border border-white/20 text-xs font-semibold text-white hover:bg-[#f3c87b] hover:text-[#152820] transition">
                                <x-lucide-icon name="pencil" size="12" />
                                <span>Edit</span>
                            </button>
                            <form id="del-cat-{{ $category->id }}" method="POST" action="{{ route($routePrefix . '.categories.destroy', $category) }}">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Hapus Kategori',
                                            message: 'Hapus kategori {{ $category->name }}? Kategori yang masih memiliki jenis satwa tidak dapat dihapus.',
                                            confirmText: 'Hapus',
                                            confirmType: 'danger',
                                            targetForm: '#del-cat-{{ $category->id }}'
                                        })"
                                        class="p-1.5 rounded-lg bg-rose-500/25 border border-rose-300/30 text-rose-100 hover:bg-rose-600 transition">
                                    <x-lucide-icon name="trash-2" size="14" />
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="p-4 sm:p-5 bg-[#FAF0DC]/60">
                        @if ($category->animalTypes->isEmpty())
                            <p class="text-xs text-stone-500 italic">Belum ada jenis satwa pada kategori ini.</p>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach ($category->animalTypes as $type)
                                    <div class="flex items-center justify-between p-3 rounded-xl border border-[#CDB58F]/70 bg-[#FFFDF8] {{ $theme['accent'] }} text-xs hover:shadow-sm hover:border-[#193027]/40 transition">
                                        <div class="min-w-0 pr-2">
                                            <div class="flex items-center gap-1.5">
                                                <span class="font-bold text-[#1e2d26] truncate">{{ $type->name }}</span>
                                                @if (!$type->is_active)
                                                    <span class="px-1.5 py-0.5 rounded bg-stone-200 text-stone-600 text-[9px] font-bold">Nonaktif</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-1 shrink-0">
                                            <button type="button"
                                                    @click="editType = { id: {{ $type->id }}, animal_category_id: '{{ $type->animal_category_id }}', name: @js($type->name), description: @js($type->description ?? ''), is_active: {{ $type->is_active ? 'true' : 'false' }} }; editTypeModal = true"
                                                    class="p-1.5 rounded-lg text-[#193027] hover:bg-[#F0E2C7] border border-transparent hover:border-[#CDB58F] transition">
                                                <x-lucide-icon name="edit-3" size="13" />
                                            </button>
                                            <form id="del-type-{{ $type->id }}" method="POST" action="{{ route($routePrefix . '.types.destroy', $type) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        @click="$dispatch('open-confirm-modal', {
                                                            title: 'Hapus Jenis Satwa',
                                                            message: 'Hapus jenis satwa {{ $type->name }}?',
                                                            confirmText: 'Hapus',
                                                            confirmType: 'danger',
                                                            targetForm: '#del-type-{{ $type->id }}'
                                                        })"
                                                        class="p-1.5 rounded-lg text-rose-600 hover:bg-rose-50 transition">
                                                    <x-lucide-icon name="trash-2" size="13" />
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="af-warm-card rounded-2xl border p-10 text-center text-xs text-stone-500">
                    Belum ada kategori satwa.
                </div>
            @endforelse
        </div>

        {{-- Modal Edit Kategori --}}
        <div x-show="editCatModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="editCatModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-md w-full overflow-hidden shadow-2xl border border-[#CDB58F]">
                <div class="px-6 py-4 bg-gradient-to-r from-[#193027] to-[#234739] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="layers" size="16" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Master Kategori</span>
                            <h3 class="text-base font-bold font-serif">Edit Kategori Satwa</h3>
                        </div>
                    </div>
                    <button type="button" @click="editCatModal = false" class="p-1.5 rounded-lg text-emerald-100 hover:bg-white/10"><x-lucide-icon name="x" size="18" /></button>
                </div>
                <form method="POST" :action="`{{ url('/' . $routePrefix . '/kategori-satwa') }}/${editCat.id}`" class="p-6 space-y-4 text-xs">
                    @csrf
                    @method('PATCH')
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="paw-print" size="13" class="text-[#d99b26]" />
                            <span>Informasi Kategori</span>
                        </p>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Nama Kategori <span class="text-rose-600">*</span></label>
                            <input type="text" name="name" x-model="editCat.name" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#193027] focus:ring-[#193027]">
                        </div>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Deskripsi</label>
                            <textarea name="description" x-model="editCat.description" rows="2" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#193027] focus:ring-[#193027]"></textarea>
                        </div>
                    </div>
                    <div class="bg-[#F0E2C7] rounded-xl border border-[#CDB58F] p-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" x-model="editCat.is_active" class="rounded text-[#193027] focus:ring-[#193027]">
                            <span class="font-bold text-[#193027]">Aktifkan Kategori pada Katalog Publik</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-[#CDB58F]/60">
                        <button type="button" @click="editCatModal = false" class="px-4 py-2 rounded-xl border border-[#CDB58F] bg-white text-stone-700 font-semibold hover:bg-[#F0E2C7]">Batal</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-[#193027] text-[#f3c87b] font-bold hover:bg-[#11221b] shadow-sm">
                            <x-lucide-icon name="save" size="14" />
                            <span>Simpan Kategori</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit Jenis Satwa --}}
        <div x-show="editTypeModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="editTypeModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-md w-full overflow-hidden shadow-2xl border border-[#CDB58F]">
                <div class="px-6 py-4 bg-gradient-to-r from-[#162447] to-[#1f3466] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="tag" size="16" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Master Ras / Jenis</span>
                            <h3 class="text-base font-bold font-serif">Edit Jenis Satwa</h3>
                        </div>
                    </div>
                    <button type="button" @click="editTypeModal = false" class="p-1.5 rounded-lg text-sky-100 hover:bg-white/10"><x-lucide-icon name="x" size="18" /></button>
                </div>
                <form method="POST" :action="`{{ url('/' . $routePrefix . '/jenis-satwa') }}/${editType.id}`" class="p-6 space-y-4 text-xs">
                    @csrf
                    @method('PATCH')
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#162447] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="paw-print" size="13" class="text-[#d99b26]" />
                            <span>Detail Jenis Satwa</span>
                        </p>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Kategori Induk <span class="text-rose-600">*</span></label>
                            <select name="animal_category_id" x-model="editType.animal_category_id" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#162447] focus:ring-[#162447]">
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Nama Jenis Satwa <span class="text-rose-600">*</span></label>
                            <input type="text" name="name" x-model="editType.name" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#162447] focus:ring-[#162447]">
                        </div>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Deskripsi</label>
                            <textarea name="description" x-model="editType.description" rows="2" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#162447] focus:ring-[#162447]"></textarea>
                        </div>
                    </div>
                    <div class="bg-[#F0E2C7] rounded-xl border border-[#CDB58F] p-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" x-model="editType.is_active" class="rounded text-[#162447] focus:ring-[#162447]">
                            <span class="font-bold text-[#162447]">Aktifkan Jenis Satwa</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-[#CDB58F]/60">
                        <button type="button" @click="editTypeModal = false" class="px-4 py-2 rounded-xl border border-[#CDB58F] bg-white text-stone-700 font-semibold hover:bg-[#F0E2C7]">Batal</button>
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
