<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use App\Models\AnimalPhoto;
use App\Models\AnimalType;
use App\Models\AnimalCategory;
use App\Models\AdoptionAnnouncement;
use App\Models\AnimalTypeRequest;
use App\Models\ActivityLog;
use App\Support\AnimalPhotoValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AnimalController extends Controller
{
    /**
     * Menampilkan daftar Pengumuman Adopsi milik Member.
     */
    public function index(Request $request): View
    {
        abort_unless(auth()->user()->can('animals.view-own'), 403, 'Anda tidak memiliki izin melihat data hewan milik sendiri.');
        $statusFilter = $request->query('status');

        $animals = auth()->user()
            ->animals()
            ->with([
                'animalType.animalCategory',
                'photos',
                'adoptionAnnouncements.reviews.reviewer',
            ])
            ->when($statusFilter, function ($query, $status) {
                $query->whereHas('adoptionAnnouncements', function ($q) use ($status) {
                    $q->where('review_status', $status);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('animals.index', compact('animals', 'statusFilter'));
    }

    /**
     * Menampilkan formulir Promosikan Hewan.
     */
    public function create(): View
    {
        abort_unless(auth()->user()->can('animals.create') || auth()->user()->can('adoption-announcements.create'), 403, 'Anda tidak memiliki izin mendaftarkan hewan atau membuat pengumuman.');
        $categories = AnimalCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        $animalTypes = AnimalType::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('animals.create', compact(
            'categories',
            'animalTypes'
        ));
    }

    /**
     * Menyimpan data hewan, foto, dan Pengumuman Adopsi.
     */
    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->can('animals.create') || auth()->user()->can('adoption-announcements.create'), 403, 'Anda tidak memiliki izin mendaftarkan hewan atau membuat pengumuman.');
        $validated = $request->validate([
            'animal_category_id' => [
                'required',
                Rule::exists('animal_categories', 'id')->where(function ($query) {
                    $query->where('is_active', true);
                }),
            ],
            'animal_type_id' => [
                'required',
                Rule::exists('animal_types', 'id')->where(function ($query) use ($request) {
                    $query->where('is_active', true)
                        ->where('animal_category_id', $request->input('animal_category_id'));
                }),
            ],
            'custom_animal_type' => ['nullable', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:100'],
            'breed' => ['nullable', 'string', 'max:100'],
            'sex' => ['required', Rule::in(['male', 'female'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'age_description' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],

            'health_condition' => ['required', 'string', 'max:3000'],
            'special_needs' => ['nullable', 'string', 'max:3000'],
            'vaccination_status' => [
                'required',
                Rule::in(['complete', 'incomplete', 'unknown']),
            ],
            'sterilization_status' => [
                'required',
                Rule::in(['sterilized', 'not_sterilized', 'unknown']),
            ],

            // Sesuai PDF hal. 43, 44 & 47: Minimal 3 foto dan maksimal 6 foto
            'photos' => ['required', 'array', 'min:3', 'max:6'],
            'photos.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048', // maks 2 MB sesuai PDF
            ],
            'photo_consent' => ['required', 'accepted'],
            'primary_photo_index' => ['nullable', 'integer', 'min:0', 'max:5'],

            'title' => ['required', 'string', 'max:255'],
            'story' => ['required', 'string', 'max:5000'],
            'adoption_reason' => ['required', 'string', 'max:3000'],
            'adoption_requirements' => ['required', 'string', 'max:3000'],
            'urgency_level' => [
                'required',
                Rule::in(['normal', 'urgent', 'very_urgent']),
            ],

            'province' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],

            'expires_at' => ['required', 'date', 'after:today'],
        ], $this->animalValidationMessages());

        if ($request->hasFile('photos')) {
            AnimalPhotoValidator::validateUniqueFiles($request->file('photos'));
        }

        $selectedType = AnimalType::with('animalCategory')
            ->findOrFail($validated['animal_type_id']);

        if (
            $selectedType->name === 'Lainnya' &&
            empty(trim($validated['custom_animal_type'] ?? ''))
        ) {
            throw ValidationException::withMessages([
                'custom_animal_type' => 'Silakan masukkan nama jenis hewan spesifik yang ingin diajukan.',
            ]);
        }

        $storedPhotos = [];

        try {
            DB::transaction(function () use (
                $validated,
                $request,
                $selectedType,
                &$storedPhotos
            ) {
                $animalType = $selectedType;
                $customTypeName = null;

                // Alur PDF hal. 20: Jika jenis 'Lainnya', catat permohonan jenis hewan baru
                if ($selectedType->name === 'Lainnya') {
                    $customTypeName = trim($validated['custom_animal_type']);

                    // Buat request jenis baru yang menunggu pemeriksaan Petugas
                    AnimalTypeRequest::create([
                        'animal_category_id' => $validated['animal_category_id'],
                        'user_id' => auth()->id(),
                        'requested_name' => $customTypeName,
                        'status' => 'pending',
                    ]);
                }

                $animal = auth()->user()->animals()->create([
                    'animal_type_id' => $animalType->id,
                    'name' => $validated['name'],
                    'breed' => $customTypeName ?: ($validated['breed'] ?? null),
                    'sex' => $validated['sex'],
                    'birth_date' => $validated['birth_date'] ?? null,
                    'age_description' => $validated['age_description'],
                    'description' => $validated['description'],
                    'health_condition' => $validated['health_condition'],
                    'special_needs' => $validated['special_needs'] ?? null,
                    'vaccination_status' => $validated['vaccination_status'],
                    'sterilization_status' => $validated['sterilization_status'],
                ]);

                $primaryIndex = (int) ($request->input('primary_photo_index', 0));

                foreach ($request->file('photos') as $index => $photo) {
                    $path = $photo->store('animals/' . $animal->id, 'public');
                    $storedPhotos[] = $path;

                    $animal->photos()->create([
                        'photo_path' => $path,
                        'is_primary' => $index === $primaryIndex,
                        'sort_order' => $index,
                    ]);
                }

                $baseSlug = Str::slug($validated['title']);
                $slug = $baseSlug;
                $counter = 1;

                while (AdoptionAnnouncement::where('slug', $slug)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }

                $announcement = $animal->adoptionAnnouncements()->create([
                    'title' => $validated['title'],
                    'slug' => $slug,
                    'story' => $validated['story'],
                    'adoption_reason' => $validated['adoption_reason'],
                    'adoption_requirements' => $validated['adoption_requirements'],
                    'urgency_level' => $validated['urgency_level'],
                    'province' => $validated['province'],
                    'city' => $validated['city'],
                    'district' => $validated['district'] ?? null,
                    'review_status' => 'pending',
                    'publication_status' => 'unpublished',
                    'expires_at' => $validated['expires_at'],
                ]);

                if (class_exists(ActivityLog::class)) {
                    ActivityLog::record(
                        'created',
                        'Member mengajukan Pengumuman Adopsi baru untuk hewan: ' . $animal->name,
                        $announcement
                    );
                }
            });
        } catch (\Throwable $exception) {
            foreach ($storedPhotos as $path) {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return redirect()
            ->route('member.animals.index')
            ->with('success', 'Pengumuman Adopsi berhasil dikirim dan masuk ke antrean verifikasi Petugas.');
    }

    /**
     * Menampilkan detail hewan.
     */
    public function show(Animal $animal): View
    {
        $this->authorizeOwnership($animal);

        $animal->load([
            'animalType.animalCategory',
            'photos',
            'adoptionAnnouncements.reviews.reviewer',
        ]);

        return view('animals.show', compact('animal'));
    }

    /**
     * Menampilkan formulir edit Pengumuman Adopsi.
     */
    public function edit(Animal $animal): View
    {
        abort_unless(auth()->user()->can('animals.update-own') || auth()->user()->can('adoption-announcements.update-own'), 403, 'Anda tidak memiliki izin mengubah data hewan milik sendiri.');
        $this->authorizeOwnership($animal);

        $announcement = $animal->adoptionAnnouncements()
            ->with('reviews.reviewer')
            ->firstOrFail();

        abort_unless(
            $announcement->review_status === 'revision_requested',
            403,
            'Pengumuman ini tidak sedang dalam status menunggu perbaikan.'
        );

        $animal->load([
            'animalType.animalCategory',
            'photos',
        ]);

        $animalTypes = AnimalType::with('animalCategory')
            ->where('is_active', true)
            ->whereHas('animalCategory', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        return view('animals.edit', compact(
            'animal',
            'animalTypes',
            'announcement'
        ));
    }

    /**
     * Memperbarui data hewan dan mengirim ulang Pengumuman Adopsi.
     */
    public function update(Request $request, Animal $animal): RedirectResponse
    {
        abort_unless(auth()->user()->can('animals.update-own') || auth()->user()->can('adoption-announcements.update-own'), 403, 'Anda tidak memiliki izin mengubah data hewan milik sendiri.');
        $this->authorizeOwnership($animal);

        $announcement = $animal->adoptionAnnouncements()
            ->firstOrFail();

        abort_unless(
            $announcement->review_status === 'revision_requested',
            403,
            'Pengumuman ini tidak sedang dalam status menunggu perbaikan.'
        );

        $validated = $request->validate([
            'animal_type_id' => [
                'required',
                Rule::exists('animal_types', 'id')->where(function ($query) {
                    $query->where('is_active', true);
                }),
            ],
            'name' => ['required', 'string', 'max:100'],
            'breed' => ['nullable', 'string', 'max:100'],
            'sex' => ['required', Rule::in(['male', 'female'])],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'age_description' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],

            'health_condition' => ['required', 'string', 'max:3000'],
            'special_needs' => ['nullable', 'string', 'max:3000'],
            'vaccination_status' => [
                'required',
                Rule::in(['complete', 'incomplete', 'unknown']),
            ],
            'sterilization_status' => [
                'required',
                Rule::in(['sterilized', 'not_sterilized', 'unknown']),
            ],

            'photos' => ['nullable', 'array', 'min:3', 'max:6'],
            'photos.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'photo_consent' => [
                Rule::requiredIf($request->hasFile('photos')),
                'accepted',
            ],

            'title' => ['required', 'string', 'max:255'],
            'story' => ['required', 'string', 'max:5000'],
            'adoption_reason' => ['required', 'string', 'max:3000'],
            'adoption_requirements' => ['required', 'string', 'max:3000'],
            'urgency_level' => [
                'required',
                Rule::in(['normal', 'urgent', 'very_urgent']),
            ],

            'province' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'district' => ['nullable', 'string', 'max:255'],

            'expires_at' => ['required', 'date', 'after:today'],
        ], $this->animalValidationMessages());

        if ($request->hasFile('photos')) {
            AnimalPhotoValidator::validateUniqueFiles($request->file('photos'));
        }

        if (!$this->hasFormChanges([
            [$animal->animal_type_id, $validated['animal_type_id']],
            [$animal->name, $validated['name']],
            [$animal->breed, $validated['breed'] ?? null],
            [$animal->sex, $validated['sex']],
            [$animal->birth_date, $validated['birth_date'] ?? null, 'date'],
            [$animal->age_description, $validated['age_description']],
            [$animal->description, $validated['description']],
            [$animal->health_condition, $validated['health_condition']],
            [$animal->special_needs, $validated['special_needs'] ?? null],
            [$animal->vaccination_status, $validated['vaccination_status']],
            [$animal->sterilization_status, $validated['sterilization_status']],
            [$announcement->title, $validated['title']],
            [$announcement->story, $validated['story']],
            [$announcement->adoption_reason, $validated['adoption_reason']],
            [$announcement->adoption_requirements, $validated['adoption_requirements']],
            [$announcement->urgency_level, $validated['urgency_level']],
            [$announcement->province, $validated['province']],
            [$announcement->city, $validated['city']],
            [$announcement->district, $validated['district'] ?? null],
            [$announcement->expires_at, $validated['expires_at'], 'date'],
        ], $request, ['photos'])) {
            return $this->noChangesRedirect();
        }

        $newPhotoPaths = [];
        $oldPhotoPaths = [];

        try {
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photo) {
                    $path = $photo->store('animals/' . $animal->id, 'public');
                    $newPhotoPaths[] = $path;
                }
            }

            DB::transaction(function () use (
                $validated,
                $animal,
                $announcement,
                $newPhotoPaths,
                &$oldPhotoPaths
            ) {
                $lockedAnnouncement = AdoptionAnnouncement::whereKey($announcement->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedAnnouncement->review_status !== 'revision_requested') {
                    throw ValidationException::withMessages([
                        'announcement' => 'Status pengumuman sudah diperbarui oleh sistem.',
                    ]);
                }

                $animal->update([
                    'animal_type_id' => $validated['animal_type_id'],
                    'name' => $validated['name'],
                    'breed' => $validated['breed'] ?? null,
                    'sex' => $validated['sex'],
                    'birth_date' => $validated['birth_date'] ?? null,
                    'age_description' => $validated['age_description'],
                    'description' => $validated['description'],
                    'health_condition' => $validated['health_condition'],
                    'special_needs' => $validated['special_needs'] ?? null,
                    'vaccination_status' => $validated['vaccination_status'],
                    'sterilization_status' => $validated['sterilization_status'],
                ]);

                // Ganti foto lama jika Member mengunggah foto baru
                if (count($newPhotoPaths) > 0) {
                    $oldPhotos = $animal->photos()->get();

                    foreach ($oldPhotos as $oldPhoto) {
                        $oldPhotoPaths[] = $oldPhoto->photo_path;
                    }

                    $animal->photos()->delete();

                    foreach ($newPhotoPaths as $index => $path) {
                        $animal->photos()->create([
                            'photo_path' => $path,
                            'is_primary' => $index === 0,
                            'sort_order' => $index,
                        ]);
                    }
                }

                $slug = $lockedAnnouncement->slug;
                if ($lockedAnnouncement->title !== $validated['title']) {
                    $baseSlug = Str::slug($validated['title']);
                    $slug = $baseSlug;
                    $counter = 1;

                    while (
                        AdoptionAnnouncement::where('slug', $slug)
                            ->where('id', '!=', $lockedAnnouncement->id)
                            ->exists()
                    ) {
                        $slug = $baseSlug . '-' . $counter++;
                    }
                }

                $lockedAnnouncement->update([
                    'title' => $validated['title'],
                    'slug' => $slug,
                    'story' => $validated['story'],
                    'adoption_reason' => $validated['adoption_reason'],
                    'adoption_requirements' => $validated['adoption_requirements'],
                    'urgency_level' => $validated['urgency_level'],
                    'province' => $validated['province'],
                    'city' => $validated['city'],
                    'district' => $validated['district'] ?? null,
                    'expires_at' => $validated['expires_at'],
                    'review_status' => 'pending',
                    'publication_status' => 'unpublished',
                    'published_at' => null,
                ]);

                if (class_exists(ActivityLog::class)) {
                    ActivityLog::record(
                        'updated',
                        'Member mengirim ulang perbaikan Pengumuman Adopsi: ' . $animal->name,
                        $lockedAnnouncement
                    );
                }
            });

            foreach ($oldPhotoPaths as $path) {
                Storage::disk('public')->delete($path);
            }
        } catch (\Throwable $exception) {
            foreach ($newPhotoPaths as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $exception;
        }

        return redirect()
            ->route('member.animals.show', $animal)
            ->with('success', 'Perbaikan berhasil dikirim. Pengumuman kembali masuk ke antrean pemeriksaan Petugas.');
    }

    /**
     * Menghapus data hewan.
     */
    public function destroy(Animal $animal): RedirectResponse
    {
        abort_unless(auth()->user()->can('animals.delete-own') || auth()->user()->can('adoption-announcements.delete-own'), 403, 'Anda tidak memiliki izin menghapus data hewan milik sendiri.');
        $this->authorizeOwnership($animal);

        // Hanya izinkan hapus jika belum dipublikasikan atau pengumuman ditolak
        $activeAnnouncement = $animal->adoptionAnnouncements()
            ->whereIn('review_status', ['approved', 'pending'])
            ->exists();

        abort_if(
            $activeAnnouncement,
            403,
            'Hewan yang sedang aktif dipromosikan atau dalam antrean pemeriksaan tidak dapat dihapus.'
        );

        // Hapus berkas foto fisik
        foreach ($animal->photos as $photo) {
            if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                Storage::disk('public')->delete($photo->photo_path);
            }
        }

        if (class_exists(ActivityLog::class)) {
            ActivityLog::record(
                'deleted',
                'Member menghapus data hewan: ' . $animal->name,
                $animal
            );
        }

        $animal->delete();

        return redirect()
            ->route('member.animals.index')
            ->with('success', 'Data hewan berhasil dihapus dari sistem.');
    }

    /**
     * Memastikan hewan merupakan milik pengguna yang login.
     */
    private function authorizeOwnership(Animal $animal): void
    {
        abort_unless(
            $animal->user_id === auth()->id(),
            403,
            'Kamu tidak memiliki akses ke data hewan ini.'
        );
    }

    /**
     * Pesan validasi khusus berbahasa Indonesia untuk form data hewan & pengumuman.
     */
    private function animalValidationMessages(): array
    {
        return [
            'animal_category_id.required' => 'Silakan pilih kategori hewan terlebih dahulu.',
            'animal_category_id.exists' => 'Kategori hewan yang dipilih tidak valid.',
            'animal_type_id.required' => 'Silakan pilih jenis hewan terlebih dahulu.',
            'animal_type_id.exists' => 'Jenis hewan yang dipilih tidak valid atau tidak sesuai kategori.',
            'name.required' => 'Nama hewan wajib diisi.',
            'name.max' => 'Nama hewan maksimal 100 karakter.',
            'sex.required' => 'Silakan pilih jenis kelamin hewan terlebih dahulu.',
            'sex.in' => 'Jenis kelamin hewan tidak valid.',
            'birth_date.date' => 'Format tanggal lahir hewan tidak valid.',
            'birth_date.before_or_equal' => 'Tanggal lahir hewan tidak boleh melebihi hari ini.',
            'age_description.required' => 'Perkiraan usia hewan wajib diisi.',
            'age_description.max' => 'Perkiraan usia hewan maksimal 100 karakter.',
            'description.required' => 'Deskripsi singkat hewan wajib diisi.',
            'health_condition.required' => 'Kondisi kesehatan hewan wajib dijelaskan.',
            'vaccination_status.required' => 'Silakan pilih status vaksinasi hewan.',
            'vaccination_status.in' => 'Status vaksinasi tidak valid.',
            'sterilization_status.required' => 'Silakan pilih status sterilisasi hewan.',
            'sterilization_status.in' => 'Status sterilisasi tidak valid.',
            'photos.required' => 'Foto hewan wajib diunggah.',
            'photos.min' => 'Wajib mengunggah minimal 3 foto hewan agar calon adopter dapat menilai kondisi hewan dengan baik.',
            'photos.max' => 'Maksimal 6 foto hewan.',
            'photos.*.required' => 'Setiap foto hewan yang dipilih harus valid.',
            'photos.*.image' => 'File yang diunggah harus berupa gambar.',
            'photos.*.mimes' => 'Format foto yang didukung: JPG, JPEG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
            'photo_consent.required' => 'Anda harus menyatakan bahwa foto menampilkan hewan yang sama dan tidak ada foto yang sama berulang.',
            'photo_consent.accepted' => 'Persetujuan ketentuan foto wajib dicentang sebelum pengumuman dikirim.',
            'title.required' => 'Judul pengumuman adopsi wajib diisi.',
            'title.max' => 'Judul pengumuman adopsi maksimal 255 karakter.',
            'story.required' => 'Cerita atau latar belakang hewan wajib diisi.',
            'adoption_reason.required' => 'Alasan adopsi wajib dijelaskan.',
            'adoption_requirements.required' => 'Syarat adopsi wajib ditentukan.',
            'urgency_level.required' => 'Silakan pilih tingkat urgensi pengumuman.',
            'urgency_level.in' => 'Tingkat urgensi yang dipilih tidak valid.',
            'province.required' => 'Provinsi lokasi hewan wajib diisi.',
            'city.required' => 'Kota/Kabupaten lokasi hewan wajib diisi.',
            'expires_at.required' => 'Batas waktu pengumuman wajib ditentukan.',
            'expires_at.date' => 'Format tanggal batas waktu pengumuman tidak valid.',
            'expires_at.after' => 'Batas waktu pengumuman harus berupa tanggal setelah hari ini.',
        ];
    }
}
