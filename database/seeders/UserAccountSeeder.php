<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'name' => env('SUPER_ADMIN_NAME', 'Super Admin AnimalFriends'),
                'email' => env('SUPER_ADMIN_EMAIL', 'admin@animalfriends.test'),
                'password' => env('SUPER_ADMIN_PASSWORD', 'Password123!'),
                'phone' => '081234567890',
                'address' => 'Jl. Pemuda No. 10, Surabaya',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'role' => 'Super Admin',
            ],
            [
                'name' => env('PETUGAS_NAME', 'Petugas Operasional'),
                'email' => env('PETUGAS_EMAIL', 'petugas@animalfriends.test'),
                'password' => env('PETUGAS_PASSWORD', 'Password123!'),
                'phone' => '081234567891',
                'address' => 'Jl. Soekarno Hatta No. 45, Bangkalan',
                'city' => 'Bangkalan',
                'province' => 'Jawa Timur',
                'role' => 'Petugas',
            ],
            [
                'name' => env('MEMBER_1_NAME', 'Andi Pratama'),
                'email' => env('MEMBER_1_EMAIL', 'andi@animalfriends.test'),
                'password' => env('MEMBER_1_PASSWORD', 'Password123!'),
                'phone' => '081234567892',
                'address' => 'Jl. Trunojoyo No. 12, Bangkalan',
                'city' => 'Bangkalan',
                'province' => 'Jawa Timur',
                'role' => 'Member',
            ],
            [
                'name' => env('MEMBER_2_NAME', 'Sinta Dewi'),
                'email' => env('MEMBER_2_EMAIL', 'sinta@animalfriends.test'),
                'password' => env('MEMBER_2_PASSWORD', 'Password123!'),
                'phone' => '081234567893',
                'address' => 'Jl. Manyar Kertoarjo No. 8, Surabaya',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'role' => 'Member',
            ],
            [
                'name' => env('MEMBER_3_NAME', 'Budi Santoso'),
                'email' => env('MEMBER_3_EMAIL', 'budi@animalfriends.test'),
                'password' => env('MEMBER_3_PASSWORD', 'Password123!'),
                'phone' => '081234567894',
                'address' => 'Jl. Ijen No. 20, Malang',
                'city' => 'Malang',
                'province' => 'Jawa Timur',
                'role' => 'Member',
            ],
        ];

        foreach ($accounts as $account) {
            $role = Role::where('name', $account['role'])
                ->where('guard_name', 'web')
                ->firstOrFail();

            $user = User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make($account['password']),
                    'phone' => $account['phone'] ?? null,
                    'address' => $account['address'] ?? null,
                    'city' => $account['city'] ?? null,
                    'province' => $account['province'] ?? null,
                    'is_active' => true,
                ]
            );

            $user->syncRoles([$role]);

            $this->command->info(
                'Akun ' . $account['role'] .
                ' berhasil disiapkan: ' . $user->email
            );
        }
    }
}
