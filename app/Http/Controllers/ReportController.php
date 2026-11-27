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

        $announcementStats = [
            'total_all' => (clone $announcementQuery)->count(),
            'new_in_period' => (clone $announcementQuery)->whereBetween('created_at', [$startDate, $endDate])->count(),
            'approved' => (clone $announcementQuery)->where('review_status', 'approved')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'rejected' => (clone $announcementQuery)->where('review_status', 'rejected')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'revision_requested' => (clone $announcementQuery)->where('review_status', 'revision_requested')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'pending' => (clone $announcementQuery)->where('review_status', 'pending')->count(),
            'published' => (clone $announcementQuery)->where('publication_status', 'published')->count(),
            'adopted' => (clone $announcementQuery)->where('publication_status', 'adopted')->count(),
        ];

        $urgencyStats = [
            'normal' => (clone $announcementQuery)->where('urgency_level', 'normal')->count(),
            'urgent' => (clone $announcementQuery)->where('urgency_level', 'urgent')->count(),
            'very_urgent' => (clone $announcementQuery)->where('urgency_level', 'very_urgent')->count(),
        ];

        // 2. Laporan Permohonan Adopsi
        $applicationStats = [
            'total' => AdoptionApplication::whereBetween('created_at', [$startDate, $endDate])->count(),
            'pending' => AdoptionApplication::where('status', 'pending')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'in_review' => AdoptionApplication::where('status', 'in_review')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'approved' => AdoptionApplication::where('status', 'approved')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'rejected' => AdoptionApplication::where('status', 'rejected')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'revision_requested' => AdoptionApplication::where('status', 'revision_requested')->whereBetween('created_at', [$startDate, $endDate])->count(),
            'completed' => AdoptionHandover::where('status', 'completed')->whereBetween('completed_at', [$startDate, $endDate])->count(),
        ];

        // 3. Laporan Keberhasilan Adopsi & Perkembangan 6 Bulan
        $monthlyLabels = [];
        $monthlyAnnouncements = [];
        $monthlyAdoptions = [];
        for ($i = 5; $i >= 0; $i--) {
            $mDate = (clone $startDate)->subMonths($i);
            $mStart = $mDate->copy()->startOfMonth();
            $mEnd = $mDate->copy()->endOfMonth();
            $monthlyLabels[] = $mDate->translatedFormat('M Y');
            $monthlyAnnouncements[] = AdoptionAnnouncement::whereBetween('created_at', [$mStart, $mEnd])->count();
            $monthlyAdoptions[] = AdoptionHandover::where('status', 'completed')->whereBetween('completed_at', [$mStart, $mEnd])->count();
        }

        $categoryStats = AnimalCategory::withCount(['animalTypes'])->get()->map(function ($cat) {
            $cat->animals_count = Animal::whereHas('animalType', fn ($q) => $q->where('animal_category_id', $cat->id))->count();
            $cat->adopted_count = AdoptionAnnouncement::where('publication_status', 'adopted')
                ->whereHas('animal.animalType', fn ($q) => $q->where('animal_category_id', $cat->id))
                ->count();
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
