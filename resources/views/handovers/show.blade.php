@php
    $isMemberRole = auth()->check() && auth()->user()->hasRole('Member');
    $isPetugasRole = auth()->check() && auth()->user()->hasRole('Petugas');
    $hoShowTitle = $isMemberRole ? 'text-[#4a1428]' : ($isPetugasRole ? 'text-[#0c1b3a]' : 'text-[#233d32]');
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('handovers.index') }}"
                   class="p-2 rounded-xl bg-white border border-stone-200 text-stone-600 hover:text-[#631b37] hover:border-[#631b37] transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold {{ $hoShowTitle }} font-serif">
                        Lembar Konfirmasi Serah Terima Satwa
                    </h2>
                    <p class="text-xs sm:text-sm text-stone-600 mt-0.5">
                        Satwa: <strong class="text-stone-800">{{ $handover->application->announcement->animal->name }}</strong> • Kode Berkas: #AF-HO-{{ str_pad($handover->id, 5, '0', STR_PAD_LEFT) }}
                    </p>
                </div>
            </div>

            <div>
                @if ($handover->status === 'completed')
                    <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>Adopsi Resmi Selesai</span>
                    </span>
                @else
                    <span class="px-4 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                        Menunggu Konfirmasi Dua Arah
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="space-y-6">

            {{-- Banner Selesai jika Completed --}}
            @if ($handover->status === 'completed')
                <div class="p-6 bg-emerald-50 rounded-2xl border border-emerald-200 flex flex-col sm:flex-row items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center flex-shrink-0">
                        <x-lucide-icon name="award" size="28" />
                    </div>
                    <div class="text-center sm:text-left space-y-1">
                        <h3 class="text-base font-bold text-emerald-900">Selamat! Proses Adopsi Telah Selesai dengan Sukses</h3>
                        <p class="text-xs sm:text-sm text-emerald-800 leading-relaxed">
                            Satwa <strong>{{ $handover->application->announcement->animal->name }}</strong> kini telah resmi berada di bawah asuhan keluarga barunya pada {{ $handover->completed_at ? $handover->completed_at->translatedFormat('d F Y, H:i') : now()->translatedFormat('d F Y') }} WIB. Terima kasih telah mendukung program animal welfare AnimalFriends!
                        </p>
                    </div>
                </div>
            @endif

            {{-- 4-Step Visual Timeline --}}
            @php
                $ownerOk = !is_null($handover->owner_confirmed_at);
                $adopterOk = !is_null($handover->adopter_confirmed_at);
                $isDone = $handover->status === 'completed';
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6">
                <h3 class="text-xs font-bold text-stone-500 uppercase tracking-wider mb-5">Alur Verifikasi Serah Terima</h3>
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 relative">
                    {{-- Step 1 --}}
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-emerald-600 text-white flex items-center justify-center text-sm font-bold shadow flex-shrink-0">
                            ✓
                        </div>
                        <div>
                            <span class="text-xs font-bold text-stone-800 block">1. Disetujui Petugas</span>
                            <span class="text-[11px] text-emerald-700 font-medium">Permohonan Layak</span>
                        </div>
                    </div>

                    {{-- Step 2 --}}
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold shadow flex-shrink-0 {{ $ownerOk ? 'bg-emerald-600 text-white' : 'bg-amber-100 text-amber-800 border-2 border-amber-400 animate-pulse' }}">
                            {{ $ownerOk ? '✓' : '2' }}
                        </div>
                        <div>
                            <span class="text-xs font-bold text-stone-800 block">2. Serah Pemilik</span>
                            <span class="text-[11px] {{ $ownerOk ? 'text-emerald-700 font-semibold' : 'text-amber-800' }}">
                                {{ $ownerOk ? 'Sudah Diserahkan' : 'Menunggu Konfirmasi' }}
                            </span>
                        </div>
                    </div>

                    {{-- Step 3 --}}
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold shadow flex-shrink-0 {{ $adopterOk ? 'bg-emerald-600 text-white' : 'bg-amber-100 text-amber-800 border-2 border-amber-400 animate-pulse' }}">
                            {{ $adopterOk ? '✓' : '3' }}
                        </div>
                        <div>
                            <span class="text-xs font-bold text-stone-800 block">3. Terima Adopter</span>
                            <span class="text-[11px] {{ $adopterOk ? 'text-emerald-700 font-semibold' : 'text-amber-800' }}">
                                {{ $adopterOk ? 'Sudah Diterima' : 'Menunggu Konfirmasi' }}
                            </span>
                        </div>
                    </div>

                    {{-- Step 4 --}}
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold shadow flex-shrink-0 {{ $isDone ? 'bg-emerald-600 text-white' : 'bg-stone-100 text-stone-400' }}">
                            {{ $isDone ? '✓' : '4' }}
                        </div>
                        <div>
                            <span class="text-xs font-bold text-stone-800 block">4. Resmi Teradopsi</span>
                            <span class="text-[11px] {{ $isDone ? 'text-emerald-700 font-semibold' : 'text-stone-400' }}">
                                {{ $isDone ? 'Selesai & Sah' : 'Menunggu 2 Pihak' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Ringkasan Satwa --}}
            @php
                $animal = $handover->application->announcement->animal;
                $primaryPhoto = $animal->photos->firstWhere('is_primary', true) ?? $animal->photos->first();
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl overflow-hidden bg-stone-100 flex-shrink-0 border border-stone-200">
                        @if ($primaryPhoto)
                            <img src="{{ asset('storage/' . $primaryPhoto->photo_path) }}" alt="{{ $animal->name }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div>
                        <h4 class="text-base font-bold text-stone-900">{{ $animal->name }} ({{ $animal->animalType->name ?? '-' }})</h4>
                        <p class="text-xs text-stone-500">
                            {{ $animal->sex === 'male' ? 'Jantan ♂' : 'Betina ♀' }} • Usia: {{ $animal->age_description ?? '-' }} • Lokasi: {{ $handover->application->announcement->city }}
                        </p>
                    </div>
                </div>

                <div class="text-xs text-stone-500">
                    Pengumuman: <strong class="text-stone-700">{{ $handover->application->announcement->title }}</strong>
                </div>
            </div>

            {{-- Kolom Konfirmasi 2 Pihak --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                {{-- Pihak 1: Pemilik Satwa --}}
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                        <h3 class="text-sm font-bold text-[#233d32] flex items-center gap-2">
                            <x-lucide-icon name="home" size="16" class="text-[#1d3b72]" />
                            <span>Pihak Pemilik Satwa</span>
                        </h3>
                        @if ($ownerOk)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                ✓ Dikonfirmasi
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                Belum Konfirmasi
                            </span>
                        @endif
                    </div>

                    {{-- Data Kontak Pemilik --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ $animal->user->avatar_url }}" alt="{{ $animal->user->name }}" class="w-11 h-11 rounded-full object-cover border border-stone-200">
                        <div>
                            <h4 class="text-sm font-bold text-stone-800">{{ $animal->user->name }}</h4>
                            <p class="text-xs text-stone-500">{{ $animal->user->email }} • WA: {{ $animal->user->phone ?? 'Belum ada' }}</p>
                        </div>
                    </div>

                    {{-- Hasil Catatan Konfirmasi Pemilik --}}
                    @if ($ownerOk)
                        <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-100 space-y-1 text-xs text-stone-700">
                            <span class="font-bold text-emerald-900 block">Dikonfirmasi pada: {{ $handover->owner_confirmed_at->translatedFormat('d M Y, H:i') }} WIB</span>
                            <p class="italic">"{{ $handover->owner_notes ?: 'Hewan telah diserahkan dengan baik kepada adopter.' }}"</p>
                        </div>
                    @else
                        <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-200 text-xs text-stone-500">
                            Pemilik belum mencatatkan penyerahan satwa pada sistem.
                        </div>
                    @endif

                    {{-- Form Konfirmasi Pemilik jika user adalah pemilik dan belum konfirmasi --}}
                    @if (($isOwner || $isStaff) && !$ownerOk && $handover->status !== 'completed')
                        <div class="pt-2 border-t border-stone-100 space-y-3">
                            <h4 class="text-xs font-bold text-stone-800">Formulir Konfirmasi Penyerahan (Pihak Pemilik)</h4>
                            <form id="form-confirm-owner" action="{{ route('handovers.confirm-owner', $handover) }}" method="POST" class="space-y-3">
                                @csrf
                                <textarea name="notes" rows="3" placeholder="Tulis catatan serah terima (misal: vaksinasi terakhir, pakan kesukaan, kondisi satwa saat diserahkan)..."
                                          class="w-full text-xs rounded-xl border-stone-200 focus:ring-[#1b4d3e] focus:border-[#1b4d3e]"></textarea>

                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Konfirmasi Penyerahan Satwa?',
                                            message: 'Dengan mengonfirmasi, Anda menyatakan bahwa satwa telah resmi Anda serahkan kepada adopter.',
                                            confirmText: 'Ya, Konfirmasi Penyerahan',
                                            confirmClass: 'bg-[#1b4d3e] hover:bg-[#143d31]',
                                            formId: 'form-confirm-owner'
                                        })"
                                        class="w-full py-2.5 px-4 bg-[#1b4d3e] hover:bg-[#143d31] text-white text-xs font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span>Konfirmasi Bahwa Hewan Telah Diserahkan</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

                {{-- Pihak 2: Calon Adopter --}}
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-stone-100 pb-3">
                        <h3 class="text-sm font-bold text-[#233d32] flex items-center gap-2">
                            <x-lucide-icon name="user" size="16" />
                            <span>Pihak Calon Adopter</span>
                        </h3>
                        @if ($adopterOk)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                ✓ Dikonfirmasi
                            </span>
                        @else
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                Belum Konfirmasi
                            </span>
                        @endif
                    </div>

                    {{-- Data Kontak Adopter --}}
                    <div class="flex items-center gap-3">
                        <img src="{{ $handover->application->applicant->avatar_url }}" alt="{{ $handover->application->applicant->name }}" class="w-11 h-11 rounded-full object-cover border border-stone-200">
                        <div>
                            <h4 class="text-sm font-bold text-stone-800">{{ $handover->application->applicant->name }}</h4>
                            <p class="text-xs text-stone-500">{{ $handover->application->applicant->email }} • WA: {{ $handover->application->applicant->phone ?? 'Belum ada' }}</p>
                        </div>
                    </div>

                    {{-- Hasil Catatan Konfirmasi Adopter --}}
                    @if ($adopterOk)
                        <div class="p-3.5 rounded-xl bg-emerald-50/60 border border-emerald-100 space-y-1 text-xs text-stone-700">
                            <span class="font-bold text-emerald-900 block">Dikonfirmasi pada: {{ $handover->adopter_confirmed_at->translatedFormat('d M Y, H:i') }} WIB</span>
                            <p class="italic">"{{ $handover->adopter_notes ?: 'Hewan telah kami terima dengan selamat dan sehat.' }}"</p>
                        </div>
                    @else
                        <div class="p-3.5 rounded-xl bg-stone-50 border border-stone-200 text-xs text-stone-500">
                            Adopter belum mencatatkan penerimaan satwa pada sistem.
                        </div>
                    @endif

                    {{-- Form Konfirmasi Adopter jika user adalah adopter dan belum konfirmasi --}}
                    @if (($isAdopter || $isStaff) && !$adopterOk && $handover->status !== 'completed')
                        <div class="pt-2 border-t border-stone-100 space-y-3">
                            <h4 class="text-xs font-bold text-stone-800">Formulir Konfirmasi Penerimaan (Pihak Adopter)</h4>
                            <form id="form-confirm-adopter" action="{{ route('handovers.confirm-adopter', $handover) }}" method="POST" class="space-y-3">
                                @csrf
                                <textarea name="notes" rows="3" placeholder="Tulis catatan penerimaan (misal: kondisi satwa sehat, telah sampai di rumah baru, dsb)..."
                                          class="w-full text-xs rounded-xl border-stone-200 focus:ring-emerald-700 focus:border-emerald-700"></textarea>

                                <button type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Konfirmasi Penerimaan Satwa?',
                                            message: 'Dengan mengonfirmasi, Anda menyatakan telah menerima satwa dalam kondisi baik dan siap merawatnya.',
                                            confirmText: 'Ya, Konfirmasi Penerimaan',
                                            confirmType: 'primary',
                                            targetForm: '#form-confirm-adopter'
                                        })"
                                        class="w-full py-2.5 px-4 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl transition-all shadow-sm flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <span>Konfirmasi Bahwa Hewan Telah Diterima</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Panel Validasi Petugas / Super Admin (Jika belum completed) --}}
            @if ($isStaff && $handover->status !== 'completed')
                <div class="bg-white rounded-2xl shadow-sm border border-stone-200/80 p-6 space-y-4">
                    <div class="border-b border-stone-100 pb-3">
                        <h3 class="text-sm font-bold text-[#233d32] flex items-center gap-2">
                            <x-lucide-icon name="shield-check" size="16" />
                            <span>Opsi Khusus Petugas / Administrator</span>
                        </h3>
                        <p class="text-xs text-stone-500 mt-0.5">Petugas berwenang memvalidasi dan menyelesaikan proses serah terima secara langsung.</p>
                    </div>

                    <form id="form-staff-complete" action="{{ route('handovers.staff-complete', $handover) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="block text-xs font-bold text-stone-700 mb-1">Catatan Validasi Petugas (Opsional)</label>
                            <input type="text" name="staff_notes" placeholder="Contoh: Telah dikonfirmasi via telepon bahwa penyerahan berlangsung lancar..."
                                   class="w-full text-xs rounded-xl border-stone-200 focus:ring-[#1b4d3e] focus:border-[#1b4d3e]">
                        </div>

                        <button type="button"
                                @click="$dispatch('open-confirm-modal', {
                                    title: 'Selesaikan Serah Terima Satwa?',
                                    message: 'Tindakan ini akan memfinalkan proses serah terima dan memperbarui status pengumuman hewan menjadi Teradopsi.',
                                    confirmText: 'Ya, Nyatakan Selesai',
                                    confirmClass: 'bg-[#1b4d3e] hover:bg-[#143d31]',
                                    formId: 'form-staff-complete'
                                })"
                                class="px-5 py-2.5 bg-[#1b4d3e] hover:bg-[#143d31] text-white text-xs font-bold rounded-xl transition-all shadow-sm flex items-center gap-2">
                            <span>Validasi & Nyatakan Serah Terima Selesai</span>
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
