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
    @endphp

    <div
        x-data="{
            isSubmitting: false,
            selectedFiles: [],
            photoPreviews: [],
            photoConsent: false,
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
            addPhotos(event) {
                const incoming = Array.from(event.target.files || []);
                if (!incoming.length) return;
                for (const file of incoming) {
                    if (this.selectedFiles.length >= 6) {
                        $dispatch('show-toast', { message: 'Maksimal 6 foto baru sudah tercapai.', type: 'warning' });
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
                this.syncFileInput();
                event.target.value = '';
            },
            removePhoto(index) {
                this.selectedFiles.splice(index, 1);
                this.photoPreviews.splice(index, 1);
                this.syncFileInput();
            },
            photoValidationMessage: '',
            submitPhotoValidation(event) {
                if (this.selectedFiles.length > 0 && this.selectedFiles.length < 3) {
                    event.preventDefault();
                    this.photoValidationMessage = 'Jika mengganti foto, unggah minimal 3 foto pengganti yang berbeda.';
                    $dispatch('show-toast', { message: this.photoValidationMessage, type: 'error' });
                    return;
                }

                if (this.selectedFiles.length > 0 && !this.photoConsent) {
                    event.preventDefault();
                    this.photoValidationMessage = 'Centang persetujuan bahwa semua foto pengganti menampilkan hewan yang sama dan bervariasi.';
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

            {{-- 3. PERBARUI FOTO (OPSIONAL) --}}
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-4">
                <h3 class="text-base font-bold text-gray-900 font-serif pb-3 border-b border-gray-100">
                    3. Foto Hewan
                </h3>

                <p class="text-xs text-gray-500">
                    Foto saat ini ({{ $animal->photos->count() }} foto). Kosongkan input foto di bawah jika Anda tidak ingin mengganti foto yang sudah ada. Jika ingin mengganti, unggah minimal 3 dan maksimal 6 foto baru.
                </p>

                <div class="flex items-center gap-3 overflow-x-auto pb-2">
                    @foreach ($animal->photos as $p)
                        <img src="{{ $p->photo_url }}" alt="Foto {{ $animal->name }}" class="w-20 h-20 rounded-xl object-cover border border-gray-200">
                    @endforeach
                </div>

                <div class="pt-3 border-t border-gray-100 space-y-3">
                    <div x-show="selectedFiles.length > 0"
                         class="flex items-center justify-between gap-2 p-3 rounded-xl border text-xs font-bold"
                         :class="selectedFiles.length >= 3 ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-900'">
                        <span x-text="selectedFiles.length < 3
                            ? `${selectedFiles.length}/6 foto baru dipilih — minimal 3 foto diperlukan jika mengganti foto.`
                            : (selectedFiles.length === 6
                                ? '6/6 foto baru dipilih — jumlah foto sudah maksimal.'
                                : `${selectedFiles.length}/6 foto baru dipilih — jumlah foto sudah memenuhi ketentuan.`)"></span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-bold"
                              :class="selectedFiles.length >= 3 ? 'bg-emerald-700 text-white' : 'bg-rose-700 text-white'"
                              x-text="`${selectedFiles.length}/6`"></span>
                    </div>

                    <input type="file" name="photos[]" id="photos" multiple accept="image/jpeg,image/png,image/jpg,image/webp" class="sr-only">

                    <div x-show="selectedFiles.length < 6">
                        <label for="photoPickerEdit"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#631b37] text-[#f3c87b] text-xs font-bold hover:bg-[#4a1428] cursor-pointer transition shadow-xs">
                            <x-lucide-icon name="image-plus" size="15" />
                            <span x-text="selectedFiles.length === 0 ? 'Pilih Foto Pengganti Baru (Bertahap 3–6 Foto)' : `Tambah Foto Pengganti (${6 - selectedFiles.length} slot tersisa)`"></span>
                            <input type="file" id="photoPickerEdit" multiple accept="image/jpeg,image/png,image/jpg,image/webp" @change="addPhotos($event)" class="sr-only">
                        </label>
                    </div>
                </div>

                <div x-show="photoPreviews.length > 0" class="mt-3 grid grid-cols-3 sm:grid-cols-6 gap-3" x-transition>
                    <template x-for="(photo, index) in photoPreviews" :key="index">
                        <div class="relative group">
                            <button type="button"
                                    @click="removePhoto(index)"
                                    class="absolute -top-2 -right-2 z-10 w-6 h-6 rounded-full bg-rose-600 hover:bg-rose-700 text-white flex items-center justify-center shadow-md transition"
                                    title="Hapus foto ini">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                            </button>
                            <img :src="photo.url" class="w-full h-20 object-cover rounded-xl border border-[#631b37]/40">
                        </div>
                    </template>
                </div>

                <div x-show="selectedFiles.length > 0" class="space-y-3">
                    <label class="flex items-start gap-3 p-4 rounded-xl border transition"
                           :class="photoConsent ? 'border-emerald-300 bg-emerald-50' : 'border-[#e6d5da] bg-[#faf8f5]'">
                        <input type="checkbox" name="photo_consent" value="1" x-model="photoConsent"
                               class="mt-0.5 rounded border-gray-300 text-[#631b37] focus:ring-[#631b37]">
                        <span class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                            <strong class="text-[#4a1428]">Saya menyatakan bahwa:</strong>
                            semua foto pengganti menampilkan hewan yang sama, tidak ada foto berulang, dan setiap foto merupakan sudut atau tampilan yang berbeda.
                        </span>
                    </label>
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
                                <option value="normal" {{ old('urgency_level', $announcement->urgency_level) === 'normal' ? 'selected' : '' }}>🟢 Normal</option>
                                <option value="urgent" {{ old('urgency_level', $announcement->urgency_level) === 'urgent' ? 'selected' : '' }}>🟡 Mendesak</option>
                                <option value="very_urgent" {{ old('urgency_level', $announcement->urgency_level) === 'very_urgent' ? 'selected' : '' }}>🔴 Sangat Mendesak</option>
                            </select>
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
                    :disabled="isSubmitting || (selectedFiles.length > 0 && (selectedFiles.length < 3 || !photoConsent))"
                    class="inline-flex items-center justify-center px-8 py-3 bg-orange-600 text-white rounded-xl text-sm font-bold hover:bg-orange-700 shadow-md transition disabled:opacity-60"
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
