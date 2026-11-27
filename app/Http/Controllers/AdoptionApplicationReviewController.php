<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionApplication;
use App\Models\AdoptionHandover;
use App\Models\AdoptionStatusHistory;
use App\Notifications\AdoptionApplicationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdoptionApplicationReviewController extends Controller
{
    /**
     * Menampilkan daftar permohonan adopsi untuk diperiksa oleh Petugas / Super Admin.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $search = $request->query('q');

        $query = AdoptionApplication::with([
            'applicant',
            'announcement.animal.photos',
            'announcement.animal.animalType',
            'announcement.animal.user',
            'documents',
        ]);

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('applicant', function ($qu) use ($search) {
                    $qu->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                })
                ->orWhereHas('announcement.animal', function ($qa) use ($search) {
                    $qa->where('name', 'like', "%{$search}%");
                })
                ->orWhereHas('announcement', function ($qan) use ($search) {
                    $qan->where('title', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            });
        }

        $applications = $query->latest()->paginate(12)->withQueryString();

        $counts = [
            'pending' => AdoptionApplication::where('status', 'pending')->count(),
            'in_review' => AdoptionApplication::where('status', 'in_review')->count(),
            'approved' => AdoptionApplication::where('status', 'approved')->count(),
            'revision_requested' => AdoptionApplication::where('status', 'revision_requested')->count(),
            'rejected' => AdoptionApplication::where('status', 'rejected')->count(),
            'all' => AdoptionApplication::count(),
        ];

        return view('petugas.applications.index', compact('applications', 'status', 'search', 'counts'));
    }

    /**
     * Menampilkan detail lengkap permohonan adopsi dan berkas pendukung.
     */
    public function show(AdoptionApplication $application)
    {
        $application->load([
            'applicant',
            'announcement.animal.photos',
            'announcement.animal.animalType.animalCategory',
            'announcement.animal.user',
            'documents',
            'statusHistories.changedBy',
            'handover',
        ]);

        return view('petugas.applications.show', compact('application'));
    }

    /**
     * Memperbarui status permohonan adopsi (in_review, approved, revision_requested, rejected).
     */
    public function updateStatus(Request $request, AdoptionApplication $application)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['in_review', 'approved', 'revision_requested', 'rejected'])],
            'notes' => [
                Rule::requiredIf(fn () => in_array($request->status, ['revision_requested', 'rejected'])),
                'nullable',
                'string',
                'max:2500'
            ],
        ], [
            'status.required' => 'Pilih keputusan status permohonan.',
            'notes.required' => 'Catatan keputusan wajib dicantumkan untuk status ini.',
        ]);

        if (!$this->hasFormChanges([
            [$application->status, $validated['status']],
            [$application->review_notes, $validated['notes'] ?? null],
        ])) {
            return $this->noChangesRedirect();
        }

        DB::transaction(function () use ($application, $validated) {
            $lockedApp = AdoptionApplication::lockForUpdate()->findOrFail($application->id);
            $oldStatus = $lockedApp->status;
            $newStatus = $validated['status'];
            $notes = $validated['notes'] ?? null;

            $lockedApp->update([
                'status' => $newStatus,
                'review_notes' => $notes,
                'reviewed_at' => now(),
            ]);

            AdoptionStatusHistory::create([
                'adoption_application_id' => $lockedApp->id,
                'changed_by' => auth()->id(),
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'notes' => $notes ?: match ($newStatus) {
                    'in_review' => 'Permohonan sedang diverifikasi dan ditinjau kelayakannya oleh petugas.',
                    'approved' => 'Permohonan adopsi telah disetujui. Siap lanjut ke tahap serah terima.',
                    default => null,
                },
            ]);

            // Jika disetujui, inisiasi serah terima jika belum ada
            if ($newStatus === 'approved') {
                AdoptionHandover::firstOrCreate(
                    ['adoption_application_id' => $lockedApp->id],
                    ['status' => 'waiting_confirmation']
                );

                ActivityLog::record(
                    'application_approved',
                    "Menyetujui permohonan adopsi satwa '{$lockedApp->announcement->animal->name}' dari {$lockedApp->applicant->name}",
                    $lockedApp,
                    ['notes' => $notes]
                );
            } else {
                ActivityLog::record(
                    'application_status_' . $newStatus,
                    "Mengubah status permohonan adopsi {$lockedApp->applicant->name} menjadi '{$newStatus}'",
                    $lockedApp,
                    ['old_status' => $oldStatus, 'notes' => $notes]
                );
            }
        });

        try {
            $application->applicant->notify(
                new AdoptionApplicationNotification($application, 'status_updated')
            );
        } catch (\Throwable $e) {
            // Notification fallback
        }

        $label = match ($validated['status']) {
            'in_review' => 'Permohonan ditandai sedang ditinjau / diverifikasi.',
            'approved' => 'Permohonan berhasil disetujui! Proses serah terima otomatis diaktifkan.',
            'revision_requested' => 'Permintaan perbaikan berkas/data telah dikirim ke calon adopter.',
            'rejected' => 'Permohonan adopsi telah ditolak.',
            default => 'Status permohonan berhasil diperbarui.',
        };

        return redirect()
            ->route('petugas.applications.show', $application)
            ->with('success', $label);
    }
}
