<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-3">
                @if (auth()->user()->hasRole('Member'))
                    <x-cute-animal-svg name="bird" size="46" class="shrink-0 af-mbr-float" />
                @endif
                <div>
                    <h2 class="text-xl font-semibold {{ auth()->user()->hasRole('Member') ? 'text-[#4a1428] font-serif text-2xl font-bold' : 'text-gray-800' }}">
                        Notifikasi
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Semua informasi dan aktivitas terbaru AnimalFriends.
                    </p>
                </div>
            </div>

            <span class="inline-flex w-fit items-center rounded-full {{ auth()->user()->hasRole('Member') ? 'bg-[#631b37] text-[#f3c87b]' : 'bg-green-100 text-green-800' }} px-4 py-2 text-sm font-semibold">
                {{ $unreadCount }} belum dibaca
            </span>
        </div>
    </x-slot>

    <div class="py-10">
        @php
            $isMemberRole = auth()->user()->hasRole('Member');
            $isPetugasRole = auth()->user()->hasRole('Petugas');
            $btnPrimary = $isMemberRole
                ? 'bg-gradient-to-r from-[#631b37] to-[#9d174d] text-white hover:opacity-95'
                : ($isPetugasRole ? 'bg-[#0c1b3a] text-white hover:bg-[#1d3b72]' : 'bg-green-700 text-white hover:bg-green-800');
            $unreadRowBg = $isMemberRole ? 'bg-[#fcebf0]/50' : ($isPetugasRole ? 'bg-sky-50/50' : 'bg-green-50/50');
            $iconBg = $isMemberRole ? 'bg-[#fcebf0] text-[#631b37]' : ($isPetugasRole ? 'bg-sky-100 text-[#0c1b3a]' : 'bg-[#eef3ea] text-[#233d32]');
            $newBadge = $isMemberRole ? 'bg-[#fcebf0] text-[#9d174d]' : ($isPetugasRole ? 'bg-sky-100 text-[#0c1b3a]' : 'bg-green-100 text-green-700');
            $markReadBtn = $isMemberRole
                ? 'border-[#e6d5da] text-[#631b37] hover:bg-[#fcebf0]'
                : ($isPetugasRole ? 'border-sky-200 text-[#0c1b3a] hover:bg-sky-50' : 'border-green-200 text-green-700 hover:bg-green-50');
            $convBtn = $isMemberRole
                ? 'bg-[#631b37] text-[#f3c87b] hover:bg-[#4a1428]'
                : ($isPetugasRole ? 'bg-[#0c1b3a] text-[#f3c87b] hover:bg-[#1d3b72]' : 'bg-[#193027] text-[#f3c87b] hover:bg-[#11221b]');
        @endphp
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- PESAN SUKSES --}}
            @if (session('success'))
                <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            {{-- HEADER NOTIFIKASI --}}
            <div class="flex flex-col gap-4 rounded-2xl bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Pusat Notifikasi
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Jangan lewatkan informasi penting mengenai aktivitas adopsi hewan.
                    </p>
                </div>

                <div class="flex flex-wrap gap-2">

                    @if ($unreadCount > 0)
                        <form action="{{ route('notifications.read-all') }}"
                              method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="rounded-lg px-4 py-2 text-sm font-medium transition {{ $btnPrimary }}">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @endif

                    @if ($notifications->total() > 0)
                        <form action="{{ route('notifications.destroy-all') }}"
                              method="POST"
                              onsubmit="return confirm('Apakah kamu yakin ingin menghapus semua notifikasi?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="rounded-lg border border-red-200 px-4 py-2 text-sm font-medium text-red-600 transition hover:bg-red-50">
                                Hapus semua
                            </button>
                        </form>
                    @endif

                </div>
            </div>

            {{-- DAFTAR NOTIFIKASI --}}
            <div class="overflow-hidden rounded-2xl bg-white shadow-sm">

                @forelse ($notifications as $notification)

                    @php
                        $data = $notification->data ?? [];

                        $type = $data['type'] ?? 'general';

                        $message = $data['message'] ?? 'Ada informasi baru dari AnimalFriends.';

                        $isUnread = $notification->read_at === null;

                        $deadlineLabel = 'Pengingat Deadline';
                        if (isset($data['remaining_days'])) {
                            $deadlineLabel = 'Pengingat Deadline H-' . max(0, (int) $data['remaining_days']);
                        } elseif (isset($data['title']) && preg_match('/H-(\d+)/i', $data['title'], $m)) {
                            $deadlineLabel = 'Pengingat Deadline H-' . $m[1];
                        }

                        $notificationStyle = match ($type) {
                            'announcement_status' => [
                                'icon' => 'megaphone',
                                'label' => 'Pengumuman Adopsi',
                            ],
                            'adoption_application' => [
                                'icon' => 'clipboard-list',
                                'label' => 'Permohonan Adopsi',
                            ],
                            'deadline_h5_reminder' => [
                                'icon' => 'clock',
                                'label' => $deadlineLabel,
                            ],
                            'new_message' => [
                                'icon' => 'message-circle',
                                'label' => $data['title'] ?? 'Pesan Baru',
                            ],
                            'adoption_handover' => [
                                'icon' => 'heart-handshake',
                                'label' => 'Serah Terima',
                            ],
                            default => [
                                'icon' => 'bell',
                                'label' => 'Informasi',
                            ],
                        };
                    @endphp

                    <div class="flex flex-col gap-4 border-b border-gray-100 p-5 transition hover:bg-gray-50 sm:flex-row sm:items-start sm:justify-between
                        {{ $isUnread ? $unreadRowBg : 'bg-white' }}">

                        <div class="flex min-w-0 flex-1 gap-4">

                            {{-- IKON --}}
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full {{ $iconBg }}">
                                <x-lucide-icon :name="$notificationStyle['icon']" size="20" />
                            </div>

                            {{-- INFORMASI --}}
                            <div class="min-w-0 flex-1">

                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="font-semibold text-gray-800">
                                        {{ $notificationStyle['label'] }}
                                    </h4>

                                    @if ($isUnread)
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $newBadge }}">
                                            Baru
                                        </span>
                                    @else
                                        <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-500">
                                            Sudah dibaca
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-2 break-words text-sm leading-relaxed text-gray-600">
                                    {{ $message }}
                                </p>

                                @if (!empty($data['announcement_title']))
                                    <p class="mt-1 text-sm font-medium text-gray-700">
                                        {{ $data['announcement_title'] }}
                                    </p>
                                @endif

                                @if (!empty($data['notes']))
                                    <p class="mt-2 rounded-lg bg-gray-100 p-3 text-sm text-gray-600">
                                        Catatan: {{ $data['notes'] }}
                                    </p>
                                @endif

                                <p class="mt-3 text-xs text-gray-400">
                                    {{ $notification->created_at->translatedFormat('d F Y, H:i') }}
                                    WIB
                                </p>

                            </div>
                        </div>

                        {{-- TOMBOL AKSI --}}
                        <div class="flex shrink-0 flex-wrap gap-2 sm:justify-end">

                            @if (!empty($data['action_url']))
                                <a href="{{ $data['action_url'] }}"
                                   class="rounded-lg px-3 py-2 text-xs font-bold transition {{ $convBtn }}">
                                    {{ $data['action_label'] ?? 'Lihat Detail' }}
                                </a>
                            @elseif (($data['type'] ?? '') === 'new_message' && !empty($data['conversation_id']))
                                @if (in_array((int) $data['conversation_id'], $existingConversationIds ?? [], true))
                                    <a href="{{ route('conversations.show', $data['conversation_id']) }}"
                                       class="rounded-lg px-3 py-2 text-xs font-bold transition {{ $convBtn }}">
                                        Buka Percakapan
                                    </a>
                                @else
                                    <span class="rounded-lg border border-stone-200 bg-stone-100 px-3 py-2 text-xs font-medium text-stone-500">
                                        Percakapan tidak tersedia
                                    </span>
                                @endif
                            @endif

                            @if ($isUnread)
                                <form action="{{ route('notifications.read', $notification->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="rounded-lg border px-3 py-2 text-xs font-medium transition {{ $markReadBtn }}">
                                        Tandai dibaca
                                    </button>
                                </form>
                            @endif

                            <form action="{{ route('notifications.destroy', $notification->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Hapus notifikasi ini?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="rounded-lg border border-red-200 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                    Hapus
                                </button>
                            </form>

                        </div>

                    </div>

                @empty

                    {{-- KONDISI KOSONG --}}
                    <div class="px-6 py-20 text-center">

                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full {{ $iconBg }}">
                            <x-lucide-icon name="bell" size="34" />
                        </div>

                        <h3 class="mt-5 text-lg font-semibold {{ $isMemberRole ? 'text-[#4a1428]' : 'text-gray-800' }}">
                            Belum Ada Notifikasi
                        </h3>

                        <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-gray-500">
                            Saat ada aktivitas baru terkait pengumuman, permohonan, pesan, atau proses adopsi, informasinya akan muncul di sini.
                        </p>

                        <a href="{{ route('dashboard') }}"
                           class="mt-6 inline-flex items-center rounded-lg px-5 py-2.5 text-sm font-medium transition {{ $btnPrimary }}">
                            Kembali ke Dashboard
                        </a>

                    </div>

                @endforelse

            </div>

            {{-- PAGINATION --}}
            @if ($notifications->hasPages())
                <div class="rounded-xl bg-white p-4 shadow-sm">
                    {{ $notifications->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
