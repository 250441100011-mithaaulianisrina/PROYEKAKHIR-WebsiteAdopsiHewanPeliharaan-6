<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\ChatSetting;
use App\Models\Conversation;
use App\Models\ConversationInternalNote;
use App\Models\ConversationRead;
use App\Models\Message;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ConversationController extends Controller
{
    /**
     * Member: Langsung redirect ke satu-satunya percakapan milik Member,
     * atau tampilkan draft ruang chat sementara jika baru membuka Tanya Lebih Lanjut / Chat Langsung.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        $conv = Conversation::with([
            'announcement.animal.photos',
            'announcement.animal.animalType.animalCategory',
            'member',
            'messages' => fn ($q) => $q->latest()->limit(1),
        ])->where('member_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->first();

        if ($conv) {
            return redirect()->route('conversations.show', $conv);
        }

        $pendingContext = session('consult_announcement_context');
        $pendingGeneral = session('consult_general_context');

        if ($pendingContext && !empty($pendingContext['announcement_id'])) {
            $pendingAnnouncement = AdoptionAnnouncement::with([
                'animal.photos',
                'animal.animalType.animalCategory',
                'animal.user',
            ])->find($pendingContext['announcement_id']);

            if ($pendingAnnouncement) {
                $draftConversation = new Conversation([
                    'member_id' => $user->id,
                    'is_active' => true,
                    'is_general' => false,
                    'status' => Conversation::STATUS_NEW_QUESTION,
                ]);
                $draftConversation->setRelation('member', $user);
                $draftConversation->setRelation('messages', collect());

                return view('conversations.show', [
                    'conversation' => $draftConversation,
                    'isStaff' => false,
                    'chatSetting' => ChatSetting::current(),
                    'backRoute' => route('public.announcements.show', $pendingAnnouncement->slug),
                    'pendingAnnouncement' => $pendingAnnouncement,
                    'isDraft' => true,
                ]);
            }
        }

        if ($pendingGeneral) {
            $draftConversation = new Conversation([
                'member_id' => $user->id,
                'is_active' => true,
                'is_general' => true,
                'status' => Conversation::STATUS_NEW_QUESTION,
            ]);
            $draftConversation->setRelation('member', $user);
            $draftConversation->setRelation('messages', collect());

            return view('conversations.show', [
                'conversation' => $draftConversation,
                'isStaff' => false,
                'chatSetting' => ChatSetting::current(),
                'backRoute' => route('conversations.index'),
                'pendingAnnouncement' => null,
                'isDraft' => true,
            ]);
        }

        $totalUnread = 0;

        return view('conversations.index', compact('totalUnread'));
    }

    public function indexForUser(Request $request, User $user): View|RedirectResponse
    {
        $this->ensureOwnUser($request, $user);

        return $this->index($request);
    }

    /**
     * Petugas: Inbox konsultasi Chat Internal
     */
    public function petugasIndex(Request $request): View
    {
        Gate::authorize('manageStaffTools', Conversation::class);

        $search = trim((string) $request->query('q', ''));
        $user = $request->user();

        $query = Conversation::with([
            'announcement.animal.photos',
            'announcement.animal.animalType.animalCategory',
            'member',
            'messages.sender.roles',
        ]);

        // Hanya filter berdasarkan nama Member
        if ($search !== '') {
            $query->whereHas('member', fn ($uq) => $uq->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        $conversations = $query
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('petugas.conversations.index', compact('conversations', 'search'));
    }

    /**
     * Super Admin: Pengawasan seluruh konsultasi & konfigurasi fitur Chat Internal
     */
    public function superAdminIndex(Request $request): View
    {
        Gate::authorize('manageConfig', Conversation::class);

        $search = trim((string) $request->query('q', ''));

        $query = Conversation::with([
            'announcement.animal.photos',
            'announcement.animal.animalType.animalCategory',
            'member',
            'latestMessage.sender.roles',
            'messages.sender.roles',
        ])->withCount(['messages']);

        // Hanya filter berdasarkan nama Member
        if ($search !== '') {
            $query->whereHas('member', fn ($uq) => $uq->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }

        $conversations = $query
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total_conversations' => Conversation::count(),
            'total_messages' => Message::count(),
        ];

        $chatSetting = ChatSetting::current();

        return view('super-admin.conversations.index', compact(
            'conversations',
            'stats',
            'chatSetting',
            'search'
        ));
    }

    /**
     * Super Admin: Memperbarui konfigurasi fitur Chat Internal
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        Gate::authorize('manageConfig', Conversation::class);

        $validated = $request->validate([
            'is_enabled' => ['nullable', 'boolean'],
            'polling_interval_seconds' => ['required', 'integer', 'min:2', 'max:30'],
            'welcome_banner_text' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:300'],
        ], [
            'polling_interval_seconds.required' => 'Interval pembaruan chat wajib diisi.',
            'polling_interval_seconds.integer' => 'Interval pembaruan chat harus berupa angka.',
            'polling_interval_seconds.min' => 'Interval pembaruan chat minimal 2 detik.',
            'polling_interval_seconds.max' => 'Interval pembaruan chat maksimal 30 detik.',
            'welcome_banner_text.max' => 'Teks sambutan maksimal 300 karakter.',
        ]);

        $setting = ChatSetting::current();
        $newEnabled = $request->boolean('is_enabled');
        $newInterval = (int) $validated['polling_interval_seconds'];
        $newBanner = $validated['welcome_banner_text'] ?? $setting->welcome_banner_text;

        if (!$this->hasFormChanges([
            [$setting->is_enabled, $newEnabled, 'bool'],
            [$setting->polling_interval_seconds, $newInterval],
            [$setting->welcome_banner_text, $newBanner],
        ])) {
            return $this->noChangesRedirect();
        }

        $setting->update([
            'is_enabled' => $newEnabled,
            'allow_attachments' => false,
            'polling_interval_seconds' => $newInterval,
            'welcome_banner_text' => $newBanner,
        ]);

        ActivityLog::record(
            'chat_settings_updated',
            'Memperbarui konfigurasi fitur Chat Internal AnimalFriends',
            $setting
        );

        return back()->with('success', 'Konfigurasi Chat Internal berhasil diperbarui.');
    }

    /**
     * Memulai atau membuka konsultasi dari halaman detail pengumuman hewan.
     * Prinsip satu percakapan per Member: setiap Member hanya memiliki satu ruang chat
     * aktif dengan Tim AnimalFriends, terlepas dari hewan mana yang ditanyakan.
     */
    public function consultByAnnouncement(Request $request, string $slug): RedirectResponse
    {
        $user = $request->user();
        $announcement = AdoptionAnnouncement::with('animal')
            ->where('slug', $slug)
            ->firstOrFail();

        if ($user->hasRole('Super Admin')) {
            return redirect()
                ->route('super-admin.conversations.index')
                ->with('info', 'Super Admin memantau dan menangani konsultasi melalui panel Manajemen Chat Internal.');
        }

        if ($user->hasRole('Petugas')) {
            return redirect()
                ->route('petugas.conversations.index')
                ->with('info', 'Petugas menangani konsultasi Member melalui inbox Chat Internal.');
        }

        if ($announcement->animal && $announcement->animal->user_id === $user->id) {
            return redirect()
                ->route('public.announcements.show', $announcement->slug)
                ->with('error', 'Anda tidak dapat membuka konsultasi untuk pengumuman hewan milik Anda sendiri.');
        }

        $chatSetting = ChatSetting::current();

        // Prinsip satu percakapan per Member: cari percakapan yang sudah ada (urut dari yang paling lama)
        $existing = Conversation::where('member_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->first();

        if (!$existing && !$chatSetting->is_enabled) {
            return redirect()
                ->route('public.announcements.show', $announcement->slug)
                ->with('error', 'Fitur Chat Internal sedang dinonaktifkan sementara oleh Super Admin.');
        }

        // Konteks hewan bersifat sementara di session sampai Member benar-benar mengirim pesan.
        // Jangan membuat atau menimpa adoption_announcement_id di database sebelum pesan dikirim.
        session()->flash('consult_announcement_context', [
            'announcement_id' => $announcement->id,
            'animal_name'     => $announcement->animal?->name ?? $announcement->title,
            'slug'            => $announcement->slug,
        ]);

        if ($existing) {
            return redirect()->route('conversations.show', $existing);
        }

        return redirect()->route('conversations.index');
    }

    /**
     * Memulai atau membuka percakapan langsung dengan Tim AnimalFriends
     * tanpa konteks pengumuman tertentu (dari tombol "Chat dengan Tim AnimalFriends").
     */
    public function startDirectChat(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole('Super Admin')) {
            return redirect()->route('super-admin.conversations.index')
                ->with('info', 'Super Admin memantau dan menangani konsultasi melalui panel Manajemen Chat Internal.');
        }

        if ($user->hasRole('Petugas')) {
            return redirect()->route('petugas.conversations.index')
                ->with('info', 'Petugas menangani konsultasi Member melalui inbox Chat Internal.');
        }

        $chatSetting = ChatSetting::current();

        // Cari percakapan yang sudah ada untuk member ini (satu percakapan per member)
        $existing = Conversation::where('member_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->first();

        if (!$existing) {
            if (!$chatSetting->is_enabled) {
                return redirect()->route('conversations.index')
                    ->with('error', 'Fitur Chat Internal sedang dinonaktifkan sementara oleh Super Admin.');
            }

            session()->flash('consult_general_context', true);

            return redirect()->route('conversations.index');
        }

        return redirect()->route('conversations.show', $existing);
    }

    /**
     * Memulai atau membuka konsultasi dari konteks permohonan adopsi (kompatibilitas halaman pengajuan)
     */
    public function start(AdoptionApplication $application): RedirectResponse
    {
        $user = auth()->user();
        $application->loadMissing('announcement.animal');

        $announcement = $application->announcement;
        if (!$announcement) {
            abort(404, 'Data pengumuman adopsi tidak ditemukan.');
        }

        $memberId = $application->applicant_id;
        if ($user->id !== $memberId && !$user->hasAnyRole(['Super Admin', 'Petugas'])) {
            abort(403, 'Anda tidak berhak membuka konsultasi ini.');
        }

        $chatSetting = ChatSetting::current();
        $existing = Conversation::where('member_id', $memberId)
            ->orderBy('created_at', 'asc')
            ->first();

        if (!$existing && !$chatSetting->is_enabled && !$user->hasRole('Super Admin')) {
            return back()->with('error', 'Fitur Chat Internal sedang dinonaktifkan sementara oleh Super Admin.');
        }

        if (!$existing) {
            $conversation = Conversation::create([
                'member_id' => $memberId,
                'adoption_announcement_id' => $announcement->id,
                'adoption_application_id' => $application->id,
                'last_message_at' => now(),
                'is_active' => true,
                'is_general' => false,
                'status' => Conversation::STATUS_NEW_QUESTION,
            ]);
        } else {
            $conversation = $existing;
            $updates = [];
            if (!$conversation->adoption_announcement_id) {
                $updates['adoption_announcement_id'] = $announcement->id;
            }
            if (!$conversation->adoption_application_id) {
                $updates['adoption_application_id'] = $application->id;
            }
            if (!empty($updates)) {
                $conversation->update($updates);
            }
        }

        return redirect()->route('conversations.show', $conversation);
    }

    /**
     * Menampilkan ruang obrolan konsultasi
     */
    public function show(string|int $conversation): View|RedirectResponse
    {
        $user = auth()->user();
        $backRoute = match (true) {
            $user->hasRole('Super Admin') => route('super-admin.conversations.index'),
            $user->hasRole('Petugas') => route('petugas.conversations.index'),
            default => route('conversations.index'),
        };

        $conversation = Conversation::find($conversation);
        if (!$conversation) {
            return redirect($backRoute)
                ->with('error', 'Ruang percakapan tidak ditemukan atau sudah tidak tersedia.');
        }

        Gate::authorize('view', $conversation);

        $isStaff = $user->hasAnyRole(['Super Admin', 'Petugas']);

        $relations = [
            'announcement.animal.photos',
            'announcement.animal.animalType.animalCategory',
            'announcement.animal.user',
            'application.handover',
            'member',
            'messages.sender.roles',
        ];

        if ($isStaff) {
            $relations[] = 'ownerConfirmedBy';
        }

        $conversation->load($relations);

        $this->markConversationAsRead($conversation, $user);

        $chatSetting = ChatSetting::current();

        $pendingAnnouncement = null;
        if (!$isStaff) {
            $pendingContext = session('consult_announcement_context');
            if ($pendingContext && !empty($pendingContext['announcement_id'])) {
                $pendingAnnouncement = AdoptionAnnouncement::with([
                    'animal.photos',
                    'animal.animalType.animalCategory',
                    'animal.user',
                ])->find($pendingContext['announcement_id']);
            }
        }

        $isDraft = false;

        return view('conversations.show', compact(
            'conversation',
            'isStaff',
            'chatSetting',
            'backRoute',
            'pendingAnnouncement',
            'isDraft'
        ));
    }

    /**
     * Polling pesan & status terbaru (JSON)
     */
    public function poll(Request $request, Conversation $conversation): JsonResponse
    {
        Gate::authorize('view', $conversation);

        $user = $request->user();
        $isStaff = $user->hasAnyRole(['Super Admin', 'Petugas']);

        $this->markConversationAsRead($conversation, $user);

        $conversation->load(['messages.sender.roles']);

        $messages = $conversation->messages->map(fn (Message $m) => $this->formatMessage($m, $user, $conversation));

        $payload = [
            'status' => $conversation->status,
            'status_label' => $conversation->status_label,
            'is_active' => (bool) $conversation->is_active,
            'messages' => $messages,
        ];

        return response()->json($payload);
    }

    /**
     * Mengirim pesan pertama sekaligus membuat ruang percakapan utama Member di database
     * (dipanggil dari mode draft ketika Member belum pernah memiliki percakapan sebelumnya).
     */
    public function sendFirstMessage(Request $request): JsonResponse|RedirectResponse
    {
        $chatSetting = ChatSetting::current();
        $user = $request->user();

        if (!$chatSetting->is_enabled && !$user->hasRole('Super Admin')) {
            return $this->errorResponse($request, 'Fitur Chat Internal sedang dinonaktifkan sementara.', 403);
        }

        if ($user->hasAnyRole(['Super Admin', 'Petugas'])) {
            return $this->errorResponse($request, 'Hanya Member yang dapat memulai percakapan baru.', 403);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
            'pending_announcement_id' => ['nullable', 'integer', 'exists:adoption_announcements,id'],
        ], [
            'message.required' => 'Silakan tulis pesan Anda terlebih dahulu.',
        ]);

        $text = trim($validated['message']);
        if ($text === '') {
            return $this->errorResponse($request, 'Pesan tidak boleh kosong.', 422);
        }

        $pendingAnn = null;
        if (!empty($validated['pending_announcement_id'])) {
            $candidate = AdoptionAnnouncement::with('animal')->find((int) $validated['pending_announcement_id']);
            if ($candidate && (!$candidate->animal || $candidate->animal->user_id !== $user->id)) {
                $pendingAnn = $candidate;
            }
        }

        [$conversation, $message] = DB::transaction(function () use ($user, $text, $pendingAnn) {
            $conv = Conversation::where('member_id', $user->id)
                ->orderBy('created_at', 'asc')
                ->first();

            $linkedApplication = $pendingAnn
                ? AdoptionApplication::where('adoption_announcement_id', $pendingAnn->id)
                    ->where('applicant_id', $user->id)
                    ->latest()
                    ->first()
                : null;

            if (!$conv) {
                $conv = Conversation::create([
                    'member_id' => $user->id,
                    'adoption_announcement_id' => $pendingAnn?->id,
                    'adoption_application_id' => $linkedApplication?->id,
                    'last_message_at' => now(),
                    'last_message_by' => $user->id,
                    'is_active' => true,
                    'is_general' => $pendingAnn === null,
                    'status' => Conversation::STATUS_NEW_QUESTION,
                ]);
            } elseif ($pendingAnn) {
                $updates = [
                    'adoption_announcement_id' => $pendingAnn->id,
                    'is_general' => false,
                ];
                if ($linkedApplication && !$conv->adoption_application_id) {
                    $updates['adoption_application_id'] = $linkedApplication->id;
                }
                $conv->update($updates);
            }

            $msg = Message::create([
                'conversation_id' => $conv->id,
                'sender_id' => $user->id,
                'message' => $text,
            ]);

            $conv->update([
                'last_message_at' => now(),
                'last_message_by' => $user->id,
            ]);

            ConversationRead::updateOrCreate(
                ['conversation_id' => $conv->id, 'user_id' => $user->id],
                ['last_read_at' => now()]
            );

            return [$conv, $msg];
        });

        $message->load(['sender.roles', 'conversation.announcement.animal', 'conversation.application.announcement.animal']);
        $this->dispatchNewMessageNotifications($message, $user, $conversation, false);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'redirect_url' => route('conversations.show', $conversation),
                'message' => $this->formatMessage($message, $user, $conversation),
                'conversation_status' => $conversation->status,
                'conversation_status_label' => $conversation->status_label,
            ]);
        }

        return redirect()->route('conversations.show', $conversation);
    }

    /**
     * Mengirim pesan teks dalam konsultasi (tanpa upload file/foto manual)
     */
    public function sendMessage(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        $chatSetting = ChatSetting::current();
        $user = $request->user();

        if (!$chatSetting->is_enabled && !$user->hasRole('Super Admin')) {
            return $this->errorResponse($request, 'Fitur Chat Internal sedang dinonaktifkan sementara.', 403);
        }

        if ($conversation->status === Conversation::STATUS_COMPLETED || !$conversation->is_active) {
            return $this->errorResponse($request, 'Konsultasi ini telah ditandai selesai. Tidak dapat mengirim pesan baru.', 422);
        }

        Gate::authorize('sendMessage', $conversation);

        $validated = $request->validate([
            'message' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
            'pending_announcement_id' => ['nullable', 'integer', 'exists:adoption_announcements,id'],
        ], [
            'message.required' => 'Silakan tulis pesan Anda terlebih dahulu.',
        ]);

        $text = trim($validated['message']);
        if ($text === '') {
            return $this->errorResponse($request, 'Pesan tidak boleh kosong.', 422);
        }

        $isStaffSender = $user->hasAnyRole(['Super Admin', 'Petugas']);

        $pendingAnn = null;
        if (!$isStaffSender && !empty($validated['pending_announcement_id'])) {
            $candidate = AdoptionAnnouncement::with('animal')->find((int) $validated['pending_announcement_id']);
            if ($candidate && (!$candidate->animal || $candidate->animal->user_id !== $user->id)) {
                $pendingAnn = $candidate;
            }
        }

        $message = DB::transaction(function () use ($conversation, $user, $text, $isStaffSender, $pendingAnn) {
            $msg = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id' => $user->id,
                'message' => $text,
            ]);

            if ($isStaffSender) {
                $nextStatus = in_array($conversation->status, [
                    Conversation::STATUS_NEW_QUESTION,
                    Conversation::STATUS_WAITING_RESPONSE,
                    Conversation::STATUS_WAITING_OWNER,
                    Conversation::STATUS_WAITING_MEMBER,
                ], true)
                    ? Conversation::STATUS_IN_PROGRESS
                    : $conversation->status;
            } else {
                $hasStaffReply = $conversation->messages()
                    ->whereHas('sender.roles', fn ($q) => $q->whereIn('name', ['Super Admin', 'Petugas']))
                    ->exists();
                $nextStatus = $hasStaffReply
                    ? Conversation::STATUS_IN_PROGRESS
                    : Conversation::STATUS_NEW_QUESTION;
            }

            $convUpdates = [
                'last_message_at' => now(),
                'last_message_by' => $user->id,
                'status' => $nextStatus,
            ];

            if ($pendingAnn) {
                $convUpdates['adoption_announcement_id'] = $pendingAnn->id;
                $convUpdates['is_general'] = false;

                $linkedApplication = AdoptionApplication::where('adoption_announcement_id', $pendingAnn->id)
                    ->where('applicant_id', $user->id)
                    ->latest()
                    ->first();
                if ($linkedApplication && !$conversation->adoption_application_id) {
                    $convUpdates['adoption_application_id'] = $linkedApplication->id;
                }
            }

            $conversation->update($convUpdates);

            ConversationRead::updateOrCreate(
                ['conversation_id' => $conversation->id, 'user_id' => $user->id],
                ['last_read_at' => now()]
            );

            return $msg;
        });

        $message->load(['sender.roles', 'conversation.announcement.animal', 'conversation.application.announcement.animal']);
        $this->dispatchNewMessageNotifications($message, $user, $conversation, $isStaffSender);

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $this->formatMessage($message, $user, $conversation),
                'conversation_status' => $conversation->status,
                'conversation_status_label' => $conversation->status_label,
            ]);
        }

        return redirect()->route('conversations.show', $conversation);
    }

    private function dispatchNewMessageNotifications(Message $message, User $sender, Conversation $conversation, bool $isStaffSender): void
    {
        if ($isStaffSender) {
            $recipients = collect([$conversation->member])->filter();
        } else {
            $recipients = User::role(['Petugas', 'Super Admin'])
                ->get()
                ->reject(fn (User $u) => $u->id === $sender->id);
        }

        foreach ($recipients as $recipient) {
            try {
                $recipient->notify(new NewMessageNotification($message));
            } catch (\Throwable $e) {
                // Jangan menggagalkan pengiriman pesan jika notifikasi gagal
            }
        }
    }

    /**
     * Mengedit pesan teks milik sendiri dengan penanda edited_at
     */
    public function editMessage(Request $request, Conversation $conversation, Message $message): JsonResponse|RedirectResponse
    {
        if ($message->conversation_id !== $conversation->id) {
            abort(404);
        }

        Gate::authorize('editMessage', [$conversation, $message]);

        $validated = $request->validate([
            'message' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
        ], [
            'message.required' => 'Isi pesan wajib diisi.',
            'message.max' => 'Pesan maksimal 2000 karakter.',
        ]);

        $newText = trim($validated['message']);
        if (!$this->hasFormChanges([[$message->message, $newText]])) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'info',
                    'message' => self::NO_CHANGES_MESSAGE,
                ]);
            }

            return $this->noChangesRedirect();
        }

        $message->update([
            'message' => $newText,
            'edited_at' => now(),
        ]);

        $message->load('sender.roles');

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $this->formatMessage($message, $request->user(), $conversation),
            ]);
        }

        return redirect()->route('conversations.show', $conversation)->with('success', 'Pesan berhasil diperbarui.');
    }

    /**
     * Petugas & Super Admin: Menghapus konsultasi beserta riwayat pesan dan notifikasi terkait
     */
    public function destroy(Request $request, Conversation $conversation): RedirectResponse
    {
        Gate::authorize('delete', $conversation);

        $convId = $conversation->id;

        DB::transaction(function () use ($conversation, $convId) {
            // Bersihkan notifikasi NewMessageNotification yang merujuk ke percakapan ini agar tidak yatim
            DB::table('notifications')
                ->where('type', NewMessageNotification::class)
                ->where('data->conversation_id', $convId)
                ->delete();

            $conversation->reads()->delete();
            $conversation->internalNotes()->delete();
            $conversation->messages()->forceDelete();
            $conversation->delete();
        });

        ActivityLog::record(
            'conversation_deleted',
            "Menghapus konsultasi #{$convId}"
        );

        return back()->with('success', 'Konsultasi berhasil dihapus beserta riwayat pesannya.');
    }

    /**
     * Petugas & Super Admin: Mengubah status konsultasi
     */
    public function updateStatus(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        Gate::authorize('updateStatus', $conversation);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Conversation::STATUSES))],
        ]);

        $newStatus = $validated['status'];
        if ($conversation->status === $newStatus) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'info',
                    'message' => self::NO_CHANGES_MESSAGE,
                    'conversation_status' => $conversation->status,
                    'conversation_status_label' => $conversation->status_label,
                ]);
            }

            return $this->noChangesRedirect();
        }

        $conversation->update([
            'status' => $newStatus,
            'is_active' => $newStatus !== Conversation::STATUS_COMPLETED,
        ]);

        ActivityLog::record(
            'conversation_status_updated',
            "Mengubah status konsultasi #{$conversation->id} menjadi '{$conversation->status_label}'",
            $conversation
        );

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'conversation_status' => $conversation->status,
                'conversation_status_label' => $conversation->status_label,
            ]);
        }

        return back()->with('success', "Status konsultasi diperbarui menjadi '{$conversation->status_label}'.");
    }

    /**
     * Petugas & Super Admin: Mencatat hasil konfirmasi pemilik hewan secara eksplisit (terpisah dari catatan internal)
     */
    public function updateOwnerConfirmation(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        Gate::authorize('manageInternalNotes', $conversation);

        $validated = $request->validate([
            'owner_confirmation_status' => ['required', Rule::in(array_keys(Conversation::OWNER_CONFIRMATION_STATUSES))],
            'owner_confirmation_channel' => ['nullable', 'string', Rule::in(Conversation::OWNER_CONFIRMATION_CHANNELS)],
            'owner_confirmation_summary' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:1000'],
        ], [
            'owner_confirmation_status.required' => 'Silakan pilih status konfirmasi pemilik terlebih dahulu.',
            'owner_confirmation_status.in' => 'Status konfirmasi pemilik tidak valid.',
            'owner_confirmation_channel.in' => 'Media komunikasi yang dipilih tidak valid.',
            'owner_confirmation_summary.max' => 'Ringkasan hasil konfirmasi maksimal 1000 karakter.',
        ]);

        $status = $validated['owner_confirmation_status'];
        if ($status === Conversation::OWNER_CONFIRMATION_CONFIRMED) {
            if (empty($validated['owner_confirmation_channel']) || trim((string) ($validated['owner_confirmation_summary'] ?? '')) === '') {
                return $this->errorResponse(
                    $request,
                    'Media komunikasi dan ringkasan hasil konfirmasi wajib diisi saat menandai pemilik sudah dikonfirmasi.',
                    422
                );
            }
        }

        $user = $request->user();
        $isNotContacted = $status === Conversation::OWNER_CONFIRMATION_NOT_CONTACTED;
        $newChannel = $isNotContacted ? null : ($validated['owner_confirmation_channel'] ?? $conversation->owner_confirmation_channel);
        $newSummary = $isNotContacted ? null : (isset($validated['owner_confirmation_summary']) ? trim($validated['owner_confirmation_summary']) : $conversation->owner_confirmation_summary);

        if (!$this->hasFormChanges([
            [$conversation->owner_confirmation_status, $status],
            [$conversation->owner_confirmation_channel, $newChannel],
            [$conversation->owner_confirmation_summary, $newSummary],
        ])) {
            if ($request->wantsJson()) {
                return response()->json([
                    'status' => 'info',
                    'message' => self::NO_CHANGES_MESSAGE,
                ]);
            }

            return $this->noChangesRedirect();
        }

        $conversation->update([
            'owner_confirmation_status' => $status,
            'owner_confirmation_channel' => $isNotContacted ? null : ($validated['owner_confirmation_channel'] ?? $conversation->owner_confirmation_channel),
            'owner_confirmation_summary' => $isNotContacted ? null : (isset($validated['owner_confirmation_summary']) ? trim($validated['owner_confirmation_summary']) : $conversation->owner_confirmation_summary),
            'owner_confirmed_by' => $isNotContacted ? null : $user->id,
            'owner_confirmed_at' => $isNotContacted ? null : now(),
        ]);

        $conversation->load('ownerConfirmedBy');

        ActivityLog::record(
            'conversation_owner_confirmation_updated',
            "Memperbarui status konfirmasi pemilik konsultasi #{$conversation->id} menjadi '{$conversation->owner_confirmation_status_label}'",
            $conversation
        );

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'owner_confirmation' => [
                    'status' => $conversation->owner_confirmation_status,
                    'status_label' => $conversation->owner_confirmation_status_label,
                    'channel' => $conversation->owner_confirmation_channel,
                    'summary' => $conversation->owner_confirmation_summary,
                    'confirmed_by' => $conversation->ownerConfirmedBy?->name,
                    'confirmed_at' => $conversation->owner_confirmed_at?->translatedFormat('d M Y, H:i'),
                ],
            ]);
        }

        return back()->with('success', 'Status konfirmasi pemilik berhasil diperbarui.');
    }

    /**
     * Petugas & Super Admin: Menambahkan catatan internal & hasil konfirmasi pemilik (tersembunyi dari Member)
     */
    public function storeInternalNote(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        Gate::authorize('manageInternalNotes', $conversation);

        $validated = $request->validate([
            'note' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
        ], [
            'note.required' => 'Catatan internal wajib diisi.',
            'note.max' => 'Catatan internal maksimal 2000 karakter.',
        ]);

        $note = ConversationInternalNote::create([
            'conversation_id' => $conversation->id,
            'author_id' => $request->user()->id,
            'note' => trim($validated['note']),
        ]);

        $note->load('author.roles');

        ActivityLog::record(
            'conversation_internal_note_added',
            "Menambahkan catatan internal pada konsultasi #{$conversation->id}",
            $conversation
        );

        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'note' => [
                    'id' => $note->id,
                    'note' => $note->note,
                    'author_name' => $note->author->name,
                    'author_role' => $note->author->getRoleNames()->first() ?? 'Petugas',
                    'created_at' => $note->created_at->translatedFormat('d M Y, H:i'),
                ],
            ]);
        }

        return back()->with('success', 'Catatan internal berhasil disimpan.');
    }

    /**
     * Mengambil jumlah pesan chat yang belum dibaca untuk badge navigasi
     */
    public function unreadCount(Request $request): JsonResponse
    {
        return response()->json([
            'unread_count' => $this->countTotalUnreadForUser($request->user()),
        ]);
    }

    private function applyConversationFilters($query, string $search, string $statusFilter): void
    {
        if ($statusFilter !== '' && $statusFilter !== 'all' && array_key_exists($statusFilter, Conversation::STATUSES)) {
            $query->where('status', $statusFilter);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->whereHas('member', fn ($uq) => $uq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('announcement.animal', fn ($aq) => $aq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('messages', fn ($mq) => $mq->where('message', 'like', "%{$search}%"));
            });
        }
    }

    private function markConversationAsRead(Conversation $conversation, User $user): void
    {
        ConversationRead::updateOrCreate(
            ['conversation_id' => $conversation->id, 'user_id' => $user->id],
            ['last_read_at' => now()]
        );

        $isStaff = $user->hasAnyRole(['Super Admin', 'Petugas']);

        if ($isStaff) {
            // Tandai pesan dari Member sebagai terbaca
            Message::where('conversation_id', $conversation->id)
                ->where('sender_id', $conversation->member_id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        } elseif ($user->id === $conversation->member_id) {
            // Tandai balasan dari Petugas/Super Admin sebagai terbaca
            Message::where('conversation_id', $conversation->id)
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        // Tandai notifikasi pesan baru untuk percakapan ini sebagai terbaca
        $user->unreadNotifications()
            ->where('type', NewMessageNotification::class)
            ->get()
            ->filter(fn ($n) => (int) ($n->data['conversation_id'] ?? 0) === (int) $conversation->id)
            ->each->markAsRead();
    }

    private function countTotalUnreadForUser(User $user): int
    {
        $convQuery = Conversation::query();
        if (!$user->hasAnyRole(['Super Admin', 'Petugas'])) {
            $convQuery->where('member_id', $user->id);
        }

        $conversations = $convQuery->get(['id']);
        $total = 0;
        foreach ($conversations as $conv) {
            $total += $conv->unreadCountFor($user);
        }

        return $total;
    }

    private function formatMessage(Message $message, User $viewer, Conversation $conversation): array
    {
        $sender = $message->sender;
        $role = $sender?->getRoleNames()->first() ?? 'Member';

        return [
            'id' => $message->id,
            'sender_id' => $message->sender_id,
            'sender_name' => Conversation::resolveSenderDisplayName($sender),
            'sender_avatar' => $sender?->avatar_url ?? '',
            'sender_role' => $role,
            'is_staff' => in_array($role, ['Super Admin', 'Petugas'], true),
            'is_me' => $message->sender_id === $viewer->id,
            'can_edit' => $message->sender_id === $viewer->id
                && $conversation->status !== Conversation::STATUS_COMPLETED
                && (bool) $conversation->is_active,
            'message' => $message->message,
            'created_at_time' => $message->created_at->format('H:i'),
            'created_at_date' => $message->created_at->format('Y-m-d'),
            'date_label' => $message->created_at->isToday()
                ? 'Hari Ini'
                : ($message->created_at->isYesterday() ? 'Kemarin' : $message->created_at->translatedFormat('d F Y')),
            'is_read' => !is_null($message->read_at),
            'is_edited' => !is_null($message->edited_at),
            'edited_at_label' => $message->edited_at ? $message->edited_at->format('H:i') : null,
        ];
    }

    private function errorResponse(Request $request, string $message, int $status = 422): JsonResponse|RedirectResponse
    {
        if ($request->wantsJson()) {
            return response()->json(['status' => 'error', 'message' => $message], $status);
        }

        return back()->with('error', $message);
    }
}
