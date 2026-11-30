<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#526d56]">Konten Edukasi</span>
                <h1 class="text-2xl font-bold text-[#1e2d26] font-serif mt-0.5">Manajemen Artikel Edukasi</h1>
                <p class="text-sm text-stone-600">Kelola artikel perawatan satwa yang terintegrasi langsung dengan halaman Artikel publik.</p>
            </div>
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-article-create'))"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#233d32] text-white hover:bg-[#193027] shadow-sm transition">
                <x-lucide-icon name="plus-circle" size="17" />
                <span>Tulis Artikel Baru</span>
            </button>
        </div>
    </x-slot>

    <div x-data="{
        createModal: false,
        editModal: false,
        editArt: { id: null, title: '', slug: '', category: 'Edukasi', excerpt: '', content: '', published_at: '', scheduled_at: '', updatePublicationSchedule: false },
        openEdit(art) {
            this.editArt = { ...art, updatePublicationSchedule: false };
            this.editModal = true;
        },
        insertTag(targetId, before, after = '') {
            const el = document.getElementById(targetId);
            if (!el) return;
            const start = el.selectionStart;
            const end = el.selectionEnd;
            const text = el.value;
            const selected = text.substring(start, end) || 'Teks';
            el.value = text.substring(0, start) + before + selected + after + text.substring(end);
            el.dispatchEvent(new Event('input'));
            el.focus();
        }
    }"
    @open-article-create.window="createModal = true"
    class="space-y-6">

        {{-- Summary Strip (Jewel Tones + Glow) --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div class="bg-gradient-to-br from-[#1f2428] to-[#2d343a] af-glow-amber af-shimmer-card text-white rounded-2xl p-4 border border-white/10">
                <p class="text-[11px] text-stone-300 font-bold uppercase tracking-wider">Total Artikel</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $counts['all'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#193027] to-[#234739] af-glow-emerald af-shimmer-card text-white rounded-2xl p-4 border border-emerald-400/20">
                <p class="text-[11px] text-emerald-200 font-bold uppercase tracking-wider">Diterbitkan</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $counts['published'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#162447] to-[#1f3466] af-glow-navy af-shimmer-card text-white rounded-2xl p-4 border border-sky-400/25">
                <p class="text-[11px] text-sky-200 font-bold uppercase tracking-wider">Total Tayangan</p>
                <p class="text-2xl font-bold text-[#f3c87b] mt-1">{{ number_format($counts['total_views']) }}</p>
            </div>
        </div>

        {{-- Filter Bar (Dark Emerald + Warm Ivory Inputs) --}}
        <form method="GET" action="{{ route('super-admin.articles.index') }}" class="bg-[#193027] af-glow-emerald rounded-2xl border border-emerald-400/20 p-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari judul atau ringkasan..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-[#FFFDF8] text-[#193027] placeholder-stone-500 border border-[#CDB58F] focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <x-lucide-icon name="search" size="15" class="absolute left-3 top-2.5 text-[#8B5E3C]" />
                </div>
                <select name="category" class="text-xs rounded-xl bg-[#FFFDF8] text-[#193027] font-semibold border border-[#CDB58F] focus:border-[#f3c87b] focus:ring-[#f3c87b]">
                    <option value="all" class="bg-[#FFFDF8] text-[#193027]" @selected($category === 'all')>Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" class="bg-[#FFFDF8] text-[#193027]" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#e7b863] transition shadow-sm">Filter</button>
                    <a href="{{ route('super-admin.articles.index') }}" class="inline-flex items-center justify-center p-2 rounded-xl border border-white/25 text-white hover:bg-white/10 transition" title="Reset Filter">
                        <x-lucide-icon name="rotate-ccw" size="14" />
                    </a>
                </div>
            </div>
        </form>

        {{-- Table --}}
        <div class="bg-white rounded-2xl border border-[#e6dfd1] shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-[#fcfaf5] text-stone-700 uppercase tracking-wider text-xs font-bold">
                        <tr>
                            <th class="px-4 py-3.5 text-left">Artikel</th>
                            <th class="px-4 py-3.5 text-left">Kategori</th>
                            <th class="px-4 py-3.5 text-left">Penulis</th>
                            <th class="px-4 py-3.5 text-left">Tayangan</th>
                            <th class="px-4 py-3.5 text-left">Status</th>
                            <th class="px-4 py-3.5 text-left">Tanggal Publikasi</th>
                            <th class="px-4 py-3.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($articles as $article)
                            <tr class="hover:bg-[#fcfaf5]/70 transition">
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="w-14 h-10 rounded-lg object-cover border border-stone-200 shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-bold text-[#1e2d26] truncate max-w-[240px]">{{ $article->title }}</p>
                                            <p class="text-[11px] text-stone-400 truncate max-w-[240px]">{{ $article->excerpt }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#eef3ea] text-[#233d32]">{{ $article->category }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-stone-700 font-medium">{{ $article->author->name ?? 'Admin' }}</td>
                                <td class="px-4 py-3.5 font-bold text-[#233d32]">{{ number_format($article->views_count) }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $article->scheduled_at && $article->scheduled_at->isFuture() ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $article->scheduled_at && $article->scheduled_at->isFuture() ? 'Terjadwal' : 'Terbit' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-stone-500">
                                    {{ $article->published_at ? $article->published_at->format('d M Y') : '-' }}
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if ($article->scheduled_at && $article->scheduled_at->isFuture())
                                            <button type="button" disabled
                                                    class="p-1.5 rounded-lg border border-stone-200 text-stone-400 cursor-not-allowed"
                                                    title="Artikel baru dapat dilihat publik setelah jadwal terbit.">
                                                <x-lucide-icon name="eye" size="13" />
                                            </button>
                                        @else
                                            <a href="{{ route('articles.show', $article->slug) }}" target="_blank"
                                               class="p-1.5 rounded-lg border border-stone-200 text-sky-600 hover:bg-sky-50 hover:border-sky-200 transition-colors"
                                               title="Lihat Artikel di Publik">
                                                <x-lucide-icon name="eye" size="13" />
                                            </a>
                                        @endif

                                        <button type="button"
                                                @click="openEdit({
                                                    id: {{ $article->id }},
                                                    title: @js($article->title),
                                                    slug: @js($article->slug),
                                                    category: @js($article->category),
                                                    excerpt: @js($article->excerpt),
                                                    content: @js($article->content),
                                                    published_at: @js($article->published_at ? $article->published_at->format('Y-m-d\TH:i') : ''),
                                                    scheduled_at: @js($article->scheduled_at ? $article->scheduled_at->format('Y-m-d\TH:i') : '')
                                                })"
                                                class="p-1.5 rounded-lg border border-stone-200 text-stone-600 hover:bg-[#f4efe6] hover:border-[#CDB58F] transition-colors"
                                                title="Edit Artikel">
                                            <x-lucide-icon name="edit-3" size="13" />
                                        </button>

                                        <form id="del-art-{{ $article->id }}" method="POST" action="{{ route('super-admin.articles.destroy', $article) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    @click="$dispatch('open-confirm-modal', {
                                                        title: 'Hapus Artikel',
                                                        message: @js('Hapus artikel "' . $article->title . '" secara permanen? Artikel dan gambarnya tidak dapat dikembalikan.'),
                                                        confirmText: 'Ya, Hapus',
                                                        confirmType: 'danger',
                                                        targetForm: '#del-art-{{ $article->id }}'
                                                    })"
                                                    class="p-1.5 rounded-lg border border-stone-200 text-rose-600 hover:bg-rose-50 hover:border-rose-200 transition-colors"
                                                    title="Hapus Artikel">
                                                <x-lucide-icon name="trash-2" size="13" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-stone-400">Belum ada artikel edukasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($articles->hasPages())
                <div class="px-4 py-3 border-t border-stone-100">{{ $articles->links() }}</div>
            @endif
        </div>

        {{-- MODAL TULIS ARTIKEL BARU --}}
        <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="createModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl border border-[#CDB58F] max-h-[92vh] flex flex-col">
                <div class="px-6 py-4 bg-gradient-to-r from-[#193027] to-[#234739] text-white flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="book-open" size="18" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Konten Edukasi</span>
                            <h3 class="text-lg font-bold font-serif">Tulis Artikel Edukasi Baru</h3>
                        </div>
                    </div>
                    <button type="button" @click="createModal = false" class="p-1.5 rounded-lg text-emerald-100 hover:bg-white/10"><x-lucide-icon name="x" size="18" /></button>
                </div>
                <form method="POST" action="{{ route('super-admin.articles.store') }}" enctype="multipart/form-data" class="p-6 space-y-4 text-xs overflow-y-auto">
                    @csrf
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="file-text" size="13" class="text-[#d99b26]" />
                            <span>Informasi Utama Artikel</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Judul Artikel <span class="text-rose-600">*</span></label>
                                <input type="text" name="title" value="{{ old('title') }}" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs focus:border-[#193027] focus:ring-[#193027]">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Slug (Opsional)</label>
                                <input type="text" name="slug" value="{{ old('slug') }}" placeholder="otomatis-dari-judul" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Kategori <span class="text-rose-600">*</span></label>
                                <select name="category" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="calendar" size="13" class="text-[#d99b26]" />
                            <span>Publikasi &amp; Gambar Sampul</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Gambar Sampul</label>
                                <input type="file" name="thumbnail" accept="image/*" class="w-full text-xs text-stone-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#193027] file:text-[#f3c87b]">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Tanggal Publikasi</label>
                                <input type="datetime-local" name="published_at" value="{{ old('published_at') }}" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Jadwal Terbit (Opsional)</label>
                                <input type="datetime-local" name="scheduled_at" value="{{ old('scheduled_at') }}" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="edit-3" size="13" class="text-[#d99b26]" />
                            <span>Ringkasan &amp; Isi Artikel</span>
                        </p>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Ringkasan Singkat (Excerpt) <span class="text-rose-600">*</span></label>
                            <textarea name="excerpt" rows="2" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">{{ old('excerpt') }}</textarea>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="font-semibold text-stone-700">Isi Artikel Lengkap <span class="text-rose-600">*</span></label>
                                <div class="flex flex-wrap gap-1">
                                    <button type="button" @click="insertTag('create-article-content', '<h2>', '</h2>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#193027] font-bold">H2</button>
                                    <button type="button" @click="insertTag('create-article-content', '<p>', '</p>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#193027]">P</button>
                                    <button type="button" @click="insertTag('create-article-content', '<strong>', '</strong>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#193027] font-bold">B</button>
                                    <button type="button" @click="insertTag('create-article-content', '<em>', '</em>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#193027] italic">I</button>
                                    <button type="button" @click="insertTag('create-article-content', '<ul>\n  <li>', '</li>\n</ul>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#193027]">List</button>
                                    <button type="button" @click="insertTag('create-article-content', '<a href=&quot;https://&quot;>', '</a>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#193027]">Link</button>
                                </div>
                            </div>
                            <textarea id="create-article-content" name="content" rows="7" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs font-mono">{{ old('content') }}</textarea>
                        </div>
                    </div>

                    <div class="flex flex-wrap justify-end gap-2 pt-3 border-t border-[#CDB58F]/60">
                        <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-[#CDB58F] bg-white text-stone-700 font-semibold hover:bg-[#F0E2C7]">Batal</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-[#193027] text-[#f3c87b] font-bold hover:bg-[#11221b] shadow-sm">
                            <x-lucide-icon name="check-circle-2" size="14" />
                            <span>Simpan &amp; Terbitkan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- MODAL EDIT ARTIKEL --}}
        <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="editModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl border border-[#CDB58F] max-h-[92vh] flex flex-col">
                <div class="px-6 py-4 bg-gradient-to-r from-[#311b47] to-[#472866] text-white flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="pencil" size="17" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Pembaruan Konten</span>
                            <h3 class="text-lg font-bold font-serif">Edit Artikel Edukasi</h3>
                        </div>
                    </div>
                    <button type="button" @click="editModal = false" class="p-1.5 rounded-lg text-purple-100 hover:bg-white/10"><x-lucide-icon name="x" size="18" /></button>
                </div>
                <form method="POST" :action="`{{ url('/super-admin/artikel') }}/${editArt.id}`" enctype="multipart/form-data" class="p-6 space-y-4 text-xs overflow-y-auto">
                    @csrf
                    @method('PATCH')
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#311b47] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="file-text" size="13" class="text-[#d99b26]" />
                            <span>Informasi Utama Artikel</span>
                        </p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block font-semibold text-stone-700 mb-1">Judul Artikel <span class="text-rose-600">*</span></label>
                                <input type="text" name="title" x-model="editArt.title" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Slug <span class="text-rose-600">*</span></label>
                                <input type="text" name="slug" x-model="editArt.slug" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Kategori <span class="text-rose-600">*</span></label>
                                <select name="category" x-model="editArt.category" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat }}">{{ $cat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#311b47] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="calendar" size="13" class="text-[#d99b26]" />
                            <span>Publikasi &amp; Gambar Sampul</span>
                        </p>
                        <label class="flex items-start gap-2 text-xs font-semibold text-stone-700">
                            <input type="checkbox" x-model="editArt.updatePublicationSchedule" class="mt-0.5 rounded border-[#CDB58F] text-[#311b47] focus:ring-[#311b47]">
                            <span>Ubah tanggal publikasi atau jadwal terbit</span>
                        </label>
                        <p class="text-[11px] text-stone-500">Biarkan tidak dicentang jika hanya mengubah judul atau isi artikel agar jadwal yang sudah tersimpan tidak berubah.</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Ganti Gambar Sampul</label>
                                <input type="file" name="thumbnail" accept="image/*" class="w-full text-xs text-stone-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#311b47] file:text-[#f3c87b]">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Tanggal Publikasi</label>
                                <input type="datetime-local" name="published_at" x-model="editArt.published_at" :disabled="!editArt.updatePublicationSchedule" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Jadwal Terbit</label>
                                <input type="datetime-local" name="scheduled_at" x-model="editArt.scheduled_at" :disabled="!editArt.updatePublicationSchedule" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#311b47] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="edit-3" size="13" class="text-[#d99b26]" />
                            <span>Ringkasan &amp; Isi Artikel</span>
                        </p>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Ringkasan Singkat <span class="text-rose-600">*</span></label>
                            <textarea name="excerpt" x-model="editArt.excerpt" rows="2" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></textarea>
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="font-semibold text-stone-700">Isi Artikel Lengkap <span class="text-rose-600">*</span></label>
                                <div class="flex flex-wrap gap-1">
                                    <button type="button" @click="insertTag('edit-article-content', '<h2>', '</h2>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#311b47] font-bold">H2</button>
                                    <button type="button" @click="insertTag('edit-article-content', '<p>', '</p>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#311b47]">P</button>
                                    <button type="button" @click="insertTag('edit-article-content', '<strong>', '</strong>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#311b47] font-bold">B</button>
                                    <button type="button" @click="insertTag('edit-article-content', '<em>', '</em>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#311b47] italic">I</button>
                                    <button type="button" @click="insertTag('edit-article-content', '<ul>\n  <li>', '</li>\n</ul>')" class="px-2 py-0.5 rounded bg-[#F0E2C7] hover:bg-[#e4cfa9] text-[#311b47]">List</button>
                                </div>
                            </div>
                            <textarea id="edit-article-content" name="content" x-model="editArt.content" rows="7" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs font-mono"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-[#CDB58F]/60">
                        <button type="button" @click="editModal = false" class="px-4 py-2 rounded-xl border border-[#CDB58F] bg-white text-stone-700 font-semibold hover:bg-[#F0E2C7]">Batal</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-[#311b47] text-[#f3c87b] font-bold hover:bg-[#221232] shadow-sm">
                            <x-lucide-icon name="save" size="14" />
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
