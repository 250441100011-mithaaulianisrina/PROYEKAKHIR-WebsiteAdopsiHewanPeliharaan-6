<?php

use App\Http\Controllers\AnnouncementReviewController;
use App\Http\Controllers\AdoptionApplicationController;
use App\Http\Controllers\AdoptionApplicationReviewController;
use App\Http\Controllers\AdoptionHandoverController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ConversationController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PartnerCoordinationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\PublicAnnouncementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\AnimalCategoryController;
use App\Http\Controllers\SuperAdmin\AnnouncementController as SuperAdminAnnouncementController;
use App\Http\Controllers\SuperAdmin\RolePermissionController;
use App\Http\Controllers\SuperAdmin\ActivityLogController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;


/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/katalog-hewan', [
    PublicAnnouncementController::class,
    'index'
])->name('public.announcements.index');

Route::get('/pengumuman-adopsi/{slug}', [
    PublicAnnouncementController::class,
    'show'
])->name('public.announcements.show');

Route::get('/pengumuman-adopsi/{slug}/aksi/{action}', [
    PublicAnnouncementController::class,
    'redirectAction'
])->whereIn('action', ['consult', 'adopt', 'favorite'])
  ->name('public.announcements.action');

Route::get('/artikel', [ArticleController::class, 'publicIndex'])->name('articles.public');
Route::get('/artikel/{slug}', [ArticleController::class, 'publicShow'])->name('articles.show');

Route::get('/faq', [FaqController::class, 'publicIndex'])->name('faqs.public');

Route::get('/mitra', [PartnerController::class, 'publicIndex'])->name('partners.public');
Route::get('/mitra/{slug}', [PartnerController::class, 'publicShow'])->name('partners.show');


/*
|--------------------------------------------------------------------------
| DASHBOARD UTAMA
|--------------------------------------------------------------------------
| Mengarahkan pengguna ke dashboard sesuai role masing-masing.
*/

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->hasRole('Super Admin')) {
        return redirect()->route('super-admin.dashboard');
    }

    if ($user->hasRole('Petugas')) {
        return redirect()->route('petugas.dashboard');
    }

    if ($user->hasRole('Member')) {
        return redirect()->route('member.dashboard');
    }

    abort(403, 'Akun kamu belum memiliki role yang sesuai.');

})->middleware('auth')->name('dashboard');


/*
|--------------------------------------------------------------------------
| DASHBOARD SUPER ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Super Admin'])
    ->prefix('super-admin')
    ->name('super-admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'superAdmin'])->name('dashboard');
        Route::get('/dashboard/{user}', [DashboardController::class, 'rejectStaffAccessToMemberDashboard'])
            ->name('dashboard.member');

        // Katalog Pengumuman Adopsi
        Route::get('/pengumuman', [SuperAdminAnnouncementController::class, 'index'])->name('announcements.index');
        Route::get('/pengumuman/{announcement}', [SuperAdminAnnouncementController::class, 'show'])->name('announcements.show');
        Route::patch('/pengumuman/{announcement}/status', [SuperAdminAnnouncementController::class, 'updateStatus'])->name('announcements.update-status');

        // Manajemen Pengguna
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::patch('/pengguna/{user}', [UserController::class, 'update'])->name('users.update');
        Route::patch('/pengguna/{user}/toggle-aktif', [UserController::class, 'toggleActive'])->name('users.toggle-active');
        Route::delete('/pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Role & Permission
        Route::get('/roles', [RolePermissionController::class, 'index'])->name('roles.index');
        Route::post('/roles/{role}/permissions', [RolePermissionController::class, 'syncPermissions'])->name('roles.sync-permissions');

        // Kategori & Jenis Satwa
        Route::get('/kategori-satwa', [AnimalCategoryController::class, 'index'])->name('categories.index');
        Route::post('/kategori-satwa', [AnimalCategoryController::class, 'storeCategory'])->name('categories.store');
        Route::patch('/kategori-satwa/{category}', [AnimalCategoryController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/kategori-satwa/{category}', [AnimalCategoryController::class, 'destroyCategory'])->name('categories.destroy');
        Route::post('/jenis-satwa', [AnimalCategoryController::class, 'storeType'])->name('types.store');
        Route::patch('/jenis-satwa/{type}', [AnimalCategoryController::class, 'updateType'])->name('types.update');
        Route::delete('/jenis-satwa/{type}', [AnimalCategoryController::class, 'destroyType'])->name('types.destroy');

        // Mitra
        Route::get('/mitra', [PartnerController::class, 'adminIndex'])->name('partners.index');
        Route::post('/mitra', [PartnerController::class, 'store'])->name('partners.store');
        Route::patch('/mitra/{partner}', [PartnerController::class, 'update'])->name('partners.update');
        Route::patch('/mitra/{partner}/toggle', [PartnerController::class, 'toggleStatus'])->name('partners.toggle');
        Route::delete('/mitra/{partner}', [PartnerController::class, 'destroy'])->name('partners.destroy');

        // Artikel
        Route::get('/artikel', [ArticleController::class, 'adminIndex'])->name('articles.index');
        Route::post('/artikel', [ArticleController::class, 'store'])->name('articles.store');
        Route::patch('/artikel/{article}', [ArticleController::class, 'update'])->name('articles.update');
        Route::delete('/artikel/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');

        // FAQ
        Route::get('/faq', [FaqController::class, 'adminIndex'])->name('faqs.index');
        Route::post('/faq', [FaqController::class, 'store'])->name('faqs.store');
        Route::patch('/faq/{faq}', [FaqController::class, 'update'])->name('faqs.update');
        Route::patch('/faq/{faq}/toggle', [FaqController::class, 'toggleActive'])->name('faqs.toggle');
        Route::delete('/faq/{faq}', [FaqController::class, 'destroy'])->name('faqs.destroy');

        // Laporan & Ekspor PDF
        Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/cetak', [ReportController::class, 'print'])->name('reports.print');
        Route::get('/laporan/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');

        // Riwayat Aktivitas
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

        // Chat Internal (Super Admin Pengawasan & Konfigurasi)
        Route::get('/chat-internal', [ConversationController::class, 'superAdminIndex'])->name('conversations.index');
        Route::patch('/chat-internal/konfigurasi', [ConversationController::class, 'updateSettings'])->name('conversations.settings');

    });


/*
|--------------------------------------------------------------------------
| DASHBOARD PETUGAS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Petugas', 'permission:dashboard.view'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'petugas'])->name('dashboard');
        Route::get('/dashboard/{user}', [DashboardController::class, 'rejectStaffAccessToMemberDashboard'])
            ->name('dashboard.member');

        // Katalog Pengumuman Adopsi (Operasional Penuh Petugas)
        Route::middleware('permission:adoption-announcements.view')->group(function () {
            Route::get('/pengumuman', [SuperAdminAnnouncementController::class, 'index'])->name('announcements.index');
            Route::get('/pengumuman/{announcement}', [SuperAdminAnnouncementController::class, 'show'])->name('announcements.show');
        });
        Route::patch('/pengumuman/{announcement}/status', [SuperAdminAnnouncementController::class, 'updateStatus'])
            ->middleware('permission:adoption-announcements.manage-all|adoption-announcements.review')
            ->name('announcements.update-status');

        // Kategori & Jenis Satwa
        Route::middleware('permission:animal-categories.manage|animal-types.manage')->group(function () {
            Route::get('/kategori-satwa', [AnimalCategoryController::class, 'index'])->name('categories.index');
            Route::post('/kategori-satwa', [AnimalCategoryController::class, 'storeCategory'])->name('categories.store');
            Route::patch('/kategori-satwa/{category}', [AnimalCategoryController::class, 'updateCategory'])->name('categories.update');
            Route::delete('/kategori-satwa/{category}', [AnimalCategoryController::class, 'destroyCategory'])->name('categories.destroy');
            Route::post('/jenis-satwa', [AnimalCategoryController::class, 'storeType'])->name('types.store');
            Route::patch('/jenis-satwa/{type}', [AnimalCategoryController::class, 'updateType'])->name('types.update');
            Route::delete('/jenis-satwa/{type}', [AnimalCategoryController::class, 'destroyType'])->name('types.destroy');
        });

        // Laporan & Ekspor PDF
        Route::middleware('permission:reports.view')->group(function () {
            Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
            Route::get('/laporan/cetak', [ReportController::class, 'print'])->name('reports.print');
            Route::get('/laporan/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        });

        // Manajemen Pengguna (Read-Only)
        Route::middleware('permission:users.view')->group(function () {
            Route::get('/pengguna', [UserController::class, 'petugasIndex'])->name('users.index');
            Route::get('/pengguna/{user}', [UserController::class, 'petugasShow'])->name('users.show');
        });

    });

Route::middleware(['auth', 'role:Super Admin|Petugas', 'permission:conversations.manage'])
    ->prefix('petugas/chat-internal')
    ->name('petugas.conversations.')
    ->group(function () {
        Route::get('/', [ConversationController::class, 'petugasIndex'])->name('index');
    });


/*
|--------------------------------------------------------------------------
| PEMERIKSAAN PENGUMUMAN ADOPSI
|--------------------------------------------------------------------------
| Hanya Petugas dan Super Admin yang dapat memeriksa pengumuman.
*/

Route::middleware([
    'auth',
    'role:Super Admin|Petugas',
    'permission:adoption-announcements.review',
])
    ->prefix('pemeriksaan-pengumuman')
    ->name('announcement-reviews.')
    ->group(function () {

        Route::get('/', [
            AnnouncementReviewController::class,
            'index'
        ])->name('index');

        Route::get('/{announcement}', [
            AnnouncementReviewController::class,
            'show'
        ])->name('show');

        Route::patch('/{announcement}/setujui', [
            AnnouncementReviewController::class,
            'approve'
        ])->name('approve');

        Route::patch('/{announcement}/tolak', [
            AnnouncementReviewController::class,
            'reject'
        ])->name('reject');

        Route::patch('/{announcement}/minta-perbaikan', [
            AnnouncementReviewController::class,
            'requestRevision'
        ])->name('request-revision');

        Route::patch('/{announcement}/deadline', [
            AnnouncementReviewController::class,
            'updateDeadline'
        ])->name('update-deadline');

        Route::patch('/{announcement}/urgensi', [
            AnnouncementReviewController::class,
            'updateUrgency'
        ])->name('update-urgency');

    });


/*
|--------------------------------------------------------------------------
| REVIEW PERMOHONAN ADOPSI (Petugas & Super Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Super Admin|Petugas', 'permission:applications.view-all|applications.review'])
    ->prefix('pemeriksaan-permohonan')
    ->name('petugas.applications.')
    ->group(function () {

        Route::get('/', [AdoptionApplicationReviewController::class, 'index'])->name('index');
        Route::get('/dokumen/{document}', [\App\Http\Controllers\AdoptionApplicationController::class, 'downloadDocument'])
            ->name('document');
        Route::get('/{application}', [AdoptionApplicationReviewController::class, 'show'])->name('show');
        Route::patch('/{application}/ubah-status', [AdoptionApplicationReviewController::class, 'updateStatus'])
            ->middleware('permission:applications.update-status|applications.review')
            ->name('update-status');

    });


/*
|--------------------------------------------------------------------------
| KOORDINASI MITRA & SATWA MENDESAK (Petugas & Super Admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Super Admin|Petugas', 'permission:partner-coordinations.view|partner-coordinations.manage'])
    ->prefix('koordinasi-mitra')
    ->name('petugas.coordinations.')
    ->group(function () {

        Route::get('/', [PartnerCoordinationController::class, 'index'])->name('index');
        Route::post('/', [PartnerCoordinationController::class, 'store'])
            ->middleware('permission:partner-coordinations.manage')
            ->name('store');

    });


/*
|--------------------------------------------------------------------------
| SERAH TERIMA ADOPSI (semua role yang terlibat)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'permission:handover-confirmations.view-own|handover-confirmations.manage'])
    ->prefix('serah-terima')
    ->name('handovers.')
    ->group(function () {

        Route::get('/', [AdoptionHandoverController::class, 'index'])->name('index');
        Route::get('/pengguna/{user}', [AdoptionHandoverController::class, 'indexForUser'])->name('user');
        Route::get('/{handover}', [AdoptionHandoverController::class, 'show'])->name('show');
        Route::post('/{handover}/konfirmasi-pemilik', [AdoptionHandoverController::class, 'confirmOwner'])
            ->middleware('permission:handover-confirmations.confirm-own|handover-confirmations.manage')
            ->name('confirm-owner');
        Route::post('/{handover}/konfirmasi-adopter', [AdoptionHandoverController::class, 'confirmAdopter'])
            ->middleware('permission:handover-confirmations.confirm-own|handover-confirmations.manage')
            ->name('confirm-adopter');
        Route::patch('/{handover}/selesaikan', [AdoptionHandoverController::class, 'staffComplete'])
            ->middleware('permission:handover-confirmations.manage')
            ->name('staff-complete');

    });


/*
|--------------------------------------------------------------------------
| PERCAKAPAN / CHAT INTERNAL (semua role yang login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->get('/konsultasi/{slug}', [ConversationController::class, 'consultByAnnouncement'])
    ->name('conversations.consult');

Route::middleware(['auth'])
    ->post('/mulai-chat-langsung', [ConversationController::class, 'startDirectChat'])
    ->name('conversations.start-direct');

Route::middleware(['auth', 'permission:conversations.view-own'])
    ->prefix('percakapan')
    ->name('conversations.')
    ->group(function () {

        Route::get('/', [ConversationController::class, 'index'])->name('index');
        Route::get('/pengguna/{user}', [ConversationController::class, 'indexForUser'])->name('user');
        Route::get('/unread-count', [ConversationController::class, 'unreadCount'])->name('unread-count');
        Route::post('/kirim-pertama', [ConversationController::class, 'sendFirstMessage'])->name('send-first');
        Route::post('/mulai/{application}', [ConversationController::class, 'start'])
            ->middleware('permission:conversations.create')
            ->name('start');
        Route::get('/{conversation}', [ConversationController::class, 'show'])->name('show');
        Route::get('/{conversation}/poll', [ConversationController::class, 'poll'])->name('poll');
        Route::post('/{conversation}/pesan', [ConversationController::class, 'sendMessage'])
            ->middleware('permission:messages.send-own')
            ->name('messages.send');
        Route::patch('/{conversation}/pesan/{message}', [ConversationController::class, 'editMessage'])
            ->middleware('permission:messages.send-own')
            ->name('messages.edit');
        Route::patch('/{conversation}/status', [ConversationController::class, 'updateStatus'])
            ->name('status.update');
        Route::post('/{conversation}/catatan-internal', [ConversationController::class, 'storeInternalNote'])
            ->middleware('permission:conversations.manage')
            ->name('notes.store');
        Route::patch('/{conversation}/konfirmasi-pemilik', [ConversationController::class, 'updateOwnerConfirmation'])
            ->middleware('permission:conversations.manage')
            ->name('owner-confirmation.update');
        Route::delete('/{conversation}', [ConversationController::class, 'destroy'])
            ->middleware('permission:conversations.manage')
            ->name('destroy');

    });


/*
|--------------------------------------------------------------------------
| DASHBOARD MEMBER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:Member'])
    ->prefix('member')
    ->name('member.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'member'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard');
        Route::get('/dashboard/{user}', [DashboardController::class, 'memberForUser'])
            ->middleware('permission:dashboard.view')
            ->name('dashboard.user');

        // Pengelolaan Data Hewan
        Route::get('/hewan/pemilik/{user}', [AnimalController::class, 'indexForUser'])
            ->middleware('permission:animals.view-own')
            ->name('animals.user');
        Route::resource('hewan', AnimalController::class)
            ->middleware('permission:animals.view-own|animals.create|animals.update-own|animals.delete-own')
            ->names('animals')
            ->parameters(['hewan' => 'animal']);

        // Pengajuan Adopsi Member
        Route::get('/pengajuan-adopsi', [
            AdoptionApplicationController::class,
            'index'
        ])->middleware('permission:applications.view-own')->name('applications.index');
        Route::get('/pengajuan-adopsi/{user}', [
            AdoptionApplicationController::class,
            'indexForUser'
        ])->middleware('permission:applications.view-own')->name('applications.user');

        Route::get('/pengajuan-adopsi/{slug}/buat', [
            AdoptionApplicationController::class,
            'create'
        ])->middleware('permission:applications.create')->name('applications.create');

        Route::post('/pengajuan-adopsi/{slug}', [
            AdoptionApplicationController::class,
            'store'
        ])->middleware('permission:applications.create')->name('applications.store');

        Route::get('/pengajuan-adopsi/detail/{application}', [
            AdoptionApplicationController::class,
            'show'
        ])->middleware('permission:applications.view-own')->name('applications.show');

        Route::patch('/pengajuan-adopsi/detail/{application}/revisi', [
            AdoptionApplicationController::class,
            'revise'
        ])->middleware('permission:applications.view-own')->name('applications.revise');

        Route::get('/pengajuan-adopsi/dokumen/{document}', [
            AdoptionApplicationController::class,
            'downloadDocument'
        ])->middleware('permission:applications.view-own')->name('applications.document');

        Route::patch('/pengajuan-adopsi/{application}/batalkan', [
            AdoptionApplicationController::class,
            'cancel'
        ])->middleware('permission:applications.cancel-own')->name('applications.cancel');

        // Riwayat Adopsi Selesai (Read-Only)
        Route::get('/riwayat-adopsi', [
            AdoptionHandoverController::class,
            'memberHistory'
        ])->middleware('permission:applications.view-own')->name('adoptions.history');
        Route::get('/riwayat-adopsi/{user}', [
            AdoptionHandoverController::class,
            'memberHistoryForUser'
        ])->middleware('permission:applications.view-own')->name('adoptions.history.user');

        // Favorit Hewan
        Route::get('/favorit', [FavoriteController::class, 'index'])
            ->middleware('permission:favorites.manage-own')
            ->name('favorites.index');
        Route::get('/favorit/{user}', [FavoriteController::class, 'show'])
            ->middleware('permission:favorites.manage-own')
            ->name('favorites.show');
        Route::post('/favorit/{announcement}/toggle', [FavoriteController::class, 'toggle'])
            ->middleware('permission:favorites.manage-own')
            ->name('favorites.toggle');

    });


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->middleware('permission:profile.view-own')
        ->name('profile.edit');

    Route::get('/profile/{user}', [ProfileController::class, 'editForUser'])
        ->middleware('permission:profile.view-own')
        ->name('profile.user');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->middleware('permission:profile.update-own')
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->middleware('permission:profile.update-own')
        ->name('profile.destroy');

});


/*
|--------------------------------------------------------------------------
| NOTIFICATIONS
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'permission:notifications.view-own'])
    ->prefix('notifikasi')
    ->name('notifications.')
    ->group(function () {

        Route::get('/', [NotificationController::class, 'index'])
            ->name('index');

        Route::get('/jumlah-belum-dibaca', [
            NotificationController::class,
            'unreadCount'
        ])->name('unread-count');

        Route::get('/{user}', [
            NotificationController::class,
            'indexForUser'
        ])->name('user');

        Route::patch('/{id}/baca', [
            NotificationController::class,
            'markAsRead'
        ])->name('read');

        Route::patch('/baca-semua', [
            NotificationController::class,
            'markAllAsRead'
        ])->name('read-all');

        Route::delete('/{id}', [
            NotificationController::class,
            'destroy'
        ])->name('destroy');

        Route::delete('/', [
            NotificationController::class,
            'destroyAll'
        ])->name('destroy-all');

    });


/*
|--------------------------------------------------------------------------
| API WILAYAH INDONESIA
|--------------------------------------------------------------------------
| Proxy API wilayah untuk formulir Promosikan Hewan.
*/

Route::middleware(['auth', 'role:Member'])
    ->prefix('member/wilayah')
    ->name('member.wilayah.')
    ->group(function () {

        Route::get('/provinces', function () {
            $response = Http::acceptJson()
                ->timeout(15)
                ->get('https://wilayah.id/api/provinces.json');

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'Data provinsi gagal dimuat.'
                ], 502);
            }

            return response()->json($response->json());
        })->name('provinces');

        Route::get('/regencies/{provinceCode}', function ($provinceCode) {
            abort_unless(
                preg_match('/^[0-9.]+$/', $provinceCode),
                404
            );

            $response = Http::acceptJson()
                ->timeout(15)
                ->get("https://wilayah.id/api/regencies/{$provinceCode}.json");

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'Data kota/kabupaten gagal dimuat.'
                ], 502);
            }

            return response()->json($response->json());
        })->name('regencies');

        Route::get('/districts/{cityCode}', function ($cityCode) {
            abort_unless(
                preg_match('/^[0-9.]+$/', $cityCode),
                404
            );

            $response = Http::acceptJson()
                ->timeout(15)
                ->get("https://wilayah.id/api/districts/{$cityCode}.json");

            if (!$response->successful()) {
                return response()->json([
                    'message' => 'Data kecamatan gagal dimuat.'
                ], 502);
            }

            return response()->json($response->json());
        })->name('districts');

    });


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
