<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

/**
 * Seeder member (adopter & pemilik hewan) yang bervariasi.
 *
 * Variasi yang disiapkan:
 *  - Asal daerah: 35+ kota dari Aceh sampai Papua (Sumatera, Jawa, Bali, NTB/NTT, Kalimantan, Sulawesi, Maluku, Papua).
 *  - Latar nama dan domain email beragam.
 *  - Format nomor telepon bervariasi (0812, 0813, 0852, 0878, +62) serta sebagian profil belum lengkap.
 *  - Status akun: sebagian Nonaktif (is_active = false) untuk menguji pembatasan login & panel admin.
 *  - Status email: sebagian belum terverifikasi (email_verified_at = null).
 *  - Tanggal bergabung tersebar dalam ±12 bulan terakhir.
 *
 * Password semua member = env MEMBER_DEFAULT_PASSWORD (default: Password123!).
 */
class MemberSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('name', 'Member')
            ->where('guard_name', 'web')
            ->firstOrFail();

        $password = Hash::make(env('MEMBER_DEFAULT_PASSWORD', 'Password123!'));

        foreach ($this->members() as $index => $data) {
            $joinedAt = Carbon::now()
                ->subDays($data['joined'])
                ->setTime(8 + ($index % 10), ($index * 7) % 60);

            $user = User::firstOrNew(['email' => $data['email']]);
            $isNew = ! $user->exists;

            $user->forceFill([
                'name' => $data['name'],
                'password' => $password,
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'city' => $data['city'],
                'province' => $data['province'],
                'is_active' => $data['active'] ?? true,
                'email_verified_at' => ($data['verified'] ?? true) ? $joinedAt : null,
            ]);

            if ($isNew) {
                $user->created_at = $joinedAt;
                $user->updated_at = $joinedAt;
            }

            $user->save();
            $user->syncRoles([$role]);
        }

        $total = User::role('Member')->count();
        $nonaktif = User::role('Member')->where('is_active', false)->count();

        $this->command->info(
            'Member berhasil disiapkan: ' . count($this->members()) . ' akun bervariasi ' .
            "(total member sekarang {$total}, {$nonaktif} nonaktif)."
        );
    }

    /**
     * Daftar data member bervariasi.
     *
     * @return array<int, array{
     *     name: string,
     *     email: string,
     *     phone?: string,
     *     address?: string,
     *     city: string,
     *     province: string,
     *     joined: int,
     *     active?: bool,
     *     verified?: bool
     * }>
     */
    private function members(): array
    {
        return [
            // ----- Jawa Timur -----
            [
                'name' => 'Rizky Ramadhan',
                'email' => 'rizky.ramadhan@example.com',
                'phone' => '0812-3411-0001',
                'address' => 'Jl. Kertajaya Indah No. 27, Kel. Airlangga',
                'city' => 'Surabaya', 'province' => 'Jawa Timur', 'joined' => 340,
            ],
            [
                'name' => 'Dewi Anggraini',
                'email' => 'dewi.anggraini@example.com',
                'phone' => '081355210002',
                'address' => 'Perumahan Taman Pinang Blok C-14, Kec. Sidoarjo',
                'city' => 'Sidoarjo', 'province' => 'Jawa Timur', 'joined' => 312,
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@example.org',
                'phone' => '0852-9012-0003',
                'address' => 'Jl. Soekarno Hatta Gg. Mawar No. 9, Kel. Mojolangu',
                'city' => 'Malang', 'province' => 'Jawa Timur', 'joined' => 290,
            ],
            [
                'name' => 'Hendra Wijaya',
                'email' => 'hendra.wijaya@example.net',
                'phone' => '0812-4421-0004',
                'address' => 'Jl. Gajah Mada No. 101, Kel. Kepatihan',
                'city' => 'Jember', 'province' => 'Jawa Timur', 'joined' => 268,
                'active' => false,
            ],
            [
                'name' => 'Nur Aisyah',
                'email' => 'nur.aisyah@example.com',
                'phone' => '+62 812 7781 0005',
                'address' => 'Jl. Dhoho No. 55, Kel. Semampir, Kec. Kota',
                'city' => 'Kediri', 'province' => 'Jawa Timur', 'joined' => 245,
            ],
            [
                'name' => 'Yoga Pratama',
                'email' => 'yoga.pratama@example.org',
                'phone' => '0878-3345-0006',
                'address' => 'Jl. Raya Rogojampi No. 3, Kec. Rogojampi',
                'city' => 'Banyuwangi', 'province' => 'Jawa Timur', 'joined' => 20,
                'verified' => false,
            ],
            [
                'name' => 'Siti Khodijah',
                'email' => 'siti.khodijah@example.com',
                'phone' => '0857-1122-0032',
                'address' => 'Jl. Trunojoyo No. 88, Kel. Pejagan',
                'city' => 'Bangkalan', 'province' => 'Jawa Timur', 'joined' => 15,
            ],

            // ----- DKI Jakarta, Jawa Barat, Banten -----
            [
                'name' => 'Maya Kusumawati',
                'email' => 'maya.kusumawati@example.com',
                'phone' => '0812-8890-0007',
                'address' => 'Jl. Cipete Raya No. 18, Kel. Cipete Selatan',
                'city' => 'Jakarta Selatan', 'province' => 'DKI Jakarta', 'joined' => 330,
            ],
            [
                'name' => 'Kevin Tanuwijaya',
                'email' => 'kevin.tanuwijaya@example.net',
                'phone' => '0811-2233-0008',
                'address' => 'Apartemen Taman Anggrek Tower B Lt. 12 No. 1208',
                'city' => 'Jakarta Barat', 'province' => 'DKI Jakarta', 'joined' => 205,
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti.rahmawati@example.org',
                'phone' => '089612340009',
                'address' => 'Jl. Ahmad Yani Gg. Melati No. 6, Kel. Margahayu',
                'city' => 'Bekasi', 'province' => 'Jawa Barat', 'joined' => 187,
            ],
            [
                'name' => 'Fajar Nugraha',
                'email' => 'fajar.nugraha@example.com',
                'phone' => '0813-2201-0010',
                'address' => 'Jl. Dipati Ukur No. 44, Kel. Lebakgede',
                'city' => 'Bandung', 'province' => 'Jawa Barat', 'joined' => 176,
            ],
            [
                'name' => 'Anisa Putri Lestari',
                'email' => 'anisa.lestari@example.net',
                'city' => 'Bogor', 'province' => 'Jawa Barat', 'joined' => 60,
            ],
            [
                'name' => 'Doni Saputra',
                'email' => 'doni.saputra@example.org',
                'phone' => '0812-6655-0012',
                'address' => 'Jl. Margonda Raya No. 210, Kel. Pondok Cina',
                'city' => 'Depok', 'province' => 'Jawa Barat', 'joined' => 152,
                'active' => false,
            ],
            [
                'name' => 'Lilis Suryani',
                'email' => 'lilis.suryani@example.com',
                'phone' => '0856-9988-0013',
                'address' => 'Jl. Raya Serpong Sektor 7 Blok D No. 5',
                'city' => 'Tangerang', 'province' => 'Banten', 'joined' => 12,
                'verified' => false,
            ],
            [
                'name' => 'Nadia Kartika',
                'email' => 'nadia.kartika@example.org',
                'phone' => '+62 813 4455 0033',
                'address' => 'Jl. Veteran No. 19, Kel. Kotabaru',
                'city' => 'Serang', 'province' => 'Banten', 'joined' => 83,
            ],

            // ----- Jawa Tengah & DI Yogyakarta -----
            [
                'name' => 'Bagas Setiawan',
                'email' => 'bagas.setiawan@example.org',
                'phone' => '0812-3004-0014',
                'city' => 'Yogyakarta', 'province' => 'DI Yogyakarta', 'joined' => 95,
            ],
            [
                'name' => 'Rina Wulandari',
                'email' => 'rina.wulandari@example.com',
                'phone' => '+62 812 8877 0015',
                'address' => 'Jl. Pandanaran No. 71, Kel. Mugassari',
                'city' => 'Semarang', 'province' => 'Jawa Tengah', 'joined' => 134,
            ],
            [
                'name' => 'Agus Purnomo',
                'email' => 'agus.purnomo@example.net',
                'phone' => '0852-1199-0016',
                'address' => 'Jl. Slamet Riyadi No. 302, Kel. Purwosari',
                'city' => 'Surakarta', 'province' => 'Jawa Tengah', 'joined' => 118,
            ],
            [
                'name' => 'Ratna Dewi Sari',
                'email' => 'ratna.sari@example.com',
                'city' => 'Sleman', 'province' => 'DI Yogyakarta', 'joined' => 42,
                'verified' => false,
            ],

            // ----- Bali, NTB, NTT -----
            [
                'name' => 'Ni Made Ayu Pratiwi',
                'email' => 'ayu.pratiwi@example.com',
                'phone' => '0812-3600-0017',
                'address' => 'Jl. Tukad Badung No. 15, Kel. Renon',
                'city' => 'Denpasar', 'province' => 'Bali', 'joined' => 280,
            ],
            [
                'name' => 'I Wayan Suarsana',
                'email' => 'wayan.suarsana@example.org',
                'phone' => '081999110018',
                'address' => 'Banjar Teges Kanginan, Desa Peliatan, Kec. Ubud',
                'city' => 'Gianyar', 'province' => 'Bali', 'joined' => 225,
            ],
            [
                'name' => 'Lestari Ningsih',
                'email' => 'lestari.ningsih@example.net',
                'city' => 'Mataram', 'province' => 'Nusa Tenggara Barat', 'joined' => 35,
            ],
            [
                'name' => 'Fransiskus Lado',
                'email' => 'fransiskus.lado@example.com',
                'phone' => '0812-3800-0020',
                'address' => 'Jl. El Tari No. 88, Kel. Oebobo',
                'city' => 'Kupang', 'province' => 'Nusa Tenggara Timur', 'joined' => 160,
            ],

            // ----- Sumatera -----
            [
                'name' => 'Marlina Sitompul',
                'email' => 'marlina.sitompul@example.org',
                'phone' => '0812-6100-0021',
                'address' => 'Jl. Setia Budi Gg. Rukun No. 4, Kel. Tanjung Sari',
                'city' => 'Medan', 'province' => 'Sumatera Utara', 'joined' => 300,
            ],
            [
                'name' => 'Rafli Chaniago',
                'email' => 'rafli.chaniago@example.com',
                'phone' => '0813-6300-0022',
                'city' => 'Padang', 'province' => 'Sumatera Barat', 'joined' => 48,
            ],
            [
                'name' => 'Tri Handayani',
                'email' => 'tri.handayani@example.net',
                'phone' => '0852-7100-0023',
                'address' => 'Jl. Kolonel Atmo No. 120, Kel. 20 Ilir D II',
                'city' => 'Palembang', 'province' => 'Sumatera Selatan', 'joined' => 198,
            ],
            [
                'name' => 'Teuku Iqbal Maulana',
                'email' => 'iqbal.maulana@example.org',
                'phone' => '0812-6900-0024',
                'address' => 'Jl. T. Nyak Arief No. 33, Kec. Syiah Kuala',
                'city' => 'Banda Aceh', 'province' => 'Aceh', 'joined' => 8,
                'verified' => false,
            ],
            [
                'name' => 'Jessica Halim',
                'email' => 'jessica.halim@example.com',
                'phone' => '+62 812 7000 0025',
                'address' => 'Perumahan Batam Centre Blok F No. 9, Kel. Teluk Tering',
                'city' => 'Batam', 'province' => 'Kepulauan Riau', 'joined' => 110,
                'active' => false,
            ],
            [
                'name' => 'Rangga Aditya',
                'email' => 'rangga.aditya@example.net',
                'phone' => '0821-7200-0026',
                'address' => 'Jl. Teuku Umar No. 61, Kel. Kedaton',
                'city' => 'Bandar Lampung', 'province' => 'Lampung', 'joined' => 77,
            ],
            [
                'name' => 'Selvi Anggun Permata',
                'email' => 'selvi.permata@example.org',
                'phone' => '0853-7600-0027',
                'address' => 'Jl. Soekarno Hatta Gg. Kenanga No. 14, Kec. Tampan',
                'city' => 'Pekanbaru', 'province' => 'Riau', 'joined' => 143,
            ],

            // ----- Kalimantan & Sulawesi -----
            [
                'name' => 'Dian Permatasari',
                'email' => 'dian.permatasari@example.com',
                'phone' => '0812-5400-0028',
                'address' => 'Jl. MT Haryono No. 25, Kel. Gunung Bahagia',
                'city' => 'Balikpapan', 'province' => 'Kalimantan Timur', 'joined' => 215,
            ],
            [
                'name' => 'Yohanes Kristianto',
                'email' => 'yohanes.kristianto@example.org',
                'phone' => '081356000029',
                'address' => 'Jl. Gajah Mada No. 7, Kel. Benua Melayu Darat',
                'city' => 'Pontianak', 'province' => 'Kalimantan Barat', 'joined' => 125,
            ],
            [
                'name' => 'Muhammad Noor',
                'email' => 'm.noor@example.net',
                'phone' => '0852-5100-0034',
                'address' => 'Jl. Lambung Mangkurat No. 18, Kec. Banjarmasin Tengah',
                'city' => 'Banjarmasin', 'province' => 'Kalimantan Selatan', 'joined' => 170,
            ],
            [
                'name' => 'Andi Muh. Rizal',
                'email' => 'andi.rizal@example.net',
                'phone' => '0812-4100-0030',
                'address' => 'Jl. Pengayoman Ruko Blok A No. 3, Kec. Panakkukang',
                'city' => 'Makassar', 'province' => 'Sulawesi Selatan', 'joined' => 255,
            ],
            [
                'name' => 'Grace Tumbelaka',
                'email' => 'grace.tumbelaka@example.com',
                'phone' => '0813-4300-0031',
                'address' => 'Jl. Sam Ratulangi No. 142, Kel. Wenang Utara',
                'city' => 'Manado', 'province' => 'Sulawesi Utara', 'joined' => 168,
            ],

            // ----- Maluku & Papua -----
            [
                'name' => 'Samuel Pattinama',
                'email' => 'samuel.pattinama@example.org',
                'phone' => '0812-4700-0035',
                'address' => 'Jl. Dr. Siwabessy No. 41, Kel. Wainitu',
                'city' => 'Ambon', 'province' => 'Maluku', 'joined' => 89,
            ],
            [
                'name' => 'Yuliana Wenda',
                'email' => 'yuliana.wenda@example.com',
                'phone' => '+62 821 9800 0036',
                'address' => 'Jl. Raya Abepura No. 12, Distrik Abepura',
                'city' => 'Jayapura', 'province' => 'Papua', 'joined' => 54,
            ],
        ];
    }
}
