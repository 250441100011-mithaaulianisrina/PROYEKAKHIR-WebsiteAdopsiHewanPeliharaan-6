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
use Illuminate\View\View;

class DashboardController extends Controller
{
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

        $stats = [
            'total_users' => User::count(),
            'total_super_admins' => User::role('Super Admin')->count(),
            'total_petugas' => User::role('Petugas')->count(),
            'total_members' => User::role('Member')->count(),
            'total_animals' => Animal::count(),
            'total_announcements' => AdoptionAnnouncement::count(),
            'pending_announcements' => AdoptionAnnouncement::where('review_status', 'pending')->count(),
            'approved_announcements' => AdoptionAnnouncement::where('review_status', 'approved')->count(),
            'revision_announcements' => AdoptionAnnouncement::where('review_status', 'revision_requested')->count(),
            'rejected_announcements' => AdoptionAnnouncement::where('review_status', 'rejected')->count(),
            'published_announcements' => AdoptionAnnouncement::where('publication_status', 'published')->count(),
            'total_applications' => AdoptionApplication::count(),
            'processing_applications' => AdoptionApplication::whereIn('status', ['pending', 'in_review'])->count(),
            'approved_applications' => AdoptionApplication::where('status', 'approved')->count(),
            'completed_adoptions' => AdoptionHandover::where('status', 'completed')->count(),
            'total_partners' => Partner::count(),
            'active_partners' => Partner::where('partnership_status', 'active')->count(),
            'total_articles' => Article::count(),
            'published_articles' => Article::published()->count(),
            'total_faqs' => Faq::count(),
            'active_faqs' => Faq::where('is_active', true)->count(),
        ];

        $alerts = [
            'pending_announcements' => $stats['pending_announcements'],
            'unprocessed_applications' => AdoptionApplication::where('status', 'pending')->count(),
            'very_urgent_animals' => AdoptionAnnouncement::whereIn('urgency_level', ['urgent', 'very_urgent'])
                ->where('publication_status', 'published')->count(),
            'approaching_deadline' => AdoptionAnnouncement::approachingDeadline()->count(),
            'pending_handovers' => AdoptionHandover::whereIn('status', ['waiting_confirmation', 'partially_confirmed'])->count(),
            'pending_coordinations' => PartnerCoordination::whereIn('follow_up_status', ['pending', 'in_progress'])->count(),
        ];

        // Data Grafik Bulanan (Dinamis sesuai periode)
        $chartLabels = [];
        $monthlyAnnouncements = [];
        $monthlyApplications = [];
        $monthlyAdoptions = [];
        $monthlyMemberGrowth = [];

        for ($i = $monthsCount - 1; $i >= 0; $i--) {
            $date = Carbon::now('Asia/Jakarta')->subMonths($i);
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();

            $chartLabels[] = $date->translatedFormat('M Y');
            $monthlyAnnouncements[] = AdoptionAnnouncement::whereBetween('created_at', [$start, $end])->count();
            $monthlyApplications[] = AdoptionApplication::whereBetween('created_at', [$start, $end])->count();
            $monthlyAdoptions[] = AdoptionHandover::where('status', 'completed')
                ->whereBetween('completed_at', [$start, $end])->count();
            $monthlyMemberGrowth[] = User::role('Member')->whereBetween('created_at', [$start, $end])->count();
        }

        $categories = AnimalCategory::withCount('animalTypes')->get();

        // Distribusi Kategori Hewan (jumlah hewan per kategori)
        $categoryChartData = AnimalCategory::withCount(['animalTypes as animals_count' => function ($q) {
            $q->join('animals', 'animal_types.id', '=', 'animals.animal_type_id');
        }])->get();

        // Distribusi Urgensi
        $urgencyStats = [
            'normal' => AdoptionAnnouncement::where('urgency_level', 'normal')->count(),
            'urgent' => AdoptionAnnouncement::where('urgency_level', 'urgent')->count(),
            'very_urgent' => AdoptionAnnouncement::where('urgency_level', 'very_urgent')->count(),
        ];

        // Top Artikel berdasarkan tayangan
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
            'categoryCounts' => $categoryChartData->map(function ($cat) {
                return Animal::whereHas('animalType', fn ($q) => $q->where('animal_category_id', $cat->id))->count();
            })->values(),
            'urgency' => [
                $urgencyStats['normal'],
                $urgencyStats['urgent'],
                $urgencyStats['very_urgent'],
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

        $stats = [
            'total_announcements' => AdoptionAnnouncement::count(),
            'pending_announcements' => AdoptionAnnouncement::where('review_status', 'pending')->count(),
            'approved_announcements' => AdoptionAnnouncement::where('review_status', 'approved')->count(),
            'revision_announcements' => AdoptionAnnouncement::where('review_status', 'revision_requested')->count(),
            'rejected_announcements' => AdoptionAnnouncement::where('review_status', 'rejected')->count(),
            'published_announcements' => AdoptionAnnouncement::where('publication_status', 'published')->count(),
            'pending_applications' => AdoptionApplication::where('status', 'pending')->count(),
            'in_review_applications' => AdoptionApplication::where('status', 'in_review')->count(),
            'processing_applications' => AdoptionApplication::whereIn('status', ['pending', 'in_review'])->count(),
            'completed_adoptions' => AdoptionHandover::where('status', 'completed')->count(),
            'active_partners' => Partner::where('partnership_status', 'active')->count(),
            'recent_coordinations' => PartnerCoordination::whereDate('created_at', '>=', now()->subDays(7))->count(),
        ];

        $alerts = [
            'pending_announcements' => $stats['pending_announcements'],
            'unprocessed_applications' => $stats['pending_applications'],
            'very_urgent_animals' => AdoptionAnnouncement::whereIn('urgency_level', ['urgent', 'very_urgent'])
                ->where('publication_status', 'published')->count(),
            'approaching_deadline' => AdoptionAnnouncement::approachingDeadline()->count(),
            'pending_handovers' => AdoptionHandover::whereIn('status', ['waiting_confirmation', 'partially_confirmed'])->count(),
        ];

        $chartLabels = [];
        $monthlyAnnouncements = [];
        $monthlyApplications = [];
        $monthlyAdoptions = [];

        for ($i = $monthsCount - 1; $i >= 0; $i--) {
            $date = Carbon::now('Asia/Jakarta')->subMonths($i);
            $start = $date->copy()->startOfMonth();
            $end = $date->copy()->endOfMonth();

            $chartLabels[] = $date->translatedFormat('M Y');
            $monthlyAnnouncements[] = AdoptionAnnouncement::whereBetween('created_at', [$start, $end])->count();
            $monthlyApplications[] = AdoptionApplication::whereBetween('created_at', [$start, $end])->count();
            $monthlyAdoptions[] = AdoptionHandover::where('status', 'completed')
                ->whereBetween('completed_at', [$start, $end])->count();
        }

        $categoryChartData = AnimalCategory::orderBy('name')->get();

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
            'categoryCounts' => $categoryChartData->map(function ($cat) {
                return Animal::whereHas('animalType', fn ($q) => $q->where('animal_category_id', $cat->id))->count();
            })->values(),
            'urgency' => [
                AdoptionAnnouncement::where('urgency_level', 'normal')->count(),
                AdoptionAnnouncement::where('urgency_level', 'urgent')->count(),
                AdoptionAnnouncement::where('urgency_level', 'very_urgent')->count(),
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

        $stats = [
            'my_animals' => $user->animals()->count(),
            'active_listings' => AdoptionAnnouncement::whereHas('animal', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('publication_status', 'published')->count(),
            'pending_listings' => AdoptionAnnouncement::whereHas('animal', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('review_status', 'pending')->count(),
            'revision_listings' => AdoptionAnnouncement::whereHas('animal', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->where('review_status', 'revision_requested')->count(),
            'my_applications' => $user->adoptionApplications()->count(),
            'running_applications' => $user->adoptionApplications()
                ->whereIn('status', ['pending', 'in_review', 'revision_requested', 'approved'])
                ->count(),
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
