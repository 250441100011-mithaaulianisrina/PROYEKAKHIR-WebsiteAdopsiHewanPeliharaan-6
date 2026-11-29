<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-orange-100 text-orange-900 border border-orange-200">
                        Perbaikan Pengumuman
                    </span>
                    <span class="text-xs text-gray-500">Koreksi Data Hewan</span>
                </div>
                <h1 class="text-2xl font-bold text-[#4a1428] mt-1 font-serif">
                    Perbaiki Pengumuman: {{ $animal->name }}
                </h1>
                <p class="text-sm text-gray-600 mt-0.5">
                    Perbarui data sesuai catatan pemeriksaan Petugas di bawah ini agar pengumuman dapat disetujui.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('member.animals.show', $animal) }}"
                    class="inline-flex items-center px-3.5 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 shadow-sm transition"
                >
                    ← Kembali ke Detail
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $latestReview = $announcement->reviews
            ->where('decision', 'revision_requested')
            ->sortByDesc('created_at')
            ->first();

        $sortedPhotos = $animal->photos
            ->sortBy([['is_primary', 'desc'], ['sort_order', 'asc'], ['id', 'asc']])
            ->values();

        $oldRetained = old('retained_photo_ids');
        $initialPhotosCollection = is_array($oldRetained)
            ? $sortedPhotos->whereIn('id', array_map('intval', $oldRetained))->values()
            : $sortedPhotos;

        $existingPhotosPayload = $initialPhotosCollection->map(fn ($p) => [
            'id' => $p->id,
            'url' => $p->photo_url,
        ])->values()->all();

        $primaryExisting = $initialPhotosCollection->firstWhere('is_primary', true) ?? $initialPhotosCollection->first();
        $initialPrimaryPhoto = old('primary_photo', $primaryExisting ? 'existing:' . $primaryExisting->id : '');
    @endphp

    <div
        x-data="{
            isSubmitting: false,
            existingPhotos: @js($existingPhotosPayload),
            selectedFiles: [],
            photoPreviews: [],
            primaryPhoto: @js($initialPrimaryPhoto),
            photoConsent: {{ old('photo_consent') ? 'true' : 'false' }},
            get totalPhotoCount() {
                return this.existingPhotos.length + this.selectedFiles.length;
            },
            get photoReady() {
                return this.totalPhotoCount >= 3 && this.totalPhotoCount <= 6 && this.photoConsent;
            },
            adoptionRequirements: @js(old('adoption_requirements', $announcement->adoption_requirements)),
            requirementPresets: [
                'Wajib dipelihara di dalam rumah (indoor) dan lingkungan aman.',
                'Bersedia memberikan update foto/kabar kondisi hewan secara berkala.',
                'Berkomitmen menjaga kesehatan, pakan layak, serta vaksinasi/sterilisasi sesuai anjuran dokter hewan.',
                'Hewan tidak untuk diperjualbelikan, dieksploitasi, atau dipindahtangankan tanpa persetujuan.',
                'Mendapat izin penuh dari seluruh anggota keluarga atau pemilik tempat tinggal.',
                'Berdomisili di area sekitar / bersedia melakukan serah terima langsung.'
            ],
            hasRequirementPreset(text) {
                return (this.adoptionRequirements || '').includes(text);
            },
            toggleRequirementPreset(text) {
                const line = '- ' + text;
                const lines = (this.adoptionRequirements || '')
                    .split(/\r?\n/)
                    .map(l => l.trim())
                    .filter(Boolean);
                const idx = lines.findIndex(l => l === line || l === text);
                if (idx !== -1) {
                    lines.splice(idx, 1);
                } else {
                    lines.push(line);
                }
                this.adoptionRequirements = lines.join('\n');
            },
            syncFileInput() {
                const dt = new DataTransfer();
                this.selectedFiles.forEach(file => dt.items.add(file));
                const input = document.getElementById('photos');
                if (input) input.files = dt.files;
            },
            ensureValidPrimary() {
                if (this.primaryPhoto && this.primaryPhoto.startsWith('existing:')) {
                    const id = Number(this.primaryPhoto.replace('existing:', ''));
                    if (this.existingPhotos.some(p => p.id === id)) return;
                }
                if (this.primaryPhoto && this.primaryPhoto.startsWith('new:')) {
                    const idx = Number(this.primaryPhoto.replace('new:', ''));
                    if (idx >= 0 && idx < this.selectedFiles.length) return;
                }
                if (this.existingPhotos.length > 0) {
                    this.primaryPhoto = 'existing:' + this.existingPhotos[0].id;
                } else if (this.selectedFiles.length > 0) {
                    this.primaryPhoto = 'new:0';
                } else {
                    this.primaryPhoto = '';
                }
            },
            removeExistingPhoto(index) {
                this.existingPhotos.splice(index, 1);
                this.ensureValidPrimary();
            },
            addPhotos(event) {
                const incoming = Array.from(event.target.files || []);
                if (!incoming.length) return;
                for (const file of incoming) {
                    if (this.totalPhotoCount >= 6) {
                        $dispatch('show-toast', { message: 'Maksimal 6 foto sudah tercapai. Hapus salah satu foto jika ingin mengganti.', type: 'warning' });
                        break;
                    }
                    if (file.size > 2 * 1024 * 1024) {
                        $dispatch('show-toast', { message: `Ukuran ${file.name} melebihi 2 MB.`, type: 'warning' });
                        continue;
                    }

                    const duplicate = this.selectedFiles.some((selected) =>
                        selected.name === file.name
                        && selected.size === file.size
                        && selected.lastModified === file.lastModified
                    );

                    if (duplicate) {
                        $dispatch('show-toast', { message: `Foto ${file.name} sudah dipilih. Pilih foto yang berbeda.`, type: 'warning' });
                        continue;
                    }

                    this.selectedFiles.push(file);
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.photoPreviews.push({ url: e.target.result, name: file.name });
                    };
                    reader.readAsDataURL(file);
                }
                this.ensureValidPrimary();
                this.syncFileInput();
                event.target.value = '';
            },
            removePhoto(index) {
                if (this.primaryPhoto && this.primaryPhoto.startsWith('new:')) {
                    const currentIdx = Number(this.primaryPhoto.replace('new:', ''));
                    if (currentIdx === index) {
                        this.primaryPhoto = '';
                    } else if (currentIdx > index) {
                        this.primaryPhoto = 'new:' + (currentIdx - 1);
                    }
                }
                this.selectedFiles.splice(index, 1);
                this.photoPreviews.splice(index, 1);
                this.ensureValidPrimary();
                this.syncFileInput();
            },
            photoValidationMessage: '',
            submitPhotoValidation(event) {
                if (this.totalPhotoCount < 3) {
                    event.preventDefault();
                    this.photoValidationMessage = 'Minimal 3 foto hewan diperlukan pada galeri (foto tersimpan + foto baru).';
                    $dispatch('show-toast', { message: this.photoValidationMessage, type: 'error' });
                    return;
                }

                if (this.totalPhotoCount > 6) {
                    event.preventDefault();
                    this.photoValidationMessage = 'Maksimal 6 foto hewan yang diperbolehkan.';
                    $dispatch('show-toast', { message: this.photoValidationMessage, type: 'error' });
                    return;
                }

                if (!this.photoConsent) {
                    event.preventDefault();
                    this.photoValidationMessage = 'Centang persetujuan ketentuan foto hewan sebelum mengirim ulang perbaikan.';
                    $dispatch('show-toast', { message: this.photoValidationMessage, type: 'error' });
                    return;
                }

                this.photoValidationMessage = '';
                this.isSubmitting = true;
            }
        }"
        class="py-4 space-y-6 max-w-4xl mx-auto"
    >
        {{-- CATATAN DARI PETUGAS --}}
        @if ($latestReview)
            <div class="rounded-2xl border border-orange-200 bg-orange-50/80 p-6 shadow-sm space-y-2">
                <div class="flex items-center gap-2 text-orange-900 font-bold">
                    <x-lucide-icon name="alert-triangle" size="20" class="text-orange-600" />
                    <h3 class="text-base font-serif">Catatan Perbaikan dari Petugas</h3>
                </div>
                <div class="p-4 rounded-xl bg-white/80 border border-orange-200 text-sm text-orange-950 whitespace-pre-line leading-relaxed">
                    {{ $latestReview->notes }}
                </div>
                <p class="text-[11px] text-orange-700">
                    Diperiksa oleh: <strong>{{ $latestReview->reviewer->name ?? 'Petugas' }}</strong> • {{ $latestReview->created_at->format('d M Y, H:i') }}
                </p>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50/80 p-5 text-sm text-rose-800 shadow-sm">
                <p class="font-bold mb-2">Terdapat data yang belum sesuai:</p>
                <ul class="list-disc pl-5 space-y-1 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('member.animals.update', $animal) }}"
            method="POST"
            enctype="multipart/form-data"
            @submit="submitPhotoValidation($event)"
            class="space-y-6"
        >
            @csrf
            @method('PUT')

            {{-- 1. INFORMASI DASAR HEWAN --}}
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-5">
                <h3 class="text-base font-bold text-gray-900 font-serif pb-3 border-b border-gray-100">
                    1. Informasi Dasar Hewan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Nama Hewan <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name', $animal->name) }}"
                            required
                            maxlength="100"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>

                    <div>
                        <label for="animal_type_id" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Jenis Hewan <span class="text-rose-600">*</span>
                        </label>
                        <select
                            name="animal_type_id"
                            id="animal_type_id"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                            @foreach ($animalTypes as $type)
                                <option value="{{ $type->id }}" {{ old('animal_type_id', $animal->animal_type_id) == $type->id ? 'selected' : '' }}>
                                    {{ $type->animalCategory->name ?? '' }} — {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="breed" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Ras / Varian
                        </label>
                        <input
                            type="text"
                            name="breed"
                            id="breed"
                            value="{{ old('breed', $animal->breed) }}"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Jenis Kelamin <span class="text-rose-600">*</span>
                        </label>
                        <div class="flex items-center gap-5 mt-2">
                            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                <input type="radio" name="sex" value="male" {{ old('sex', $animal->sex) === 'male' ? 'checked' : '' }}
                                       class="text-[#9d174d] focus:ring-[#9d174d]">
                                <span>♂ Jantan</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                <input type="radio" name="sex" value="female" {{ old('sex', $animal->sex) === 'female' ? 'checked' : '' }}
                                       class="text-[#9d174d] focus:ring-[#9d174d]">
                                <span>♀ Betina</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="age_description" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Perkiraan Usia <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="age_description"
                            id="age_description"
                            value="{{ old('age_description', $animal->age_description) }}"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>

                    <div>
                        <label for="birth_date" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Tanggal Lahir
                        </label>
                        <input
                            type="date"
                            name="birth_date"
                            id="birth_date"
                            value="{{ old('birth_date', $animal->birth_date?->format('Y-m-d')) }}"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Karakteristik & Perilaku <span class="text-rose-600">*</span>
                        </label>
                        <textarea
                            name="description"
                            id="description"
                            rows="3"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >{{ old('description', $animal->description) }}</textarea>
                    </div>
                </div>
            </section>

            {{-- 2. KESEHATAN --}}
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-5">
                <h3 class="text-base font-bold text-gray-900 font-serif pb-3 border-b border-gray-100">
                    2. Kondisi Kesehatan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="vaccination_status" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Status Vaksinasi <span class="text-rose-600">*</span>
                        </label>
                        <select
                            name="vaccination_status"
                            id="vaccination_status"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                            <option value="complete" {{ old('vaccination_status', $animal->vaccination_status) === 'complete' ? 'selected' : '' }}>💉 Sudah Lengkap</option>
                            <option value="incomplete" {{ old('vaccination_status', $animal->vaccination_status) === 'incomplete' ? 'selected' : '' }}>⏳ Belum Lengkap</option>
                            <option value="unknown" {{ old('vaccination_status', $animal->vaccination_status) === 'unknown' ? 'selected' : '' }}>❓ Belum Diketahui</option>
                        </select>
                    </div>

                    <div>
                        <label for="sterilization_status" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Status Sterilisasi <span class="text-rose-600">*</span>
                        </label>
                        <select
                            name="sterilization_status"
                            id="sterilization_status"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                            <option value="sterilized" {{ old('sterilization_status', $animal->sterilization_status) === 'sterilized' ? 'selected' : '' }}>✂️ Sudah Disteril</option>
                            <option value="not_sterilized" {{ old('sterilization_status', $animal->sterilization_status) === 'not_sterilized' ? 'selected' : '' }}>❌ Belum Disteril</option>
                            <option value="unknown" {{ old('sterilization_status', $animal->sterilization_status) === 'unknown' ? 'selected' : '' }}>❓ Belum Diketahui</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="health_condition" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Kondisi Kesehatan Saat Ini <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="health_condition"
                            id="health_condition"
                            value="{{ old('health_condition', $animal->health_condition) }}"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>

                    <div class="md:col-span-2">
                        <label for="special_needs" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Kebutuhan Khusus / Alergi
                        </label>
                        <input
                            type="text"
                            name="special_needs"
                            id="special_needs"
                            value="{{ old('special_needs', $animal->special_needs) }}"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>
                </div>
            </section>

            {{-- 3. GALERI FOTO HEWAN (MINIMAL 3, MAKSIMAL 6) --}}
            <section class="bg-white rounded-2xl border border-[#e6d5da] shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[#f0dce2]">
                    <span class="w-8 h-8 rounded-full bg-[#fcebf0] text-[#631b37] font-bold flex items-center justify-center text-sm">
                        3
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-[#4a1428] font-serif">Galeri Foto Hewan</h2>
                        <p class="text-xs text-gray-500">
                            <strong>Wajib minimal 3 foto</strong> dan maksimal 6 foto (format JPG, PNG, atau WebP, maks 2 MB per foto). Anda dapat mempertahankan foto lama, menghapus foto tertentu, atau menambahkan foto baru.
                        </p>
                    </div>
                </div>

                <div class="space-y-4">
                    {{-- LIVE PHOTO COUNT STATUS BAR --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl border transition-colors"
                         :class="totalPhotoCount >= 3 && totalPhotoCount <= 6 ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-900'">
                        <div class="flex items-center gap-2.5 text-xs sm:text-sm font-bold">
                            <template x-if="totalPhotoCount >= 3 && totalPhotoCount <= 6">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </template>
                            <template x-if="totalPhotoCount < 3 || totalPhotoCount > 6">
                                <svg class="w-5 h-5 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            </template>
                            <span x-text="totalPhotoCount < 3
                                ? `${totalPhotoCount}/6 foto aktif — minimal 3 foto diperlukan.`
                                : (totalPhotoCount === 6
                                    ? '6/6 foto aktif — jumlah foto sudah maksimal.'
                                    : (totalPhotoCount > 6
                                        ? `${totalPhotoCount}/6 foto aktif — melebihi batas maksimal 6 foto.`
                                        : `${totalPhotoCount}/6 foto aktif — jumlah foto sudah memenuhi ketentuan.`))"></span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0 self-start sm:self-auto"
                              :class="totalPhotoCount >= 3 && totalPhotoCount <= 6 ? 'bg-emerald-700 text-white' : 'bg-rose-700 text-white'"
                              x-text="`${totalPhotoCount} / 6 Foto`"></span>
                    </div>

                    {{-- PENANDA GALERI DIKELOLA & DAFTAR FOTO LAMA YANG DIPERTAHANKAN --}}
                    <input type="hidden" name="photo_gallery_managed" value="1">
                    <template x-for="ep in existingPhotos" :key="'keep-' + ep.id">
                        <input type="hidden" name="retained_photo_ids[]" :value="ep.id">
                    </template>

                    {{-- HIDDEN SYNCED FILE INPUT FOR FORM SUBMISSION --}}
                    <input type="file" name="photos[]" id="photos" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="sr-only">

                    {{-- ADD PHOTO PICKER (HIDDEN WHEN 6 REACHED) --}}
                    <div x-show="totalPhotoCount < 6">
                        <label for="photoPickerEdit"
                               class="flex flex-col items-center justify-center gap-2 border-2 border-dashed border-[#631b37]/35 hover:border-[#631b37] rounded-2xl p-6 text-center bg-[#faf2f4]/60 hover:bg-[#faf2f4] transition cursor-pointer">
                            <input
                                type="file"
                                id="photoPickerEdit"
                                multiple
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                @change="addPhotos($event)"
                                class="sr-only"
                            >
                            <span class="w-12 h-12 rounded-2xl bg-[#631b37] text-[#f3c87b] flex items-center justify-center shadow-sm">
                                <x-lucide-icon name="image-plus" size="22" />
                            </span>
                            <p class="text-sm font-bold text-[#4a1428]">
                                <span x-text="totalPhotoCount === 0 ? 'Pilih Foto dari Galeri (Satu per Satu atau Sekaligus)' : `Tambah Foto Lain (${6 - totalPhotoCount} slot tersisa)`"></span>
                            </p>
                            <p class="text-xs text-gray-500">Klik untuk membuka galeri dan menambahkan foto secara bertahap (JPG, PNG, WebP, maks 2 MB)</p>
                        </label>
                    </div>

                    <div x-show="totalPhotoCount >= 6" x-cloak
                         class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-800 flex items-center gap-2">
                        <x-lucide-icon name="check-circle-2" size="16" class="text-emerald-600 shrink-0" />
                        <span>Kapasitas maksimal 6 foto sudah tercapai. Hapus salah satu foto jika ingin mengganti.</span>
                    </div>

                    @error('photos')
                        <p class="text-xs text-rose-600 mt-2 font-semibold">{{ $message }}</p>
                    @enderror
                    @error('photos.*')
                        <p class="text-xs text-rose-600 mt-2 font-semibold">{{ $message }}</p>
                    @enderror

                    {{-- CHECKBOX PERSETUJUAN FOTO (IDENTIK DENGAN PROMOSIKAN HEWAN SAYA) --}}
                    <label class="flex items-start gap-3 p-4 rounded-xl border transition cursor-pointer"
                           :class="photoConsent ? 'border-emerald-300 bg-emerald-50' : 'border-[#e6d5da] bg-[#faf8f5]'">
                        <input type="checkbox"
                               name="photo_consent"
                               value="1"
                               x-model="photoConsent"
                               class="mt-0.5 rounded border-gray-300 text-[#631b37] focus:ring-[#631b37]">
                        <span class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                            <strong class="text-[#4a1428]">Saya menyatakan bahwa:</strong>
                            semua foto menampilkan hewan yang sama dengan data yang dimasukkan, bukan foto hasil unduhan atau milik hewan lain, dan setiap foto merupakan sudut atau tampilan yang berbeda.
                        </span>
                    </label>
                    @error('photo_consent')
                        <p class="text-xs text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror

                    <p x-show="photoValidationMessage" x-cloak class="text-xs font-bold text-rose-700">
                        <span x-text="photoValidationMessage"></span>
                    </p>

                    {{-- UNIFIED GALLERY PREVIEWS GRID (EXISTING KEPT + NEWLY SELECTED) --}}
                    <div x-show="totalPhotoCount > 0" class="mt-4 space-y-3" x-transition>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs font-semibold text-gray-700">
                            <span>Galeri Foto Hewan (<span x-text="totalPhotoCount"></span>/6):</span>
                            <span class="text-[#631b37]">Pilih tombol radio untuk menentukan foto utama</span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                            {{-- FOTO TERSIMPAN YANG DIPERTAHANKAN --}}
                            <template x-for="(ep, index) in existingPhotos" :key="'existing-' + ep.id">
                                <div class="bg-white rounded-xl p-2 border relative group transition hover:shadow-md"
                                     :class="primaryPhoto === ('existing:' + ep.id) ? 'border-[#631b37] ring-2 ring-[#631b37]/25' : 'border-gray-200'">
                                    <button type="button"
                                            @click="removeExistingPhoto(index)"
                                            class="absolute -top-2 -right-2 z-10 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center shadow-md transition"
                                            title="Hapus foto ini">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </button>
                                    <span class="absolute top-3 left-3 px-1.5 py-0.5 rounded bg-black/60 text-white text-[9px] font-semibold">Tersimpan</span>
                                    <img :src="ep.url" class="w-full h-24 object-cover rounded-lg">
                                    <div class="mt-2 text-center">
                                        <label class="flex items-center justify-center gap-1.5 text-[11px] font-semibold cursor-pointer"
                                               :class="primaryPhoto === ('existing:' + ep.id) ? 'text-[#631b37]' : 'text-gray-500'">
                                            <input type="radio" name="primary_photo" :value="'existing:' + ep.id" x-model="primaryPhoto"
                                                   class="text-[#631b37] focus:ring-[#631b37]">
                                            <span x-text="primaryPhoto === ('existing:' + ep.id) ? 'Foto Utama' : 'Jadikan Utama'"></span>
                                        </label>
                                    </div>
                                </div>
                            </template>

                            {{-- FOTO BARU YANG DIPILIH --}}
                            <template x-for="(photo, index) in photoPreviews" :key="'new-' + index">
                                <div class="bg-white rounded-xl p-2 border relative group transition hover:shadow-md"
                                     :class="primaryPhoto === ('new:' + index) ? 'border-[#631b37] ring-2 ring-[#631b37]/25' : 'border-emerald-300'">
                                    <button type="button"
                                            @click="removePhoto(index)"
                                            class="absolute -top-2 -right-2 z-10 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center shadow-md transition"
                                            title="Hapus foto ini">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </button>
                                    <span class="absolute top-3 left-3 px-1.5 py-0.5 rounded bg-emerald-700/85 text-white text-[9px] font-semibold">Baru</span>
                                    <img :src="photo.url" class="w-full h-24 object-cover rounded-lg">
                                    <div class="mt-2 text-center">
                                        <label class="flex items-center justify-center gap-1.5 text-[11px] font-semibold cursor-pointer"
                                               :class="primaryPhoto === ('new:' + index) ? 'text-[#631b37]' : 'text-gray-500'">
                                            <input type="radio" name="primary_photo" :value="'new:' + index" x-model="primaryPhoto"
                                                   class="text-[#631b37] focus:ring-[#631b37]">
                                            <span x-text="primaryPhoto === ('new:' + index) ? 'Foto Utama' : 'Jadikan Utama'"></span>
                                        </label>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 4. PENGUMUMAN ADOPSI --}}
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-5">
                <h3 class="text-base font-bold text-gray-900 font-serif pb-3 border-b border-gray-100">
                    4. Detail Pengumuman
                </h3>

                <div class="space-y-4">
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Judul Pengumuman <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title', $announcement->title) }}"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>

                    <div>
                        <label for="story" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Cerita Hewan <span class="text-rose-600">*</span>
                        </label>
                        <textarea
                            name="story"
                            id="story"
                            rows="3"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >{{ old('story', $announcement->story) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="adoption_reason" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Alasan Adopsi <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="text"
                                name="adoption_reason"
                                id="adoption_reason"
                                value="{{ old('adoption_reason', $announcement->adoption_reason) }}"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            >
                        </div>

                        <div class="rounded-xl border border-amber-200 bg-amber-50/70 p-3.5 text-xs text-amber-950 space-y-1">
                            <p class="font-bold flex items-center justify-between gap-2">
                                <span>Status Urgensi Otomatis</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-white border border-amber-300 text-amber-900">
                                    Saat ini: {{ $announcement->computedUrgencyLabel() }}
                                </span>
                            </p>
                            <p class="text-[11px] leading-relaxed text-amber-900">
                                Status urgensi ditentukan otomatis oleh sistem berdasarkan tanggal deadline (&gt; 21 hari = Normal, 15–21 hari = Mendesak, 0–14 hari = Sangat Mendesak). Mengubah tanggal deadline akan otomatis memperbarui status urgensi.
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#e6d5da] bg-[#fdf7f9] p-4 sm:p-5 space-y-4">
                        <div>
                            <h4 class="text-sm font-bold text-[#4a1428]">Ketentuan dan Syarat Adopter</h4>
                            <p class="text-xs text-gray-600 mt-0.5">
                                Adopter wajib berusia minimal 17 tahun, tidak memperjualbelikan hewan, memiliki izin lingkungan tempat tinggal, dan bersedia mengikuti verifikasi &amp; pemantauan pasca-adopsi.
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-semibold text-[#631b37] mb-2">
                                Pilih cepat syarat adopter (opsional):
                            </p>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="(preset, pIdx) in requirementPresets" :key="pIdx">
                                    <button
                                        type="button"
                                        @click="toggleRequirementPreset(preset)"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium border transition"
                                        :class="hasRequirementPreset(preset)
                                            ? 'bg-[#631b37] text-[#f3c87b] border-[#631b37] shadow-xs'
                                            : 'bg-white text-gray-700 border-gray-300 hover:border-[#631b37] hover:text-[#631b37]'"
                                    >
                                        <span x-text="hasRequirementPreset(preset) ? '✓' : '+'"></span>
                                        <span x-text="preset"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div>
                            <label for="adoption_requirements" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Ketentuan dan Syarat Calon Adopter <span class="text-rose-600">*</span>
                            </label>
                            <textarea
                                name="adoption_requirements"
                                id="adoption_requirements"
                                rows="3"
                                required
                                x-model="adoptionRequirements"
                                class="w-full rounded-xl border-gray-300 bg-white focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            ></textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label for="province" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Provinsi <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="text"
                                name="province"
                                id="province"
                                value="{{ old('province', $announcement->province) }}"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            >
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Kota / Kabupaten <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="text"
                                name="city"
                                id="city"
                                value="{{ old('city', $announcement->city) }}"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            >
                        </div>

                        <div>
                            <label for="expires_at" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Batas Waktu <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="date"
                                name="expires_at"
                                id="expires_at"
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d')) }}"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            >
                        </div>
                    </div>
                </div>
            </section>

            {{-- SUBMIT BUTTON --}}
            <div class="flex items-center justify-end gap-3 pt-4">
                <a
                    href="{{ route('member.animals.show', $animal) }}"
                    class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-semibold text-sm hover:bg-gray-50 transition"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    :disabled="isSubmitting || !photoReady"
                    class="inline-flex items-center justify-center px-8 py-3 bg-orange-600 text-white rounded-xl text-sm font-bold hover:bg-orange-700 shadow-md transition disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    <span x-show="!isSubmitting">📤 Kirim Ulang Perbaikan ke Petugas</span>
                    <span x-show="isSubmitting" class="inline-flex items-center gap-2" x-cloak>
                        <svg class="animate-spin h-4 w-4 text-white" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Menyimpan Perbaikan...</span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
