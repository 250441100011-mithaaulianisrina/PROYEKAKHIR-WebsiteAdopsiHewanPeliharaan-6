<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\AnnouncementChangeHistory;
use App\Models\AnnouncementReview;
use App\Notifications\AnnouncementStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AnnouncementReviewController extends Controller
{
    /**
     * Menampilkan daftar pengumuman untuk diperiksa oleh Petugas / Super Admin.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        $search = $request->query('q');
        $urgency = $request->query('urgency', 'all');

        $query = AdoptionAnnouncement::with([
            'animal.user',
            'animal.animalType.animalCategory',
            'animal.photos',
            'reviews.reviewer',
        ]);

        if ($status !== 'all') {
            $query->where('review_status', $status);
        }

        if ($urgency === 'urgent_all') {
            $query->filterUrgency('urgent_all')
                ->orderBy('expires_at', 'asc');
        } elseif ($urgency !== 'all' && !empty($urgency)) {
            $query->filterUrgency($urgency);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhereHas('animal', function ($qa) use ($search) {
                        $qa->where('name', 'like', "%{$search}%")
                            ->orWhereHas('animalType', function ($qt) use ($search) {
                                $qt->where('name', 'like', "%{$search}%");
                            });
                    })
                    ->orWhereHas('animal.user', function ($qu) use ($search) {
                        $qu->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $announcements = $query->latest()->paginate(12)->withQueryString();

        $counts = [
            'pending' => AdoptionAnnouncement::where('review_status', 'pending')->count(),
            'approved' => AdoptionAnnouncement::where('review_status', 'approved')->count(),
            'revision_requested' => AdoptionAnnouncement::where('review_status', 'revision_requested')->count(),
            'rejected' => AdoptionAnnouncement::where('review_status', 'rejected')->count(),
            'all' => AdoptionAnnouncement::count(),
        ];

        return view('announcements.review.index', compact('announcements', 'status', 'search', 'urgency', 'counts'));
    }

    /**
     * Menampilkan detail pengumuman untuk pemeriksaan.
     */
    public function show(AdoptionAnnouncement $announcement)
    {
        $announcement->load([
            'animal.user',
            'animal.animalType.animalCategory',
            'animal.photos',
            'reviews.reviewer',
            'changeHistories.changer',
        ]);

        return view('announcements.review.show', compact('announcement'));
    }

    /**
     * Menyetujui dan menerbitkan pengumuman.
     */
    public function approve(Request $request, AdoptionAnnouncement $announcement)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
        ]);

        $announcement = DB::transaction(function () use ($announcement, $validated) {
            $announcement = AdoptionAnnouncement::with('animal.user')
                ->lockForUpdate()
                ->findOrFail($announcement->id);

            if ($announcement->publication_status === 'adopted') {
                throw ValidationException::withMessages([
                    'announcement' => 'Pengumuman ini sudah berstatus Resmi Teradopsi dan tidak dapat diubah.',
                ]);
            }

            if ($announcement->review_status === 'approved') {
                throw ValidationException::withMessages([
                    'announcement' => 'Pengumuman ini sudah disetujui sebelumnya.',
                ]);
            }

            $oldStatus = "{$announcement->review_status} / {$announcement->publication_status}";

            $announcement->update([
                'review_status' => 'approved',
                'publication_status' => 'published',
                'published_at' => now(),
            ]);

            AnnouncementReview::create([
                'adoption_announcement_id' => $announcement->id,
                'reviewer_id' => auth()->id(),
                'decision' => 'approved',
                'notes' => $validated['notes'] ?? 'Pengumuman disetujui dan telah terbit di katalog publik.',
            ]);

            AnnouncementChangeHistory::create([
                'adoption_announcement_id' => $announcement->id,
                'changed_by' => auth()->id(),
                'change_type' => 'status',
                'old_value' => $oldStatus,
                'new_value' => 'approved / published',
                'reason' => $validated['notes'] ?? 'Pengumuman disetujui dan diterbitkan.',
                'owner_approved' => false,
            ]);

            ActivityLog::record(
                'announcement_approved',
                "Menyetujui pengumuman adopsi hewan '{$announcement->animal->name}'",
                $announcement,
                ['notes' => $validated['notes'] ?? null]
            );

            return $announcement;
        });

        try {
            $announcement->animal->user->notify(
                new AnnouncementStatusNotification(
                    $announcement,
                    'approved',
                    $validated['notes'] ?? null
                )
            );
        } catch (\Throwable $e) {
            // notification fallback
        }

        return redirect()
            ->route('announcement-reviews.index')
            ->with('success', "Pengumuman untuk {$announcement->animal->name} berhasil disetujui dan diterbitkan!");
    }

    /**
     * Menolak pengumuman.
     */
    public function reject(Request $request, AdoptionAnnouncement $announcement)
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', new \App\Rules\ContainsLetters(), 'min:5', 'max:2000'],
        ], [
            'notes.required' => 'Alasan penolakan wajib dicantumkan agar pemilik hewan memahaminya.',
            'notes.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $announcement = DB::transaction(function () use ($announcement, $validated) {
            $announcement = AdoptionAnnouncement::with('animal.user')
                ->lockForUpdate()
                ->findOrFail($announcement->id);

            if ($announcement->publication_status === 'adopted') {
                throw ValidationException::withMessages([
                    'announcement' => 'Pengumuman ini sudah berstatus Resmi Teradopsi dan tidak dapat ditolak.',
                ]);
            }

            if ($announcement->review_status === 'rejected') {
                throw ValidationException::withMessages([
                    'announcement' => 'Pengumuman ini sudah ditolak sebelumnya.',
                ]);
            }

            $oldStatus = "{$announcement->review_status} / {$announcement->publication_status}";

            $announcement->update([
                'review_status' => 'rejected',
                'publication_status' => 'unpublished',
                'published_at' => null,
            ]);

            AnnouncementReview::create([
                'adoption_announcement_id' => $announcement->id,
                'reviewer_id' => auth()->id(),
                'decision' => 'rejected',
                'notes' => $validated['notes'],
            ]);

            AnnouncementChangeHistory::create([
                'adoption_announcement_id' => $announcement->id,
                'changed_by' => auth()->id(),
                'change_type' => 'status',
                'old_value' => $oldStatus,
                'new_value' => 'rejected / unpublished',
                'reason' => $validated['notes'],
                'owner_approved' => false,
            ]);

            ActivityLog::record(
                'announcement_rejected',
                "Menolak pengumuman adopsi hewan '{$announcement->animal->name}'",
                $announcement,
                ['notes' => $validated['notes']]
            );

            return $announcement;
        });

        try {
            $announcement->animal->user->notify(
                new AnnouncementStatusNotification(
                    $announcement,
                    'rejected',
                    $validated['notes']
                )
            );
        } catch (\Throwable $e) {
            // notification fallback
        }

        return redirect()
            ->route('announcement-reviews.index')
            ->with('success', "Pengumuman berhasil ditolak. Alasan penolakan telah diteruskan ke pemilik.");
    }

    /**
     * Meminta Member memperbaiki Pengumuman Adopsi.
     */
    public function requestRevision(Request $request, AdoptionAnnouncement $announcement)
    {
        $validated = $request->validate([
            'notes' => ['required', 'string', new \App\Rules\ContainsLetters(), 'min:5', 'max:2000'],
        ], [
            'notes.required' => 'Catatan revisi wajib diisi agar pemilik dapat memperbaikinya.',
            'notes.min' => 'Catatan revisi minimal 5 karakter.',
        ]);

        $announcement = DB::transaction(function () use ($announcement, $validated) {
            $announcement = AdoptionAnnouncement::with('animal.user')
                ->lockForUpdate()
                ->findOrFail($announcement->id);

            if ($announcement->publication_status === 'adopted') {
                throw ValidationException::withMessages([
                    'announcement' => 'Pengumuman ini sudah berstatus Resmi Teradopsi dan tidak dapat diminta revisi.',
                ]);
            }

            if ($announcement->review_status === 'revision_requested') {
                throw ValidationException::withMessages([
                    'announcement' => 'Permintaan perbaikan untuk pengumuman ini sudah dikirim sebelumnya.',
                ]);
            }

            $oldStatus = "{$announcement->review_status} / {$announcement->publication_status}";

            $announcement->update([
                'review_status' => 'revision_requested',
                'publication_status' => 'unpublished',
                'published_at' => null,
            ]);

            AnnouncementReview::create([
                'adoption_announcement_id' => $announcement->id,
                'reviewer_id' => auth()->id(),
                'decision' => 'revision_requested',
                'notes' => $validated['notes'],
            ]);

            AnnouncementChangeHistory::create([
                'adoption_announcement_id' => $announcement->id,
                'changed_by' => auth()->id(),
                'change_type' => 'status',
                'old_value' => $oldStatus,
                'new_value' => 'revision_requested / unpublished',
                'reason' => $validated['notes'],
                'owner_approved' => false,
            ]);

            ActivityLog::record(
                'announcement_revision_requested',
                "Meminta revisi pengumuman adopsi hewan '{$announcement->animal->name}'",
                $announcement,
                ['notes' => $validated['notes']]
            );

            return $announcement;
        });

        try {
            $announcement->animal->user->notify(
                new AnnouncementStatusNotification(
                    $announcement,
                    'revision_requested',
                    $validated['notes']
                )
            );
        } catch (\Throwable $e) {
            // notification fallback
        }

        return redirect()
            ->route('announcement-reviews.index')
            ->with('success', "Permintaan perbaikan berhasil dikirim kepada pemilik hewan.");
    }

    /**
     * Memperbarui atau memperpanjang deadline pengumuman (wajib persetujuan pemilik hewan).
     */
    public function updateDeadline(Request $request, AdoptionAnnouncement $announcement)
    {
        $validated = $request->validate([
            'extend_days' => ['nullable', 'integer', Rule::in([7, 14, 30])],
            'expires_at' => ['nullable', 'date'],
            'owner_approved' => ['accepted'],
            'reason' => ['required', 'string', new \App\Rules\ContainsLetters(), 'min:5', 'max:1000'],
        ], [
            'owner_approved.accepted' => 'Persetujuan pemilik hewan wajib dikonfirmasi sebelum memperbarui deadline.',
            'reason.required' => 'Alasan perubahan deadline wajib diisi.',
            'reason.min' => 'Alasan perubahan deadline minimal 5 karakter.',
        ]);

        if (empty($validated['extend_days']) && empty($validated['expires_at'])) {
            return back()->withErrors([
                'expires_at' => 'Pilih durasi perpanjangan atau masukkan tanggal deadline baru.',
            ])->withInput();
        }

        $updated = DB::transaction(function () use ($announcement, $validated) {
            $locked = AdoptionAnnouncement::with('animal.user')
                ->lockForUpdate()
                ->findOrFail($announcement->id);

            $oldDeadlineLabel = $locked->expires_at
                ? $locked->expires_at->timezone('Asia/Jakarta')->format('d M Y H:i') . ' WIB'
                : 'Belum ditentukan';

            if (!empty($validated['extend_days'])) {
                $base = ($locked->expires_at && $locked->expires_at->isFuture())
                    ? $locked->expires_at->copy()->timezone('Asia/Jakarta')
                    : Carbon::now('Asia/Jakarta');
                $newDeadlineWib = $base->addDays((int) $validated['extend_days'])->endOfDay();
            } else {
                $newDeadlineWib = Carbon::parse($validated['expires_at'], 'Asia/Jakarta')->endOfDay();
            }

            $newDeadlineApp = $newDeadlineWib->copy()->timezone(config('app.timezone', 'UTC'));
            $newDeadlineLabel = $newDeadlineWib->format('d M Y H:i') . ' WIB';

            $locked->update([
                'expires_at' => $newDeadlineApp,
                'urgency_level' => AdoptionAnnouncement::calculateUrgencyStatus($newDeadlineApp),
                'h5_notified_at' => null,
                'h5_notified_deadline' => null,
                'expired_notified_at' => null,
                'expired_notified_deadline' => null,
            ]);

            AnnouncementChangeHistory::create([
                'adoption_announcement_id' => $locked->id,
                'changed_by' => auth()->id(),
                'change_type' => 'deadline',
                'old_value' => $oldDeadlineLabel,
                'new_value' => $newDeadlineLabel,
                'reason' => trim($validated['reason']),
                'owner_approved' => true,
            ]);

            ActivityLog::record(
                'announcement_deadline_updated',
                "Memperbarui deadline pengumuman '{$locked->animal->name}' menjadi {$newDeadlineLabel}",
                $locked,
                [
                    'old_deadline' => $oldDeadlineLabel,
                    'new_deadline' => $newDeadlineLabel,
                    'reason' => trim($validated['reason']),
                    'owner_approved' => true,
                ]
            );

            return [$locked, $newDeadlineLabel];
        });

        [$locked, $newDeadlineLabel] = $updated;

        try {
            $locked->animal->user?->notify(
                new AnnouncementStatusNotification(
                    $locked,
                    'deadline_updated',
                    "Deadline baru: {$newDeadlineLabel}. Alasan: " . trim($validated['reason'])
                )
            );
        } catch (\Throwable $e) {
            // notification fallback
        }

        return back()->with('success', "Deadline pengumuman berhasil diperbarui menjadi {$newDeadlineLabel} dan pemilik telah dinotifikasi.");
    }

    /**
     * Memperbarui tingkat urgensi pengumuman secara terpisah (Normal, Mendesak, Sangat Mendesak).
     */
    public function updateUrgency(Request $request, AdoptionAnnouncement $announcement)
    {
        abort(403, 'Tingkat urgensi dihitung secara otomatis oleh sistem berdasarkan tanggal deadline dan tidak dapat diubah secara manual.');
    }
}
