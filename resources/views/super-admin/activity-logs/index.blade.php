<x-app-layout>
    <x-slot name="header">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#526d56]">Audit Trail</span>
            <h1 class="text-2xl font-bold text-[#1e2d26] font-serif mt-0.5">Riwayat Aktivitas Sistem</h1>
            <p class="text-sm text-stone-600">Catatan lengkap tindakan Super Admin, Petugas, dan perubahan data penting pada platform.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" action="{{ route('super-admin.activity-logs.index') }}" class="bg-[#311b47] text-white rounded-2xl border border-purple-400/20 p-4 shadow-md">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                <div class="lg:col-span-2 relative">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari deskripsi, aksi, pelaku..."
                           class="w-full pl-9 pr-3 py-2 text-xs rounded-xl bg-white/10 border border-white/20 text-white placeholder-purple-200/70">
                    <x-lucide-icon name="search" size="15" class="absolute left-3 top-2.5 text-[#f3c87b]" />
                </div>
                <select name="role" class="text-xs rounded-xl bg-[#221233] border border-white/20 text-white">
                    <option value="all">Semua Role</option>
                    <option value="Super Admin" @selected($role === 'Super Admin')>Super Admin</option>
                    <option value="Petugas" @selected($role === 'Petugas')>Petugas</option>
                    <option value="Member" @selected($role === 'Member')>Member</option>
                    <option value="System" @selected($role === 'System')>System</option>
                </select>
                <input type="date" name="date_from" value="{{ $dateFrom }}" class="text-xs rounded-xl bg-[#221233] border border-white/20 text-white">
                <input type="date" name="date_to" value="{{ $dateTo }}" class="text-xs rounded-xl bg-[#221233] border border-white/20 text-white">
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 py-2 px-3 rounded-xl text-xs font-bold bg-[#f3c87b] text-[#152820] hover:bg-[#e7b863] transition">Filter</button>
                    <a href="{{ route('super-admin.activity-logs.index') }}" title="Reset Filter" aria-label="Reset Filter" class="inline-flex items-center justify-center p-2 rounded-xl border border-white/20 text-white hover:bg-white/15 hover:border-[#f3c87b]/60 hover:text-[#f3c87b] transition">
                        <x-lucide-icon name="rotate-ccw" size="14" />
                    </a>
                </div>
            </div>
        </form>

        <div class="af-warm-card rounded-2xl border overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#dfd4be] text-sm">
                    <thead class="bg-[#311b47] text-[#f3c87b] uppercase tracking-wider text-xs font-bold">
                        <tr>
                            <th class="px-4 py-3.5 text-left">Waktu (WIB)</th>
                            <th class="px-4 py-3.5 text-left">Pelaku</th>
                            <th class="px-4 py-3.5 text-left">Aksi & Objek</th>
                            <th class="px-4 py-3.5 text-left">Deskripsi</th>
                            <th class="px-4 py-3.5 text-left">Detail Perubahan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($logs as $log)
                            <tr class="hover:bg-[#fcfaf5]/70 transition">
                                <td class="px-4 py-3 text-stone-500 whitespace-nowrap">
                                    {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-bold text-[#1e2d26]">{{ $log->user_name }}</p>
                                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-stone-100 text-stone-600 font-semibold">{{ $log->role }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="font-mono text-[11px] px-2 py-0.5 rounded bg-[#eef3ea] text-[#233d32]">{{ $log->action }}</span>
                                    @if ($log->subject_type)
                                        <p class="text-[10px] text-stone-400 mt-0.5">{{ $log->subject_type }} #{{ $log->subject_id }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-stone-700 max-w-md">{{ $log->description }}</td>
                                <td class="px-4 py-3 text-[10px] text-stone-500 font-mono max-w-xs truncate">
                                    {{ $log->properties ? json_encode($log->properties, JSON_UNESCAPED_UNICODE) : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-stone-400">Belum ada catatan aktivitas.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($logs->hasPages())
                <div class="px-4 py-3 border-t border-stone-100">{{ $logs->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
