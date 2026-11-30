<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\AdoptionHandover;
use App\Models\Article;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\PartnerCoordination;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Bangun daftar bulan dan key Y-m dalam zona waktu Asia/Jakarta.
     */
    private function buildMonthBuckets(int $monthsCount): array
    {
        $nowWib = Carbon::now('Asia/Jakarta');
        $rangeStart = $nowWib->copy()->subMonths($monthsCount - 1)->startOfMonth();
        $rangeEnd = $nowWib->copy()->endOfMonth();

        $labels = [];
        $keys = [];
        for ($i = $monthsCount - 1; $i >= 0; $i--) {
            $date = $nowWib->copy()->subMonths($i);
            $labels[] = $date->translatedFormat('M Y');
            $keys[] = $date->format('Y-m');
        }

        return [$rangeStart, $rangeEnd, $labels, $keys];
    }

    /**
     * Kelompokkan koleksi timestamp ke bucket bulanan (Y-m, Asia/Jakarta).
     */
    private function mapTimestampsToMonths(iterable $timestamps, array $monthKeys): array
    {
        $counts = array_fill_keys($monthKeys, 0);

        foreach ($timestamps as $ts) {
            if (!$ts) {
                continue;
            }
            $key = Carbon::parse($ts)->timezone('Asia/Jakarta')->format('Y-m');
            if (array_key_exists($key, $counts)) {
                $counts[$key]++;
            }
        }

        return array_values($counts);
    }

    /**
     * Hitung jumlah hewan aktif per kategori dalam satu query agregasi (kompatibel MySQL, PostgreSQL, SQLite).
     */
    private function categoryAnimalCounts(): Collection
    {
        return AnimalCategory::query()
            ->leftJoin('animal_types', 'animal_categories.id', '=', 'animal_types.animal_category_id')
            ->leftJoin('animals', function ($join) {
                $join->on('animal_types.id', '=', 'animals.animal_type_id')
                    ->whereNull('animals.deleted_at');
            })
            ->selectRaw('animal_categories.id, animal_categories.name, COUNT(DISTINCT animals.id) as animals_count')
            ->groupBy('animal_categories.id', 'animal_categories.name')
            ->orderBy('animal_categories.name')
            ->get();
    }

    /**
     * Dashboard Super Admin: Kendali Penuh & Statistik Global
     */
    public function superAdmin(Request $request): View
    {
        $period = $request->query('period', '6m');
        $monthsCount = match ($period) {
            '3m' => 3,
            '12m' => 12,
            default => 6,
        };

        $roleCounts = DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_type', User::class)
            ->selectRaw('roles.name as role_name, COUNT(*) as total')
            ->groupBy('roles.name')
            ->pluck('total', 'role_name');

        $announcementAgg = AdoptionAnnouncement::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN review_status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN review_status = 'approved' THEN 1 ELSE 0 END) as approved_count,
            SUM(CASE WHEN review_status = 'revision_requested' THEN 1 ELSE 0 END) as revision_count,
            SUM(CASE WHEN review_status = 'rejected' THEN 1 ELSE 0 END) as rejected_count,
            SUM(CASE WHEN publication_status = 'published' THEN 1 ELSE 0 END) as published_count,
            SUM(CASE WHEN publication_status = 'published' AND urgency_level IN ('urgent', 'very_urgent') THEN 1 ELSE 0 END) as very_urgent_published,
            SUM(CASE WHEN urgency_level = 'normal' THEN 1 ELSE 0 END) as urgency_normal,
            SUM(CASE WHEN urgency_level = 'urgent' THEN 1 ELSE 0 END) as urgency_urgent,
            SUM(CASE WHEN urgency_level = 'very_urgent' THEN 1 ELSE 0 END) as urgency_very_urgent
        ")->first();

        $applicationAgg = AdoptionApplication::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN status IN ('pending', 'in_review') THEN 1 ELSE 0 END) as processing_count,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_count
        ")->first();

        $handoverAgg = AdoptionHandover::selectRaw("
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
            SUM(CASE WHEN status IN ('waiting_confirmation', 'partially_confirmed') THEN 1 ELSE 0 END) as pending_count
        ")->first();

        $partnerAgg = Partner::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN partnership_status = 'active' THEN 1 ELSE 0 END) as active_count
        ")->first();

        $faqAgg = Faq::selectRaw('
            COUNT(*) as total,
            SUM(CASE WHEN is_active THEN 1 ELSE 0 END) as active_count
        ')->first();

        $stats = [
            'total_users' => User::count(),
            'total_super_admins' => (int) ($roleCounts['Super Admin'] ?? 0),
            'total_petugas' => (int) ($roleCounts['Petugas'] ?? 0),
            'total_members' => (int) ($roleCounts['Member'] ?? 0),
            'total_animals' => Animal::count(),
            'total_announcements' => (int) ($announcementAgg->total ?? 0),
            'pending_announcements' => (int) ($announcementAgg->pending_count ?? 0),
            'approved_announcements' => (int) ($announcementAgg->approved_count ?? 0),
            'revision_announcements' => (int) ($announcementAgg->revision_count ?? 0),
            'rejected_announcements' => (int) ($announcementAgg->rejected_count ?? 0),
            'published_announcements' => (int) ($announcementAgg->published_count ?? 0),
            'total_applications' => (int) ($applicationAgg->total ?? 0),
            'processing_applications' => (int) ($applicationAgg->processing_count ?? 0),
            'approved_applications' => (int) ($applicationAgg->approved_count ?? 0),
            'completed_adoptions' => (int) ($handoverAgg->completed_count ?? 0),
            'total_partners' => (int) ($partnerAgg->total ?? 0),
            'active_partners' => (int) ($partnerAgg->active_count ?? 0),
            'total_articles' => Article::count(),
            'published_articles' => Article::published()->count(),
            'total_faqs' => (int) ($faqAgg->total ?? 0),
            'active_faqs' => (int) ($faqAgg->active_count ?? 0),
        ];

        $alerts = [
            'pending_announcements' => $stats['pending_announcements'],
            'unprocessed_applications' => (int) ($applicationAgg->pending_count ?? 0),
            'very_urgent_animals' => (int) ($announcementAgg->very_urgent_published ?? 0),
            'approaching_deadline' => AdoptionAnnouncement::approachingDeadline()->count(),
            'pending_handovers' => (int) ($handoverAgg->pending_count ?? 0),
            'pending_coordinations' => PartnerCoordination::whereIn('follow_up_status', ['pending', 'in_progress'])->count(),
        ];

        [$rangeStart, $rangeEnd, $chartLabels, $monthKeys] = $this->buildMonthBuckets($monthsCount);

        $monthlyAnnouncements = $this->mapTimestampsToMonths(
            AdoptionAnnouncement::toBase()->whereBetween('created_at', [$rangeStart, $rangeEnd])->pluck('created_at'),
            $monthKeys
        );
        $monthlyApplications = $this->mapTimestampsToMonths(
            AdoptionApplication::toBase()->whereBetween('created_at', [$rangeStart, $rangeEnd])->pluck('created_at'),
            $monthKeys
        );
        $monthlyAdoptions = $this->mapTimestampsToMonths(
            AdoptionHandover::toBase()->where('status', 'completed')->whereBetween('completed_at', [$rangeStart, $rangeEnd])->pluck('completed_at'),
            $monthKeys
        );
        $monthlyMemberGrowth = $this->mapTimestampsToMonths(
            User::role('Member')->whereBetween('created_at', [$rangeStart, $rangeEnd])->pluck('created_at'),
            $monthKeys
        );

        $categories = AnimalCategory::withCount('animalTypes')->get();
        $categoryChartData = $this->categoryAnimalCounts();

        $topArticles = Article::orderByDesc('views_count')->take(5)->get(['id', 'title', 'views_count', 'category']);

        $chartData = [
            'labels' => $chartLabels,
            'announcements' => $monthlyAnnouncements,
            'applications' => $monthlyApplications,
            'adoptions' => $monthlyAdoptions,
            'members' => $monthlyMemberGrowth,
            'reviewStatus' => [
                $stats['pending_announcements'],
                $stats['approved_announcements'],
                $stats['revision_announcements'],
                $stats['rejected_announcements'],
            ],
            'categoryLabels' => $categoryChartData->pluck('name')->values(),
            'categoryCounts' => $categoryChartData->pluck('animals_count')->map(fn ($c) => (int) $c)->values(),
            'urgency' => [
                (int) ($announcementAgg->urgency_normal ?? 0),
                (int) ($announcementAgg->urgency_urgent ?? 0),
                (int) ($announcementAgg->urgency_very_urgent ?? 0),
            ],
            'articleLabels' => $topArticles->pluck('title')->map(fn ($t) => \Illuminate\Support\Str::limit($t, 30))->values(),
            'articleFullLabels' => $topArticles->pluck('title')->values(),
            'articleViews' => $topArticles->pluck('views_count')->values(),
        ];

        $recentAnnouncements = AdoptionAnnouncement::with(['animal.animalType.animalCategory', 'animal.user'])
            ->latest()
            ->take(5)
            ->get();

        $recentApplications = AdoptionApplication::with(['announcement.animal', 'applicant'])
            ->latest()
            ->take(5)
            ->get();

        $recentActivityLogs = ActivityLog::with('user')->latest()->take(8)->get();

        return view('super-admin.dashboard', compact(
            'stats',
            'alerts',
            'period',
            'chartData',
            'recentAnnouncements',
            'recentApplications',
            'recentActivityLogs',
            'categories'
        ));
    }

    /**
     * Dashboard Petugas: Operasional, Verifikasi & Koordinasi Harian
     */
    public function petugas(Request $request): View
    {
        $period = $request->query('period', '6m');
        $monthsCount = match ($period) {
            '3m' => 3,
            '12m' => 12,
            default => 6,
        };

        $announcementAgg = AdoptionAnnouncement::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN review_status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN review_status = 'approved' THEN 1 ELSE 0 END) as approved_count,
            SUM(CASE WHEN review_status = 'revision_requested' THEN 1 ELSE 0 END) as revision_count,
            SUM(CASE WHEN review_status = 'rejected' THEN 1 ELSE 0 END) as rejected_count,
            SUM(CASE WHEN publication_status = 'published' THEN 1 ELSE 0 END) as published_count,
            SUM(CASE WHEN publication_status = 'published' AND urgency_level IN ('urgent', 'very_urgent') THEN 1 ELSE 0 END) as very_urgent_published,
            SUM(CASE WHEN urgency_level = 'normal' THEN 1 ELSE 0 END) as urgency_normal,
            SUM(CASE WHEN urgency_level = 'urgent' THEN 1 ELSE 0 END) as urgency_urgent,
            SUM(CASE WHEN urgency_level = 'very_urgent' THEN 1 ELSE 0 END) as urgency_very_urgent
        ")->first();

        $applicationAgg = AdoptionApplication::selectRaw("
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
            SUM(CASE WHEN status = 'in_review' THEN 1 ELSE 0 END) as in_review_count,
            SUM(CASE WHEN status IN ('pending', 'in_review') THEN 1 ELSE 0 END) as processing_count
        ")->first();

        $handoverAgg = AdoptionHandover::selectRaw("
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
            SUM(CASE WHEN status IN ('waiting_confirmation', 'partially_confirmed') THEN 1 ELSE 0 END) as pending_count
        ")->first();

        $stats = [
            'total_announcements' => (int) ($announcementAgg->total ?? 0),
            'pending_announcements' => (int) ($announcementAgg->pending_count ?? 0),
            'approved_announcements' => (int) ($announcementAgg->approved_count ?? 0),
            'revision_announcements' => (int) ($announcementAgg->revision_count ?? 0),
            'rejected_announcements' => (int) ($announcementAgg->rejected_count ?? 0),
            'published_announcements' => (int) ($announcementAgg->published_count ?? 0),
            'pending_applications' => (int) ($applicationAgg->pending_count ?? 0),
            'in_review_applications' => (int) ($applicationAgg->in_review_count ?? 0),
            'processing_applications' => (int) ($applicationAgg->processing_count ?? 0),
            'completed_adoptions' => (int) ($handoverAgg->completed_count ?? 0),
            'active_partners' => Partner::where('partnership_status', 'active')->count(),
            'recent_coordinations' => PartnerCoordination::whereDate('created_at', '>=', now()->subDays(7))->count(),
        ];

        $alerts = [
            'pending_announcements' => $stats['pending_announcements'],
            'unprocessed_applications' => $stats['pending_applications'],
            'very_urgent_animals' => (int) ($announcementAgg->very_urgent_published ?? 0),
            'approaching_deadline' => AdoptionAnnouncement::approachingDeadline()->count(),
            'pending_handovers' => (int) ($handoverAgg->pending_count ?? 0),
        ];

        [$rangeStart, $rangeEnd, $chartLabels, $monthKeys] = $this->buildMonthBuckets($monthsCount);

        $monthlyAnnouncements = $this->mapTimestampsToMonths(
            AdoptionAnnouncement::toBase()->whereBetween('created_at', [$rangeStart, $rangeEnd])->pluck('created_at'),
            $monthKeys
        );
        $monthlyApplications = $this->mapTimestampsToMonths(
            AdoptionApplication::toBase()->whereBetween('created_at', [$rangeStart, $rangeEnd])->pluck('created_at'),
            $monthKeys
        );
        $monthlyAdoptions = $this->mapTimestampsToMonths(
            AdoptionHandover::toBase()->where('status', 'completed')->whereBetween('completed_at', [$rangeStart, $rangeEnd])->pluck('completed_at'),
            $monthKeys
        );

        $categoryChartData = $this->categoryAnimalCounts();

        $chartData = [
            'labels' => $chartLabels,
            'announcements' => $monthlyAnnouncements,
            'applications' => $monthlyApplications,
            'adoptions' => $monthlyAdoptions,
            'reviewStatus' => [
                $stats['pending_announcements'],
                $stats['approved_announcements'],
                $stats['revision_announcements'],
                $stats['rejected_announcements'],
            ],
            'categoryLabels' => $categoryChartData->pluck('name')->values(),
            'categoryCounts' => $categoryChartData->pluck('animals_count')->map(fn ($c) => (int) $c)->values(),
            'urgency' => [
                (int) ($announcementAgg->urgency_normal ?? 0),
                (int) ($announcementAgg->urgency_urgent ?? 0),
                (int) ($announcementAgg->urgency_very_urgent ?? 0),
            ],
        ];

        $pendingAnnouncementsList = AdoptionAnnouncement::with(['animal.photos', 'animal.animalType', 'animal.user'])
            ->where('review_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $pendingApplicationsList = AdoptionApplication::with(['announcement.animal.photos', 'applicant'])
            ->whereIn('status', ['pending', 'in_review'])
            ->latest()
            ->take(5)
            ->get();

        $urgentAnnouncementsList = AdoptionAnnouncement::with(['animal.photos', 'animal.user'])
            ->whereIn('urgency_level', ['urgent', 'very_urgent'])
            ->where('publication_status', 'published')
            ->orderByRaw("CASE WHEN urgency_level = 'very_urgent' THEN 0 ELSE 1 END")
            ->orderBy('expires_at', 'asc')
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'stats',
            'alerts',
            'period',
            'chartData',
            'pendingAnnouncementsList',
            'pendingApplicationsList',
            'urgentAnnouncementsList'
        ));
    }

    /**
     * Dashboard Member: Aktivitas Personal Calon Adopter & Pemilik Hewan
     */
    public function member(Request $request): View
    {
        $user = $request->user();

        $myAnnouncementAgg = AdoptionAnnouncement::whereHas('animal', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->selectRaw("
            SUM(CASE WHEN publication_status = 'published' THEN 1 ELSE 0 END) as active_listings,
            SUM(CASE WHEN review_status = 'pending' THEN 1 ELSE 0 END) as pending_listings,
            SUM(CASE WHEN review_status = 'revision_requested' THEN 1 ELSE 0 END) as revision_listings
        ")->first();

        $myApplicationAgg = $user->adoptionApplications()->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status IN ('pending', 'in_review', 'revision_requested', 'approved') THEN 1 ELSE 0 END) as running_count
        ")->first();

        $stats = [
            'my_animals' => $user->animals()->count(),
            'active_listings' => (int) ($myAnnouncementAgg->active_listings ?? 0),
            'pending_listings' => (int) ($myAnnouncementAgg->pending_listings ?? 0),
            'revision_listings' => (int) ($myAnnouncementAgg->revision_listings ?? 0),
            'my_applications' => (int) ($myApplicationAgg->total ?? 0),
            'running_applications' => (int) ($myApplicationAgg->running_count ?? 0),
            'my_favorites' => $user->adoptionFavorites()->count(),
            'unread_notifications' => $user->unreadNotifications()->count(),
        ];

        $myRecentAnimals = $user->animals()
            ->with(['photos', 'adoptionAnnouncements', 'animalType'])
            ->latest()
            ->take(4)
            ->get();

        $myRecentApplications = $user->adoptionApplications()
            ->with(['announcement.animal.photos', 'announcement.animal.user', 'handover'])
            ->latest()
            ->take(4)
            ->get();

        $approachingDeadlineListings = AdoptionAnnouncement::with(['animal.photos', 'animal.animalType'])
            ->whereHas('animal', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })
            ->where('publication_status', 'published')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', Carbon::now('Asia/Jakarta')->addDays(7)->endOfDay())
            ->orderBy('expires_at', 'asc')
            ->take(4)
            ->get();

        $recentNotifications = $user->notifications()
            ->latest()
            ->take(5)
            ->get()
            ->transform(function ($notification) {
                $data = $notification->data ?? [];
                if (($data['type'] ?? '') === 'deadline_h5_reminder') {
                    $days = isset($data['remaining_days']) ? max(0, (int) $data['remaining_days']) : null;
                    if ($days === null && !empty($data['message']) && preg_match('/dalam\s+(\d+)\s+hari/i', $data['message'], $m)) {
                        $days = max(0, (int) $m[1]);
                    } elseif ($days === null && !empty($data['message']) && str_contains(mb_strtolower($data['message']), 'hari ini')) {
                        $days = 0;
                    }
                    if ($days !== null) {
                        $data['title'] = "Pengingat Deadline H-{$days}";
                        $notification->data = $data;
                    }
                }
                return $notification;
            });

        $recommendedAnnouncements = AdoptionAnnouncement::with(['animal.photos', 'animal.animalType'])
            ->where('publication_status', 'published')
            ->where('review_status', 'approved')
            ->whereHas('animal', function ($q) use ($user) {
                $q->where('user_id', '!=', $user->id);
            })
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('member.dashboard', compact(
            'stats',
            'myRecentAnimals',
            'myRecentApplications',
            'approachingDeadlineListings',
            'recentNotifications',
            'recommendedAnnouncements'
        ));
    }

    /**
     * Menampilkan dashboard melalui URL dengan ID member setelah memeriksa kepemilikan.
     */
    public function memberForUser(Request $request, User $user): View
    {
        $this->ensureOwnUser($request, $user);

        return $this->member($request);
    }

    public function rejectStaffAccessToMemberDashboard(User $user): never
    {
        abort(403, 'Dashboard member tidak dapat diakses melalui dashboard staf.');
    }
}
