@php
    $isDraft = $isDraft ?? false;
    $pendingAnnouncement = $pendingAnnouncement ?? null;
    $savedAnnouncement = $conversation->announcement ?? $conversation->application?->announcement;
    $announcement = $pendingAnnouncement ?? $savedAnnouncement;
    $animal = $announcement?->animal;
    $primaryPhoto = $animal?->photos?->firstWhere('is_primary', true) ?? $animal?->photos?->first();
    $user = auth()->user();
    $isMemberRole = $user->hasRole('Member');
    $isPetugasRole = $user->hasRole('Petugas');
    $themeBgPrimary = $isMemberRole ? 'bg-[#631b37]' : ($isPetugasRole ? 'bg-[#0c1b3a]' : 'bg-[#193027]');
    $themeBtnPrimary = $isMemberRole ? 'bg-[#631b37] hover:bg-[#4a1428]' : ($isPetugasRole ? 'bg-[#0c1b3a] hover:bg-[#08132a]' : 'bg-[#193027] hover:bg-[#11221b]');
    $themeTextDark = $isMemberRole ? 'text-[#4a1428]' : ($isPetugasRole ? 'text-[#0c1b3a]' : 'text-[#193027]');
    $themeGrad = $isMemberRole ? 'from-[#4a1428] to-[#9d174d]' : ($isPetugasRole ? 'from-[#0c1b3a] to-[#1d3b72]' : 'from-[#193027] to-[#244739]');
    $themeBubbleMe = $isMemberRole ? 'from-[#631b37] to-[#9d174d]' : ($isPetugasRole ? 'from-[#0c1b3a] to-[#1d3b72]' : 'from-[#193027] to-[#234739]');
    $themeSubText = $isMemberRole ? 'text-rose-100' : ($isPetugasRole ? 'text-sky-100' : 'text-emerald-100');
    $consultingMember = $conversation->member;
    $ownerUser = $animal?->user;

    $initialMessages = $conversation->messages->map(function ($m) use ($user, $conversation) {
        $sender = $m->sender;
        $role = $sender?->getRoleNames()->first() ?? 'Member';
        return [
            'id' => $m->id,
            'sender_id' => $m->sender_id,
            'sender_name' => \App\Models\Conversation::resolveSenderDisplayName($sender),
            'sender_avatar' => $sender?->avatar_url ?? '',
            'sender_role' => $role,
            'is_staff' => in_array($role, ['Super Admin', 'Petugas'], true),
            'is_me' => $m->sender_id === $user->id,
            'can_edit' => $m->sender_id === $user->id && $conversation->status !== \App\Models\Conversation::STATUS_COMPLETED && (bool) $conversation->is_active,
            'message' => $m->message,
            'created_at_time' => $m->created_at->format('H:i'),
            'created_at_date' => $m->created_at->format('Y-m-d'),
            'date_label' => $m->created_at->isToday() ? 'Hari Ini' : ($m->created_at->isYesterday() ? 'Kemarin' : $m->created_at->translatedFormat('d F Y')),
            'is_read' => !is_null($m->read_at),
            'is_edited' => !is_null($m->edited_at),
            'edited_at_label' => $m->edited_at ? $m->edited_at->format('H:i') : null,
        ];
    })->values();
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <a href="{{ $backRoute }}"
                   class="p-2.5 rounded-xl bg-[#FAF0DC] border border-[#CDB58F] text-[#193027] hover:bg-[#193027] hover:text-[#f3c87b] transition-all shrink-0"
                   title="Kembali ke Daftar Konsultasi">
                    <x-lucide-icon name="arrow-left" size="18" />
                </a>

                @if ($isStaff)
                    <div class="relative shrink-0">
                        <img src="{{ $consultingMember?->avatar_url ?? '' }}" alt="{{ $consultingMember?->name ?? 'Member' }}"
                             class="w-11 h-11 rounded-full object-cover border-2 border-[#d99b26] shadow-sm">
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-base sm:text-lg font-bold text-[#193027] font-serif truncate">
                                {{ $consultingMember?->name ?? 'Member' }}
                            </h1>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#FAF0DC] text-[#8B5E3C] border border-[#CDB58F]">
                                Member Konsultasi
                            </span>
                            @if ($consultingMember)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $consultingMember->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                    {{ $consultingMember->is_active ? '● Akun Aktif' : 'Akun Nonaktif' }}
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-stone-600 truncate">
                            @if ($animal)
                                Konsultasi Hewan: <strong class="text-[#193027]">{{ $animal->name }}</strong> ({{ $animal->animalType?->name ?? '-' }})
                            @else
                                Konsultasi Umum &amp; Layanan AnimalFriends
                            @endif
                        </p>
                    </div>
                @else
                    <div class="relative shrink-0">
                        <div class="w-11 h-11 rounded-full {{ $themeBgPrimary }} text-[#f3c87b] border-2 border-[#d99b26] shadow-sm flex items-center justify-center">
                            <x-lucide-icon name="shield-check" size="20" />
                        </div>
                    </div>
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-base sm:text-lg font-bold {{ $themeTextDark }} font-serif truncate">
                                Tim AnimalFriends
                            </h1>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#311b47] text-[#f3c87b]">
                                Layanan Konsultasi Resmi
                            </span>
                        </div>
                        <p class="text-xs text-stone-600 truncate">
                            @if ($animal)
                                Menanyakan: <strong class="{{ $themeTextDark }}">{{ $animal->name }}</strong> ({{ $animal->animalType?->name ?? '-' }})
                            @else
                                Percakapan Terpadu dengan Tim AnimalFriends
                            @endif
                        </p>
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-2">
                @if ($announcement)
                    <a href="{{ route('public.announcements.show', $announcement->slug) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#FAF0DC] border border-[#CDB58F] text-[#193027] hover:bg-[#F0E2C7] text-xs font-bold transition">
                        <x-lucide-icon name="external-link" size="13" />
                        <span>Lihat Detail Pengumuman</span>
                    </a>
                @endif

                @if ($conversation->application?->handover)
                    <a href="{{ route('handovers.show', $conversation->application->handover) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-[#f3c87b] text-xs font-bold shadow-sm transition">
                        <x-lucide-icon name="heart-handshake" size="14" />
                        <span>Serah Terima</span>
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div
        x-data="animalChatRoom({
            conversationId: {{ $conversation->id ?? 'null' }},
            isDraft: @js($isDraft),
            pendingAnnouncementId: {{ $pendingAnnouncement?->id ?? 'null' }},
            messages: @js($initialMessages),
            status: @js($conversation->status),
            statusLabel: @js($conversation->status_label),
            isStaff: @js($isStaff),
            pollingMs: {{ max(2, (int) $chatSetting->polling_interval_seconds) * 1000 }},
            pollUrl: @js(!$isDraft && $conversation->id ? route('conversations.poll', $conversation) : null),
            sendUrl: @js(!$isDraft && $conversation->id ? route('conversations.messages.send', $conversation) : route('conversations.send-first')),
            editUrlBase: @js(!$isDraft && $conversation->id ? url('/percakapan/' . $conversation->id . '/pesan') : ''),
            csrfToken: @js(csrf_token())
        })"
        x-init="init()"
        class="space-y-4"
    >
        {{-- Banner Konteks Hewan Baru dari Katalog --}}
        @if (session('consult_announcement_context'))
            @php $ctx = session('consult_announcement_context'); @endphp
            <div class="rounded-2xl bg-[#f3c87b]/20 border border-[#d99b26]/40 px-4 py-3 text-xs sm:text-sm text-[#193027] flex flex-wrap items-center justify-between gap-2 shadow-xs">
                <div class="flex items-center gap-2">
                    <x-lucide-icon name="paw-print" size="16" class="text-[#8B5E3C] shrink-0" />
                    <span>Anda sedang membuka konsultasi terkait hewan <strong>{{ $ctx['animal_name'] }}</strong>. Semua riwayat percakapan Anda tetap tersimpan dalam satu ruang ini.</span>
                </div>
                <a href="{{ route('public.announcements.show', $ctx['slug']) }}" class="font-bold text-[#8B5E3C] hover:underline whitespace-nowrap">
                    Lihat Detail Hewan
                </a>
            </div>
        @endif

        {{-- Kartu Informasi Hewan Otomatis + Kontrol Status Staf --}}
        <div class="af-warm-card rounded-3xl border p-4 sm:p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 shadow-sm">
            <div class="flex items-start sm:items-center gap-4 min-w-0">
                <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden border-2 border-[#CDB58F] bg-[#FFFDF8] shrink-0 shadow-md">
                    @if ($primaryPhoto)
                        <img src="{{ asset('storage/' . $primaryPhoto->photo_path) }}" alt="{{ $animal->name ?? 'Satwa' }}" class="w-full h-full object-cover">
                    @elseif (!$animal)
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#5b1834] to-[#7c2247] text-[#f3c87b]"><x-lucide-icon name="messages-square" size="30" /></div>
                    @else
                        <div class="w-full h-full flex items-center justify-center text-[#631b37]"><x-lucide-icon name="paw-print" size="28" /></div>
                    @endif
                </div>

                <div class="min-w-0 space-y-1.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider {{ $themeBgPrimary }} text-[#f3c87b]">
                            {{ $animal ? 'Konteks Hewan' : 'Konsultasi Umum' }}
                        </span>
                        <h2 class="text-base sm:text-lg font-bold font-serif {{ $themeTextDark }}">
                            {{ $animal ? $animal->name : 'Layanan & Informasi AnimalFriends' }}
                        </h2>
                    </div>

                    @if ($animal)
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-stone-600">
                            <span>
                                <strong>Kategori/Jenis:</strong>
                                {{ $animal->animalType?->animalCategory?->name ?? '-' }} • {{ $animal->animalType?->name ?? '-' }}
                            </span>
                            @if ($animal->gender)
                                <span>• <strong>Kelamin:</strong> {{ $animal->gender === 'male' ? 'Jantan' : 'Betina' }}</span>
                            @endif
                            @if (!is_null($animal->age_months))
                                <span>• <strong>Usia:</strong> {{ $animal->age_months }} bln</span>
                            @endif
                            <span>• <strong>Lokasi:</strong> {{ $announcement?->city ?? $animal->city ?? '-' }}</span>
                            @if ($animal->vaccination_status)
                                <span>• <strong>Vaksin:</strong> {{ ucfirst(str_replace('_', ' ', $animal->vaccination_status)) }}</span>
                            @endif
                        </div>
                    @else
                        <p class="text-xs text-stone-600">
                            Ruang konsultasi terpadu untuk pertanyaan seputar proses adopsi, persyaratan, layanan, maupun hewan di AnimalFriends.
                        </p>
                    @endif

                    @if ($announcement)
                        <div class="pt-0.5">
                            <a href="{{ route('public.announcements.show', $announcement->slug) }}"
                               class="inline-flex items-center gap-1 text-xs font-bold text-[#8B5E3C] hover:text-[#193027] underline underline-offset-2">
                                <x-lucide-icon name="eye" size="13" />
                                <span>Buka Halaman Detail Hewan</span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>


        </div>

        {{-- Main Grid: Chat Room (+ Internal Notes & Owner Contact Panel for Staff) --}}
        <div class="grid grid-cols-1 {{ $isStaff ? 'lg:grid-cols-3' : '' }} gap-5 items-start">
            {{-- Chat Column --}}
            <div class="{{ $isStaff ? 'lg:col-span-2' : '' }} bg-[#FAF0DC] rounded-3xl border border-[#CDB58F] shadow-xl overflow-hidden flex flex-col">
                {{-- Welcome Banner --}}
                @if (!empty($chatSetting->welcome_banner_text))
                    <div class="px-4 py-2.5 bg-gradient-to-r {{ $themeGrad }} {{ $themeSubText }} text-[11px] sm:text-xs flex items-center gap-3 border-b border-[#d99b26]/30">
                        <img src="{{ asset('images/chat/chat-helper-dog.jpg') }}" alt="Info" class="w-7 h-7 rounded-full object-cover border border-[#f3c87b] shrink-0">
                        <p class="leading-snug">{{ $chatSetting->welcome_banner_text }}</p>
                    </div>
                @endif

                {{-- Messages Log --}}
                <div id="messages-container"
                     class="af-chat-wallpaper af-chat-scroll p-4 sm:p-6 h-[460px] sm:h-[520px] overflow-y-auto space-y-3 relative">

                    {{-- Empty Messages State --}}
                    <template x-if="messages.length === 0">
                        <div class="h-full flex flex-col items-center justify-center text-center py-10 space-y-3">
                            <div class="w-36 h-36 rounded-3xl overflow-hidden border-2 border-[#CDB58F] shadow-lg bg-[#FFFDF8]">
                                <img src="{{ asset('images/chat/chat-welcome-cat.jpg') }}" alt="Mulai Konsultasi" class="w-full h-full object-cover">
                            </div>
                            <div class="max-w-sm space-y-1">
                                <h3 class="text-base font-bold text-[#193027] font-serif">Mulai Konsultasi Mengenai {{ $animal->name ?? 'Hewan Ini' }}</h3>
                                <p class="text-xs text-stone-600 leading-relaxed">
                                    Tulis pertanyaan Anda mengenai kondisi kesehatan, vaksinasi, karakter, atau proses adopsi. Tim AnimalFriends siap membantu Anda!
                                </p>
                            </div>
                        </div>
                    </template>

                    {{-- Messages List with Date Separators --}}
                    <template x-for="(msg, index) in messages" :key="msg.id">
                        <div class="space-y-2">
                            {{-- Date Separator --}}
                            <template x-if="index === 0 || messages[index - 1].created_at_date !== msg.created_at_date">
                                <div class="flex justify-center my-3">
                                    <span class="px-3 py-1 rounded-full bg-[#F0E2C7]/90 border border-[#CDB58F] text-[10px] font-bold text-[#8B5E3C] shadow-xs"
                                          x-text="msg.date_label"></span>
                                </div>
                            </template>

                            <div class="flex flex-col" :class="msg.is_me ? 'items-end' : 'items-start'">
                                <div class="flex items-end gap-2 max-w-[85%] sm:max-w-[75%]" :class="msg.is_me ? 'flex-row-reverse' : 'flex-row'">
                                    <img :src="msg.sender_avatar" :alt="msg.sender_name"
                                         class="w-7 h-7 rounded-full object-cover border border-[#CDB58F] shrink-0 mb-1 shadow-xs">

                                    <div class="group relative rounded-2xl px-4 py-2.5 text-xs sm:text-sm leading-relaxed shadow-sm transition-all"
                                         :class="msg.is_me
                                            ? 'bg-gradient-to-br {{ $themeBubbleMe }} text-[#FFFDF8] rounded-br-xs border border-[#d99b26]/30'
                                            : (msg.is_staff
                                                ? 'bg-gradient-to-br from-[#311b47] to-[#472866] text-white rounded-bl-xs border border-[#f3c87b]/40'
                                                : 'bg-[#FFFDF8] text-[#4a1428] rounded-bl-xs border border-[#CDB58F]')">

                                        {{-- Sender Name & Role Badge --}}
                                        <div class="flex items-center gap-1.5 mb-1 text-[10px] font-bold"
                                             :class="msg.is_me ? 'text-[#f3c87b]' : (msg.is_staff ? 'text-[#f3c87b]' : 'text-[#8B5E3C]')">
                                            <span x-text="msg.sender_name + (msg.is_me ? ' (Anda)' : '')"></span>
                                            <template x-if="msg.is_staff">
                                                <span class="px-1.5 py-0.2 rounded bg-[#f3c87b]/20 text-[#f3c87b] border border-[#f3c87b]/30">🛡️ <span x-text="msg.sender_role"></span></span>
                                            </template>
                                        </div>

                                        {{-- Message Body or Inline Edit Mode --}}
                                        <template x-if="editingMessageId === msg.id">
                                            <div class="space-y-2 min-w-[200px]">
                                                <textarea x-model="editingText" rows="2"
                                                          class="w-full rounded-xl bg-white text-[#193027] text-xs p-2 border border-[#CDB58F] focus:ring-[#f3c87b]"></textarea>
                                                <div class="flex justify-end gap-1.5">
                                                    <button type="button" @click="cancelEdit()" class="px-2.5 py-1 rounded-lg bg-white/15 text-white text-[10px] font-semibold">Batal</button>
                                                    <button type="button" @click="saveEdit(msg)" class="px-2.5 py-1 rounded-lg bg-[#f3c87b] text-[#193027] text-[10px] font-bold">Simpan</button>
                                                </div>
                                            </div>
                                        </template>
                                        <template x-if="editingMessageId !== msg.id && msg.message">
                                            <p class="whitespace-pre-line break-words" x-text="msg.message"></p>
                                        </template>

                                        {{-- Edit Button for Own Message --}}
                                        <template x-if="msg.can_edit && editingMessageId !== msg.id">
                                            <button type="button" @click="startEdit(msg)"
                                                    class="opacity-75 group-hover:opacity-100 transition-opacity absolute -left-8 top-2 p-1.5 rounded-lg bg-[#FAF0DC] border border-[#CDB58F] text-[#193027] hover:bg-[#f3c87b] shadow-xs"
                                                    title="Edit Pesan">
                                                <x-lucide-icon name="pencil" size="11" />
                                            </button>
                                        </template>
                                    </div>
                                </div>

                                {{-- Timestamp, Edited Flag & Read Receipt --}}
                                <div class="flex items-center gap-1.5 text-[10px] text-stone-500 mt-1 px-9">
                                    <span x-text="msg.created_at_time"></span>
                                    <template x-if="msg.is_edited">
                                        <span class="italic text-[#8B5E3C]" x-text="'(diedit ' + (msg.edited_at_label || '') + ')'"></span>
                                    </template>
                                    <template x-if="msg.is_me">
                                        <span class="font-bold" :class="msg.is_read ? 'text-emerald-700' : 'text-stone-400'"
                                              x-text="msg.is_read ? '✓✓ Dibaca' : '✓ Terkirim'"></span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Error Banner --}}
                <div x-show="errorMessage" x-cloak class="px-4 py-2.5 bg-rose-50 border-t border-rose-200 text-rose-800 text-xs flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <x-lucide-icon name="alert-circle" size="15" class="text-rose-600 shrink-0" />
                        <span x-text="errorMessage"></span>
                    </div>
                    <button type="button" @click="errorMessage = ''" class="text-rose-600 font-bold hover:underline">Tutup</button>
                </div>

                {{-- Completed OR Active Input Box --}}
                <div class="p-3 sm:p-4 bg-[#FFFDF8] border-t border-[#CDB58F]">
                    <form @submit.prevent="sendMessage()" class="flex items-end gap-2">
                        <textarea x-model="newMessage"
                                  @keydown.enter.prevent="if(!$event.shiftKey) sendMessage(); else newMessage += '\n';"
                                  rows="2"
                                  placeholder="Tulis pesan teks Anda di sini... (Enter untuk kirim, Shift+Enter baris baru)"
                                  class="flex-1 text-xs sm:text-sm rounded-2xl bg-[#FAF0DC]/50 border border-[#CDB58F] focus:border-[#193027] focus:ring-[#193027] resize-none p-2.5 text-[#193027] placeholder-stone-400"></textarea>

                        <button type="submit" :disabled="isSending"
                                class="py-2.5 px-4 sm:px-5 {{ $themeBtnPrimary }} disabled:opacity-60 text-[#f3c87b] text-xs font-bold rounded-xl transition shadow-sm flex items-center gap-1.5 shrink-0">
                            <span x-show="!isSending">Kirim</span>
                            <span x-show="isSending">Mengirim...</span>
                            <x-lucide-icon name="send" size="14" />
                        </button>
                    </form>
                </div>
            </div>

            {{-- Panel Staf: Info Pemilik untuk Konfirmasi Eksternal + Catatan Internal (Strictly Staff Only) --}}
            @if ($isStaff)
                <div class="space-y-4">
                    @if ($ownerUser)
                        <div class="af-warm-card rounded-2xl border p-4 space-y-2 text-xs">
                            <div class="flex items-center gap-2 text-[#193027] font-bold">
                                <x-lucide-icon name="user-check" size="15" class="text-[#8B5E3C]" />
                                <span>Kontak Pemilik Hewan (Khusus Staf)</span>
                            </div>
                            <p class="text-stone-700">
                                Pemilik: <strong>{{ $ownerUser->name }}</strong>
                                @if ($ownerUser->phone)
                                    <br>No. HP/WA: <strong>{{ $ownerUser->phone }}</strong>
                                @endif
                            </p>
                            <p class="text-[11px] text-stone-500">
                                Hubungi pemilik di luar chat (misalnya WhatsApp) apabila membutuhkan konfirmasi tambahan, lalu catat hasilnya di panel Konfirmasi Pemilik Hewan di bawah.
                            </p>
                        </div>
                    @endif

                    <div class="af-warm-card rounded-3xl border border-[#CDB58F] shadow-sm overflow-hidden">
                        <div class="px-5 py-3.5 bg-[#193027] text-white flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <x-lucide-icon name="check-circle-2" size="16" class="text-[#f3c87b]" />
                                <div>
                                    <h3 class="text-sm font-bold font-serif text-[#f3c87b]">Konfirmasi Pemilik Hewan</h3>
                                    <p class="text-[10px] text-emerald-100/80">Pencatatan resmi hasil hubungi pemilik (khusus staf).</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 space-y-3 text-xs bg-[#FFFDF8]">
                            @php
                                $ownerConfStatus = $conversation->owner_confirmation_status ?? \App\Models\Conversation::OWNER_CONFIRMATION_NOT_CONTACTED;
                                $ownerConfBadge = match ($ownerConfStatus) {
                                    \App\Models\Conversation::OWNER_CONFIRMATION_CONFIRMED => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                    \App\Models\Conversation::OWNER_CONFIRMATION_WAITING => 'bg-amber-100 text-amber-800 border-amber-300',
                                    \App\Models\Conversation::OWNER_CONFIRMATION_UNREACHABLE => 'bg-rose-100 text-rose-800 border-rose-300',
                                    default => 'bg-stone-100 text-stone-700 border-stone-300',
                                };
                            @endphp

                            <div class="p-3 rounded-2xl bg-[#FAF0DC] border border-[#CDB58F] space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold text-[#193027]">Status Saat Ini</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $ownerConfBadge }}">
                                        {{ $conversation->owner_confirmation_status_label }}
                                    </span>
                                </div>
                                @if ($conversation->owner_confirmation_channel)
                                    <p class="text-[11px] text-stone-700">Media: <strong>{{ $conversation->owner_confirmation_channel }}</strong></p>
                                @endif
                                @if ($conversation->ownerConfirmedBy)
                                    <p class="text-[11px] text-stone-700">
                                        Petugas: <strong>{{ $conversation->ownerConfirmedBy->name }}</strong>
                                        @if ($conversation->owner_confirmed_at)
                                            ({{ $conversation->owner_confirmed_at->translatedFormat('d M Y, H:i') }})
                                        @endif
                                    </p>
                                @endif
                                @if ($conversation->owner_confirmation_summary)
                                    <p class="text-[11px] text-stone-800 bg-white/80 rounded-xl p-2 border border-[#CDB58F]/60">
                                        {{ $conversation->owner_confirmation_summary }}
                                    </p>
                                @endif
                            </div>

                            <form method="POST" action="{{ route('conversations.owner-confirmation.update', $conversation) }}" class="space-y-2.5">
                                @csrf
                                @method('PATCH')
                                <div>
                                    <label class="block text-[11px] font-bold text-[#193027] mb-1">Status Konfirmasi</label>
                                    <select name="owner_confirmation_status" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                                        @foreach (\App\Models\Conversation::OWNER_CONFIRMATION_STATUSES as $key => $label)
                                            <option value="{{ $key }}" @selected($ownerConfStatus === $key)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#193027] mb-1">Media Komunikasi</label>
                                    <select name="owner_confirmation_channel" class="w-full rounded-xl bg-white border-[#CDB58F] text-xs">
                                        <option value="">-- Pilih Media --</option>
                                        @foreach (\App\Models\Conversation::OWNER_CONFIRMATION_CHANNELS as $channel)
                                            <option value="{{ $channel }}" @selected($conversation->owner_confirmation_channel === $channel)>{{ $channel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#193027] mb-1">Ringkasan Jawaban Pemilik</label>
                                    <textarea name="owner_confirmation_summary" rows="2"
                                              placeholder="Contoh: Pemilik mengonfirmasi hewan sudah vaksin lengkap & siap adopsi..."
                                              class="w-full rounded-xl bg-white border-[#CDB58F] text-xs p-2">{{ old('owner_confirmation_summary', $conversation->owner_confirmation_summary) }}</textarea>
                                </div>
                                <button type="submit"
                                        class="w-full py-2 px-3 rounded-xl bg-[#193027] text-[#f3c87b] hover:bg-[#11221b] text-xs font-bold transition shadow-sm">
                                    Simpan Status Konfirmasi Pemilik
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        function animalChatRoom(cfg) {
            return {
                messages: cfg.messages || [],
                status: cfg.status,
                statusLabel: cfg.statusLabel,
                newMessage: '',
                isSending: false,
                errorMessage: '',
                editingMessageId: null,
                editingText: '',
                pollTimer: null,

                init() {
                    this.scrollToBottom();
                    if (cfg.pollUrl) {
                        this.pollTimer = setInterval(() => this.pollUpdates(), cfg.pollingMs || 4000);
                    }
                },

                scrollToBottom() {
                    this.$nextTick(() => {
                        const el = document.getElementById('messages-container');
                        if (el) el.scrollTop = el.scrollHeight;
                    });
                },

                async sendMessage() {
                    const text = this.newMessage.trim();
                    if (!text) return;

                    this.isSending = true;
                    this.errorMessage = '';

                    try {
                        const res = await fetch(cfg.sendUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': cfg.csrfToken,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                message: text,
                                pending_announcement_id: cfg.pendingAnnouncementId ?? null
                            })
                        });

                        const data = await res.json();
                        if (!res.ok) {
                            this.errorMessage = data.message || 'Gagal mengirim pesan. Silakan coba lagi.';
                            return;
                        }

                        if (data.redirect_url) {
                            window.location.href = data.redirect_url;
                            return;
                        }

                        this.messages.push(data.message);
                        if (data.conversation_status) {
                            this.status = data.conversation_status;
                            this.statusLabel = data.conversation_status_label;
                        }
                        this.newMessage = '';
                        this.scrollToBottom();
                    } catch (err) {
                        this.errorMessage = 'Koneksi terganggu. Gagal mengirim pesan, silakan coba kembali.';
                    } finally {
                        this.isSending = false;
                    }
                },

                startEdit(msg) {
                    this.editingMessageId = msg.id;
                    this.editingText = msg.message || '';
                },

                cancelEdit() {
                    this.editingMessageId = null;
                    this.editingText = '';
                },

                async saveEdit(msg) {
                    const trimmed = this.editingText.trim();
                    if (!trimmed) return;

                    try {
                        const res = await fetch(`${cfg.editUrlBase}/${msg.id}`, {
                            method: 'PATCH',
                            headers: {
                                'X-CSRF-TOKEN': cfg.csrfToken,
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ message: trimmed })
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.errorMessage = data.message || 'Gagal memperbarui pesan.';
                            return;
                        }
                        const idx = this.messages.findIndex(m => m.id === msg.id);
                        if (idx !== -1) this.messages[idx] = data.message;
                        this.cancelEdit();
                    } catch (e) {
                        this.errorMessage = 'Gagal memperbarui pesan.';
                    }
                },

                async pollUpdates() {
                    try {
                        const res = await fetch(cfg.pollUrl, {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();

                        const prevCount = this.messages.length;
                        if (Array.isArray(data.messages)) {
                            this.messages = data.messages;
                            if (data.messages.length > prevCount) {
                                this.scrollToBottom();
                            }
                        }
                        if (data.status) {
                            this.status = data.status;
                            this.statusLabel = data.status_label;
                        }
                    } catch (e) {
                        // Silent fail on transient background poll
                    }
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
