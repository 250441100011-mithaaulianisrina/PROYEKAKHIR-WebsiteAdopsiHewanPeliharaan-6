<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionApplication;
use App\Models\AdoptionHandover;
use App\Models\User;
use App\Notifications\AdoptionHandoverNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class AdoptionHandoverController extends Controller
{
    /**
     * Menampilkan daftar serah terima adopsi.
     * Petugas/Super Admin: seluruh antrean.
     * Member: hanya serah terima yang melibatkan dirinya (pemilik atau adopter).
     */
    public function index(Request $request): View
    {
        $user    = auth()->user();
        $isStaff = $user->hasAnyRole(['Super Admin', 'Petugas']);
        $status  = $request->query('status', 'all');
        $search  = trim((string) $request->query('q', ''));

        $baseQuery = AdoptionHandover::with([
            'application.applicant',
            'application.announcement.animal.photos',
            'application.announcement.animal.user',
            'ownerConfirmer',
            'adopterConfirmer',
            'staffCompleter',
        ]);

        if (!$isStaff) {
            $baseQuery->whereHas('application', function ($q) use ($user) {
                $q->where('applicant_id', $user->id)
                    ->orWhereHas('announcement.animal', function ($qa) use ($user) {
                        $qa->where('user_id', $user->id);
                    });
            });
        }

        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('status', 'like', "%{$search}%")
                    ->orWhereHas('application.announcement.animal', fn ($a) => $a->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('application.announcement.animal.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('application.applicant', fn ($ap) => $ap->where('name', 'like', "%{$search}%"));
            });
        }

        $counts = [
            'waiting'   => (clone $baseQuery)->where('status', 'waiting_confirmation')->count(),
            'partial'   => (clone $baseQuery)->where('status', 'partially_confirmed')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'all'       => (clone $baseQuery)->count(),
        ];

        $query = clone $baseQuery;
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $handovers = $query->latest()->paginate(12)->withQueryString();

        return view('handovers.index', compact('handovers', 'status', 'isStaff', 'counts', 'search'));
    }

    public function indexForUser(Request $request, User $user): View
    {
        $this->ensureOwnUser($request, $user);

        return $this->index($request);
    }

    /**
     * Menampilkan Riwayat Adopsi Selesai (Read-Only) khusus untuk Member.
     */
    public function memberHistory(Request $request): View
    {
        $user = auth()->user();

        $completedHandovers = AdoptionHandover::with([
            'application.applicant',
            'application.announcement.animal.photos',
            'application.announcement.animal.animalType.animalCategory',
            'application.announcement.animal.user',
            'ownerConfirmer',
            'adopterConfirmer',
            'staffCompleter',
        ])
            ->where('status', 'completed')
            ->whereHas('application', function ($q) use ($user) {
                $q->where('applicant_id', $user->id)
                    ->orWhereHas('announcement.animal', function ($qa) use ($user) {
                        $qa->where('user_id', $user->id);
                    });
            })
            ->latest('completed_at')
            ->paginate(12)
            ->withQueryString();

        return view('member.adoptions.history', compact('completedHandovers', 'user'));
    }

    /**
     * Menampilkan riwayat adopsi melalui URL dengan ID member setelah memeriksa kepemilikan.
     */
    public function memberHistoryForUser(Request $request, User $user): View
    {
        $this->ensureOwnUser($request, $user);

        return $this->memberHistory($request);
    }

    /**
     * Menampilkan detail proses serah terima.
     */
    public function show(AdoptionHandover $handover)
    {
        $handover->load([
            'application.applicant',
            'application.announcement.animal.photos',
            'application.announcement.animal.animalType',
            'application.announcement.animal.user',
            'application.statusHistories.changedBy',
            'ownerConfirmer',
            'adopterConfirmer',
            'staffCompleter',
        ]);

        $user      = auth()->user();
        $isStaff   = $user->hasAnyRole(['Super Admin', 'Petugas']);
        $isOwner   = $user->id === $handover->application->announcement->animal->user_id;
        $isAdopter = $user->id === $handover->application->applicant_id;

        // Hanya staff atau pihak yang berkepentingan
        if (!$isStaff && !$isOwner && !$isAdopter) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat data serah terima ini.');
        }

        $handoverLogs = ActivityLog::with('user')
            ->whereIn('subject_type', [AdoptionHandover::class, 'AdoptionHandover'])
            ->where('subject_id', $handover->id)
            ->latest()
            ->get();

        return view('handovers.show', compact('handover', 'isStaff', 'isOwner', 'isAdopter', 'handoverLogs'));
    }

    /**
     * Konfirmasi serah terima oleh pemilik satwa.
     * Hanya pemilik atau staff yang dapat melakukan ini.
     * Setelah konfirmasi, status menjadi partially_confirmed (bukan langsung completed).
     * Staff yang melakukan konfirmasi atas nama pemilik tetap dicatat.
     */
    public function confirmOwner(Request $request, AdoptionHandover $handover)
    {
        $user    = auth()->user();
        $isStaff = $user->hasAnyRole(['Super Admin', 'Petugas']);
        $ownerId = $handover->application->announcement->animal->user_id;

        if ($user->id !== $ownerId && !$isStaff) {
            abort(403, 'Hanya pemilik hewan yang berhak melakukan konfirmasi ini.');
        }

        if ($handover->application->status !== 'approved') {
            return back()->with('error', 'Permohonan adopsi belum disetujui atau telah dibatalkan.');
        }

        if ($handover->application->announcement?->publication_status === 'adopted' && $handover->status !== 'completed') {
            return back()->with('error', 'Hewan pada pengumuman ini telah resmi teradopsi melalui transaksi lain.');
        }

        // Tidak bisa konfirmasi jika sudah completed
        if ($handover->status === 'completed') {
            return back()->with('error', 'Serah terima ini sudah dinyatakan selesai. Tidak dapat mengubah konfirmasi.');
        }

        // Tidak bisa konfirmasi ganda
        if ($handover->owner_confirmed_at !== null) {
            return back()->with('error', 'Konfirmasi pemilik sudah tercatat sebelumnya.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
        ]);

        $bothConfirmed = false;

        DB::transaction(function () use ($handover, $user, $validated, $isStaff, &$bothConfirmed) {
            $locked = AdoptionHandover::with([
                'application.announcement.animal',
                'application.applicant',
                'application.announcement.animal.user',
            ])->lockForUpdate()->findOrFail($handover->id);

            if ($locked->owner_confirmed_at !== null || $locked->status === 'completed') {
                return; // race condition guard
            }

            $locked->owner_confirmed_by = $user->id;
            $locked->owner_confirmed_at = now();
            $locked->owner_notes        = $validated['notes'] ?: 'Hewan telah diserahkan dengan selamat.';

            // Selalu set partially_confirmed — TIDAK auto-complete
            // Status hanya bisa completed setelah staff melakukan staffComplete()
            $locked->status = 'partially_confirmed';
            $locked->save();

            $bothConfirmed = $locked->adopter_confirmed_at !== null;

            $actorLabel = $isStaff ? "Petugas ({$user->name}) atas nama pemilik" : "Pemilik";
            ActivityLog::record(
                'handover_owner_confirmed',
                "{$actorLabel} mengonfirmasi serah terima satwa '{$locked->application->announcement->animal->name}'",
                $locked,
                ['notes' => $validated['notes'] ?? null, 'confirmed_by_staff' => $isStaff, 'both_confirmed' => $bothConfirmed]
            );
        });

        // Reload setelah transaksi
        $handover->refresh()->load('application.applicant', 'application.announcement.animal.user');

        // Notif ke adopter bahwa pemilik sudah serahkan
        try {
            $handover->application->applicant->notify(
                new AdoptionHandoverNotification($handover, 'owner_confirmed')
            );
        } catch (\Throwable $e) {}

        // Jika kedua pihak sudah konfirmasi → notif staff untuk validasi
        if ($bothConfirmed) {
            try {
                $staffUsers = \App\Models\User::role(['Super Admin', 'Petugas'])->get();
                foreach ($staffUsers as $staffUser) {
                    $staffUser->notify(
                        new AdoptionHandoverNotification($handover, 'ready_for_validation')
                    );
                }
            } catch (\Throwable $e) {}
        }

        // Notif ke pemilik (jika staff yang konfirmasi)
        if ($isStaff && $handover->application->announcement->animal->user_id !== $user->id) {
            try {
                $handover->application->announcement->animal->user->notify(
                    new AdoptionHandoverNotification($handover, 'owner_confirmed_by_staff')
                );
            } catch (\Throwable $e) {}
        }

        return redirect()
            ->route('handovers.show', $handover)
            ->with('success', 'Konfirmasi penyerahan hewan berhasil dicatat! Adopter akan mendapatkan notifikasi.' . ($bothConfirmed ? ' Petugas akan melakukan validasi akhir.' : ''));
    }

    /**
     * Konfirmasi penerimaan oleh adopter.
     * Hanya adopter atau staff yang dapat melakukan ini.
     * Setelah konfirmasi, status bisa partially_confirmed.
     * Transaksi TIDAK otomatis selesai — perlu validasi staff.
     */
    public function confirmAdopter(Request $request, AdoptionHandover $handover)
    {
        $user      = auth()->user();
        $isStaff   = $user->hasAnyRole(['Super Admin', 'Petugas']);
        $adopterId = $handover->application->applicant_id;

        if ($user->id !== $adopterId && !$isStaff) {
            abort(403, 'Hanya adopter pemohon yang berhak melakukan konfirmasi ini.');
        }

        if ($handover->application->status !== 'approved') {
            return back()->with('error', 'Permohonan adopsi belum disetujui atau telah dibatalkan.');
        }

        if ($handover->application->announcement?->publication_status === 'adopted' && $handover->status !== 'completed') {
            return back()->with('error', 'Hewan pada pengumuman ini telah resmi teradopsi melalui transaksi lain.');
        }

        if ($handover->status === 'completed') {
            return back()->with('error', 'Serah terima ini sudah dinyatakan selesai. Tidak dapat mengubah konfirmasi.');
        }

        if ($handover->adopter_confirmed_at !== null) {
            return back()->with('error', 'Konfirmasi adopter sudah tercatat sebelumnya.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
        ]);

        $bothConfirmed = false;

        DB::transaction(function () use ($handover, $user, $validated, $isStaff, &$bothConfirmed) {
            $locked = AdoptionHandover::with([
                'application.announcement.animal',
                'application.applicant',
                'application.announcement.animal.user',
            ])->lockForUpdate()->findOrFail($handover->id);

            if ($locked->adopter_confirmed_at !== null || $locked->status === 'completed') {
                return;
            }

            $locked->adopter_confirmed_by = $user->id;
            $locked->adopter_confirmed_at = now();
            $locked->adopter_notes        = $validated['notes'] ?: 'Hewan telah diterima dalam kondisi baik.';

            // Selalu set partially_confirmed — TIDAK auto-complete
            $locked->status = 'partially_confirmed';
            $locked->save();

            // Cek apakah kedua pihak sudah konfirmasi (untuk notif staff)
            $bothConfirmed = $locked->owner_confirmed_at !== null;

            $actorLabel = $isStaff ? "Petugas ({$user->name}) atas nama adopter" : "Adopter";
            ActivityLog::record(
                'handover_adopter_confirmed',
                "{$actorLabel} mengonfirmasi penerimaan satwa '{$locked->application->announcement->animal->name}'",
                $locked,
                ['notes' => $validated['notes'] ?? null, 'confirmed_by_staff' => $isStaff, 'both_confirmed' => $bothConfirmed]
            );
        });

        $handover->refresh()->load(
            'application.applicant',
            'application.announcement.animal.user',
        );

        // Notif ke pemilik bahwa adopter sudah terima
        try {
            $handover->application->announcement->animal->user->notify(
                new AdoptionHandoverNotification($handover, 'adopter_confirmed')
            );
        } catch (\Throwable $e) {}

        // Jika kedua pihak sudah konfirmasi → notif staff untuk validasi
        if ($bothConfirmed) {
            try {
                $staffUsers = \App\Models\User::role(['Super Admin', 'Petugas'])->get();
                foreach ($staffUsers as $staffUser) {
                    $staffUser->notify(
                        new AdoptionHandoverNotification($handover, 'ready_for_validation')
                    );
                }
            } catch (\Throwable $e) {}
        }

        // Notif ke adopter (jika staff yang konfirmasi)
        if ($isStaff && $handover->application->applicant_id !== $user->id) {
            try {
                $handover->application->applicant->notify(
                    new AdoptionHandoverNotification($handover, 'adopter_confirmed_by_staff')
                );
            } catch (\Throwable $e) {}
        }

        return redirect()
            ->route('handovers.show', $handover)
            ->with('success', 'Konfirmasi penerimaan hewan berhasil dicatat!' . ($bothConfirmed ? ' Petugas akan melakukan validasi akhir.' : ''));
    }

    /**
     * Validasi finalisasi serah terima oleh Petugas / Super Admin.
     * Ini adalah SATU-SATUNYA cara status bisa menjadi 'completed'.
     * Harus memiliki permission handover-confirmations.manage.
     */
    public function staffComplete(Request $request, AdoptionHandover $handover)
    {
        $user = auth()->user();

        if ($handover->application->status !== 'approved') {
            return back()->with('error', 'Permohonan adopsi belum disetujui atau telah dibatalkan.');
        }

        if ($handover->application->announcement?->publication_status === 'adopted' && $handover->status !== 'completed') {
            return back()->with('error', 'Hewan pada pengumuman ini telah resmi teradopsi melalui transaksi lain.');
        }

        if ($handover->status === 'completed') {
            return back()->with('error', 'Serah terima ini sudah dinyatakan selesai.');
        }

        if (is_null($handover->owner_confirmed_at) || is_null($handover->adopter_confirmed_at)) {
            return back()->with('error', 'Validasi akhir hanya dapat dilakukan setelah kedua pihak (pemilik dan calon adopter) mengonfirmasi serah terima.');
        }

        $validated = $request->validate([
            'staff_notes' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
        ]);

        $blockedByMissingConfirmation = false;

        DB::transaction(function () use ($handover, $user, $validated, &$blockedByMissingConfirmation) {
            $locked = AdoptionHandover::with([
                'application.announcement.animal',
                'application.applicant',
                'application.announcement.animal.user',
            ])->lockForUpdate()->findOrFail($handover->id);

            if ($locked->status === 'completed') {
                return;
            }

            if (is_null($locked->owner_confirmed_at) || is_null($locked->adopter_confirmed_at)) {
                $blockedByMissingConfirmation = true;
                return;
            }

            $locked->staff_notes        = $validated['staff_notes'] ?: 'Divalidasi selesai oleh Petugas/Super Admin.';
            $locked->staff_completed_by = $user->id;
            $locked->staff_validated_at = now();
            $this->finalizeHandover($locked);

            ActivityLog::record(
                'handover_staff_completed',
                "Petugas/Super Admin ({$user->name}) memvalidasi dan menyelesaikan serah terima satwa '{$locked->application->announcement->animal->name}'",
                $locked,
                [
                    'notes'                 => $validated['staff_notes'] ?? null,
                    'owner_confirmed'       => !is_null($locked->owner_confirmed_at),
                    'adopter_confirmed'     => !is_null($locked->adopter_confirmed_at),
                ]
            );
        });

        if ($blockedByMissingConfirmation) {
            return back()->with('error', 'Validasi akhir hanya dapat dilakukan setelah kedua pihak (pemilik dan calon adopter) mengonfirmasi serah terima.');
        }

        // Reload setelah transaksi
        $handover->refresh()->load(
            'application.applicant',
            'application.announcement.animal.user',
        );

        // Notif ke pemilik dan adopter bahwa adopsi resmi selesai
        try {
            $handover->application->announcement->animal->user->notify(
                new AdoptionHandoverNotification($handover, 'completed')
            );
        } catch (\Throwable $e) {}

        try {
            $handover->application->applicant->notify(
                new AdoptionHandoverNotification($handover, 'completed')
            );
        } catch (\Throwable $e) {}

        return redirect()
            ->route('handovers.show', $handover)
            ->with('success', 'Proses serah terima telah divalidasi dan dinyatakan RESMI TERADOPSI! Pemilik dan adopter mendapatkan notifikasi.');
    }

    /**
     * Helper internal: finalisasi status serah terima dan perbarui data terkait.
     * HANYA dipanggil dari staffComplete() — tidak pernah dari confirmOwner/confirmAdopter.
     */
    private function finalizeHandover(AdoptionHandover $handover): void
    {
        $handover->status       = 'completed';
        $handover->completed_at = now();
        $handover->save();

        // Perbarui status permohonan
        $handover->application->update(['status' => 'approved']);

        // Perbarui status pengumuman menjadi adopted
        $announcement = $handover->application->announcement;
        if ($announcement) {
            $announcement->update(['publication_status' => 'adopted']);

            // Batalkan permohonan lain yang masih pending/in_review untuk pengumuman yang sama
            AdoptionApplication::where('adoption_announcement_id', $announcement->id)
                ->where('id', '!=', $handover->adoption_application_id)
                ->whereIn('status', ['pending', 'in_review'])
                ->update([
                    'status'       => 'cancelled',
                    'review_notes' => 'Hewan telah resmi diadopsi oleh calon adopter lain.',
                ]);
        }
    }
}
