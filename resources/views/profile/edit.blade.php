<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex items-center gap-3.5">
                @if($roleName === 'Member')
                    <x-cute-animal-svg name="turtle" size="50" class="shrink-0 af-mbr-float" />
                @endif
                <div>
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold
                            @if($roleName === 'Super Admin') bg-[#311b47] text-[#f3c87b] border border-purple-400/30
                            @elseif($roleName === 'Petugas') bg-[#162447] text-sky-100 border border-sky-400/30
                            @else bg-[#631b37] text-[#f3c87b] border border-rose-400/30 @endif">
                            <x-lucide-icon name="shield-check" size="13" />
                            <span>Role: {{ $roleName }}</span>
                        </span>
                        <span class="text-xs font-semibold text-[#8c6422] uppercase tracking-wider">Pengaturan Akun Pribadi</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-bold {{ $roleName === 'Member' ? 'text-[#4a1428]' : 'text-[#193027]' }} mt-1 font-serif">
                        Profil Saya
                    </h1>
                    <p class="text-sm text-stone-600 mt-0.5">
                        Kelola identitas, nomor kontak, foto profil, dan keamanan akun AnimalFriends Anda.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-sm font-bold text-[#f3c87b] {{ $roleName === 'Member' ? 'bg-gradient-to-r from-[#631b37] to-[#9d174d] hover:brightness-110 hover:-translate-y-0.5' : 'bg-[#193027] hover:bg-[#11221b]' }} rounded-xl shadow-md transition-all">
                    <x-lucide-icon name="arrow-left" size="16" />
                    <span>Kembali ke Dashboard</span>
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $initialTab = 'profile';
        if ($errors->updatePassword->any() || session('status') === 'password-updated' || session('profile_tab') === 'password') {
            $initialTab = 'password';
        } elseif ($errors->userDeletion->any()) {
            $initialTab = 'danger';
        }
    @endphp

    <div
        x-data="{
            activeTab: @js($initialTab),
            initialAvatarUrl: @js($user->avatar_url),
            avatarPreview: @js($user->avatar_url),
            removeAvatarFlag: false,
            initialProfile: @js([
                'name' => $user->name ?? '',
                'email' => $user->email ?? '',
                'phone' => $user->phone ?? '',
                'city' => $user->city ?? '',
                'province' => $user->province ?? '',
                'address' => $user->address ?? '',
            ]),
            handleAvatarChange(event) {
                const file = event.target.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) {
                        $dispatch('show-toast', { message: 'Ukuran foto maksimal 2 MB.', type: 'error' });
                        event.target.value = '';
                        return;
                    }
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.avatarPreview = e.target.result;
                        this.removeAvatarFlag = false;
                    };
                    reader.readAsDataURL(file);
                }
            },
            resetAvatar() {
                this.avatarPreview = 'https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=193027&color=f3c87b&bold=true';
                this.removeAvatarFlag = true;
                const input = document.getElementById('avatar-input');
                if (input) input.value = '';
            },
            cancelProfileChanges() {
                this.avatarPreview = this.initialAvatarUrl;
                this.removeAvatarFlag = false;
                const input = document.getElementById('avatar-input');
                if (input) input.value = '';
                for (const [field, val] of Object.entries(this.initialProfile)) {
                    const el = document.getElementById(field);
                    if (el) el.value = val ?? '';
                }
            },
            cancelPasswordChanges() {
                ['update_password_current_password', 'update_password_password', 'update_password_password_confirmation'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) el.value = '';
                });
                this.activeTab = 'password';
            }
        }"
        class="py-4 space-y-6"
    >
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            {{-- LEFT SIDEBAR CARD: DARK LUXURY USER IDENTITY --}}
            <div class="lg:col-span-4 space-y-5">
                <div class="rounded-2xl bg-gradient-to-br from-[#193027] via-[#1f3b30] to-[#12241d] af-glow-emerald af-shimmer-card text-white border border-[#f3c87b]/30 p-6 text-center space-y-5">

                    {{-- Avatar with Gold Ring --}}
                    <div class="relative inline-block mx-auto">
                        <img
                            :src="avatarPreview"
                            alt="{{ $user->name }}"
                            class="w-32 h-32 rounded-full object-cover border-4 border-[#f3c87b] shadow-xl mx-auto transition duration-300"
                        >
                        <span class="absolute bottom-1.5 right-2 w-5 h-5 bg-emerald-400 border-2 border-[#193027] rounded-full shadow" title="Akun Aktif"></span>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold text-white font-serif">{{ $user->name }}</h2>
                        <p class="text-xs text-emerald-100/80 mt-0.5 flex items-center justify-center gap-1.5">
                            <x-lucide-icon name="mail" size="13" class="text-[#f3c87b]" />
                            <span>{{ $user->email }}</span>
                        </p>

                        <div class="mt-3.5 flex items-center justify-center gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold
                                @if($roleName === 'Super Admin') bg-[#311b47] text-[#f3c87b] border border-purple-400/35
                                @elseif($roleName === 'Petugas') bg-[#162447] text-sky-100 border border-sky-400/35
                                @else bg-white/15 text-[#f3c87b] border border-[#f3c87b]/30 @endif">
                                <x-lucide-icon name="badge-check" size="13" />
                                <span>{{ $roleName }}</span>
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-600/30 text-emerald-200 border border-emerald-400/35">
                                <x-lucide-icon name="check-circle-2" size="13" />
                                <span>Aktif</span>
                            </span>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-white/15 text-xs space-y-2.5 text-left">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-emerald-200/75 flex items-center gap-1.5">
                                <x-lucide-icon name="calendar" size="13" class="text-[#f3c87b]" />
                                Bergabung
                            </span>
                            <span class="font-semibold text-white">{{ $user->created_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-emerald-200/75 flex items-center gap-1.5">
                                <x-lucide-icon name="phone" size="13" class="text-[#f3c87b]" />
                                Telepon
                            </span>
                            <span class="font-semibold text-white">{{ $user->phone ?: 'Belum diisi' }}</span>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-emerald-200/75 flex items-center gap-1.5">
                                <x-lucide-icon name="map-pin" size="13" class="text-[#f3c87b]" />
                                Domisili
                            </span>
                            <span class="font-semibold text-white text-right">{{ $user->city ? $user->city . ($user->province ? ', ' . $user->province : '') : 'Belum diisi' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Tab Navigation Card --}}
                <div class="af-warm-card rounded-2xl border p-3 flex flex-col gap-1.5 text-sm">
                    <button
                        type="button"
                        @click="activeTab = 'profile'"
                        class="w-full text-left px-4 py-3 rounded-xl font-bold transition flex items-center gap-3"
                        :class="activeTab === 'profile' ? 'bg-[#193027] text-[#f3c87b] shadow-md' : 'text-[#2c261f] hover:bg-[#f0e7d5]'"
                    >
                        <x-lucide-icon name="user" size="17" />
                        <span>Data Diri &amp; Kontak</span>
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'password'"
                        class="w-full text-left px-4 py-3 rounded-xl font-bold transition flex items-center gap-3"
                        :class="activeTab === 'password' ? 'bg-[#162447] text-[#f3c87b] shadow-md' : 'text-[#2c261f] hover:bg-[#f0e7d5]'"
                    >
                        <x-lucide-icon name="lock" size="17" />
                        <span>Kata Sandi &amp; Keamanan</span>
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'danger'"
                        class="w-full text-left px-4 py-3 rounded-xl font-bold transition flex items-center gap-3"
                        :class="activeTab === 'danger' ? 'bg-[#4a1525] text-rose-100 shadow-md' : 'text-[#681e34] hover:bg-rose-100/60'"
                    >
                        <x-lucide-icon name="alert-triangle" size="17" />
                        <span>Hapus Akun</span>
                    </button>
                </div>
            </div>

            {{-- RIGHT MAIN CONTENT: TAB PANELS --}}
            <div class="lg:col-span-8 space-y-6">

                {{-- TAB 1: FORM DATA DIRI & KONTAK --}}
                <div x-show="activeTab === 'profile'" x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                     class="af-warm-card rounded-2xl border overflow-hidden">

                    <div class="px-6 sm:px-8 py-5 bg-gradient-to-r from-[#193027] to-[#234739] text-white border-b border-[#f3c87b]/25">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-white/10 text-[#f3c87b] flex items-center justify-center shrink-0">
                                <x-lucide-icon name="user-check" size="20" />
                            </span>
                            <div>
                                <h2 class="text-lg font-bold font-serif text-white">Informasi Pribadi &amp; Kontak</h2>
                                <p class="text-xs text-emerald-100/80 mt-0.5">
                                    Perbarui identitas dan kontak aktif Anda untuk kelancaran koordinasi adopsi.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
                        @csrf
                        @method('patch')

                        <input type="hidden" name="remove_avatar" :value="removeAvatarFlag ? '1' : '0'">

                        {{-- UPLOAD FOTO PROFIL SECTION --}}
                        <div class="p-4 rounded-2xl bg-[#f3ecde] border border-[#dfd4be]">
                            <label class="block text-sm font-bold text-[#193027] mb-2.5">Foto Profil (Avatar)</label>
                            <div class="flex flex-wrap items-center gap-3">
                                <label for="avatar-input" class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 bg-[#193027] text-[#f3c87b] font-bold text-xs rounded-xl hover:bg-[#11221b] transition shadow-sm">
                                    <x-lucide-icon name="camera" size="15" />
                                    <span>Pilih Foto Baru</span>
                                </label>
                                <input
                                    id="avatar-input"
                                    type="file"
                                    name="avatar"
                                    accept="image/png,image/jpeg,image/jpg,image/webp"
                                    class="hidden"
                                    @change="handleAvatarChange($event)"
                                >

                                <button
                                    type="button"
                                    @click="resetAvatar()"
                                    class="inline-flex items-center gap-2 px-3.5 py-2.5 text-xs font-bold text-rose-800 hover:text-white bg-rose-100 hover:bg-rose-700 rounded-xl transition border border-rose-300"
                                >
                                    <x-lucide-icon name="trash-2" size="14" />
                                    <span>Hapus Foto Profil</span>
                                </button>
                                <span class="text-xs text-stone-600">Format JPG, PNG, atau WebP maks 2 MB.</span>
                            </div>
                            @error('avatar')
                                <p class="text-xs text-rose-700 font-semibold mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            {{-- NAMA LENGKAP --}}
                            <div>
                                <label for="name" class="block text-sm font-bold text-[#193027] mb-1.5">
                                    Nama Lengkap <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name', $user->name) }}"
                                    required
                                    class="w-full rounded-xl bg-[#fffdf8] border-[#d6c8ae] focus:border-[#193027] focus:ring-[#193027] text-sm text-[#1e2d26] shadow-xs"
                                    placeholder="Nama lengkap Anda"
                                >
                                @error('name')
                                    <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- EMAIL --}}
                            <div>
                                <label for="email" class="block text-sm font-bold text-[#193027] mb-1.5">
                                    Alamat Email <span class="text-rose-600">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email', $user->email) }}"
                                    required
                                    class="w-full rounded-xl bg-[#fffdf8] border-[#d6c8ae] focus:border-[#193027] focus:ring-[#193027] text-sm text-[#1e2d26] shadow-xs"
                                    placeholder="nama@email.com"
                                >
                                @error('email')
                                    <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- NOMOR TELEPON / WHATSAPP --}}
                            <div>
                                <label for="phone" class="block text-sm font-bold text-[#193027] mb-1.5">
                                    Nomor Telepon / WhatsApp
                                </label>
                                <input
                                    type="text"
                                    id="phone"
                                    name="phone"
                                    value="{{ old('phone', $user->phone) }}"
                                    class="w-full rounded-xl bg-[#fffdf8] border-[#d6c8ae] focus:border-[#193027] focus:ring-[#193027] text-sm text-[#1e2d26] shadow-xs"
                                    placeholder="Contoh: 081234567890"
                                >
                                <p class="text-[11px] text-stone-600 mt-1">Dapat dihubungi Petugas saat koordinasi adopsi</p>
                                @error('phone')
                                    <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- KOTA / KABUPATEN --}}
                            <div>
                                <label for="city" class="block text-sm font-bold text-[#193027] mb-1.5">
                                    Kota / Kabupaten
                                </label>
                                <input
                                    type="text"
                                    id="city"
                                    name="city"
                                    value="{{ old('city', $user->city) }}"
                                    class="w-full rounded-xl bg-[#fffdf8] border-[#d6c8ae] focus:border-[#193027] focus:ring-[#193027] text-sm text-[#1e2d26] shadow-xs"
                                    placeholder="Contoh: Bangkalan / Surabaya"
                                >
                                @error('city')
                                    <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- PROVINSI --}}
                            <div class="md:col-span-2">
                                <label for="province" class="block text-sm font-bold text-[#193027] mb-1.5">
                                    Provinsi
                                </label>
                                <input
                                    type="text"
                                    id="province"
                                    name="province"
                                    value="{{ old('province', $user->province) }}"
                                    class="w-full rounded-xl bg-[#fffdf8] border-[#d6c8ae] focus:border-[#193027] focus:ring-[#193027] text-sm text-[#1e2d26] shadow-xs"
                                    placeholder="Contoh: Jawa Timur"
                                >
                                @error('province')
                                    <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- ALAMAT LENGKAP --}}
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-bold text-[#193027] mb-1.5">
                                    Alamat Domisili Lengkap
                                </label>
                                <textarea
                                    id="address"
                                    name="address"
                                    rows="3"
                                    class="w-full rounded-xl bg-[#fffdf8] border-[#d6c8ae] focus:border-[#193027] focus:ring-[#193027] text-sm text-[#1e2d26] shadow-xs"
                                    placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, dan kecamatan..."
                                >{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- SUBMIT & CANCEL BUTTONS --}}
                        <div class="pt-4 border-t border-[#dfd4be] flex flex-wrap items-center justify-end gap-3">
                            <button
                                type="button"
                                @click="cancelProfileChanges()"
                                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white text-stone-700 border border-[#d6c8ae] rounded-xl text-sm font-bold hover:bg-[#f3ecde] transition shadow-xs"
                            >
                                <x-lucide-icon name="x" size="16" />
                                <span>Batal</span>
                            </button>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#193027] text-[#f3c87b] rounded-xl text-sm font-bold hover:bg-[#11221b] af-glow-emerald transition"
                            >
                                <x-lucide-icon name="save" size="16" />
                                <span>Simpan Perubahan Profil</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- TAB 2: FORM GANTI KATA SANDI --}}
                <div x-show="activeTab === 'password'" x-cloak x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                     class="af-warm-card rounded-2xl border overflow-hidden">

                    <div class="px-6 sm:px-8 py-5 bg-gradient-to-r from-[#162447] to-[#1f3466] text-white border-b border-sky-400/20">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-white/10 text-[#f3c87b] flex items-center justify-center shrink-0">
                                <x-lucide-icon name="lock" size="20" />
                            </span>
                            <div>
                                <h2 class="text-lg font-bold font-serif text-white">Perbarui Kata Sandi</h2>
                                <p class="text-xs text-sky-100/80 mt-0.5">
                                    Gunakan kata sandi yang panjang dan acak demi menjaga keamanan akun Anda.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('password.update') }}" class="p-6 sm:p-8 space-y-5 max-w-xl">
                        @csrf
                        @method('put')

                        <div>
                            <label for="update_password_current_password" class="block text-sm font-bold text-[#193027] mb-1.5">
                                Kata Sandi Saat Ini <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="update_password_current_password"
                                name="current_password"
                                type="password"
                                class="w-full rounded-xl bg-[#fffdf8] border-[#d6c8ae] focus:border-[#162447] focus:ring-[#162447] text-sm shadow-xs"
                                autocomplete="current-password"
                                placeholder="Masukkan password saat ini"
                            >
                            @error('current_password', 'updatePassword')
                                <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="update_password_password" class="block text-sm font-bold text-[#193027] mb-1.5">
                                Kata Sandi Baru <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="update_password_password"
                                name="password"
                                type="password"
                                class="w-full rounded-xl bg-[#fffdf8] border-[#d6c8ae] focus:border-[#162447] focus:ring-[#162447] text-sm shadow-xs"
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                            >
                            @error('password', 'updatePassword')
                                <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="update_password_password_confirmation" class="block text-sm font-bold text-[#193027] mb-1.5">
                                Konfirmasi Kata Sandi Baru <span class="text-rose-600">*</span>
                            </label>
                            <input
                                id="update_password_password_confirmation"
                                name="password_confirmation"
                                type="password"
                                class="w-full rounded-xl bg-[#fffdf8] border-[#d6c8ae] focus:border-[#162447] focus:ring-[#162447] text-sm shadow-xs"
                                autocomplete="new-password"
                                placeholder="Ulangi kata sandi baru"
                            >
                            @error('password_confirmation', 'updatePassword')
                                <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-4 border-t border-[#dfd4be] flex flex-wrap items-center justify-end gap-3">
                            <button
                                type="button"
                                @click="cancelPasswordChanges()"
                                class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-white text-stone-700 border border-[#d6c8ae] rounded-xl text-sm font-bold hover:bg-[#f3ecde] transition shadow-xs"
                            >
                                <x-lucide-icon name="x" size="16" />
                                <span>Batal</span>
                            </button>
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-[#162447] text-[#f3c87b] rounded-xl text-sm font-bold hover:bg-[#0f1933] af-glow-navy transition"
                            >
                                <x-lucide-icon name="lock" size="16" />
                                <span>Perbarui Password</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- TAB 3: DANGER ZONE / HAPUS AKUN --}}
                <div x-show="activeTab === 'danger'" x-cloak x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                     class="af-warm-card rounded-2xl border border-rose-300 overflow-hidden">

                    <div class="px-6 sm:px-8 py-5 bg-gradient-to-r from-[#4a1525] to-[#681e34] text-white">
                        <div class="flex items-center gap-3">
                            <span class="w-10 h-10 rounded-xl bg-white/10 text-rose-200 flex items-center justify-center shrink-0">
                                <x-lucide-icon name="alert-triangle" size="20" />
                            </span>
                            <div>
                                <h2 class="text-lg font-bold font-serif text-white">Hapus Akun Pengguna</h2>
                                <p class="text-xs text-rose-100/85 mt-0.5">
                                    Setelah akun Anda dihapus, seluruh data yang berkaitan akan dihapus secara permanen.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        @if ($user->hasRole('Super Admin'))
                            <div class="p-4 rounded-xl bg-amber-100 border border-amber-300 text-xs text-amber-950 leading-relaxed flex items-start gap-2.5">
                                <x-lucide-icon name="shield-alert" size="18" class="shrink-0 text-amber-800 mt-0.5" />
                                <div>
                                    <strong>Perhatian:</strong> Anda sedang masuk sebagai <strong>Super Admin</strong>. Akun Super Admin dilindungi oleh sistem dan tidak dapat dihapus melalui formulir ini.
                                </div>
                            </div>
                        @else
                            <form id="delete-user-form" method="POST" action="{{ route('profile.destroy') }}" class="space-y-4 max-w-xl">
                                @csrf
                                @method('delete')

                                <p class="text-xs text-stone-700">
                                    Masukkan kata sandi akun Anda untuk mengonfirmasi penghapusan akun secara permanen:
                                </p>

                                <div>
                                    <label for="password_delete" class="block text-xs font-bold text-[#193027] mb-1">
                                        Kata Sandi Konfirmasi
                                    </label>
                                    <input
                                        type="password"
                                        id="password_delete"
                                        name="password"
                                        required
                                        placeholder="Masukkan kata sandi untuk verifikasi"
                                        class="w-full rounded-xl bg-[#fffdf8] border-rose-300 focus:border-rose-700 focus:ring-rose-700 text-sm shadow-xs"
                                    >
                                    @error('password', 'userDeletion')
                                        <p class="text-xs text-rose-700 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="pt-3">
                                    <button
                                        type="button"
                                        @click="$dispatch('open-confirm-modal', {
                                            title: 'Hapus Akun Permanen?',
                                            identity: @js($user->name . ' (' . $user->email . ')'),
                                            roleLabel: @js($roleName),
                                            message: 'PERINGATAN: Tindakan ini tidak dapat dibatalkan. Seluruh data akun Anda akan dihapus permanen dari AnimalFriends. Lanjutkan?',
                                            confirmText: 'Ya, Hapus Akun Saya',
                                            confirmType: 'danger',
                                            targetForm: '#delete-user-form'
                                        })"
                                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-rose-700 text-white rounded-xl text-sm font-bold hover:bg-rose-800 shadow-md transition"
                                    >
                                        <x-lucide-icon name="trash-2" size="16" />
                                        <span>Hapus Akun Saya</span>
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
