<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionApplication;
use App\Models\AdoptionHandover;
use App\Notifications\AdoptionHandoverNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdoptionHandoverController extends Controller
{
    /**
     * Menampilkan daftar serah terima adopsi.
     * Untuk Petugas / Super Admin: melihat seluruh antrean serah terima.
     * Untuk Member: melihat serah terima yang melibatkan dirinya (sebagai pemilik satwa atau adopter).
     */
    public function index(Request $request)
    {
        $user = auth()->user();
        $isStaff = $user->hasAnyRole(['Super Admin', 'Petugas']);
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = AdoptionHandover::with([
            'application.applicant',
            'application.announcement.animal.photos',
            'application.announcement.animal.user',
            'ownerConfirmer',
            'adopterConfirmer',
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
                    ->orWhere('adoption_application_id', 'like', "%{$search}%")
                    ->orWhereHas('application.announcement.animal', fn ($a) => $a->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('application.announcement.animal.user', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('application.applicant', fn ($ap) => $ap->where('name', 'like', "%{$search}%"));
            });
        }

        $counts = [
            'waiting' => (clone $baseQuery)->where('status', 'waiting_confirmation')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'all' => (clone $baseQuery)->count(),
        ];

        $query = clone $baseQuery;
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $handovers = $query->latest()->paginate(12)->withQueryString();

        return view('handovers.index', compact('handovers', 'status', 'isStaff', 'counts', 'search'));
    }

    /**
     * Menampilkan Riwayat Adopsi Selesai (Read-Only) khusus untuk Member.
     * Hanya menampilkan adopsi yang proses serah terimanya benar-benar selesai (status = completed).
     */
    public function memberHistory(Request $request)
    {
        $user = auth()->user();

        $completedHandovers = AdoptionHandover::with([
            'application.applicant',
            'application.announcement.animal.photos',
            'application.announcement.animal.animalType.animalCategory',
            'application.announcement.animal.user',
            'ownerConfirmer',
            'adopterConfirmer',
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
     * Menampilkan detail proses serah terima satwa.
     */
    public function show(AdoptionHandover $handover)
    {
        $handover->load([
            'application.applicant',
            'application.announcement.animal.photos',
            'application.announcement.animal.animalType',
            'application.announcement.animal.user',
            'ownerConfirmer',
            'adopterConfirmer',
        ]);

        $user = auth()->user();
        $isStaff = $user->hasAnyRole(['Super Admin', 'Petugas']);
        $isOwner = $user->id === $handover->application->announcement->animal->user_id;
        $isAdopter = $user->id === $handover->application->applicant_id;

        // Pastikan otorisasi: hanya staff atau pihak yang berkepentingan
        if (!$isStaff && !$isOwner && !$isAdopter) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat data serah terima ini.');
        }

        return view('handovers.show', compact('handover', 'isStaff', 'isOwner', 'isAdopter'));
    }

    /**
     * Konfirmasi serah terima oleh pemilik satwa saat ini.
     */
    public function confirmOwner(Request $request, AdoptionHandover $handover)
    {
        $user = auth()->user();
        $ownerId = $handover->application->announcement->animal->user_id;

        if ($user->id !== $ownerId && !$user->hasAnyRole(['Super Admin', 'Petugas'])) {
            abort(403, 'Hanya pemilik hewan yang berhak melakukan konfirmasi ini.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($handover, $user, $validated) {
            $lockedHandover = AdoptionHandover::with('application.announcement.animal')->lockForUpdate()->findOrFail($handover->id);

            $lockedHandover->owner_confirmed_by = $user->id;
            $lockedHandover->owner_confirmed_at = now();
            $lockedHandover->owner_notes = $validated['notes'] ?? 'Hewan telah diserahkan dengan selamat.';

            // Jika pihak adopter sudah konfirmasi juga, tandai serah terima SELESAI
            if ($lockedHandover->adopter_confirmed_at !== null) {
                $this->finalizeHandover($lockedHandover);
            } else {
                $lockedHandover->status = 'partially_confirmed';
                $lockedHandover->save();
            }

            ActivityLog::record(
                'handover_owner_confirmed',
                "Pemilik mengonfirmasi serah terima satwa '{$lockedHandover->application->announcement->animal->name}'",
                $lockedHandover,
                ['notes' => $validated['notes'] ?? null]
            );
        });

        try {
            $handover->application->applicant->notify(
                new AdoptionHandoverNotification($handover, 'owner_confirmed')
            );
        } catch (\Throwable $e) {}

        return redirect()
            ->route('handovers.show', $handover)
            ->with('success', 'Konfirmasi serah terima dari pihak pemilik berhasil dicatat!');
    }

    /**
     * Konfirmasi penerimaan satwa oleh calon adopter.
     */
    public function confirmAdopter(Request $request, AdoptionHandover $handover)
    {
        $user = auth()->user();
        $adopterId = $handover->application->applicant_id;

        if ($user->id !== $adopterId && !$user->hasAnyRole(['Super Admin', 'Petugas'])) {
            abort(403, 'Hanya adopter pemohon yang berhak melakukan konfirmasi ini.');
        }

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($handover, $user, $validated) {
            $lockedHandover = AdoptionHandover::with('application.announcement.animal')->lockForUpdate()->findOrFail($handover->id);

            $lockedHandover->adopter_confirmed_by = $user->id;
            $lockedHandover->adopter_confirmed_at = now();
            $lockedHandover->adopter_notes = $validated['notes'] ?? 'Hewan telah diterima dalam kondisi baik.';

            // Jika pihak pemilik sudah konfirmasi juga, tandai serah terima SELESAI
            if ($lockedHandover->owner_confirmed_at !== null) {
                $this->finalizeHandover($lockedHandover);
            } else {
                $lockedHandover->status = 'partially_confirmed';
                $lockedHandover->save();
            }

            ActivityLog::record(
                'handover_adopter_confirmed',
                "Adopter mengonfirmasi penerimaan satwa '{$lockedHandover->application->announcement->animal->name}'",
                $lockedHandover,
                ['notes' => $validated['notes'] ?? null]
            );
        });

        try {
            $handover->application->announcement->animal->user->notify(
                new AdoptionHandoverNotification($handover, 'adopter_confirmed')
            );
        } catch (\Throwable $e) {}

        return redirect()
            ->route('handovers.show', $handover)
            ->with('success', 'Konfirmasi penerimaan hewan berhasil dicatat!');
    }

    /**
     * Validasi finalisasi serah terima oleh Petugas / Super Admin jika diperlukan.
     */
    public function staffComplete(Request $request, AdoptionHandover $handover)
    {
        $validated = $request->validate([
            'staff_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($handover, $validated) {
            $lockedHandover = AdoptionHandover::with('application.announcement.animal')->lockForUpdate()->findOrFail($handover->id);
            $lockedHandover->staff_notes = $validated['staff_notes'] ?? 'Divalidasi selesai oleh Petugas.';
            $this->finalizeHandover($lockedHandover);

            ActivityLog::record(
                'handover_staff_completed',
                "Petugas memvalidasi penyelesaian serah terima satwa '{$lockedHandover->application->announcement->animal->name}'",
                $lockedHandover,
                ['notes' => $validated['staff_notes'] ?? null]
            );
        });

        return redirect()
            ->route('handovers.show', $handover)
            ->with('success', 'Proses serah terima satwa telah divalidasi dan dinyatakan resmi selesai!');
    }

    /**
     * Helper internal untuk memfinalkan status serah terima dan satwa
     */
    private function finalizeHandover(AdoptionHandover $handover): void
    {
        $handover->status = 'completed';
        $handover->completed_at = now();
        $handover->save();

        // Tandai permohonan selesai
        $handover->application->update([
            'status' => 'approved',
        ]);

        // Perbarui status pengumuman menjadi adopted / nonaktif
        $announcement = $handover->application->announcement;
        if ($announcement) {
            $announcement->update([
                'publication_status' => 'adopted',
            ]);

            // Batalkan pengajuan lain untuk satwa yang sama yang belum selesai
            AdoptionApplication::where('adoption_announcement_id', $announcement->id)
                ->where('id', '!=', $handover->adoption_application_id)
                ->whereIn('status', ['pending', 'in_review'])
                ->update([
                    'status' => 'cancelled',
                    'review_notes' => 'Hewan telah resmi diadopsi oleh calon adopter lain.',
                ]);
        }
    }
}
