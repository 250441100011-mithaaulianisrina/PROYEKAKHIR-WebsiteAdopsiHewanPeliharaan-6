<?php

namespace App\Http\Controllers;

use App\Models\AdoptionAnnouncement;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\Article;
use App\Models\Faq;
use App\Models\Partner;

class HomeController extends Controller
{
    public function index()
    {
        $featuredAnnouncements = AdoptionAnnouncement::query()
            ->with([
                'animal.animalType.animalCategory',
                'animal.photos',
            ])
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhereDate('expires_at', '>=', now()->toDateString());
            })
            ->whereHas('animal', function ($query) {
                $query->whereNull('deleted_at');
            })
            ->orderByRaw("CASE urgency_level WHEN 'very_urgent' THEN 1 WHEN 'urgent' THEN 2 ELSE 3 END")
            ->latest('published_at')
            ->limit(6)
            ->get();

        // Ambil kategori & jenis dari database untuk tautan filter katalog yang akurat
        $categoriesByName = AnimalCategory::whereIn('name', ['Mamalia', 'Burung', 'Ikan'])
            ->pluck('id', 'name');
        $typesByName = AnimalType::whereIn('name', ['Kucing', 'Anjing', 'Kelinci'])
            ->get()
            ->keyBy('name');

        $mamaliaId = $categoriesByName['Mamalia'] ?? null;

        $categoryRoutes = [
            'kucing' => isset($typesByName['Kucing'])
                ? route('public.announcements.index', [
                    'category' => $typesByName['Kucing']->animal_category_id ?? $mamaliaId,
                    'type' => $typesByName['Kucing']->id,
                ])
                : route('public.announcements.index', ['search' => 'Kucing']),
            'anjing' => isset($typesByName['Anjing'])
                ? route('public.announcements.index', [
                    'category' => $typesByName['Anjing']->animal_category_id ?? $mamaliaId,
                    'type' => $typesByName['Anjing']->id,
                ])
                : route('public.announcements.index', ['search' => 'Anjing']),
            'kelinci' => isset($typesByName['Kelinci'])
                ? route('public.announcements.index', [
                    'category' => $typesByName['Kelinci']->animal_category_id ?? $mamaliaId,
                    'type' => $typesByName['Kelinci']->id,
                ])
                : route('public.announcements.index', ['search' => 'Kelinci']),
            'burung' => isset($categoriesByName['Burung'])
                ? route('public.announcements.index', ['category' => $categoriesByName['Burung']])
                : route('public.announcements.index', ['search' => 'Burung']),
            'ikan' => isset($categoriesByName['Ikan'])
                ? route('public.announcements.index', ['category' => $categoriesByName['Ikan']])
                : route('public.announcements.index', ['search' => 'Ikan']),
            'lainnya' => route('public.announcements.index'),
        ];

        $partners = Partner::where('partnership_status', 'active')
            ->orderByDesc('is_verified')
            ->latest()
            ->limit(3)
            ->get();

        $articles = Article::published()
            ->latest('published_at')
            ->limit(3)
            ->get();

        $faqs = Faq::where('is_active', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        return view('home', compact(
            'featuredAnnouncements',
            'categoryRoutes',
            'partners',
            'articles',
            'faqs'
        ));
    }
}
