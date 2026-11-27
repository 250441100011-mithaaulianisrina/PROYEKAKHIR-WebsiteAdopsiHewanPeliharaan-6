<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#526d56]">Pusat Bantuan</span>
                <h1 class="text-2xl font-bold text-[#1e2d26] font-serif mt-0.5">Manajemen FAQ ({{ $counts['all'] }} Data)</h1>
                <p class="text-sm text-stone-600">FAQ aktif otomatis tampil pada halaman FAQ publik. FAQ nonaktif disembunyikan.</p>
            </div>
            <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-faq-create'))"
                    class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold bg-[#233d32] text-white hover:bg-[#193027] shadow-sm transition">
                <x-lucide-icon name="plus-circle" size="17" />
                <span>Tambah FAQ</span>
            </button>
        </div>
    </x-slot>

    <div x-data="{
        createModal: false,
        editModal: false,
        editFaq: { id: null, question: '', answer: '', category: '', sort_order: 0, is_active: true }
    }"
    @open-faq-create.window="createModal = true"
    class="space-y-6">

        {{-- Summary Cards (Jewel Tones) --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-gradient-to-br from-[#162447] to-[#1f3466] text-white rounded-2xl p-4 shadow-md border border-sky-400/20">
                <p class="text-[11px] text-sky-200 font-bold uppercase tracking-wider">Total FAQ</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $counts['all'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#193027] to-[#234739] text-white rounded-2xl p-4 shadow-md border border-emerald-400/20">
                <p class="text-[11px] text-emerald-200 font-bold uppercase tracking-wider">FAQ Aktif (Tampil Publik)</p>
                <p class="text-2xl font-bold text-[#f3c87b] mt-1">{{ $counts['active'] }}</p>
            </div>
            <div class="bg-gradient-to-br from-[#4a1525] to-[#681e34] text-white rounded-2xl p-4 shadow-md border border-rose-400/20">
                <p class="text-[11px] text-rose-200 font-bold uppercase tracking-wider">FAQ Nonaktif</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $counts['inactive'] }}</p>
            </div>
        </div>

        <form method="GET" action="{{ route('super-admin.faqs.index') }}" class="bg-[#1f2428] text-white rounded-2xl border border-white/10 p-4 shadow-md">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari pertanyaan atau jawaban..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder-stone-300">
                    <x-lucide-icon name="search" size="15" class="absolute left-3 top-2.5 text-[#f3c87b]" />
                </div>
                <select name="category" class="text-xs rounded-xl bg-[#14171a] border border-white/20 text-white">
                    <option value="all">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected($category === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
                <select name="status" class="text-xs rounded-xl bg-[#14171a] border border-white/20 text-white">
                    <option value="all" @selected($status === 'all')>Semua Status</option>
                    <option value="active" @selected($status === 'active')>Aktif</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
                </select>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#e7b863] transition">Filter</button>
                    <a href="{{ route('super-admin.faqs.index') }}" title="Reset Filter" aria-label="Reset Filter" class="inline-flex items-center justify-center p-2 rounded-xl border border-white/20 text-white hover:bg-white/15 hover:border-[#f3c87b]/60 hover:text-[#f3c87b] transition">
                        <x-lucide-icon name="rotate-ccw" size="14" />
                    </a>
                </div>
            </div>
        </form>

        {{-- Table (Warm Ivory Surface + Charcoal Header) --}}
        <div class="af-warm-card rounded-2xl border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#dfd4be] text-sm">
                    <thead class="bg-[#1f2428] text-[#f3c87b] uppercase tracking-wider text-xs font-bold">
                        <tr>
                            <th class="px-4 py-3.5 text-left w-14">Urutan</th>
                            <th class="px-4 py-3.5 text-left">Pertanyaan & Jawaban</th>
                            <th class="px-4 py-3.5 text-left">Kategori</th>
                            <th class="px-4 py-3.5 text-left">Status</th>
                            <th class="px-4 py-3.5 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($faqs as $faq)
                            <tr class="hover:bg-[#fcfaf5]/70 transition">
                                <td class="px-4 py-3.5 font-bold text-stone-500">#{{ $faq->sort_order }}</td>
                                <td class="px-4 py-3.5 max-w-md">
                                    <p class="font-bold text-[#1e2d26]">{{ Str::limit($faq->question, 90) }}</p>
                                    <p class="text-[11px] text-stone-500 mt-0.5 line-clamp-2">{{ Str::limit(strip_tags($faq->answer), 120) }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#eef3ea] text-[#233d32]">{{ $faq->category }}</span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $faq->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                        {{ $faq->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button"
                                                @click="editFaq = { id: {{ $faq->id }}, question: @js($faq->question), answer: @js($faq->answer), category: @js($faq->category), sort_order: {{ $faq->sort_order }}, is_active: {{ $faq->is_active ? 'true' : 'false' }} }; editModal = true"
                                                class="p-1.5 rounded-lg border border-stone-200 text-stone-600 hover:bg-[#f4efe6]" title="Edit">
                                            <x-lucide-icon name="edit-3" size="13" />
                                        </button>
                                        <form method="POST" action="{{ route('super-admin.faqs.toggle', $faq) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="p-1.5 rounded-lg border border-stone-200 {{ $faq->is_active ? 'text-amber-700 hover:bg-amber-50' : 'text-emerald-700 hover:bg-emerald-50' }}" title="Toggle Aktif">
                                                <x-lucide-icon name="power" size="13" />
                                            </button>
                                        </form>
                                        <form id="del-faq-{{ $faq->id }}" method="POST" action="{{ route('super-admin.faqs.destroy', $faq) }}" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    @click="$dispatch('open-confirm-modal', {
                                                        title: 'Hapus FAQ',
                                                        message: 'Hapus pertanyaan FAQ ini secara permanen?',
                                                        confirmText: 'Hapus',
                                                        confirmType: 'danger',
                                                        targetForm: '#del-faq-{{ $faq->id }}'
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
                                <td colspan="5" class="px-4 py-12 text-center text-stone-400">Belum ada data FAQ.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($faqs->hasPages())
                <div class="px-4 py-3 border-t border-stone-100">{{ $faqs->links() }}</div>
            @endif
        </div>

        {{-- Modal Tambah FAQ --}}
        <div x-show="createModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="createModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-[#CDB58F]">
                <div class="px-6 py-4 bg-gradient-to-r from-[#1f2428] to-[#2d343a] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="help-circle" size="17" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Pusat Bantuan</span>
                            <h3 class="text-base font-bold font-serif">Tambah Pertanyaan FAQ Baru</h3>
                        </div>
                    </div>
                    <button type="button" @click="createModal = false" class="p-1.5 rounded-lg text-stone-300 hover:bg-white/10"><x-lucide-icon name="x" size="18" /></button>
                </div>
                <form method="POST" action="{{ route('super-admin.faqs.store') }}" class="p-6 space-y-4 text-xs">
                    @csrf
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#1f2428] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="info" size="13" class="text-[#d99b26]" />
                            <span>Pertanyaan &amp; Kategori</span>
                        </p>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Pertanyaan <span class="text-rose-600">*</span></label>
                            <input type="text" name="question" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Kategori <span class="text-rose-600">*</span></label>
                                <input type="text" name="category" required placeholder="Contoh: Proses Adopsi, Umum..." class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Urutan Tampil</label>
                                <input type="number" name="sort_order" value="0" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                        </div>
                    </div>
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#1f2428] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="message-circle" size="13" class="text-[#d99b26]" />
                            <span>Jawaban Resmi</span>
                        </p>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Jawaban <span class="text-rose-600">*</span></label>
                            <textarea name="answer" rows="4" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></textarea>
                        </div>
                    </div>
                    <div class="bg-[#F0E2C7] rounded-xl border border-[#CDB58F] p-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded text-[#193027]">
                            <span class="font-bold text-[#193027]">Tampilkan di Halaman Publik</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-[#CDB58F]/60">
                        <button type="button" @click="createModal = false" class="px-4 py-2 rounded-xl border border-[#CDB58F] bg-white text-stone-700 font-semibold hover:bg-[#F0E2C7]">Batal</button>
                        <button type="submit" class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl bg-[#193027] text-[#f3c87b] font-bold hover:bg-[#11221b] shadow-sm">
                            <x-lucide-icon name="save" size="14" />
                            <span>Simpan FAQ</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Modal Edit FAQ --}}
        <div x-show="editModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0d1914]/75 backdrop-blur-xs">
            <div @click.away="editModal = false" class="bg-[#FAF0DC] rounded-2xl max-w-lg w-full overflow-hidden shadow-2xl border border-[#CDB58F]">
                <div class="px-6 py-4 bg-gradient-to-r from-[#193027] to-[#234739] text-white flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center">
                            <x-lucide-icon name="pencil" size="16" />
                        </span>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b]">Pembaruan FAQ</span>
                            <h3 class="text-base font-bold font-serif">Edit Pertanyaan FAQ</h3>
                        </div>
                    </div>
                    <button type="button" @click="editModal = false" class="p-1.5 rounded-lg text-emerald-100 hover:bg-white/10"><x-lucide-icon name="x" size="18" /></button>
                </div>
                <form method="POST" :action="`{{ url('/super-admin/faq') }}/${editFaq.id}`" class="p-6 space-y-4 text-xs">
                    @csrf
                    @method('PATCH')
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="info" size="13" class="text-[#d99b26]" />
                            <span>Pertanyaan &amp; Kategori</span>
                        </p>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Pertanyaan <span class="text-rose-600">*</span></label>
                            <input type="text" name="question" x-model="editFaq.question" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Kategori <span class="text-rose-600">*</span></label>
                                <input type="text" name="category" x-model="editFaq.category" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                            <div>
                                <label class="block font-semibold text-stone-700 mb-1">Urutan Tampil</label>
                                <input type="number" name="sort_order" x-model="editFaq.sort_order" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                            </div>
                        </div>
                    </div>
                    <div class="bg-[#FFFDF8] rounded-xl border border-[#CDB58F] p-4 space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#193027] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                            <x-lucide-icon name="message-circle" size="13" class="text-[#d99b26]" />
                            <span>Jawaban Resmi</span>
                        </p>
                        <div>
                            <label class="block font-semibold text-stone-700 mb-1">Jawaban <span class="text-rose-600">*</span></label>
                            <textarea name="answer" x-model="editFaq.answer" rows="4" required class="w-full rounded-xl bg-white border-[#CDB58F] text-xs"></textarea>
                        </div>
                    </div>
                    <div class="bg-[#F0E2C7] rounded-xl border border-[#CDB58F] p-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" x-model="editFaq.is_active" class="rounded text-[#193027]">
                            <span class="font-bold text-[#193027]">Tampilkan di Halaman Publik</span>
                        </label>
                    </div>
                    <div class="flex justify-end gap-2 pt-2 border-t border-[#CDB58F]/60">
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
