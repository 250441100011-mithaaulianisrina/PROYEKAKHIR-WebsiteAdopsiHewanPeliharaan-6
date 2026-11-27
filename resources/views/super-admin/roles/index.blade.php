<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#8c6422]">Keamanan &amp; Otorisasi</span>
                <h1 class="text-2xl font-bold text-[#193027] font-serif mt-0.5">Role &amp; Permission</h1>
                <p class="text-sm text-stone-600">Atur hak akses Petugas dan Member secara langsung. Perubahan langsung diterapkan pada seluruh sistem.</p>
            </div>
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#1f2428] text-[#f3c87b] text-xs font-bold shadow-sm border border-[#f3c87b]/30">
                <x-lucide-icon name="shield-check" size="15" />
                <span>Total {{ $allPermissions->count() }} Hak Akses Terdaftar</span>
            </div>
        </div>
    </x-slot>

    @php
        $modulePalettes = [
            'bg-gradient-to-r from-[#193027] to-[#244739] text-white',
            'bg-gradient-to-r from-[#162447] to-[#20366b] text-white',
            'bg-gradient-to-r from-[#4a1525] to-[#681e34] text-white',
            'bg-gradient-to-r from-[#311b47] to-[#472866] text-white',
            'bg-gradient-to-r from-[#133b42] to-[#1c545e] text-white',
            'bg-gradient-to-r from-[#3b2914] to-[#593e1e] text-white',
        ];
    @endphp

    <div x-data="{ activeRole: 'Petugas' }" class="space-y-6">

        {{-- 3 Kartu Ringkasan Role --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @foreach ($roles as $roleItem)
                @php
                    $isSA = $roleItem->name === 'Super Admin';
                    $isPetugas = $roleItem->name === 'Petugas';
                    $cardBg = $isSA
                        ? 'from-[#1f2428] to-[#2c3338] border-[#f3c87b]/40 af-glow-amber'
                        : ($isPetugas ? 'from-[#162447] to-[#1f3466] border-sky-300/30 af-glow-navy' : 'from-[#193027] to-[#234739] border-emerald-300/30 af-glow-emerald');
                    $accentText = $isSA ? 'text-[#f3c87b]' : ($isPetugas ? 'text-sky-200' : 'text-emerald-200');
                @endphp
                <div @click="activeRole = '{{ $roleItem->name }}'"
                     class="cursor-pointer rounded-2xl bg-gradient-to-br {{ $cardBg }} af-shimmer-card text-white p-5 shadow-lg border transition-all duration-200 hover:-translate-y-0.5 relative overflow-hidden"
                     :class="activeRole === '{{ $roleItem->name }}' ? 'ring-2 ring-[#f3c87b] ring-offset-2 ring-offset-[#E6D5B8]' : 'opacity-90 hover:opacity-100'">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-widest {{ $accentText }}">
                                {{ $isSA ? 'Kendali Penuh (Terkunci)' : ($isPetugas ? 'Pengelola Operasional' : 'Pengguna Layanan') }}
                            </span>
                            <h2 class="text-xl font-bold font-serif mt-0.5">{{ $roleItem->name }}</h2>
                        </div>
                        <span class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center {{ $accentText }} shrink-0">
                            <x-lucide-icon :name="$isSA ? 'lock' : ($isPetugas ? 'badge-check' : 'users')" size="20" />
                        </span>
                    </div>

                    <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-xs">
                        <span class="text-white/80">{{ $roleItem->users_count }} pengguna aktif</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white/15 font-bold text-[#f3c87b]">
                            {{ $roleItem->permissions->count() }} Hak Akses
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Role Switcher Tabs --}}
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($roles as $roleItem)
                <button type="button"
                        @click="activeRole = '{{ $roleItem->name }}'"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-bold border transition"
                        :class="activeRole === '{{ $roleItem->name }}'
                            ? 'bg-[#193027] text-[#f3c87b] border-[#193027] shadow-md af-glow-emerald'
                            : 'bg-[#fcf8f0] text-[#2c261f] border-[#d6c8ae] hover:bg-[#f5eee0]'">
                    <x-lucide-icon :name="$roleItem->name === 'Super Admin' ? 'lock' : 'sliders-horizontal'" size="15" />
                    <span>Atur Hak Akses: {{ $roleItem->name }}</span>
                </button>
            @endforeach
        </div>

        {{-- Panel Per Role --}}
        @foreach ($roles as $roleItem)
            @php
                $isSA = $roleItem->name === 'Super Admin';
                $rolePerms = $roleItem->permissions->pluck('name')->toArray();
            @endphp

            <div x-show="activeRole === '{{ $roleItem->name }}'" x-cloak class="space-y-5">
                @if ($isSA)
                    {{-- Super Admin: Read-only Informative Panel --}}
                    <div class="rounded-2xl bg-[#1f2428] text-white p-5 border border-[#f3c87b]/30 shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl bg-[#f3c87b]/20 text-[#f3c87b] flex items-center justify-center shrink-0">
                                <x-lucide-icon name="shield-alert" size="20" />
                            </span>
                            <div>
                                <h3 class="text-base font-bold font-serif text-[#f3c87b]">Hak Akses Super Admin Bersifat Penuh &amp; Terkunci</h3>
                                <p class="text-xs text-stone-300 mt-0.5 leading-relaxed">
                                    Super Admin memiliki seluruh kewenangan sistem dan tidak dapat dicabut melalui halaman ini demi menjaga keamanan operasional AnimalFriends.
                                </p>
                            </div>
                        </div>
                        <span class="shrink-0 px-3 py-1.5 rounded-xl bg-[#f3c87b] text-[#152820] text-xs font-bold">
                            {{ $allPermissions->count() }} / {{ $allPermissions->count() }} Aktif
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach ($groupedModules as $moduleName => $items)
                            @php $headerClass = $modulePalettes[$loop->index % count($modulePalettes)]; @endphp
                            <div class="af-warm-card rounded-2xl border overflow-hidden">
                                <div class="px-4 py-3 {{ $headerClass }} flex items-center justify-between">
                                    <h4 class="text-sm font-bold font-serif">{{ $moduleName }}</h4>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white/15">{{ count($items) }} izin</span>
                                </div>
                                <div class="p-4 space-y-2.5">
                                    @foreach ($items as $perm)
                                        <div class="flex items-start gap-2.5 text-xs text-stone-800">
                                            <span class="w-5 h-5 rounded-md bg-emerald-700 text-white flex items-center justify-center shrink-0 mt-0.5">
                                                <x-lucide-icon name="check" size="13" />
                                            </span>
                                            <span class="font-medium leading-snug">{{ $perm['label'] }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    {{-- Petugas & Member: Editable Checkboxes --}}
                    <form method="POST" action="{{ route('super-admin.roles.sync-permissions', $roleItem) }}" class="space-y-5">
                        @csrf

                        <div class="rounded-2xl {{ $roleItem->name === 'Petugas' ? 'bg-[#162447]' : 'bg-[#193027]' }} text-white p-5 shadow-md flex items-center gap-3 border border-white/10">
                            <span class="w-10 h-10 rounded-xl bg-white/10 text-[#f3c87b] flex items-center justify-center shrink-0">
                                <x-lucide-icon name="sliders-horizontal" size="20" />
                            </span>
                            <div>
                                <h3 class="text-base font-bold font-serif text-[#f3c87b]">Pengaturan Hak Akses: {{ $roleItem->name }}</h3>
                                <p class="text-xs text-white/80 mt-0.5">
                                    Centang izin yang diizinkan untuk role <strong>{{ $roleItem->name }}</strong>. Izin yang tidak dicentang akan otomatis diblokir (HTTP 403) di backend.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            @foreach ($groupedModules as $moduleName => $items)
                                @php $headerClass = $modulePalettes[$loop->index % count($modulePalettes)]; @endphp
                                <div class="af-warm-card rounded-2xl border overflow-hidden flex flex-col">
                                    <div class="px-4 py-3 {{ $headerClass }} flex items-center justify-between">
                                        <h4 class="text-sm font-bold font-serif">{{ $moduleName }}</h4>
                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-white/15">{{ count($items) }} izin</span>
                                    </div>
                                    <div class="p-4 space-y-2.5 flex-1">
                                        @foreach ($items as $perm)
                                            @php $checked = in_array($perm['name'], $rolePerms); @endphp
                                            <label class="flex items-start gap-2.5 p-2 rounded-xl cursor-pointer transition {{ $checked ? 'bg-[#f6f3eb] border border-[#d9ceb8]' : 'hover:bg-stone-50 border border-transparent' }}">
                                                <input type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $perm['name'] }}"
                                                       @checked($checked)
                                                       class="mt-0.5 rounded border-stone-300 text-[#193027] focus:ring-[#193027]">
                                                <span class="text-xs font-medium text-[#1e2d26] leading-snug">{{ $perm['label'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#193027] text-[#f3c87b] hover:bg-[#11221b] text-sm font-bold shadow-lg transition">
                                <x-lucide-icon name="save" size="16" />
                                <span>Simpan Hak Akses {{ $roleItem->name }}</span>
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
</x-app-layout>
