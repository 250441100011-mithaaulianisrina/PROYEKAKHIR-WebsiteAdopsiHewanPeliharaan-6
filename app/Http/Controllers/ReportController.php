<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\AdoptionHandover;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\Article;
use App\Models\Partner;
use App\Models\PartnerCoordination;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Kumpulkan seluruh data laporan terintegrasi sesuai periode dan filter.
     */
    private function buildReportData(Request $request): array
    {
        $month = (int) $request->query('month', now('Asia/Jakarta')->month);
        $year = (int) $request->query('year', now('Asia/Jakarta')->year);
        $categoryId = $request->query('category', 'all');
        $reportType = $request->query('type', 'all');

        $startDate = Carbon::createFromDate($year, $month, 1, 'Asia/Jakarta')->startOfMonth();
        $endDate = (clone $startDate)->endOfMonth();
        $periodLabel = $startDate->translatedFormat('F Y');

        // 1. Laporan Pengumuman Adopsi
        $announcementQuery = AdoptionAnnouncement::query();
        if ($categoryId !== 'all' && !empty($categoryId)) {
            $announcementQuery->whereHas('animal.animalType', fn ($q) => $q->where('animal_category_id', $categoryId));
        }

        $startStr = $startDate->toDateTimeString();
        $endStr = $endDate->toDateTimeString();

        $announcementAgg = (clone $announcementQuery)->selectRaw("
            COUNT(*) as total_all,
            SUM(CASE WHEN created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as new_in_period,
            SUM(CASE WHEN review_status = 'approved' AND created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN review_status = 'rejected' AND created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN review_status = 'revision_requested' AND created_at BETWEEN ? AND ? THEN 1 ELSE 0 END) as revision_requested,
            SUM(CASE WHEN review_status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN publication_status = 'published' THEN 1 ELSE 0 END) as published,
            SUM(CASE WHEN publication_status = 'adopted' THEN 1 ELSE 0 END) as adopted,
            SUM(CASE WHEN urgency_level = 'normal' THEN 1 ELSE 0 END) as urgency_normal,
            SUM(CASE WHEN urgency_level = 'urgent' THEN 1 ELSE 0 END) as urgency_urgent,
            SUM(CASE WHEN urgency_level = 'very_urgent' THEN 1 ELSE 0 END) as urgency_very_urgent
        ", [$startStr, $endStr, $startStr, $endStr, $startStr, $endStr, $startStr, $endStr])->first();

        $announcementStats = [
            'total_all' => (int) ($announcementAgg->total_all ?? 0),
            'new_in_period' => (int) ($announcementAgg->new_in_period ?? 0),
            'approved' => (int) ($announcementAgg->approved ?? 0),
            'rejected' => (int) ($announcementAgg->rejected ?? 0),
            'revision_requested' => (int) ($announcementAgg->revision_requested ?? 0),
            'pending' => (int) ($announcementAgg->pending ?? 0),
            'published' => (int) ($announcementAgg->published ?? 0),
            'adopted' => (int) ($announcementAgg->adopted ?? 0),
        ];

        $urgencyStats = [
            'normal' => (int) ($announcementAgg->urgency_normal ?? 0),
            'urgent' => (int) ($announcementAgg->urgency_urgent ?? 0),
            'very_urgent' => (int) ($announcementAgg->urgency_very_urgent ?? 0),
        ];

        // 2. Laporan Permohonan Adopsi
        $applicationAgg = AdoptionApplication::whereBetween('created_at', [$startDate, $endDate])->selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'in_review' THEN 1 ELSE 0 END) as in_review,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN status = 'revision_requested' THEN 1 ELSE 0 END) as revision_requested
        ")->first();

        $applicationStats = [
            'total' => (int) ($applicationAgg->total ?? 0),
            'pending' => (int) ($applicationAgg->pending ?? 0),
            'in_review' => (int) ($applicationAgg->in_review ?? 0),
            'approved' => (int) ($applicationAgg->approved ?? 0),
            'rejected' => (int) ($applicationAgg->rejected ?? 0),
            'revision_requested' => (int) ($applicationAgg->revision_requested ?? 0),
            'completed' => AdoptionHandover::where('status', 'completed')->whereBetween('completed_at', [$startDate, $endDate])->count(),
        ];

        // 3. Laporan Keberhasilan Adopsi & Perkembangan 6 Bulan
        $rangeStart = (clone $startDate)->subMonths(5)->startOfMonth();
        $rangeEnd = (clone $startDate)->endOfMonth();
        $monthlyLabels = [];
        $monthKeys = [];
        for ($i = 5; $i >= 0; $i--) {
            $mDate = (clone $startDate)->subMonths($i);
            $monthlyLabels[] = $mDate->translatedFormat('M Y');
            $monthKeys[] = $mDate->format('Y-m');
        }

        $annBucket = array_fill_keys($monthKeys, 0);
        foreach (AdoptionAnnouncement::toBase()->whereBetween('created_at', [$rangeStart, $rangeEnd])->pluck('created_at') as $ts) {
            $key = $ts ? Carbon::parse($ts)->timezone('Asia/Jakarta')->format('Y-m') : null;
            if ($key && isset($annBucket[$key])) {
                $annBucket[$key]++;
            }
        }
        $monthlyAnnouncements = array_values($annBucket);

        $adoptBucket = array_fill_keys($monthKeys, 0);
        foreach (AdoptionHandover::toBase()->where('status', 'completed')->whereBetween('completed_at', [$rangeStart, $rangeEnd])->pluck('completed_at') as $ts) {
            $key = $ts ? Carbon::parse($ts)->timezone('Asia/Jakarta')->format('Y-m') : null;
            if ($key && isset($adoptBucket[$key])) {
                $adoptBucket[$key]++;
            }
        }
        $monthlyAdoptions = array_values($adoptBucket);

        $animalsPerCategory = AnimalCategory::query()
            ->leftJoin('animal_types', 'animal_categories.id', '=', 'animal_types.animal_category_id')
            ->leftJoin('animals', function ($join) {
                $join->on('animal_types.id', '=', 'animals.animal_type_id')->whereNull('animals.deleted_at');
            })
            ->selectRaw('animal_categories.id, COUNT(DISTINCT animals.id) as animals_count')
            ->groupBy('animal_categories.id')
            ->pluck('animals_count', 'animal_categories.id');

        $adoptedPerCategory = AnimalCategory::query()
            ->leftJoin('animal_types', 'animal_categories.id', '=', 'animal_types.animal_category_id')
            ->leftJoin('animals', function ($join) {
                $join->on('animal_types.id', '=', 'animals.animal_type_id')->whereNull('animals.deleted_at');
            })
            ->leftJoin('adoption_announcements', function ($join) {
                $join->on('animals.id', '=', 'adoption_announcements.animal_id')
                    ->where('adoption_announcements.publication_status', '=', 'adopted');
            })
            ->selectRaw('animal_categories.id, COUNT(DISTINCT adoption_announcements.id) as adopted_count')
            ->groupBy('animal_categories.id')
            ->pluck('adopted_count', 'animal_categories.id');

        $categoryStats = AnimalCategory::withCount(['animalTypes'])->get()->map(function ($cat) use ($animalsPerCategory, $adoptedPerCategory) {
            $cat->animals_count = (int) ($animalsPerCategory[$cat->id] ?? 0);
            $cat->adopted_count = (int) ($adoptedPerCategory[$cat->id] ?? 0);
            return $cat;
        });

        // 4. Laporan Hewan Mendesak & Koordinasi
        $urgentReport = [
            'urgent_active' => AdoptionAnnouncement::where('urgency_level', 'urgent')->where('publication_status', 'published')->count(),
            'very_urgent_active' => AdoptionAnnouncement::where('urgency_level', 'very_urgent')->where('publication_status', 'published')->count(),
            'approaching_deadline' => AdoptionAnnouncement::approachingDeadline()->count(),
            'coordinations_in_period' => PartnerCoordination::whereBetween('created_at', [$startDate, $endDate])->count(),
            'coordinations_resolved' => PartnerCoordination::where('follow_up_status', 'resolved')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'coordinations_pending' => PartnerCoordination::whereIn('follow_up_status', ['pending', 'in_progress'])->count(),
        ];

        // 5. Laporan Pengguna
        $userStats = [
            'total' => User::count(),
            'super_admin' => User::role('Super Admin')->count(),
            'petugas' => User::role('Petugas')->count(),
            'member' => User::role('Member')->count(),
            'new_members_in_period' => User::role('Member')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'active_users' => User::where('is_active', true)->count(),
        ];

        // 6. Laporan Mitra
        $partnerByType = Partner::selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $partnerStats = [
            'total' => Partner::count(),
            'active' => Partner::where('partnership_status', 'active')->count(),
            'verified' => Partner::where('is_verified', true)->count(),
            'by_type' => $partnerByType,
            'total_coordinations' => PartnerCoordination::count(),
        ];

        // 7. Laporan Artikel
        $topArticles = Article::orderByDesc('views_count')
            ->limit(8)
            ->get(['id', 'title', 'category', 'views_count', 'status']);

        $articleStats = [
            'total' => Article::count(),
            'published' => Article::published()->count(),
            'total_views' => Article::sum('views_count'),
            'by_category' => Article::selectRaw('category, COUNT(*) as total, SUM(views_count) as views')
                ->groupBy('category')
                ->get(),
            'top_articles' => $topArticles,
        ];

        // Daftar serah terima selesai dalam periode
        $completedHandovers = AdoptionHandover::with([
            'application.applicant',
            'application.announcement.animal.animalType.animalCategory',
            'application.announcement.animal.user',
        ])
            ->where('status', 'completed')
            ->whereBetween('completed_at', [$startDate, $endDate])
            ->latest('completed_at')
            ->limit(25)
            ->get();

        // Kesimpulan otomatis berdasarkan data aktual
        $adoptionRate = $announcementStats['new_in_period'] > 0
            ? round(($applicationStats['completed'] / max(1, $announcementStats['new_in_period'])) * 100, 1)
            : 0;
        $topCategory = $categoryStats->sortByDesc('animals_count')->first();

        $summaryNotes = [
            "Pada periode {$periodLabel}, tercatat {$announcementStats['new_in_period']} pengumuman adopsi baru dan {$applicationStats['total']} permohonan adopsi masuk.",
            "Sebanyak {$applicationStats['completed']} proses adopsi berhasil diselesaikan hingga tahap serah terima terkonfirmasi.",
            $topCategory ? "Kategori satwa terbanyak adalah {$topCategory->name} ({$topCategory->animals_count} satwa terdaftar)." : "Belum ada data kategori satwa.",
            "Saat ini terdapat {$urgentReport['very_urgent_active']} satwa Sangat Mendesak dan {$urgentReport['urgent_active']} satwa Mendesak yang memerlukan pemantauan aktif.",
        ];

        $categories = AnimalCategory::orderBy('name')->get();

        return compact(
            'month',
            'year',
            'categoryId',
            'reportType',
            'periodLabel',
            'startDate',
            'endDate',
            'announcementStats',
            'urgencyStats',
            'applicationStats',
            'monthlyLabels',
            'monthlyAnnouncements',
            'monthlyAdoptions',
            'categoryStats',
            'urgentReport',
            'userStats',
            'partnerStats',
            'articleStats',
            'completedHandovers',
            'adoptionRate',
            'summaryNotes',
            'categories'
        );
    }

    /**
     * Menampilkan dashboard laporan dan statistik operasional adopsi
     */
    public function index(Request $request)
    {
        $data = $this->buildReportData($request);
        return view('reports.index', $data);
    }

    /**
     * Format Cetak Laporan Resmi (HTML Print View)
     */
    public function print(Request $request)
    {
        $data = $this->buildReportData($request);
        return view('reports.print', $data);
    }

    /**
     * Ekspor Laporan Resmi ke File PDF menggunakan DomPDF
     */
    public function exportPdf(Request $request)
    {
        $data = $this->buildReportData($request);
        $data['generatedAt'] = now('Asia/Jakarta')->translatedFormat('d F Y, H:i') . ' WIB';
        $data['generatedBy'] = auth()->user()->name ?? 'Super Admin';

        ActivityLog::record(
            'report_pdf_exported',
            "Mengunduh laporan PDF periode {$data['periodLabel']}"
        );

        $pdf = Pdf::loadView('reports.pdf', $data)->setPaper('a4', 'portrait');
        $filename = 'Laporan-AnimalFriends-' . \Illuminate\Support\Str::slug($data['periodLabel']) . '.pdf';

        return $pdf->download($filename);
    }
}
