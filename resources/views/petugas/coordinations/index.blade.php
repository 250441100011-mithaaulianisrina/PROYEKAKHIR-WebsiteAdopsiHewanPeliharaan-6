<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-[#233d32] font-serif">
                    Pemantauan Satwa Mendesak & Koordinasi Mitra
                </h2>
                <p class="text-sm text-stone-600 mt-1">
                    Koordinasi penanganan khusus bersama mitra shelter dan klinik untuk satwa prioritas tinggi atau darurat.
                </p>
            </div>
            <div class="flex items-center gap-2 text-xs font-semibold text-rose-800 bg-rose-50 px-4 py-2 rounded-xl border border-rose-200">
                <span>Kasus Mendesak Terpantau:</span>
                <span class="bg-rose-600 text-white px-2 py-0.5 rounded-full font-bold">{{ $urgentAnnouncements->count() }} satwa</span>
            </div>
        </div>
    </x-slot>

    <div x-data="{ logModal: false, selectedAnnouncementId: '' }" class="space-y-6">
        <div class="space-y-8">

            {{-- Bagian 1: Kartu Satwa Mendesak --}}
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-[#233d32] flex items-center gap-2 font-serif">
                        <x-lucide-icon name="alert-octagon" size="19" class="text-rose-600" />
                        <span>Antrean Kasus Prioritas Mendesak</span>
                        <span class="text-xs font-sans font-normal text-stone-500">(Sangat Mendesak diurutkan lebih dahulu)</span>
                    </h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse ($urgentAnnouncements as $announcement)
                        @php
                            $primaryPhoto = $announcement->animal->photos->firstWhere('is_primary', true) ?? $announcement->animal->photos->first();
                            $cleanPhone = preg_replace('/[^0-9]/', '', $announcement->animal->user->phone ?? '');
                            if (str_starts_with($cleanPhone, '0')) {
                                $cleanPhone = '62' . substr($cleanPhone, 1);
                            }
                            $detailUrl = auth()->user()->hasRole('Super Admin')
                                ? route('super-admin.announcements.show', $announcement)
                                : route('petugas.announcements.show', $announcement);
                            $isVeryUrgent = $announcement->urgency_level === 'very_urgent';
                        @endphp
                        <div class="rounded-2xl shadow-lg border overflow-hidden flex flex-col justify-between transition-all hover:-translate-y-0.5
                            {{ $isVeryUrgent ? 'bg-gradient-to-br from-[#4a1525] to-[#2e0c17] border-rose-400/30 text-white' : 'bg-gradient-to-br from-[#162447] to-[#0f1933] border-sky-400/25 text-white' }}">

                            <div class="p-5 space-y-3">
                                <div class="flex items-start gap-3">
                                    <div class="w-16 h-16 rounded-xl bg-white/10 overflow-hidden border border-white/20 flex-shrink-0">
                                        @if ($primaryPhoto)
                                            <img src="{{ $primaryPhoto?->photo_url ?? asset('images/category-dog.jpg') }}" alt="{{ $announcement->animal->name }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="space-y-1 flex-1 min-w-0">
                                        <div class="flex items-center gap-1.5 flex-wrap">
                                            @if ($isVeryUrgent)
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-500 text-white shadow-xs">
                                                    <x-lucide-icon name="alert-octagon" size="11" />
                                                    <span>Sangat Mendesak</span>
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-400 text-[#152820] shadow-xs">
                                                    <x-lucide-icon name="alert-triangle" size="11" />
                                                    <span>Mendesak</span>
                                                </span>
                                            @endif
                                            <span class="text-[11px] text-white/75">• {{ $announcement->city }}</span>
                                        </div>
                                        <h4 class="text-base font-bold text-white truncate">
                                            {{ $announcement->animal->name }} ({{ $announcement->animal->animalType->name ?? '-' }})
                                        </h4>
                                        <p class="text-xs text-white/80">
                                            Pemilik: <strong class="text-[#f3c87b]">{{ $announcement->animal->user->name }}</strong>
                                        </p>
                                    </div>
                                </div>

                                <div class="p-3 bg-black/25 rounded-xl border border-white/10 text-xs text-white/90 space-y-1">
                                    <div class="font-bold text-[#f3c87b]">Alasan Mendesak:</div>
                                    <p class="line-clamp-2 italic text-white/85">
                                        "{{ $announcement->adoption_reason ?: $announcement->story }}"
                                    </p>
                                </div>

                                <div class="text-xs text-white/80 flex justify-between items-center">
                                    <span>Batas Waktu:</span>
                                    @php $daysLeft = $announcement->daysUntilDeadlineWib(); @endphp
                                    <strong class="text-white">
                                        {{ $announcement->expires_at ? $announcement->expires_at->timezone('Asia/Jakarta')->translatedFormat('d M Y') : 'Segera' }}
                                        @if ($daysLeft !== null && $daysLeft >= 0)
                                            <span class="text-[#f3c87b]">({{ $daysLeft }} hari lagi)</span>
                                        @elseif ($daysLeft !== null && $daysLeft < 0)
                                            <span class="text-rose-300">(Lewat batas)</span>
                                        @endif
                                    </strong>
                                </div>
                            </div>

                            <div class="px-5 py-3.5 bg-black/25 border-t border-white/10 flex flex-wrap items-center gap-2">
                                <a href="{{ $detailUrl }}"
                                   class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-xl bg-[#f3c87b] hover:bg-[#e7b863] text-[#152820] text-xs font-bold transition shadow-sm">
                                    <x-lucide-icon name="eye" size="14" />
                                    <span>Lihat Detail</span>
                                </a>
                                <button type="button"
                                        @click="selectedAnnouncementId = '{{ $announcement->id }}'; logModal = true"
                                        class="flex-1 py-2 px-3 bg-white/15 hover:bg-white/25 text-white border border-white/20 text-xs font-bold rounded-xl transition-all flex items-center justify-center gap-1">
                                    <span>+ Koordinasi</span>
                                </button>
                                @if (!empty($cleanPhone))
                                    <a href="https://wa.me/{{ $cleanPhone }}?text=Halo%20{{ urlencode($announcement->animal->user->name) }},%20saya%20Petugas%20AnimalFriends%20terkait%20kasus%20mendesak%20satwa%20{{ urlencode($announcement->animal->name) }}."
                                       target="_blank"
                                       class="p-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-xl transition-colors border border-emerald-400/30" title="Hubungi Pemilik via WhatsApp">
                                        <x-social-brand-icon name="whatsapp" size="16" />
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full bg-white rounded-2xl border border-stone-200/80 p-8 text-center text-xs text-stone-500">
                            <x-lucide-icon name="check-circle-2" size="24" class="mx-auto mb-2 text-emerald-600" />
                            Saat ini tidak ada antrean kasus satwa mendesak. Semua satwa berada dalam kondisi terpantau aman.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Bagian 2: Log Riwayat Koordinasi Kasus dengan Mitra --}}
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-[#233d32] flex items-center gap-2 font-serif">
                        <x-lucide-icon name="history" size="18" class="text-[#233d32]" />
                        <span>Riwayat Log Koordinasi Mitra Shelter</span>
                    </h3>
                    <button type="button" @click="selectedAnnouncementId = ''; logModal = true"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0c1b3a] text-white text-xs font-semibold rounded-xl hover:bg-[#1d3b72] transition-all shadow-sm">
                        <span>+ Catat Koordinasi Baru</span>
                    </button>
                </div>

                <div class="af-warm-card rounded-2xl border overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-[#0c1b3a] text-[#f3c87b] uppercase text-xs tracking-wider font-bold">
                                    <th class="py-4 px-6">Tanggal & Metode</th>
                                    <th class="py-4 px-6">Mitra Shelter / Fasilitas</th>
                                    <th class="py-4 px-6">Satwa Terkait</th>
                                    <th class="py-4 px-6">Tujuan & Hasil Diskusi</th>
                                    <th class="py-4 px-6">Status Tindak Lanjut</th>
                                    <th class="py-4 px-6">Petugas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-100">
                                @forelse ($coordinations as $coord)
                                    <tr class="hover:bg-stone-50/60 transition-colors">
                                        <td class="py-4 px-6">
                                            <span class="font-bold text-stone-800 block">{{ $coord->contact_date ? $coord->contact_date->translatedFormat('d M Y') : '-' }}</span>
                                            <span class="text-[11px] text-stone-400 uppercase tracking-wider">{{ ucfirst($coord->contact_method) }}</span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <strong class="text-stone-900 block">{{ $coord->partner->name ?? '-' }}</strong>
                                            <span class="text-xs text-stone-500">{{ $coord->partner->city ?? '' }}</span>
                                        </td>
                                        <td class="py-4 px-6">
                                            <strong class="text-stone-800 block">{{ $coord->announcement->animal->name ?? 'Kasus Umum' }}</strong>
                                        </td>
                                        <td class="py-4 px-6 max-w-sm">
                                            <div class="font-semibold text-stone-800 text-xs">{{ $coord->purpose }}</div>
                                            @if ($coord->outcome)
                                                <p class="text-xs text-stone-600 italic mt-0.5">{{ $coord->outcome }}</p>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6">
                                            @if ($coord->follow_up_status === 'resolved')
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900">Selesai Ditangani</span>
                                            @elseif ($coord->follow_up_status === 'in_progress')
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-blue-100 text-blue-900">Sedang Proses</span>
                                            @elseif ($coord->follow_up_status === 'pending')
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900">Menunggu Respon</span>
                                            @else
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium bg-stone-100 text-stone-600">Dibatalkan</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6 text-xs text-stone-500">
                                            {{ $coord->staff->name ?? 'Petugas' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-stone-400 text-xs sm:text-sm">
                                            Belum ada catatan koordinasi mitra yang tersimpan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($coordinations->hasPages())
                        <div class="p-4 border-t border-stone-100">
                            {{ $coordinations->links() }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- Modal Pencatatan Koordinasi Kasus --}}
            <div x-show="logModal" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-[#0a162e]/75 backdrop-blur-sm" style="display: none;">
                <div @click.away="logModal = false" class="bg-[#FAF0DC] rounded-3xl max-w-2xl w-full overflow-hidden text-left shadow-2xl border border-[#CDB58F] max-h-[92vh] flex flex-col">
                    {{-- Modal Header --}}
                    <div class="px-6 py-4 bg-gradient-to-r from-[#0c1b3a] via-[#1d3b72] to-[#5c1926] af-shimmer-card text-white flex items-center justify-between shrink-0">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-[#f3c87b]/20 border border-[#f3c87b]/40 text-[#f3c87b] flex items-center justify-center shadow-[0_0_12px_rgba(243,200,123,0.35)]">
                                <x-lucide-icon name="heart-handshake" size="20" />
                            </span>
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-[#f3c87b] block">Koordinasi Darurat Mitra</span>
                                <h3 class="text-lg font-bold font-serif leading-tight">Catat Koordinasi Kasus dengan Mitra</h3>
                            </div>
                        </div>
                        <button type="button" @click="logModal = false" class="p-1.5 rounded-xl text-sky-100 hover:bg-white/15 transition" aria-label="Tutup Modal">
                            <x-lucide-icon name="x" size="20" />
                        </button>
                    </div>

                    <form action="{{ route('petugas.coordinations.store') }}" method="POST" class="p-6 space-y-4 text-xs sm:text-sm overflow-y-auto">
                        @csrf

                        {{-- Bagian 1: Satwa & Mitra --}}
                        <div class="bg-[#FFFDF8] rounded-2xl border border-[#CDB58F]/80 p-4 space-y-3 shadow-xs">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#0c1b3a] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                                <x-lucide-icon name="alert-octagon" size="14" class="text-rose-600" />
                                <span>Target Kasus &amp; Mitra Tujuan</span>
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block font-bold text-stone-700 mb-1">Satwa Kasus Mendesak <span class="text-rose-500">*</span></label>
                                    <select name="adoption_announcement_id" required x-model="selectedAnnouncementId" class="w-full text-xs rounded-xl bg-white border-[#CDB58F] focus:ring-[#1d3b72] focus:border-[#1d3b72]">
                                        <option value="">-- Pilih Satwa --</option>
                                        @foreach ($urgentAnnouncements as $ann)
                                            <option value="{{ $ann->id }}">{{ $ann->animal->name }} ({{ $ann->animal->animalType->name ?? '-' }}) - {{ $ann->city }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block font-bold text-stone-700 mb-1">Mitra Shelter / Klinik Tujuan <span class="text-rose-500">*</span></label>
                                    <select name="partner_id" required class="w-full text-xs rounded-xl bg-white border-[#CDB58F] focus:ring-[#1d3b72] focus:border-[#1d3b72]">
                                        <option value="">-- Pilih Mitra --</option>
                                        @foreach ($partners as $p)
                                            <option value="{{ $p->id }}">{{ $p->name }} ({{ ucfirst($p->type) }} - {{ $p->city }})</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Bagian 2: Detail Komunikasi --}}
                        <div class="bg-[#FFFDF8] rounded-2xl border border-[#CDB58F]/80 p-4 space-y-3 shadow-xs">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#0c1b3a] flex items-center gap-1.5 border-b border-[#EADFCB] pb-2">
                                <x-lucide-icon name="message-square" size="14" class="text-[#1d3b72]" />
                                <span>Detail Komunikasi &amp; Kesepakatan</span>
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block font-bold text-stone-700 mb-1">Metode Kontak <span class="text-rose-500">*</span></label>
                                    <select name="contact_method" required class="w-full text-xs rounded-xl bg-white border-[#CDB58F] focus:ring-[#1d3b72] focus:border-[#1d3b72]">
                                        <option value="whatsapp">WhatsApp Resmi</option>
                                        <option value="telepon">Telepon Langsung</option>
                                        <option value="kunjungan_langsung">Kunjungan ke Shelter</option>
                                        <option value="email">Email Resmi</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block font-bold text-stone-700 mb-1">Tanggal Koordinasi <span class="text-rose-500">*</span></label>
                                    <input type="date" name="contact_date" value="{{ date('Y-m-d') }}" required
                                           class="w-full text-xs rounded-xl bg-white border-[#CDB58F] focus:ring-[#1d3b72] focus:border-[#1d3b72]">
                                </div>
                            </div>

                            <div>
                                <label class="block font-bold text-stone-700 mb-1">Tujuan / Bahasan Koordinasi <span class="text-rose-500">*</span></label>
                                <input type="text" name="purpose" required placeholder="Contoh: Permintaan penampungan sementara / foster darurat"
                                       class="w-full text-xs rounded-xl bg-white border-[#CDB58F] focus:ring-[#1d3b72] focus:border-[#1d3b72]">
                            </div>

                            <div>
                                <label class="block font-bold text-stone-700 mb-1">Hasil Kesepakatan / Diskusi</label>
                                <textarea name="outcome" rows="2" placeholder="Hasil dari pembicaraan bersama pihak shelter..."
                                          class="w-full text-xs rounded-xl bg-white border-[#CDB58F] focus:ring-[#1d3b72] focus:border-[#1d3b72]"></textarea>
                            </div>
                        </div>

                        {{-- Bagian 3: Status & Catatan --}}
                        <div class="bg-[#F0E2C7]/70 rounded-2xl border border-[#CDB58F] p-4 space-y-3">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#0c1b3a] flex items-center gap-1.5 border-b border-[#CDB58F]/70 pb-2">
                                <x-lucide-icon name="clipboard-check" size="14" class="text-emerald-700" />
                                <span>Tindak Lanjut &amp; Catatan Internal</span>
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block font-bold text-stone-700 mb-1">Status Tindak Lanjut <span class="text-rose-500">*</span></label>
                                    <select name="follow_up_status" required class="w-full text-xs rounded-xl bg-white border-[#CDB58F] focus:ring-[#1d3b72] focus:border-[#1d3b72]">
                                        <option value="pending">Menunggu Respon Mitra</option>
                                        <option value="in_progress">Sedang Diproses Penjemputan</option>
                                        <option value="resolved">Selesai (Sudah di Shelter / Dirawat)</option>
                                        <option value="cancelled">Dibatalkan</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block font-bold text-stone-700 mb-1">Catatan Internal Petugas</label>
                                    <input type="text" name="staff_notes" placeholder="Catatan tambahan untuk tim"
                                           class="w-full text-xs rounded-xl bg-white border-[#CDB58F] focus:ring-[#1d3b72] focus:border-[#1d3b72]">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-2 border-t border-[#CDB58F]/60">
                            <button type="button" @click="logModal = false" class="px-5 py-2.5 text-xs font-semibold text-stone-700 bg-white border border-[#CDB58F] hover:bg-[#F0E2C7] rounded-xl transition">Batal</button>
                            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 text-xs font-bold bg-gradient-to-r from-[#0c1b3a] to-[#1d3b72] text-[#f3c87b] hover:brightness-110 rounded-xl shadow-[0_6px_18px_rgba(12,27,58,0.3)] transition">
                                <x-lucide-icon name="save" size="14" />
                                <span>Simpan Catatan Koordinasi</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
