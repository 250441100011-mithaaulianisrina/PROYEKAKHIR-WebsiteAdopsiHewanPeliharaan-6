<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#fcebf0] text-[#631b37] border border-[#e6d5da]">
                        Open Adoption
                    </span>
                    <span class="text-xs text-gray-500">Mencarikan Rumah Penuh Kasih</span>
                </div>
                <h1 class="text-2xl font-bold text-[#4a1428] mt-1 font-serif">
                    Promosikan Hewan untuk Adopsi
                </h1>
                <p class="text-sm text-gray-600 mt-0.5">
                    Lengkapi informasi hewan dengan jujur dan unggah minimal 3 foto terbaik agar calon adopter tertarik.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('member.animals.index') }}"
                    class="inline-flex items-center px-3.5 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 shadow-sm transition"
                >
                    ← Kembali ke Daftar
                </a>
            </div>
        </div>
    </x-slot>

    <div
        x-data="{
            categories: @js($categories),
            animalTypes: @js($animalTypes),
            selectedCategoryId: '{{ old('animal_category_id') }}',
            selectedTypeId: '{{ old('animal_type_id') }}',
            isCustomType: false,
            photoFiles: [],
            photoPreviews: [],
            primaryIndex: 0,
            isSubmitting: false,
            selectedFiles: [],
            photoConsent: false,
            photoValidationMessage: '',

            adoptionRequirements: @js(old('adoption_requirements', '')),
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

            get filteredTypes() {
                if (!this.selectedCategoryId) return [];
                return this.animalTypes.filter(t => t.animal_category_id == this.selectedCategoryId);
            },

            onCategoryChange() {
                this.selectedTypeId = '';
                this.isCustomType = false;
            },

            onTypeChange() {
                const selected = this.animalTypes.find(t => t.id == this.selectedTypeId);
                this.isCustomType = (selected && selected.name === 'Lainnya');
            },

            syncFileInput() {
                const dt = new DataTransfer();
                this.selectedFiles.forEach(file => dt.items.add(file));
                const input = document.getElementById('photos');
                if (input) input.files = dt.files;
            },

            addPhotos(event) {
                const incoming = Array.from(event.target.files || []);
                if (!incoming.length) return;

                for (const file of incoming) {
                    if (this.selectedFiles.length >= 6) {
                        $dispatch('show-toast', { message: 'Maksimal 6 foto sudah tercapai.', type: 'warning' });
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
                        $dispatch('show-toast', { message: `Foto ${file.name} sudah dipilih. Pilih foto yang berbeda dan bervariasi.`, type: 'warning' });
                        continue;
                    }

                    this.selectedFiles.push(file);
                    const idx = this.selectedFiles.length - 1;
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.photoPreviews.push({
                            url: e.target.result,
                            name: file.name,
                            size: (file.size / 1024 / 1024).toFixed(2) + ' MB'
                        });
                    };
                    reader.readAsDataURL(file);
                }

                this.syncFileInput();
                event.target.value = '';
            },

            removePhoto(index) {
                this.selectedFiles.splice(index, 1);
                this.photoPreviews.splice(index, 1);
                if (this.primaryIndex >= this.selectedFiles.length) {
                    this.primaryIndex = Math.max(0, this.selectedFiles.length - 1);
                } else if (index < this.primaryIndex) {
                    this.primaryIndex = Math.max(0, this.primaryIndex - 1);
                }
                this.syncFileInput();
            },

            get photoReady() {
                return this.selectedFiles.length >= 3
                    && this.selectedFiles.length <= 6
                    && this.photoConsent;
            },

            submitForm(event) {
                if (this.selectedFiles.length < 3) {
                    event.preventEvent?.();
                    event.preventDefault();
                    this.photoValidationMessage = 'Unggah minimal 3 foto hewan yang berbeda sebelum mengirim pengumuman.';
                    $dispatch('show-toast', { message: this.photoValidationMessage, type: 'error' });
                    return;
                }

                if (!this.photoConsent) {
                    event.preventDefault();
                    this.photoValidationMessage = 'Centang persetujuan bahwa semua foto menampilkan hewan yang sama dan sesuai data yang dimasukkan.';
                    $dispatch('show-toast', { message: this.photoValidationMessage, type: 'error' });
                    return;
                }

                this.photoValidationMessage = '';
                this.isSubmitting = true;
            }
        }"
        x-init="
            if (selectedCategoryId && selectedTypeId) {
                onTypeChange();
            }
        "
        class="py-4 space-y-6 max-w-5xl mx-auto"
    >
        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50/80 p-5 text-sm text-rose-800 shadow-sm">
                <div class="flex items-center gap-2 font-bold mb-2">
                    <x-lucide-icon name="alert-triangle" size="18" class="text-rose-600" />
                    <span>Terdapat beberapa data yang perlu diperiksa kembali:</span>
                </div>
                <ul class="list-disc pl-5 space-y-1 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('member.animals.store') }}"
            method="POST"
            enctype="multipart/form-data"
            @submit="submitForm($event)"
            class="space-y-6"
        >
            @csrf

            {{-- 1. IDENTITAS HEWAN --}}
            <section class="bg-white rounded-2xl border border-[#e6d5da] shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[#f0dce2]">
                    <span class="w-8 h-8 rounded-full bg-[#fcebf0] text-[#631b37] font-bold flex items-center justify-center text-sm">
                        1
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-[#4a1428] font-serif">Identitas Dasar Hewan</h2>
                        <p class="text-xs text-gray-500">Nama, kelompok taksonomi kategori, dan jenis hewan</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Nama Hewan --}}
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Nama Hewan <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Milo / Luna"
                            required
                            maxlength="100"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                        @error('name')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategori Hewan --}}
                    <div>
                        <label for="animal_category_id" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Kategori Hewan <span class="text-rose-600">*</span>
                        </label>
                        <select
                            name="animal_category_id"
                            id="animal_category_id"
                            x-model="selectedCategoryId"
                            @change="onCategoryChange()"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                            <option value="">-- Pilih Kategori --</option>
                            <template x-for="category in categories" :key="category.id">
                                <option :value="category.id" x-text="category.name"></option>
                            </template>
                        </select>
                        @error('animal_category_id')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Hewan --}}
                    <div>
                        <label for="animal_type_id" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Jenis / Spesies Hewan <span class="text-rose-600">*</span>
                        </label>
                        <select
                            name="animal_type_id"
                            id="animal_type_id"
                            x-model="selectedTypeId"
                            @change="onTypeChange()"
                            :disabled="!selectedCategoryId"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm disabled:bg-gray-100 disabled:text-gray-400"
                        >
                            <option value="">-- Pilih Jenis Hewan --</option>
                            <template x-for="type in filteredTypes" :key="type.id">
                                <option :value="type.id" x-text="type.name"></option>
                            </template>
                        </select>
                        @error('animal_type_id')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Custom Animal Type (Muncul jika pilih 'Lainnya') --}}
                    <div x-show="isCustomType" x-transition>
                        <label for="custom_animal_type" class="block text-sm font-semibold text-amber-800 mb-1.5">
                            Tuliskan Nama Jenis Hewan Baru <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="custom_animal_type"
                            id="custom_animal_type"
                            value="{{ old('custom_animal_type') }}"
                            placeholder="Contoh: Iguana Hijau / Landak Mini"
                            class="w-full rounded-xl border-amber-300 bg-amber-50/40 focus:border-amber-600 focus:ring-amber-600 text-sm shadow-sm"
                        >
                        <p class="text-[11px] text-amber-700 mt-1">
                            ℹ️ Permintaan jenis baru ini akan diperiksa terlebih dahulu oleh Petugas sesuai kebijakan platform.
                        </p>
                        @error('custom_animal_type')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ras / Varian --}}
                    <div>
                        <label for="breed" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Ras / Varian
                        </label>
                        <input
                            type="text"
                            name="breed"
                            id="breed"
                            value="{{ old('breed') }}"
                            placeholder="Contoh: Domestik / Persia / Golden Retriever"
                            maxlength="100"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Jenis Kelamin <span class="text-rose-600">*</span>
                        </label>
                        <div class="flex items-center gap-5 mt-2">
                            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                <input type="radio" name="sex" value="male" {{ old('sex', 'male') === 'male' ? 'checked' : '' }}
                                       class="text-[#9d174d] focus:ring-[#9d174d]">
                                <span>♂ Jantan</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                <input type="radio" name="sex" value="female" {{ old('sex') === 'female' ? 'checked' : '' }}
                                       class="text-[#9d174d] focus:ring-[#9d174d]">
                                <span>♀ Betina</span>
                            </label>
                        </div>
                        @error('sex')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Perkiraan Usia Text --}}
                    <div>
                        <label for="age_description" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Perkiraan Usia <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="age_description"
                            id="age_description"
                            value="{{ old('age_description') }}"
                            placeholder="Contoh: 1 tahun / 6 bulan / Dewasa"
                            required
                            maxlength="100"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                        @error('age_description')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tanggal Lahir (Opsional) --}}
                    <div>
                        <label for="birth_date" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Tanggal Lahir (Bila Diketahui)
                        </label>
                        <input
                            type="date"
                            name="birth_date"
                            id="birth_date"
                            value="{{ old('birth_date') }}"
                            max="{{ date('Y-m-d') }}"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>

                    {{-- Deskripsi Kepribadian / Sifat --}}
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Sifat, Perilaku & Karakteristik Hewan <span class="text-rose-600">*</span>
                        </label>
                        <textarea
                            name="description"
                            id="description"
                            rows="3"
                            required
                            placeholder="Ceritakan sifat hewan ini, misalnya: sangat aktif, ramah pada anak-anak, sudah terbiasa litter box, suka dielus..."
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >{{ old('description') }}</textarea>
                        @error('description')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- 2. KONDISI KESEHATAN & PERAWATAN --}}
            <section class="bg-white rounded-2xl border border-[#e6d5da] shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[#f0dce2]">
                    <span class="w-8 h-8 rounded-full bg-[#fcebf0] text-[#631b37] font-bold flex items-center justify-center text-sm">
                        2
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-[#4a1428] font-serif">Kondisi Kesehatan & Riwayat Medis</h2>
                        <p class="text-xs text-gray-500">Transparansi kesehatan sangat penting bagi calon adopter</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    {{-- Status Vaksinasi --}}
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
                            <option value="complete" {{ old('vaccination_status') === 'complete' ? 'selected' : '' }}>💉 Sudah Vaksin Lengkap</option>
                            <option value="incomplete" {{ old('vaccination_status') === 'incomplete' ? 'selected' : '' }}>⏳ Belum / Belum Lengkap</option>
                            <option value="unknown" {{ old('vaccination_status') === 'unknown' ? 'selected' : '' }}>❓ Tidak Diketahui</option>
                        </select>
                        @error('vaccination_status')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Status Sterilisasi --}}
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
                            <option value="sterilized" {{ old('sterilization_status') === 'sterilized' ? 'selected' : '' }}>✂️ Sudah Disteril</option>
                            <option value="not_sterilized" {{ old('sterilization_status') === 'not_sterilized' ? 'selected' : '' }}>❌ Belum Disteril</option>
                            <option value="unknown" {{ old('sterilization_status') === 'unknown' ? 'selected' : '' }}>❓ Tidak Diketahui</option>
                        </select>
                        @error('sterilization_status')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kondisi Fisik & Kesehatan --}}
                    <div class="md:col-span-2">
                        <label for="health_condition" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Kondisi Kesehatan Saat Ini <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="health_condition"
                            id="health_condition"
                            value="{{ old('health_condition', 'Sehat, lincah, nafsu makan baik') }}"
                            required
                            placeholder="Contoh: Sehat walafiat, tidak ada kutu/jamur, nafsu makan sangat baik"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                        @error('health_condition')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kebutuhan Khusus --}}
                    <div class="md:col-span-2">
                        <label for="special_needs" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Kebutuhan Khusus / Alergi / Catatan Medis (Bila Ada)
                        </label>
                        <input
                            type="text"
                            name="special_needs"
                            id="special_needs"
                            value="{{ old('special_needs') }}"
                            placeholder="Contoh: Tidak boleh makan dry food tertentu, butuh tempat tinggal indoor"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                    </div>
                </div>
            </section>

            {{-- 3. GALERI FOTO (MINIMAL 3, MAKSIMAL 6 SESUAI PDF) --}}
            <section class="bg-white rounded-2xl border border-[#e6d5da] shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[#f0dce2]">
                    <span class="w-8 h-8 rounded-full bg-[#fcebf0] text-[#631b37] font-bold flex items-center justify-center text-sm">
                        3
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-[#4a1428] font-serif">Galeri Foto Hewan</h2>
                        <p class="text-xs text-gray-500">
                            <strong>Wajib minimal 3 foto</strong> dan maksimal 6 foto (format JPG, PNG, atau WebP, maks 2 MB per foto).
                        </p>
                    </div>
                </div>

                <div class="space-y-4">
                    {{-- LIVE PHOTO COUNT STATUS BAR --}}
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl border transition-colors"
                         :class="selectedFiles.length >= 3 ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-900'">
                        <div class="flex items-center gap-2.5 text-xs sm:text-sm font-bold">
                            <template x-if="selectedFiles.length >= 3">
                                <svg class="w-5 h-5 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </template>
                            <template x-if="selectedFiles.length < 3">
                                <svg class="w-5 h-5 text-rose-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            </template>
                            <span x-text="selectedFiles.length < 3
                                ? `${selectedFiles.length}/6 foto dipilih — minimal 3 foto diperlukan.`
                                : (selectedFiles.length === 6
                                    ? '6/6 foto dipilih — jumlah foto sudah maksimal.'
                                    : `${selectedFiles.length}/6 foto dipilih — jumlah foto sudah memenuhi ketentuan.`)"></span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0 self-start sm:self-auto"
                              :class="selectedFiles.length >= 3 ? 'bg-emerald-700 text-white' : 'bg-rose-700 text-white'"
                              x-text="`${selectedFiles.length} / 6 Foto`"></span>
                    </div>

                    {{-- HIDDEN SYNCED FILE INPUT FOR FORM SUBMISSION --}}
                    <input type="file" name="photos[]" id="photos" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="sr-only">

                    {{-- ADD PHOTO PICKER (DISABLED/HIDDEN WHEN 6 REACHED) --}}
                    <div x-show="selectedFiles.length < 6">
                        <label for="photoPicker"
                               class="flex flex-col items-center justify-center gap-2 border-2 border-dashed border-[#631b37]/35 hover:border-[#631b37] rounded-2xl p-6 text-center bg-[#faf2f4]/60 hover:bg-[#faf2f4] transition cursor-pointer">
                            <input
                                type="file"
                                id="photoPicker"
                                multiple
                                accept="image/jpeg,image/png,image/jpg,image/webp"
                                @change="addPhotos($event)"
                                class="sr-only"
                            >
                            <span class="w-12 h-12 rounded-2xl bg-[#631b37] text-[#f3c87b] flex items-center justify-center shadow-sm">
                                <x-lucide-icon name="image-plus" size="22" />
                            </span>
                            <p class="text-sm font-bold text-[#4a1428]">
                                <span x-text="selectedFiles.length === 0 ? 'Pilih Foto dari Galeri (Satu per Satu atau Sekaligus)' : `Tambah Foto Lain (${6 - selectedFiles.length} slot tersisa)`"></span>
                            </p>
                            <p class="text-xs text-gray-500">Klik untuk membuka galeri dan menambahkan foto secara bertahap (JPG, PNG, WebP, maks 2 MB)</p>
                        </label>
                    </div>

                    <div x-show="selectedFiles.length >= 6" x-cloak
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

                    <label class="flex items-start gap-3 p-4 rounded-xl border transition"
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

                    <p x-show="photoValidationMessage" x-cloak class="text-xs font-bold text-rose-700">
                        <span x-text="photoValidationMessage"></span>
                    </p>

                    {{-- LIVE PREVIEWS GRID --}}
                    <div x-show="photoPreviews.length > 0" class="mt-4 space-y-3" x-transition>
                        <div class="flex items-center justify-between text-xs font-semibold text-gray-700">
                            <span>Pratinjau Foto Terpilih (<span x-text="photoPreviews.length"></span>/6):</span>
                            <span class="text-[#631b37]">Pilih tombol radio untuk menentukan foto utama</span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
                            <template x-for="(photo, index) in photoPreviews" :key="index">
                                <div class="bg-white rounded-xl p-2 border relative group transition hover:shadow-md"
                                     :class="primaryIndex === index ? 'border-[#631b37] ring-2 ring-[#631b37]/25' : 'border-gray-200'">
                                    <button type="button"
                                            @click="removePhoto(index)"
                                            class="absolute -top-2 -right-2 z-10 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center shadow-md transition"
                                            title="Hapus foto ini">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                    </button>
                                    <img :src="photo.url" class="w-full h-24 object-cover rounded-lg">
                                    <div class="mt-2 text-center">
                                        <label class="flex items-center justify-center gap-1.5 text-[11px] font-semibold cursor-pointer"
                                               :class="primaryIndex === index ? 'text-[#631b37]' : 'text-gray-500'">
                                            <input type="radio" name="primary_photo_index" :value="index" x-model="primaryIndex"
                                                   class="text-[#631b37] focus:ring-[#631b37]">
                                            <span x-text="primaryIndex === index ? 'Foto Utama' : 'Jadikan Utama'"></span>
                                        </label>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </section>

            {{-- 4. INFORMASI PENGUMUMAN ADOPSI & LOKASI --}}
            <section class="bg-white rounded-2xl border border-[#e6d5da] shadow-sm p-6 sm:p-8">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-[#f0dce2]">
                    <span class="w-8 h-8 rounded-full bg-[#fcebf0] text-[#631b37] font-bold flex items-center justify-center text-sm">
                        4
                    </span>
                    <div>
                        <h2 class="text-lg font-bold text-[#4a1428] font-serif">Informasi Pengumuman & Urgensi</h2>
                        <p class="text-xs text-gray-500">Tentukan judul iklan, alasan adopsi, persyaratan, dan batas waktu penayangan</p>
                    </div>
                </div>

                <div class="space-y-5">
                    {{-- Judul Listing --}}
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Judul Pengumuman Adopsi <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="title"
                            id="title"
                            value="{{ old('title') }}"
                            required
                            placeholder="Contoh: Milo Butuh Rumah Baru Penuh Kasih di Bangkalan"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                        @error('title')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Cerita / Latar Belakang --}}
                    <div>
                        <label for="story" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Cerita Tentang Hewan Ini <span class="text-rose-600">*</span>
                        </label>
                        <textarea
                            name="story"
                            id="story"
                            rows="3"
                            required
                            placeholder="Ceritakan bagaimana hewan ini bisa bersama kamu, rutinitas sehari-hari, dan apa yang membuatnya istimewa..."
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >{{ old('story') }}</textarea>
                        @error('story')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        {{-- Alasan Adopsi --}}
                        <div>
                            <label for="adoption_reason" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Alasan Membuka Adopsi <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="text"
                                name="adoption_reason"
                                id="adoption_reason"
                                value="{{ old('adoption_reason') }}"
                                required
                                placeholder="Contoh: Harus pindah kota tugas / kuota shelter penuh"
                                class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            >
                            @error('adoption_reason')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tingkat Urgensi Adopsi --}}
                        <div>
                            <label for="urgency_level" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Tingkat Urgensi <span class="text-rose-600">*</span>
                            </label>
                            <select
                                name="urgency_level"
                                id="urgency_level"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            >
                                <option value="normal" {{ old('urgency_level') === 'normal' ? 'selected' : '' }}>🟢 Normal (Santai)</option>
                                <option value="urgent" {{ old('urgency_level') === 'urgent' ? 'selected' : '' }}>🟡 Mendesak (Perlu segera diadopsi)</option>
                                <option value="very_urgent" {{ old('urgency_level') === 'very_urgent' ? 'selected' : '' }}>🔴 Sangat Mendesak (Darurat/Tenggat Singkat)</option>
                            </select>
                            @error('urgency_level')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Ketentuan dan Syarat Adopter --}}
                    <div class="rounded-2xl border border-[#e6d5da] bg-[#fdf7f9] p-4 sm:p-5 space-y-4">
                        <div class="flex items-start gap-3">
                            <span class="w-8 h-8 rounded-xl bg-[#631b37] text-[#f3c87b] flex items-center justify-center shrink-0 mt-0.5">
                                <x-lucide-icon name="clipboard-check" size="16" />
                            </span>
                            <div>
                                <h3 class="text-sm font-bold text-[#4a1428]">Ketentuan dan Syarat Adopter</h3>
                                <p class="text-xs text-gray-600 mt-0.5 leading-relaxed">
                                    Setiap calon adopter di platform AnimalFriends wajib memenuhi ketentuan umum berikut, ditambah syarat khusus yang kamu tentukan di bawah ini:
                                </p>
                            </div>
                        </div>

                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-gray-700 bg-white/85 rounded-xl p-3.5 border border-[#eedbe1]">
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span>Berusia minimal 17 tahun dan menyertakan data kontak &amp; domisili yang valid.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span>Proses adopsi bersifat gratis (dilarang keras memperjualbelikan hewan).</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span>Lingkungan tempat tinggal aman serta mendapat izin keluarga/pemilik hunian.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-emerald-700 font-bold">✓</span>
                                <span>Bersedia mengikuti verifikasi Petugas dan pemantauan kabar pasca-adopsi.</span>
                            </li>
                        </ul>

                        <div>
                            <p class="text-xs font-semibold text-[#631b37] mb-2">
                                Pilih cepat syarat adopter untuk ditambahkan ke daftar (opsional):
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
                                Ketentuan dan Syarat Khusus untuk Calon Adopter <span class="text-rose-600">*</span>
                            </label>
                            <textarea
                                name="adoption_requirements"
                                id="adoption_requirements"
                                rows="3"
                                required
                                x-model="adoptionRequirements"
                                placeholder="Tuliskan syarat dan ketentuan untuk calon adopter (bisa klik pilihan di atas atau ketik langsung)..."
                                class="w-full rounded-xl border-gray-300 bg-white focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            ></textarea>
                            @error('adoption_requirements')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Lokasi & Batas Waktu --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label for="province" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Provinsi <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="text"
                                name="province"
                                id="province"
                                value="{{ old('province', 'Jawa Timur') }}"
                                required
                                placeholder="Contoh: Jawa Timur"
                                class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            >
                            @error('province')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="city" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Kota / Kabupaten <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="text"
                                name="city"
                                id="city"
                                value="{{ old('city', 'Bangkalan') }}"
                                required
                                placeholder="Contoh: Bangkalan"
                                class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            >
                            @error('city')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="expires_at" class="block text-sm font-semibold text-gray-800 mb-1.5">
                                Batas Waktu Pengumuman <span class="text-rose-600">*</span>
                            </label>
                            <input
                                type="date"
                                name="expires_at"
                                id="expires_at"
                                min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                value="{{ old('expires_at', date('Y-m-d', strtotime('+30 days'))) }}"
                                required
                                class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                            >
                            @error('expires_at')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </section>

            {{-- SUBMIT BUTTON WITH LOADING SPINNER --}}
            <div class="flex items-center justify-end gap-3 pt-4">
                <a
                    href="{{ route('member.animals.index') }}"
                    class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-semibold text-sm hover:bg-gray-50 transition"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    :disabled="isSubmitting || !photoReady"
                    class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-[#631b37] to-[#9d174d] text-white rounded-xl text-sm font-bold hover:opacity-95 shadow-md transition disabled:opacity-60 disabled:cursor-not-allowed"
                >
                    <span x-show="!isSubmitting">🐾 Kirim Pengumuman untuk Diperiksa</span>
                    <span x-show="isSubmitting" class="inline-flex items-center gap-2" x-cloak>
                        <svg class="animate-spin h-4 w-4 text-white" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Menyimpan Pengumuman...</span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
