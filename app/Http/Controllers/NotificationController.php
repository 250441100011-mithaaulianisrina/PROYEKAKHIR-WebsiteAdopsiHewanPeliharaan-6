<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Menampilkan daftar notifikasi pengguna.
     */
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->latest()
            ->paginate(15);

        // Pastikan judul notifikasi pengingat deadline konsisten mengikuti sisa hari (H-5 s.d. H-0)
        $notifications->getCollection()->transform(function ($notification) {
            $data = $notification->data ?? [];
            if (($data['type'] ?? '') === 'deadline_h5_reminder') {
                $days = isset($data['remaining_days']) ? max(0, (int) $data['remaining_days']) : null;
                if ($days === null && !empty($data['message']) && preg_match('/dalam\s+(\d+)\s+hari/i', $data['message'], $m)) {
                    $days = max(0, (int) $m[1]);
                } elseif ($days === null && !empty($data['message']) && str_contains(mb_strtolower($data['message']), 'hari ini')) {
                    $days = 0;
                }
                if ($days !== null) {
                    $data['title'] = "Pengingat Deadline H-{$days}";
                    $notification->data = $data;
                }
            }
            return $notification;
        });

        $unreadCount = $request->user()
            ->unreadNotifications()
            ->count();

        $chatConvIds = $notifications->getCollection()
            ->pluck('data.conversation_id')
            ->filter()
            ->unique()
            ->values();

        $existingConversationIds = $chatConvIds->isNotEmpty()
            ? \App\Models\Conversation::whereIn('id', $chatConvIds)->pluck('id')->all()
            : [];

        return view('notifications.index', compact(
            'notifications',
            'unreadCount',
            'existingConversationIds'
        ));
    }

    public function indexForUser(Request $request, User $user): View
    {
        $this->ensureOwnUser($request, $user);

        return $this->index($request);
    }

    /**
     * Mengambil jumlah notifikasi yang belum dibaca.
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $count = $request->user()
            ->unreadNotifications()
            ->count();

        return response()->json([
            'unread_count' => $count,
        ]);
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(
        Request $request,
        string $id
    ): RedirectResponse {
        $notification = $request->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return back()->with(
            'success',
            'Notifikasi berhasil ditandai sudah dibaca.'
        );
    }

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function markAllAsRead(
        Request $request
    ): RedirectResponse {
        $request->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }

    /**
     * Menghapus satu notifikasi.
     */
    public function destroy(
        Request $request,
        string $id
    ): RedirectResponse {
        $notification = $request->user()
            ->notifications()
            ->findOrFail($id);

        $notification->delete();

        return back()->with(
            'success',
            'Notifikasi berhasil dihapus.'
        );
    }

    /**
     * Menghapus seluruh notifikasi pengguna.
     */
    public function destroyAll(
        Request $request
    ): RedirectResponse {
        $request->user()
            ->notifications()
            ->delete();

        return back()->with(
            'success',
            'Semua notifikasi berhasil dihapus.'
        );
    }
}
