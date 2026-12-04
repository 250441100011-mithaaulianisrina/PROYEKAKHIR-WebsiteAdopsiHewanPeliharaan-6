<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#fcebf0] text-[#631b37] border border-[#e6d5da]">
                        Formulir Komitmen Calon Adopter
                    </span>
                    <span class="text-xs text-gray-500">Adopsi Bertanggung Jawab</span>
                </div>
                <h1 class="text-2xl font-bold text-[#4a1428] mt-1 font-serif">
                    Ajukan Adopsi: {{ $announcement->animal->name }}
                </h1>
                <p class="text-sm text-gray-600 mt-0.5">
                    Isi formulir kelayakan di bawah ini agar pemilik hewan dan Petugas dapat mengenal kesiapanmu.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('public.announcements.show', $announcement->slug) }}"
                    class="inline-flex items-center px-3.5 py-2 text-xs sm:text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 shadow-sm transition"
                >
                    ← Kembali ke Halaman Hewan
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $animal = $announcement->animal;
        $primaryPhoto = $animal->photos->firstWhere('is_primary', true) ?? $animal->photos->first();
    @endphp

    <div
        x-data="{
            isSubmitting: false,
            uploadedFileName: '',
            uploadedFileSize: '',
            handleDocSelect(event) {
                const file = event.target.files[0];
                if (file) {
                    if (file.size > 3 * 1024 * 1024) {
                        $dispatch('show-toast', { message: 'Ukuran berkas dokumen maksimal 3 MB.', type: 'error' });
                        event.target.value = '';
                        this.uploadedFileName = '';
                        return;
                    }
                    this.uploadedFileName = file.name;
                    this.uploadedFileSize = (file.size / 1024).toFixed(0) + ' KB';
                }
            },
            submitForm(event) {
                if (this.isSubmitting) {
                    event.preventDefault();
                    return;
                }
                if (event.target && event.target.querySelector('.af-input-invalid')) {
                    this.isSubmitting = false;
                    return;
                }
                this.isSubmitting = true;
            }
        }"
        @af-validation-failed.window="isSubmitting = false"
        @pageshow.window="isSubmitting = false"
        class="py-4 space-y-6 max-w-4xl mx-auto"
    >
        {{-- RINGKASAN HEWAN YANG AKAN DIADOPSI --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6 flex flex-col sm:flex-row items-center gap-5">
            <div class="w-24 h-24 rounded-2xl bg-gray-100 overflow-hidden shrink-0 border border-gray-200 shadow-inner">
                @if ($primaryPhoto)
                    <img src="{{ $primaryPhoto?->photo_url ?? asset('images/category-dog.jpg') }}" alt="{{ $animal->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center text-3xl">🐾</div>
                @endif
            </div>

            <div class="flex-1 text-center sm:text-left min-w-0">
                <span class="text-xs font-semibold text-[#631b37] bg-[#fcebf0] px-2.5 py-0.5 rounded-full border border-[#e6d5da]">
                    {{ $animal->animalType->name ?? 'Hewan' }}
                </span>
                <h2 class="text-xl font-bold text-[#4a1428] mt-1 font-serif truncate">{{ $animal->name }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">
                    Pemilik: <span class="font-semibold text-gray-700">{{ $animal->user->name }}</span> • Lokasi: <span class="font-semibold text-gray-700">{{ $announcement->city }}, {{ $announcement->province }}</span>
                </p>
                <div class="mt-2 text-xs text-[#9d174d] font-semibold flex items-center justify-center sm:justify-start gap-1">
                    <span>✨</span>
                    <span>Proses adopsi ini gratis (tidak dipungut biaya adopsi).</span>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="rounded-2xl border border-rose-200 bg-rose-50/80 p-5 text-sm text-rose-800 shadow-sm">
                <p class="font-bold mb-2">Mohon lengkapi bagian yang belum sesuai:</p>
                <ul class="list-disc pl-5 space-y-1 text-xs sm:text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('member.applications.store', $announcement->slug) }}"
            method="POST"
            enctype="multipart/form-data"
            @submit="submitForm($event)"
            class="space-y-6"
        >
            @csrf

            {{-- BAGIAN 1: IDENTITAS CALON ADOPTER (PDF HAL. 34) --}}
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-sm">
                        1
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 font-serif">Identitas & Kontak Calon Adopter</h3>
                        <p class="text-xs text-gray-500">Pastikan nomor telepon dan alamat Anda benar untuk memudahkan komunikasi</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-1.5">Nama Lengkap</label>
                        <input
                            type="text"
                            value="{{ $user->name }}"
                            disabled
                            class="w-full rounded-xl border-gray-200 bg-gray-50 text-gray-500 text-sm shadow-sm cursor-not-allowed"
                        >
                        <p class="text-[11px] text-gray-400 mt-1">Sesuai nama profil akun terdaftar</p>
                    </div>

                    <div>
                        <label for="applicant_phone" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Nomor WhatsApp / Telepon Aktif <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="applicant_phone"
                            id="applicant_phone"
                            value="{{ old('applicant_phone', $user->phone) }}"
                            required
                            placeholder="Contoh: 081234567890"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                        @error('applicant_phone')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="applicant_age" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Usia Calon Adopter (Tahun) <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="number"
                            name="applicant_age"
                            id="applicant_age"
                            min="17"
                            max="100"
                            value="{{ old('applicant_age', 22) }}"
                            required
                            placeholder="Contoh: 24"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                        <p class="text-[11px] text-gray-400 mt-1">Calon adopter harus sudah cukup umur (minimal 17 tahun)</p>
                        @error('applicant_age')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="applicant_city" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Kota Domisili Saat Ini <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="applicant_city"
                            id="applicant_city"
                            value="{{ old('applicant_city', $user->city ?? 'Bangkalan') }}"
                            required
                            placeholder="Contoh: Bangkalan / Surabaya"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                        @error('applicant_city')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="applicant_address" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Alamat Tempat Tinggal Lengkap <span class="text-rose-600">*</span>
                        </label>
                        <textarea
                            name="applicant_address"
                            id="applicant_address"
                            rows="2"
                            required
                            placeholder="Alamat lengkap tempat hewan akan dipelihara..."
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >{{ old('applicant_address', $user->address) }}</textarea>
                        @error('applicant_address')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- BAGIAN 2: KONDISI TEMPAT TINGGAL (PDF HAL. 34) --}}
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-sm">
                        2
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 font-serif">Kondisi & Izin Tempat Tinggal</h3>
                        <p class="text-xs text-gray-500">Memastikan lingkungan memungkinkan satwa hidup aman dan nyaman</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label for="housing_type" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Status Tempat Tinggal <span class="text-rose-600">*</span>
                        </label>
                        <select
                            name="housing_type"
                            id="housing_type"
                            required
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                            <option value="Rumah Sendiri" {{ old('housing_type') === 'Rumah Sendiri' ? 'selected' : '' }}>🏡 Rumah Sendiri</option>
                            <option value="Rumah Keluarga" {{ old('housing_type') === 'Rumah Keluarga' ? 'selected' : '' }}>👨‍👩‍👧 Rumah Keluarga / Orang Tua</option>
                            <option value="Rumah Kontrakan" {{ old('housing_type') === 'Rumah Kontrakan' ? 'selected' : '' }}>🏠 Rumah Sewa / Kontrakan</option>
                            <option value="Kos atau Apartemen" {{ old('housing_type') === 'Kos atau Apartemen' ? 'selected' : '' }}>🏢 Kos atau Apartemen</option>
                        </select>
                        @error('housing_type')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Apakah Lingkungan Mengizinkan Memelihara Hewan? <span class="text-rose-600">*</span>
                        </label>
                        <div class="flex items-center gap-4 mt-2">
                            <label class="flex items-center gap-1.5 text-xs sm:text-sm text-gray-700 cursor-pointer">
                                <input type="radio" name="housing_permission" value="yes" {{ old('housing_permission', 'yes') === 'yes' ? 'checked' : '' }}
                                       class="text-[#9d174d] focus:ring-[#9d174d]">
                                <span>Ya, Diizinkan</span>
                            </label>
                            <label class="flex items-center gap-1.5 text-xs sm:text-sm text-gray-700 cursor-pointer">
                                <input type="radio" name="housing_permission" value="uncertain" {{ old('housing_permission') === 'uncertain' ? 'checked' : '' }}
                                       class="text-[#9d174d] focus:ring-[#9d174d]">
                                <span>Belum Dipastikan</span>
                            </label>
                            <label class="flex items-center gap-1.5 text-xs sm:text-sm text-gray-700 cursor-pointer">
                                <input type="radio" name="housing_permission" value="no" {{ old('housing_permission') === 'no' ? 'checked' : '' }}
                                       class="text-[#9d174d] focus:ring-[#9d174d]">
                                <span>Tidak</span>
                            </label>
                        </div>
                        @error('housing_permission')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- BAGIAN 3: PENGALAMAN & KOMITMEN KESIAPAN (PDF HAL. 33-34) --}}
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-sm">
                        3
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 font-serif">Pengalaman & Komitmen Perawatan</h3>
                        <p class="text-xs text-gray-500">Mengetahui kesiapan waktu, kasih sayang, dan komitmen finansial dasar</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Apakah Pernah Memelihara Hewan Sejenis Sebelumnya? <span class="text-rose-600">*</span>
                        </label>
                        <div class="flex items-center gap-5 mt-1">
                            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                <input type="radio" name="has_pet_experience" value="yes" {{ old('has_pet_experience', 'yes') === 'yes' ? 'checked' : '' }}
                                       class="text-[#9d174d] focus:ring-[#9d174d]">
                                <span>Pernah</span>
                            </label>
                            <label class="flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                <input type="radio" name="has_pet_experience" value="no" {{ old('has_pet_experience') === 'no' ? 'checked' : '' }}
                                       class="text-[#9d174d] focus:ring-[#9d174d]">
                                <span>Belum Pernah (Pemula)</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label for="reason" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Alasan Ingin Mengadopsi {{ $animal->name }} <span class="text-rose-600">*</span>
                        </label>
                        <textarea
                            name="reason"
                            id="reason"
                            rows="3"
                            minlength="20"
                            required
                            placeholder="Ceritakan mengapa kamu tertarik dengan hewan ini dan bagaimana kamu akan merawatnya..."
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >{{ old('reason') }}</textarea>
                        @error('reason')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="care_plan" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Rencana Perawatan Jika Hewan Sakit / Darurat <span class="text-rose-600">*</span>
                        </label>
                        <textarea
                            name="care_plan"
                            id="care_plan"
                            rows="2"
                            minlength="20"
                            required
                            placeholder="Contoh: Membawa ke klinik hewan terdekat di kota saya, menyediakan dana darurat medis..."
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >{{ old('care_plan') }}</textarea>
                        @error('care_plan')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="financial_readiness" class="block text-sm font-semibold text-gray-800 mb-1.5">
                            Komitmen Finansial Pakan & Vaksinasi Berkala <span class="text-rose-600">*</span>
                        </label>
                        <input
                            type="text"
                            name="financial_readiness"
                            id="financial_readiness"
                            value="{{ old('financial_readiness', 'Sanggup memenuhi kebutuhan pakan berkualitas dan perawatan rutin') }}"
                            required
                            placeholder="Contoh: Sanggup memenuhi kebutuhan makan, grooming, dan vaksinasi tahunan"
                            class="w-full rounded-xl border-gray-300 focus:border-[#9d174d] focus:ring-[#9d174d] text-sm shadow-sm"
                        >
                        @error('financial_readiness')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            {{-- BAGIAN 4: BERKAS DOKUMEN PENDUKUNG (OPSIONAL) --}}
            <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8 space-y-4">
                <div class="flex items-center gap-3 pb-3 border-b border-gray-100">
                    <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-800 font-bold flex items-center justify-center text-sm">
                        4
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-gray-900 font-serif">Dokumen Pendukung Kelayakan</h3>
                        <p class="text-xs text-gray-500">Unggah foto identitas/KTP atau bukti izin tempat tinggal (Maks 3 MB, JPG/PNG/PDF)</p>
                    </div>
                </div>

                <div class="border-2 border-dashed border-blue-200 hover:border-blue-400 rounded-2xl p-5 text-center bg-blue-50/20 transition cursor-pointer relative">
                    <input
                        type="file"
                        name="document"
                        id="document"
                        accept="image/jpeg,image/png,image/jpg,application/pdf"
                        @change="handleDocSelect($event)"
                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                    >
                    <div class="space-y-1.5 pointer-events-none">
                        <span class="text-3xl block">📎</span>
                        <p class="text-xs sm:text-sm font-bold text-blue-950">Klik untuk memilih berkas dokumen pendukung (Opsional)</p>
                        <p class="text-[11px] text-gray-400">Format yang didukung: JPG, PNG, atau PDF (Maksimal 3 MB)</p>
                    </div>
                </div>

                <div x-show="uploadedFileName" class="p-3 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-between text-xs" x-transition>
                    <div class="flex items-center gap-2 text-blue-900 font-medium">
                        <span>📄</span>
                        <span x-text="uploadedFileName"></span>
                        <span class="text-gray-400 font-normal">(<span x-text="uploadedFileSize"></span>)</span>
                    </div>
                    <span class="text-emerald-700 font-bold">Siap diunggah</span>
                </div>
            </section>

            {{-- SUBMIT BUTTON --}}
            <div class="flex items-center justify-end gap-3 pt-4">
                <a
                    href="{{ route('public.announcements.show', $announcement->slug) }}"
                    class="px-5 py-2.5 rounded-xl border border-gray-300 text-gray-700 font-semibold text-sm hover:bg-gray-50 transition"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    :disabled="isSubmitting"
                    class="inline-flex items-center justify-center px-8 py-3 bg-gradient-to-r from-[#631b37] to-[#9d174d] text-white rounded-xl text-sm font-bold hover:opacity-95 shadow-md transition disabled:opacity-60"
                >
                    <span x-show="!isSubmitting">📝 Kirim Permohonan Adopsi</span>
                    <span x-show="isSubmitting" class="inline-flex items-center gap-2" x-cloak>
                        <svg class="animate-spin h-4 w-4 text-white" viewBox="0 0 24 24" fill="none">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Mengirim Permohonan...</span>
                    </span>
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
