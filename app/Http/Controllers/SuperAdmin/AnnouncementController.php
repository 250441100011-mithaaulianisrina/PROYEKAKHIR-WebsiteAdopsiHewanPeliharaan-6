<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\AnnouncementChangeHistory;
use App\Models\AnnouncementReview;
use App\Notifications\AnnouncementStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    /**
     * Katalog Pengumuman Adopsi Lengkap untuk Super Admin.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $categoryId = $request->query('category', 'all');
        $typeId = $request->query('type', 'all');
        $urgency = $request->query('urgency', 'all');
        $reviewStatus = $request->query('review_status', 'all');
        $pubStatus = $request->query('publication_status', 'all');
        $period = $request->query('period', 'all');
        $deadlineFilter = $request->query('deadline_filter'); // e.g. 'h5'

        $query = AdoptionAnnouncement::with([
            'animal.photos',
            'animal.animalType.animalCategory',
            'animal.user',
            'applications',
        ]);

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('province', 'like', "%{$search}%")
                    ->orWhereHas('animal', function ($qa) use ($search) {
                        $qa->where('name', 'like', "%{$search}%")
                            ->orWhere('breed', 'like', "%{$search}%");
                    })
                    ->orWhereHas('animal.user', function ($qu) use ($search) {
                        $qu->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($categoryId !== 'all' && !empty($categoryId)) {
            $query->whereHas('animal.animalType', function ($qt) use ($categoryId) {
                $qt->where('animal_category_id', $categoryId);
            });
        }

        if ($typeId !== 'all' && !empty($typeId)) {
            $query->whereHas('animal', function ($qa) use ($typeId) {
                $qa->where('animal_type_id', $typeId);
            });
        }

        // Handle urgency filter — including combined 'urgent_all'
        if ($urgency === 'urgent_all') {
            $query->whereIn('urgency_level', ['urgent', 'very_urgent'])
                  ->orderByRaw("CASE WHEN urgency_level = 'very_urgent' THEN 0 ELSE 1 END")
                  ->orderBy('expires_at', 'asc');
        } elseif ($urgency !== 'all' && !empty($urgency)) {
            $query->where('urgency_level', $urgency);
        }

        if ($reviewStatus !== 'all' && !empty($reviewStatus)) {
            $query->where('review_status', $reviewStatus);
        }

        if ($pubStatus !== 'all' && !empty($pubStatus)) {
            $query->where('publication_status', $pubStatus);
        }

        if ($period !== 'all') {
            $days = match ($period) {
                '7d' => 7,
                '30d' => 30,
                '90d' => 90,
                default => null,
            };
            if ($days) {
                $query->where('created_at', '>=', now()->subDays($days));
            }
        }

        // H-5 deadline filter: approved+published, expires_at between now and now+5 days
        if ($deadlineFilter === 'h5') {
            $query->where('review_status', 'approved')
                  ->where('publication_status', 'published')
                  ->whereNotNull('expires_at')
                  ->whereBetween('expires_at', [now(), now()->addDays(5)])
                  ->orderBy('expires_at', 'asc');
        }

        // Default ordering (only when urgency_all custom order not applied)
        if ($urgency !== 'urgent_all' && $deadlineFilter !== 'h5') {
            $query->latest();
        }

        $announcements = $query->paginate(15)->withQueryString();

        $categories = AnimalCategory::orderBy('name')->get();
        $types = AnimalType::with('animalCategory')->orderBy('name')->get();

        $summary = [
            'total' => AdoptionAnnouncement::count(),
            'pending' => AdoptionAnnouncement::where('review_status', 'pending')->count(),
            'approved' => AdoptionAnnouncement::where('review_status', 'approved')->count(),
            'published' => AdoptionAnnouncement::where('publication_status', 'published')->count(),
            'adopted' => AdoptionAnnouncement::where('publication_status', 'adopted')->count(),
            'urgent' => AdoptionAnnouncement::whereIn('urgency_level', ['urgent', 'very_urgent'])
                ->where('publication_status', 'published')->count(),
        ];

        return view('super-admin.announcements.index', compact(
            'announcements',
            'categories',
            'types',
            'summary',
            'search',
            'categoryId',
            'typeId',
            'urgency',
            'reviewStatus',
            'pubStatus',
            'period',
            'deadlineFilter'
        ));
    }

    /**
     * Detail lengkap pengumuman adopsi dalam panel Super Admin.
     */
    public function show(AdoptionAnnouncement $announcement)
    {
        $announcement->load([
            'animal.photos',
            'animal.animalType.animalCategory',
            'animal.user',
            'reviews.reviewer',
            'changeHistories.changer',
            'applications.applicant',
            'applications.handover',
        ]);

        return view('super-admin.announcements.show', compact('announcement'));
    }

    /**
     * Super Admin mengubah status review atau publikasi pengumuman secara langsung.
     */
    public function updateStatus(Request $request, AdoptionAnnouncement $announcement)
    {
        $validated = $request->validate([
            'action_type' => ['required', Rule::in([
                'approve',
                'in_review',
                'request_revision',
                'reject',
                'waiting_handover',
                'adopted',
                'unpublish',
                'republish',
            ])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'action_type.required' => 'Silakan pilih tindakan pengelolaan terlebih dahulu.',
            'action_type.in' => 'Tindakan yang dipilih tidak valid.',
            'notes.max' => 'Catatan maksimal 2000 karakter.',
        ]);

        $action = $validated['action_type'];
        if (in_array($action, ['reject', 'request_revision']) && strlen(trim($validated['notes'] ?? '')) < 5) {
            return back()->withErrors(['notes' => 'Catatan/alasan minimal 5 karakter wajib diisi untuk tindakan ini.']);
        }

        $oldValues = [
            'review_status' => $announcement->review_status,
            'publication_status' => $announcement->publication_status,
        ];

        DB::transaction(function () use ($announcement, $action, $validated, $oldValues) {
            $locked = AdoptionAnnouncement::with('animal.user')->lockForUpdate()->findOrFail($announcement->id);

            $updateData = match ($action) {
                'approve' => [
                    'review_status' => 'approved',
                    'publication_status' => 'published',
                    'published_at' => $locked->published_at ?? now(),
                ],
                'in_review' => [
                    'review_status' => 'in_review',
                ],
                'request_revision' => [
                    'review_status' => 'revision_requested',
                    'publication_status' => 'unpublished',
                    'published_at' => null,
                ],
                'reject' => [
                    'review_status' => 'rejected',
                    'publication_status' => 'unpublished',
                    'published_at' => null,
                ],
                'waiting_handover' => [
                    'publication_status' => 'waiting_handover',
                ],
                'adopted' => [
                    'publication_status' => 'adopted',
                ],
                'unpublish' => [
                    'publication_status' => 'unpublished',
                ],
                'republish' => [
                    'review_status' => 'approved',
                    'publication_status' => 'published',
                    'published_at' => $locked->published_at ?? now(),
                ],
            };

            $locked->update($updateData);

            $actorLabel = auth()->user()->hasRole('Super Admin') ? 'Super Admin' : 'Petugas';

            AnnouncementChangeHistory::create([
                'adoption_announcement_id' => $locked->id,
                'changed_by' => auth()->id(),
                'change_type' => 'status',
                'old_value' => "{$oldValues['review_status']} / {$oldValues['publication_status']}",
                'new_value' => "{$locked->review_status} / {$locked->publication_status}",
                'reason' => trim((string) ($validated['notes'] ?? '')) !== ''
                    ? trim((string) $validated['notes'])
                    : "Perubahan status ({$action}) oleh {$actorLabel}.",
                'owner_approved' => false,
            ]);

            if (in_array($action, ['approve', 'request_revision', 'reject'])) {
                $decisionMap = [
                    'approve' => 'approved',
                    'request_revision' => 'revision_requested',
                    'reject' => 'rejected',
                ];
                AnnouncementReview::create([
                    'adoption_announcement_id' => $locked->id,
                    'reviewer_id' => auth()->id(),
                    'decision' => $decisionMap[$action],
                    'notes' => $validated['notes'] ?? "Diperbarui oleh {$actorLabel}.",
                ]);

                try {
                    $locked->animal->user?->notify(
                        new AnnouncementStatusNotification($locked, $decisionMap[$action], $validated['notes'] ?? null)
                    );
                } catch (\Throwable $e) {
                    // ignore mail/notif fallback
                }
            } else {
                try {
                    $locked->animal->user?->notify(
                        new AnnouncementStatusNotification($locked, 'status_updated', $validated['notes'] ?? null)
                    );
                } catch (\Throwable $e) {
                    // ignore mail/notif fallback
                }
            }

            ActivityLog::record(
                'announcement_status_' . $action,
                "{$actorLabel} mengubah status pengumuman '{$locked->animal->name}' ({$action})",
                $locked,
                [
                    'before' => $oldValues,
                    'after' => [
                        'review_status' => $locked->review_status,
                        'publication_status' => $locked->publication_status,
                    ],
                    'notes' => $validated['notes'] ?? null,
                ]
            );
        });

        return back()->with('success', 'Status pengumuman berhasil diperbarui dan dicatat dalam Activity Log.');
    }
}
