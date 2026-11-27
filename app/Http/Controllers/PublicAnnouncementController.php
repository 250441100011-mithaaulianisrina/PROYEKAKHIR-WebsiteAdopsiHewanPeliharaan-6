<?php

namespace App\Http\Controllers;

use App\Models\AdoptionAnnouncement;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use Illuminate\Http\Request;

class PublicAnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer'],
            'type' => ['nullable', 'integer'],
            'province' => ['nullable', 'string', 'max:100'],
            'city' => ['nullable', 'string', 'max:100'],
            'sex' => ['nullable', 'in:male,female'],
            'urgency' => ['nullable', 'in:normal,urgent,very_urgent'],
            'status' => ['nullable', 'in:published,adopted,all'],
            'sort' => ['nullable', 'in:latest,oldest,urgent,name_asc'],
        ]);

        $sort = $filters['sort'] ?? 'latest';
        $pubFilter = $filters['status'] ?? 'published';

        // Pastikan kategori & jenis hewan saling sinkron bila salah satu dipilih
        if (!empty($filters['type'])) {
            $selectedType = AnimalType::find($filters['type']);
            if ($selectedType) {
                $filters['category'] = $selectedType->animal_category_id;
            }
        }

        $announcements = AdoptionAnnouncement::query()
            ->with([
                'animal.animalType.animalCategory',
                'animal.photos',
            ])
            ->where('review_status', 'approved')
            ->when($pubFilter === 'adopted', function ($query) {
                $query->where('publication_status', 'adopted');
            })
            ->when($pubFilter === 'all', function ($query) {
                $query->where(function ($sub) {
                    $sub->where('publication_status', 'adopted')
                        ->orWhere(function ($pub) {
                            $pub->where('publication_status', 'published')
                                ->where(function ($exp) {
                                    $exp->whereNull('expires_at')
                                        ->orWhereDate('expires_at', '>=', now()->toDateString());
                                });
                        });
                });
            })
            ->when($pubFilter === 'published', function ($query) {
                $query->where('publication_status', 'published')
                    ->where(function ($exp) {
                        $exp->whereNull('expires_at')
                            ->orWhereDate('expires_at', '>=', now()->toDateString());
                    });
            })
            ->whereHas('animal', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhereHas('animal', function ($animalQuery) use ($search) {
                            $animalQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('breed', 'like', "%{$search}%");
                        });
                });
            })
            ->when($filters['category'] ?? null, function ($query, $categoryId) {
                $query->whereHas('animal.animalType', function ($typeQuery) use ($categoryId) {
                    $typeQuery->where('animal_category_id', $categoryId);
                });
            })
            ->when($filters['type'] ?? null, function ($query, $typeId) {
                $query->whereHas('animal', function ($animalQuery) use ($typeId) {
                    $animalQuery->where('animal_type_id', $typeId);
                });
            })
            ->when($filters['province'] ?? null, function ($query, $province) {
                $query->where('province', $province);
            })
            ->when($filters['city'] ?? null, function ($query, $city) {
                $query->where('city', $city);
            })
            ->when($filters['sex'] ?? null, function ($query, $sex) {
                $query->whereHas('animal', function ($animalQuery) use ($sex) {
                    $animalQuery->where('sex', $sex);
                });
            })
            ->when($filters['urgency'] ?? null, function ($query, $urgency) {
                $query->where('urgency_level', $urgency);
            })
            ->when($sort === 'oldest', fn ($q) => $q->oldest('published_at'))
            ->when($sort === 'urgent', fn ($q) => $q->orderByRaw("CASE urgency_level WHEN 'very_urgent' THEN 1 WHEN 'urgent' THEN 2 ELSE 3 END")->latest('published_at'))
            ->when($sort === 'name_asc', fn ($q) => $q->orderBy(
                \App\Models\Animal::select('name')
                    ->whereColumn('animals.id', 'adoption_announcements.animal_id')
                    ->limit(1)
            ))
            ->when($sort === 'latest', fn ($q) => $q->latest('published_at'))
            ->paginate(12)
            ->withQueryString();

        $categories = AnimalCategory::where('is_active', true)
            ->orderBy('name')
            ->get();

        $animalTypes = AnimalType::where('is_active', true)
            ->orderBy('name')
            ->get();

        $provinces = AdoptionAnnouncement::query()
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->whereNotNull('province')
            ->distinct()
            ->orderBy('province')
            ->pluck('province');

        $cities = AdoptionAnnouncement::query()
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->whereNotNull('city')
            ->when($filters['province'] ?? null, function ($query, $province) {
                $query->where('province', $province);
            })
            ->distinct()
            ->orderBy('city')
            ->pluck('city');

        $favoritedIds = [];
        if (auth()->check()) {
            $favoritedIds = \App\Models\AdoptionFavorite::where('user_id', auth()->id())
                ->pluck('adoption_announcement_id')
                ->toArray();
        }

        return view('public.announcements.index', compact(
            'announcements',
            'categories',
            'animalTypes',
            'provinces',
            'cities',
            'filters',
            'sort',
            'favoritedIds'
        ));
    }

    public function show(string $slug)
    {
        $announcement = AdoptionAnnouncement::query()
            ->with([
                'animal.animalType.animalCategory',
                'animal.photos',
                'animal.user',
            ])
            ->where('slug', $slug)
            ->where('review_status', 'approved')
            ->where(function ($query) {
                $query->where('publication_status', 'adopted')
                    ->orWhere(function ($pub) {
                        $pub->where('publication_status', 'published')
                            ->where(function ($exp) {
                                $exp->whereNull('expires_at')
                                    ->orWhereDate('expires_at', '>=', now()->toDateString());
                            });
                    });
            })
            ->firstOrFail();

        $isFavorited = false;
        if (auth()->check()) {
            $isFavorited = \App\Models\AdoptionFavorite::where('user_id', auth()->id())
                ->where('adoption_announcement_id', $announcement->id)
                ->exists();
        }

        return view('public.announcements.show', compact('announcement', 'isFavorited'));
    }

    public function redirectAction(Request $request, string $slug, string $action)
    {
        if (!in_array($action, ['consult', 'adopt', 'favorite'], true)) {
            abort(404);
        }

        $announcement = AdoptionAnnouncement::where('slug', $slug)
            ->where('review_status', 'approved')
            ->firstOrFail();

        $targetUrl = match ($action) {
            'consult' => route('conversations.consult', $announcement->slug),
            'adopt' => route('member.applications.create', $announcement->slug),
            'favorite' => route('public.announcements.show', $announcement->slug),
        };

        if ($request->user()) {
            return redirect()->to($targetUrl);
        }

        $request->session()->put('url.intended', $targetUrl);

        $infoMessage = match ($action) {
            'consult' => 'Silakan login terlebih dahulu untuk bertanya lebih lanjut mengenai hewan ini.',
            'adopt' => 'Login diperlukan sebelum mengajukan adopsi. Jika belum memiliki akun, Anda dapat memilih Registrasi.',
            'favorite' => 'Untuk menyimpan hewan ke daftar favorit, silakan login terlebih dahulu.',
        };

        return redirect()
            ->route('login')
            ->with('info', $infoMessage);
    }
}
