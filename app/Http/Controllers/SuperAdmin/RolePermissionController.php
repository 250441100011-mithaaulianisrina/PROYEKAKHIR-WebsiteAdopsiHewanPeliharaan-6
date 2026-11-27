<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionController extends Controller
{
    /**
     * Peta nama tampilan Bahasa Indonesia dan pengelompokan modul untuk setiap permission.
     */
    public static function permissionCatalog(): array
    {
        return [
            'Dashboard' => [
                'dashboard.view' => 'Melihat Dashboard Utama',
            ],
            'Pengumuman Adopsi' => [
                'adoption-announcements.view' => 'Melihat Katalog Pengumuman Adopsi',
                'adoption-announcements.create' => 'Membuat Pengumuman Adopsi',
                'adoption-announcements.update-own' => 'Mengubah Pengumuman Adopsi Milik Sendiri',
                'adoption-announcements.delete-own' => 'Menghapus Pengumuman Adopsi Milik Sendiri',
                'adoption-announcements.review' => 'Memeriksa & Memverifikasi Pengumuman Adopsi',
                'adoption-announcements.manage-all' => 'Mengelola Seluruh Pengumuman Adopsi',
            ],
            'Data Satwa' => [
                'animals.view' => 'Melihat Daftar Satwa',
                'animals.view-own' => 'Melihat Data Satwa Milik Sendiri',
                'animals.create' => 'Mendaftarkan Data Satwa Baru',
                'animals.update-own' => 'Mengubah Data Satwa Milik Sendiri',
                'animals.delete-own' => 'Menghapus Data Satwa Milik Sendiri',
                'animals.manage-all' => 'Mengelola Seluruh Data Satwa',
            ],
            'Kategori Satwa' => [
                'animal-categories.view' => 'Melihat Daftar Kategori Satwa',
                'animal-categories.manage' => 'Mengelola Kategori Satwa',
                'animal-types.view' => 'Melihat Daftar Jenis Satwa',
                'animal-types.manage' => 'Mengelola Jenis Satwa',
                'animal-type-requests.view' => 'Melihat Usulan Jenis Satwa Baru',
                'animal-type-requests.create' => 'Mengajukan Usulan Jenis Satwa Baru',
                'animal-type-requests.review' => 'Memeriksa & Menyetujui Usulan Jenis Satwa',
            ],
            'Pengajuan Adopsi' => [
                'applications.create' => 'Mengajukan Permohonan Adopsi',
                'applications.view-own' => 'Melihat Permohonan Adopsi Milik Sendiri',
                'applications.view-all' => 'Melihat Seluruh Permohonan Adopsi',
                'applications.review' => 'Memeriksa Kelayakan Permohonan Adopsi',
                'applications.update-status' => 'Mengubah Status Permohonan Adopsi',
                'applications.cancel-own' => 'Membatalkan Permohonan Adopsi Milik Sendiri',
            ],
            'Verifikasi dan Serah Terima' => [
                'adoption-histories.view-own' => 'Melihat Riwayat Adopsi Milik Sendiri',
                'adoption-histories.view-all' => 'Melihat Seluruh Riwayat Adopsi',
                'handover-confirmations.view-own' => 'Melihat Konfirmasi Serah Terima Terkait',
                'handover-confirmations.confirm-own' => 'Mengonfirmasi Serah Terima sebagai Pemilik / Adopter',
                'handover-confirmations.manage' => 'Mengelola & Memvalidasi Penyelesaian Serah Terima',
            ],
            'Manajemen Pengguna' => [
                'users.view' => 'Melihat Daftar Pengguna',
                'users.create' => 'Membuat Akun Pengguna Baru',
                'users.update' => 'Mengubah Role & Status Akun Pengguna',
                'users.delete' => 'Menghapus Akun Pengguna',
                'users.assign-roles' => 'Mengatur Role Pengguna',
                'roles.view' => 'Melihat Daftar Role & Hak Akses',
                'roles.create' => 'Membuat Role Baru',
                'roles.update' => 'Mengatur Hak Akses (Permission) Role',
                'roles.delete' => 'Menghapus Role',
            ],
            'Mitra' => [
                'partners.view' => 'Melihat Daftar Mitra & Shelter',
                'partners.manage' => 'Mengelola Data Mitra & Shelter',
                'partner-coordinations.view' => 'Melihat Pemantauan Satwa Mendesak & Koordinasi Mitra',
                'partner-coordinations.manage' => 'Mencatat Koordinasi Satwa Mendesak dengan Mitra',
            ],
            'Artikel' => [
                'articles.view' => 'Melihat Daftar Artikel Edukasi',
                'articles.manage' => 'Mengelola Artikel Edukasi (Tambah, Ubah, Terbit, Hapus)',
            ],
            'FAQ' => [
                'faqs.view' => 'Melihat Daftar Pertanyaan Umum (FAQ)',
                'faqs.manage' => 'Mengelola Pertanyaan Umum (FAQ)',
            ],
            'Laporan' => [
                'reports.view' => 'Melihat Laporan Statistik & Ekspor PDF / Cetak',
            ],
            'Riwayat Aktivitas' => [
                'activity-logs.view' => 'Melihat Riwayat Aktivitas Sistem',
            ],
            'Notifikasi' => [
                'notifications.view-own' => 'Melihat Notifikasi Akun Sendiri',
                'notifications.manage' => 'Mengelola Notifikasi Sistem',
            ],
            'Favorit' => [
                'favorites.manage-own' => 'Mengelola Daftar Satwa Favorit Sendiri',
            ],
            'Profil' => [
                'profile.view-own' => 'Melihat Profil Akun Sendiri',
                'profile.update-own' => 'Memperbarui Profil & Kata Sandi Akun Sendiri',
            ],
        ];
    }

    /**
     * Menampilkan daftar Role dan Permission dengan label Bahasa Indonesia.
     */
    public function index()
    {
        $roles = Role::with('permissions')->withCount('users')
            ->orderByRaw("CASE name WHEN 'Super Admin' THEN 1 WHEN 'Petugas' THEN 2 WHEN 'Member' THEN 3 ELSE 4 END")
            ->get();

        $allPermissions = Permission::orderBy('name')->get()->keyBy('name');
        $catalog = self::permissionCatalog();

        $groupedModules = [];
        $mappedNames = [];

        foreach ($catalog as $moduleName => $items) {
            $modulePermissions = [];
            foreach ($items as $techName => $labelId) {
                if ($allPermissions->has($techName)) {
                    $modulePermissions[] = [
                        'name' => $techName,
                        'label' => $labelId,
                    ];
                    $mappedNames[] = $techName;
                }
            }
            if (!empty($modulePermissions)) {
                $groupedModules[$moduleName] = $modulePermissions;
            }
        }

        // Fallback aman jika ada permission lain di database yang belum terdaftar di katalog
        // (kecuali permission placeholder Chat Internal Tahap 2 agar tidak membingungkan sebelum fiturnya rilis)
        $hiddenStage2 = ['conversations.view-own', 'conversations.create', 'messages.send-own'];
        $unmapped = $allPermissions->keys()->diff($mappedNames)->diff($hiddenStage2);
        if ($unmapped->isNotEmpty()) {
            $extra = [];
            foreach ($unmapped as $techName) {
                $extra[] = [
                    'name' => $techName,
                    'label' => ucwords(str_replace(['.', '-', '_'], ' ', $techName)),
                ];
            }
            $groupedModules['Lainnya'] = $extra;
        }

        return view('super-admin.roles.index', compact('roles', 'groupedModules', 'allPermissions'));
    }

    /**
     * Memperbarui daftar permission untuk role Petugas atau Member.
     * Super Admin memiliki hak akses penuh yang terkunci dan tidak dapat diubah.
     */
    public function syncPermissions(Request $request, Role $role)
    {
        if ($role->name === 'Super Admin') {
            return redirect()
                ->route('super-admin.roles.index')
                ->with('error', 'Hak akses Super Admin bersifat penuh dan terkunci demi keamanan sistem.');
        }

        $validated = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['exists:permissions,name'],
        ], [
            'permissions.array' => 'Format daftar hak akses tidak valid.',
            'permissions.*.exists' => 'Hak akses yang dipilih tidak ditemukan di sistem.',
        ]);

        $newPermissions = $validated['permissions'] ?? [];
        $oldPermissions = $role->permissions->pluck('name')->toArray();

        if (!$this->hasFormChanges([
            [$oldPermissions, $newPermissions, 'array'],
        ])) {
            return $this->noChangesRedirect('super-admin.roles.index');
        }

        $role->syncPermissions($newPermissions);
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        ActivityLog::record(
            'role_permissions_updated',
            "Memperbarui hak akses untuk role {$role->name}",
            $role,
            [
                'before_count' => count($oldPermissions),
                'after_count' => count($newPermissions),
                'added' => array_values(array_diff($newPermissions, $oldPermissions)),
                'removed' => array_values(array_diff($oldPermissions, $newPermissions)),
            ]
        );

        return redirect()
            ->route('super-admin.roles.index')
            ->with('success', "Hak akses untuk role '{$role->name}' berhasil disimpan dan langsung diterapkan.");
    }
}
