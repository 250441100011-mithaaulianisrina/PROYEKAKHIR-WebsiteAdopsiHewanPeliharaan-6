<?php

namespace App\Http\Controllers;

use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\ApplicationDocument;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use App\Support\MediaUrl;
use Illuminate\Http\RedirectResponse;

class AdoptionApplicationController extends Controller
{
    /**
     * Menampilkan riwayat pengajuan milik Member.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');

        $applications = AdoptionApplication::with([
            'announcement.animal.animalType.animalCategory',
            'announcement.animal.photos',
            'announcement.animal.user',
            'documents',
            'statusHistories',
        ])
            ->where('applicant_id', auth()->id())
            ->when($statusFilter, function ($q, $status) {
                $q->where('status', $status);
            })
            ->latest('submitted_at')
            ->paginate(10)
            ->withQueryString();

        return view('applications.index', compact('applications', 'statusFilter'));
    }

    public function indexForUser(Request $request, User $user): View
    {
        $this->ensureOwnUser($request, $user);

        return $this->index($request);
    }

    /**
     * Menampilkan formulir pengajuan adopsi terstruktur (3 bagian sesuai PDF).
     */
    public function create(string $slug): View|RedirectResponse
    {
        $announcement = AdoptionAnnouncement::with([
            'animal.animalType.animalCategory',
            'animal.photos',
            'animal.user',
        ])
            ->where('slug', $slug)
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->firstOrFail();

        if ($announcement->deadlineStatus() === 'expired') {
            return redirect()
                ->route('public.announcements.show', $slug)
                ->with('expired_adoption_notice', 'Hewan ini memiliki status Terlewati sehingga ketersediaannya belum dapat dipastikan. Silakan tunggu konfirmasi lebih lanjut sebelum mengajukan permohonan adopsi. Anda juga dapat bertanya terlebih dahulu kepada Tim AnimalFriends melalui fitur konsultasi untuk memastikan ketersediaan hewan ini.');
        }

        // Pencegahan adopsi hewan milik sendiri
        if ($announcement->animal->user_id === auth()->id()) {
            return redirect()
                ->route('public.announcements.show', $slug)
                ->with('error', 'Kamu tidak dapat mengajukan adopsi untuk hewan yang kamu promosikan sendiri.');
        }

        // Cek apakah sudah ada pengajuan aktif
        $existingApplication = AdoptionApplication::where(
            'adoption_announcement_id',
            $announcement->id
        )
            ->where('applicant_id', auth()->id())
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->exists();

        if ($existingApplication) {
            return redirect()
                ->route('public.announcements.show', $slug)
                ->with('error', 'Kamu sudah memiliki permohonan aktif yang sedang diproses untuk hewan ini.');
        }

        $user = auth()->user();

        return view('applications.create', compact('announcement', 'user'));
    }

    /**
     * Menyimpan pengajuan adopsi lengkap dengan berkas pendukung.
     */
    public function store(Request $request, string $slug): RedirectResponse
    {
        $announcement = AdoptionAnnouncement::with('animal')
            ->where('slug', $slug)
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->firstOrFail();

        if ($announcement->deadlineStatus() === 'expired') {
            return redirect()
                ->route('public.announcements.show', $slug)
                ->with('expired_adoption_notice', 'Hewan ini memiliki status Terlewati sehingga ketersediaannya belum dapat dipastikan. Silakan tunggu konfirmasi lebih lanjut sebelum mengajukan permohonan adopsi. Anda juga dapat bertanya terlebih dahulu kepada Tim AnimalFriends melalui fitur konsultasi untuk memastikan ketersediaan hewan ini.');
        }

        if ($announcement->animal->user_id === auth()->id()) {
            return redirect()
                ->route('public.announcements.show', $slug)
                ->with('error', 'Kamu tidak dapat mengajukan adopsi untuk hewan yang kamu promosikan sendiri.');
        }

        $validated = $request->validate([
            // Bagian 1: Identitas & Domisili
            'applicant_phone' => ['required', 'string', 'max:30'],
            'applicant_age' => ['required', 'integer', 'min:17', 'max:100'],
            'applicant_address' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:1000'],
            'applicant_city' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],

            // Bagian 2: Kondisi Tempat Tinggal
            'housing_type' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:50'], // rumah_sendiri, rumah_keluarga, kontrak, kos_apartemen
            'housing_permission' => ['required', 'string', 'in:yes,uncertain,no'],

            // Bagian 3: Pengalaman & Kesiapan
            'has_pet_experience' => ['required', 'string', 'in:yes,no'],
            'reason' => ['required', 'string', new \App\Rules\ContainsLetters(), 'min:20', 'max:5000'],
            'care_plan' => ['required', 'string', new \App\Rules\ContainsLetters(), 'min:20', 'max:5000'],
            'financial_readiness' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:1000'],

            // Dokumen Pendukung (Opsional / Dianjurkan)
            'document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ], [
            'applicant_phone.required' => 'Nomor telepon / WhatsApp aktif wajib diisi.',
            'applicant_age.required' => 'Usia calon adopter wajib diisi.',
            'applicant_age.min' => 'Calon adopter minimal berusia 17 tahun.',
            'applicant_address.required' => 'Alamat domisili tempat tinggal wajib diisi.',
            'applicant_city.required' => 'Kota tempat tinggal wajib diisi.',
            'housing_type.required' => 'Status tempat tinggal wajib dipilih.',
            'housing_permission.required' => 'Izin lingkungan tempat tinggal wajib ditentukan.',
            'reason.required' => 'Alasan ingin mengadopsi hewan ini wajib dijelaskan.',
            'reason.min' => 'Alasan adopsi minimal 20 karakter.',
            'care_plan.required' => 'Rencana perawatan jika hewan sakit wajib dijelaskan.',
            'financial_readiness.required' => 'Komitmen kesiapan biaya pakan dan medis wajib dijelaskan.',
            'document.mimes' => 'Format berkas dokumen pendukung harus berupa JPG, PNG, atau PDF.',
            'document.max' => 'Ukuran berkas dokumen pendukung maksimal 3 MB.',
        ]);

        $existingApplication = AdoptionApplication::where(
            'adoption_announcement_id',
            $announcement->id
        )
            ->where('applicant_id', auth()->id())
            ->whereNotIn('status', ['rejected', 'cancelled'])
            ->exists();

        if ($existingApplication) {
            return redirect()
                ->route('public.announcements.show', $slug)
                ->with('error', 'Kamu sudah memiliki permohonan aktif yang sedang diproses untuk hewan ini.');
        }

        $uploadedDocPath = null;
        $uploadedDocName = null;
        $uploadedDocSize = 0;
        $uploadedDocMime = null;

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $uploadedDocName = $file->getClientOriginalName();
            $uploadedDocSize = round($file->getSize() / 1024);
            $uploadedDocMime = $file->getClientMimeType();
            $uploadedDocPath = $file->store('application_documents/' . auth()->id(), MediaUrl::documentDisk());
        }

        try {
            DB::transaction(function () use (
                $validated,
                $announcement,
                $uploadedDocPath,
                $uploadedDocName,
                $uploadedDocSize,
                $uploadedDocMime
            ) {
                // Update kontak profil user jika belum lengkap
                $user = auth()->user();
                $userUpdate = [];
                if (!$user->phone) $userUpdate['phone'] = $validated['applicant_phone'];
                if (!$user->address) $userUpdate['address'] = $validated['applicant_address'];
                if (!$user->city) $userUpdate['city'] = $validated['applicant_city'];
                if (!empty($userUpdate)) {
                    $user->update($userUpdate);
                }

                $experienceText = "Pengalaman memelihara: " . ($validated['has_pet_experience'] === 'yes' ? 'Pernah memelihara sebelumnya' : 'Belum pernah') . ".\nKesiapan finansial makanan & medis: " . $validated['financial_readiness'];
                $livingEnvironmentText = "Status tempat tinggal: " . $validated['housing_type'] . ".\nIzin lingkungan memelihara: " . ($validated['housing_permission'] === 'yes' ? 'Ya (Diizinkan)' : ($validated['housing_permission'] === 'uncertain' ? 'Belum dipastikan' : 'Tidak')) . ".\nAlamat: " . $validated['applicant_address'] . ", " . $validated['applicant_city'];

                $application = AdoptionApplication::create([
                    'adoption_announcement_id' => $announcement->id,
                    'applicant_id' => auth()->id(),
                    'reason' => $validated['reason'],
                    'experience' => $experienceText,
                    'living_environment' => $livingEnvironmentText,
                    'care_plan' => $validated['care_plan'],
                    'status' => 'pending',
                    'submitted_at' => now(),
                ]);

                if ($uploadedDocPath) {
                    $application->documents()->create([
                        'document_type' => 'identitas_pendukung',
                        'file_path' => $uploadedDocPath,
                        'original_name' => $uploadedDocName,
                        'file_size' => $uploadedDocSize,
                        'mime_type' => $uploadedDocMime,
                        'notes' => 'Dokumen pendukung kelayakan yang diunggah saat pengajuan adopsi.',
                    ]);
                }

                $application->statusHistories()->create([
                    'changed_by' => auth()->id(),
                    'old_status' => null,
                    'new_status' => 'pending',
                    'notes' => 'Permohonan adopsi berhasil dikirim oleh calon adopter.',
                ]);

                \App\Models\Conversation::where('member_id', auth()->id())
                    ->where('adoption_announcement_id', $announcement->id)
                    ->whereNull('adoption_application_id')
                    ->update(['adoption_application_id' => $application->id]);

                if (class_exists(ActivityLog::class)) {
                    ActivityLog::record(
                        'created',
                        'Member mengajukan permohonan adopsi untuk hewan: ' . $announcement->animal->name,
                        $application
                    );
                }
            });
        } catch (\Throwable $e) {
            if ($uploadedDocPath) {
                MediaUrl::deleteIfExists($uploadedDocPath, MediaUrl::documentDisk());
            }
            throw $e;
        }

        return redirect()
            ->route('member.applications.index')
            ->with('success', 'Permohonan adopsi berhasil dikirim! Petugas operasional akan memeriksa kelayakan berkas Anda.');
    }

    /**
     * Menampilkan detail lengkap pengajuan adopsi milik Member beserta riwayat & revisi.
     */
    public function show(AdoptionApplication $application): View
    {
        abort_unless(
            $application->applicant_id === auth()->id(),
            403,
            'Anda tidak memiliki hak akses untuk melihat pengajuan adopsi ini.'
        );

        $application->load([
            'applicant',
            'announcement.animal.animalType.animalCategory',
            'announcement.animal.photos',
            'announcement.animal.user',
            'documents',
            'statusHistories.changedBy',
            'handover',
        ]);

        return view('applications.show', compact('application'));
    }

    /**
     * Memperbarui jawaban atau dokumen pengajuan saat status revision_requested.
     */
    public function revise(Request $request, AdoptionApplication $application): RedirectResponse
    {
        abort_unless(
            $application->applicant_id === auth()->id(),
            403,
            'Anda tidak memiliki wewenang untuk memperbarui pengajuan ini.'
        );

        if ($application->status !== 'revision_requested') {
            return back()->with('error', 'Pengajuan ini tidak sedang berada dalam status permintaan revisi.');
        }

        $validated = $request->validate([
            'applicant_phone' => ['required', 'string', 'max:30'],
            'applicant_address' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:1000'],
            'applicant_city' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:100'],
            'housing_type' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:50'],
            'housing_permission' => ['required', 'string', 'in:yes,uncertain,no'],
            'pet_experience' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
            'motivation' => ['required', 'string', new \App\Rules\ContainsLetters(), 'max:2000'],
            'revision_note' => ['nullable', 'string', new \App\Rules\ContainsLetters(), 'max:1000'],
            'document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:3072'],
        ], [
            'applicant_phone.required' => 'Nomor telepon / WhatsApp aktif wajib diisi.',
            'applicant_address.required' => 'Alamat domisili tempat tinggal wajib diisi.',
            'applicant_city.required' => 'Kota tempat tinggal wajib diisi.',
            'housing_type.required' => 'Status tempat tinggal wajib dipilih.',
            'housing_permission.required' => 'Izin lingkungan tempat tinggal wajib dipilih.',
            'motivation.required' => 'Alasan atau motivasi adopsi wajib dijelaskan.',
            'document.mimes' => 'Format berkas dokumen pendukung harus berupa JPG, PNG, atau PDF.',
            'document.max' => 'Ukuran berkas dokumen pendukung maksimal 3 MB.',
        ]);

        if (!$this->hasFormChanges([
            [$application->applicant_phone, $validated['applicant_phone']],
            [$application->applicant_address, $validated['applicant_address']],
            [$application->applicant_city, $validated['applicant_city']],
            [$application->housing_type, $validated['housing_type']],
            [$application->housing_permission, $validated['housing_permission']],
            [$application->pet_experience, $validated['pet_experience'] ?? $application->pet_experience],
            [$application->motivation, $validated['motivation']],
            [null, $validated['revision_note'] ?? null],
        ], $request, ['document'])) {
            return $this->noChangesRedirect();
        }

        $newDocPath = null;
        if ($request->hasFile('document')) {
            $newDocPath = $request->file('document')->store('adoption_documents/' . auth()->id(), MediaUrl::documentDisk());
        }

        DB::transaction(function () use ($application, $validated, $request, $newDocPath) {
            $oldStatus = $application->status;

            if ($application->applicant) {
                $application->applicant->update([
                    'phone' => $validated['applicant_phone'],
                    'address' => $validated['applicant_address'],
                    'city' => $validated['applicant_city'],
                ]);
            }

            $permissionLabel = match ($validated['housing_permission']) {
                'yes' => 'Ya (Diizinkan)',
                'uncertain' => 'Belum dipastikan',
                default => 'Tidak',
            };
            $livingEnvironmentText = "Status tempat tinggal: " . $validated['housing_type'] . ".\nIzin lingkungan memelihara: " . $permissionLabel . ".\nAlamat: " . $validated['applicant_address'] . ", " . $validated['applicant_city'];

            $application->update([
                'reason' => $validated['motivation'],
                'experience' => $validated['pet_experience'] ?? $application->experience,
                'living_environment' => $livingEnvironmentText,
                'status' => 'in_review',
            ]);

            if ($newDocPath && $request->hasFile('document')) {
                $application->documents()->create([
                    'document_type' => 'revisi_berkas',
                    'file_path' => $newDocPath,
                    'original_name' => $request->file('document')->getClientOriginalName(),
                ]);
            }

            $note = trim((string) ($validated['revision_note'] ?? ''));
            $application->statusHistories()->create([
                'changed_by' => auth()->id(),
                'old_status' => $oldStatus,
                'new_status' => 'in_review',
                'notes' => $note !== ''
                    ? 'Calon adopter mengirim perbaikan revisi: ' . $note
                    : 'Calon adopter memperbarui data/berkas sesuai permintaan revisi.',
            ]);

            if (class_exists(ActivityLog::class)) {
                ActivityLog::record(
                    'updated',
                    'Calon adopter mengirim ulang perbaikan pengajuan adopsi #' . $application->id,
                    $application
                );
            }
        });

        return redirect()
            ->route('member.applications.show', $application)
            ->with('success', 'Perbaikan pengajuan berhasil dikirim ulang dan masuk kembali ke pemeriksaan Petugas.');
    }


    /**
     * Mengunduh/melihat dokumen pengajuan secara aman.
     */
    public function downloadDocument(ApplicationDocument $document)
    {
        $application = $document->application;

        abort_unless(
            $application && (
                $application->applicant_id === auth()->id()
                || auth()->user()->hasAnyRole(['Super Admin', 'Petugas'])
            ),
            403,
            'Anda tidak memiliki hak akses untuk melihat dokumen ini.'
        );

        $documentDiskName = MediaUrl::documentDisk();
        $resolvedDisk = null;

        if ($document->file_path) {
            try {
                if (Storage::disk($documentDiskName)->exists($document->file_path)) {
                    $resolvedDisk = $documentDiskName;
                }
            } catch (\Throwable) {
                // Fallback ke disk public lokal jika disk remote belum tersedia.
            }

            if (!$resolvedDisk && $documentDiskName !== 'public' && Storage::disk('public')->exists($document->file_path)) {
                $resolvedDisk = 'public';
            }
        }

        abort_unless(
            $resolvedDisk !== null,
            404,
            'Berkas dokumen tidak ditemukan.'
        );

        /** @var \Illuminate\Filesystem\FilesystemAdapter $documentDisk */
        $documentDisk = Storage::disk($resolvedDisk);

        return $documentDisk->response($document->file_path, $document->original_name ?? basename($document->file_path));
    }


    /**
     * Membatalkan permohonan adopsi milik sendiri (PDF hal. 59 & 65).
     */
    public function cancel(AdoptionApplication $application): RedirectResponse
    {
        abort_unless(
            $application->applicant_id === auth()->id(),
            403,
            'Anda tidak memiliki wewenang untuk membatalkan pengajuan ini.'
        );

        if (!in_array($application->status, ['pending', 'in_review'])) {
            return back()->with('error', 'Hanya pengajuan dengan status Menunggu atau Sedang Diperiksa yang dapat dibatalkan.');
        }

        DB::transaction(function () use ($application) {
            $oldStatus = $application->status;
            $application->update([
                'status' => 'cancelled',
            ]);

            $application->statusHistories()->create([
                'changed_by' => auth()->id(),
                'old_status' => $oldStatus,
                'new_status' => 'cancelled',
                'notes' => 'Permohonan dibatalkan secara sukarela oleh calon adopter.',
            ]);

            if (class_exists(ActivityLog::class)) {
                ActivityLog::record(
                    'updated',
                    'Calon adopter membatalkan permohonan adopsi #' . $application->id,
                    $application
                );
            }
        });

        return back()->with('success', 'Permohonan adopsi berhasil dibatalkan.');
    }
}
