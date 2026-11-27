<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | Daftar Permission
        |--------------------------------------------------------------------------
        */

        $permissions = [

            // Dashboard
            'dashboard.view',

            // Pengguna dan hak akses
            'users.view',
            'users.create',
            'users.update',
            'users.delete',
            'users.assign-roles',

            'roles.view',
            'roles.create',
            'roles.update',
            'roles.delete',

            // Kategori dan jenis hewan
            'animal-categories.view',
            'animal-categories.manage',

            'animal-types.view',
            'animal-types.manage',

            'animal-type-requests.view',
            'animal-type-requests.create',
            'animal-type-requests.review',

            // Data hewan
            'animals.view',
            'animals.view-own',
            'animals.create',
            'animals.update-own',
            'animals.delete-own',
            'animals.manage-all',

            // Pengumuman adopsi
            'adoption-announcements.view',
            'adoption-announcements.create',
            'adoption-announcements.update-own',
            'adoption-announcements.delete-own',
            'adoption-announcements.review',
            'adoption-announcements.manage-all',

            // Pengajuan adopsi
            'applications.create',
            'applications.view-own',
            'applications.view-all',
            'applications.review',
            'applications.update-status',
            'applications.cancel-own',

            // Riwayat dan proses serah terima
            'adoption-histories.view-own',
            'adoption-histories.view-all',

            'handover-confirmations.view-own',
            'handover-confirmations.confirm-own',
            'handover-confirmations.manage',

            // Favorit
            'favorites.manage-own',

            // Mitra dan koordinasi
            'partners.view',
            'partners.manage',

            'partner-coordinations.view',
            'partner-coordinations.manage',

            // Percakapan dan pesan
            'conversations.view-own',
            'conversations.create',
            'conversations.manage',
            'conversations.admin',
            'messages.send-own',

            // Notifikasi
            'notifications.view-own',
            'notifications.manage',

            // Artikel dan FAQ
            'articles.view',
            'articles.manage',

            'faqs.view',
            'faqs.manage',

            // Laporan dan aktivitas
            'reports.view',
            'activity-logs.view',

            // Profil
            'profile.view-own',
            'profile.update-own',
        ];

        /*
        |--------------------------------------------------------------------------
        | Membuat Permission
        |--------------------------------------------------------------------------
        */

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Membuat Role
        |--------------------------------------------------------------------------
        */

        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        $petugas = Role::firstOrCreate([
            'name' => 'Petugas',
            'guard_name' => 'web',
        ]);

        $member = Role::firstOrCreate([
            'name' => 'Member',
            'guard_name' => 'web',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Hak Akses Super Admin
        |--------------------------------------------------------------------------
        */

        $superAdmin->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        /*
        |--------------------------------------------------------------------------
        | Hak Akses Petugas
        |--------------------------------------------------------------------------
        */

        $petugas->syncPermissions([

            'dashboard.view',

            'users.view',

            'animal-categories.view',
            'animal-categories.manage',
            'animal-types.view',
            'animal-types.manage',
            'animal-type-requests.view',
            'animal-type-requests.review',

            'animals.view',
            'animals.manage-all',

            'adoption-announcements.view',
            'adoption-announcements.review',
            'adoption-announcements.manage-all',

            'applications.view-all',
            'applications.review',
            'applications.update-status',

            'adoption-histories.view-all',

            'handover-confirmations.view-own',
            'handover-confirmations.manage',

            'partners.view',

            'partner-coordinations.view',
            'partner-coordinations.manage',

            'conversations.view-own',
            'conversations.create',
            'conversations.manage',
            'messages.send-own',

            'notifications.view-own',
            'notifications.manage',

            'reports.view',

            'profile.view-own',
            'profile.update-own',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Hak Akses Member
        |--------------------------------------------------------------------------
        */

        $member->syncPermissions([

            'dashboard.view',

            'animal-categories.view',
            'animal-types.view',

            'animals.view',
            'animals.view-own',
            'animals.create',
            'animals.update-own',
            'animals.delete-own',

            'adoption-announcements.view',
            'adoption-announcements.create',
            'adoption-announcements.update-own',
            'adoption-announcements.delete-own',

            'applications.create',
            'applications.view-own',
            'applications.cancel-own',

            'adoption-histories.view-own',

            'handover-confirmations.view-own',
            'handover-confirmations.confirm-own',

            'favorites.manage-own',

            'conversations.view-own',
            'conversations.create',
            'messages.send-own',

            'notifications.view-own',

            'profile.view-own',
            'profile.update-own',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
