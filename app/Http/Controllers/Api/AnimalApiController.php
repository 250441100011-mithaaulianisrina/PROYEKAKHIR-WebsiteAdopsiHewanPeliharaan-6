<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AdoptionAnnouncement;
use App\Models\AnimalCategory;
use App\Models\Partner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnimalApiController extends Controller
{
    /**
     * RESTful API: Katalog Satwa Tersedia untuk Adopsi
     */
    public function index(Request $request): JsonResponse
    {
        $query = AdoptionAnnouncement::with([
            'animal.photos',
            'animal.animalType.animalCategory',
            'animal.user',
        ])
            ->where('publication_status', 'published')
            ->where('review_status', 'approved');

        if ($request->filled('kategori')) {
            $query->whereHas('animal.animalType.animalCategory', function ($q) use ($request) {
                $q->where('slug', $request->kategori);
            });
        }

        if ($request->filled('jenis')) {
            $query->whereHas('animal.animalType', function ($q) use ($request) {
                $q->where('slug', $request->jenis);
            });
        }

        if ($request->filled('kota')) {
            $query->where('city', 'like', "%{$request->kota}%");
        }

        if ($request->filled('urgensi')) {
            $query->where('urgency_level', $request->urgensi);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhereHas('animal', function ($qa) use ($search) {
                        $qa->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $perPage = min($request->integer('per_page', 12), 50);
        $announcements = $query->latest('published_at')->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'message' => 'Data katalog satwa adopsi berhasil diambil.',
            'meta' => [
                'current_page' => $announcements->currentPage(),
                'last_page' => $announcements->lastPage(),
                'per_page' => $announcements->perPage(),
                'total' => $announcements->total(),
            ],
            'data' => $announcements->map(fn ($item) => [
                'id' => $item->id,
                'slug' => $item->slug,
                'title' => $item->title,
                'urgency_level' => $item->urgency_level,
                'city' => $item->city,
                'province' => $item->province,
                'published_at' => $item->published_at?->toIso8601String(),
                'animal' => [
                    'id' => $item->animal->id,
                    'name' => $item->animal->name,
                    'category' => $item->animal->animalType?->animalCategory?->name,
                    'type' => $item->animal->animalType?->name,
                    'sex' => $item->animal->sex,
                    'age' => $item->animal->age_description,
                    'vaccination_status' => $item->animal->vaccination_status,
                    'sterilization_status' => $item->animal->sterilization_status,
                    'health_condition' => $item->animal->health_condition,
                    'primary_photo' => $item->animal->photos->firstWhere('is_primary', true)?->photo_path
                        ? asset('storage/' . $item->animal->photos->firstWhere('is_primary', true)->photo_path)
                        : null,
                    'photos' => $item->animal->photos->map(fn ($p) => asset('storage/' . $p->photo_path)),
                ],
            ]),
        ]);
    }

    /**
     * RESTful API: Detail Satwa berdasarkan Slug
     */
    public function show(string $slug): JsonResponse
    {
        $item = AdoptionAnnouncement::with([
            'animal.photos',
            'animal.animalType.animalCategory',
            'animal.user',
        ])
            ->where('slug', $slug)
            ->first();

        if (!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Satwa tidak ditemukan atau telah nonaktif.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail satwa berhasil diambil.',
            'data' => [
                'id' => $item->id,
                'slug' => $item->slug,
                'title' => $item->title,
                'story' => $item->story,
                'adoption_reason' => $item->adoption_reason,
                'adoption_requirements' => $item->adoption_requirements,
                'urgency_level' => $item->urgency_level,
                'location' => [
                    'province' => $item->province,
                    'city' => $item->city,
                    'district' => $item->district,
                ],
                'published_at' => $item->published_at?->toIso8601String(),
                'animal' => [
                    'name' => $item->animal->name,
                    'category' => $item->animal->animalType?->animalCategory?->name,
                    'type' => $item->animal->animalType?->name,
                    'sex' => $item->animal->sex,
                    'age' => $item->animal->age_description,
                    'birth_date' => $item->animal->birth_date?->toDateString(),
                    'vaccination_status' => $item->animal->vaccination_status,
                    'sterilization_status' => $item->animal->sterilization_status,
                    'health_condition' => $item->animal->health_condition,
                    'special_needs' => $item->animal->special_needs,
                    'description' => $item->animal->description,
                    'photos' => $item->animal->photos->map(fn ($p) => [
                        'url' => asset('storage/' . $p->photo_path),
                        'is_primary' => (bool)$p->is_primary,
                    ]),
                ],
                'owner' => [
                    'name' => $item->animal->user->name,
                    'city' => $item->animal->user->city,
                    'avatar' => $item->animal->user->avatar_url,
                ],
            ],
        ]);
    }

    /**
     * RESTful API: Daftar Kategori & Jenis
     */
    public function categories(): JsonResponse
    {
        $categories = AnimalCategory::with(['animalTypes' => fn ($q) => $q->where('is_active', true)])
            ->where('is_active', true)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $categories->map(fn ($cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug,
                'types' => $cat->animalTypes->map(fn ($t) => [
                    'id' => $t->id,
                    'name' => $t->name,
                    'slug' => $t->slug,
                ]),
            ]),
        ]);
    }

    /**
     * RESTful API: Statistik Platform
     */
    public function statistics(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'total_animals_published' => AdoptionAnnouncement::where('publication_status', 'published')->count(),
                'total_animals_adopted' => AdoptionAnnouncement::where('publication_status', 'adopted')->count(),
                'active_shelter_partners' => Partner::where('partnership_status', 'active')->count(),
            ],
        ]);
    }
}
