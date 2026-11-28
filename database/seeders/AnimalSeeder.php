<?php

namespace Database\Seeders;

use App\Models\Animal;
use App\Models\AnimalPhoto;
use App\Models\AnimalType;
use App\Models\AdoptionAnnouncement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AnimalSeeder extends Seeder
{
    // Foto placeholder per kategori (Unsplash + Picsum cats/dogs/etc)
    private array $photosByType = [
        'Kucing' => [
            'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=600&q=80',
            'https://images.unsplash.com/photo-1573865526739-10659fec78a5?w=600&q=80',
            'https://images.unsplash.com/photo-1495360010541-f48722b34f7d?w=600&q=80',
        ],
        'Anjing' => [
            'https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=600&q=80',
            'https://images.unsplash.com/photo-1543466835-00a7907e9de1?w=600&q=80',
            'https://images.unsplash.com/photo-1517849845537-4d257902454a?w=600&q=80',
        ],
        'Kelinci' => [
            'https://images.unsplash.com/photo-1585110396000-c9ffd4e4b308?w=600&q=80',
            'https://images.unsplash.com/photo-1612024785628-57a6a7e26e3e?w=600&q=80',
        ],
        'Hamster' => [
            'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=600&q=80',
            'https://images.unsplash.com/photo-1548681528-6a5c45b66b42?w=600&q=80',
        ],
        'Lovebird' => [
            'https://images.unsplash.com/photo-1522858547137-f1dcec554f55?w=600&q=80',
            'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=600&q=80',
        ],
        'Kenari' => [
            'https://images.unsplash.com/photo-1591198936750-16d8e15edb9e?w=600&q=80',
        ],
        'Kura-kura' => [
            'https://images.unsplash.com/photo-1437622368342-7a3d73a34c8f?w=600&q=80',
            'https://images.unsplash.com/photo-1591457895370-aea43db55fdc?w=600&q=80',
        ],
        'Ikan Cupang' => [
            'https://images.unsplash.com/photo-1522069169874-c58ec4b76be5?w=600&q=80',
            'https://images.unsplash.com/photo-1584265549882-284e7e30b875?w=600&q=80',
        ],
        'default' => [
            'https://images.unsplash.com/photo-1548767797-d8c844163c4c?w=600&q=80',
            'https://images.unsplash.com/photo-1474511320723-9a56873867b5?w=600&q=80',
        ],
    ];


    public function run(): void
    {
        $memberIds = User::role('Member')
        ->where('is_active', true)
        ->orderBy('id')
        ->pluck('id')
        ->toArray();

        if (empty($memberIds)) {
            $this->command->warn(
                'Tidak ada user dengan role Member. Jalankan UserAccountSeeder terlebih dahulu.'
            );
            return;
        }

        $animals = $this->getAnimalData();
        $count = 0;

        foreach ($animals as $index => $data) {
            $type = AnimalType::where('name', $data['type'])->first();

            if (!$type) {
                $this->command->warn("Jenis hewan '{$data['type']}' tidak ditemukan. Data dilewati.");
                continue;
            }

            // Cari data hewan yang sudah ada agar tidak membuat duplikat.
            $animal = Animal::withTrashed()
                ->where('animal_type_id', $type->id)
                ->where('name', $data['name'])
                ->first();

            if (!$animal) {
                $animal = new Animal();
            } elseif ($animal->trashed()) {
                $animal->restore();
            }

            $animal->fill([
                'user_id' => $animal->user_id ?: $memberIds[$index % count($memberIds)],
                'animal_type_id' => $type->id,
                'name' => $data['name'],
                'breed' => $data['breed'] ?? null,
                'sex' => $data['sex'],
                'birth_date' => $data['birth_date'] ?? null,
                'age_description' => $data['age_description'] ?? null,
                'description' => $data['description'],
                'health_condition' => $data['health_condition'],
                'special_needs' => $data['special_needs'] ?? null,
                'vaccination_status' => $data['vaccination_status'],
                'sterilization_status' => $data['sterilization_status'],
            ]);

            $animal->save();

            // Simpan foto menggunakan kolom photo_path sesuai database.
            $photos = $this->photosByType[$data['type']]
                ?? $this->photosByType['default'];

            foreach ($photos as $i => $url) {
                AnimalPhoto::updateOrCreate(
                    [
                        'animal_id' => $animal->id,
                        'sort_order' => $i,
                    ],
                    [
                        'photo_path' => $url,
                        'is_primary' => $i === 0,
                        'caption' => "Foto {$animal->name} " . ($i + 1),
                    ]
                );
            }

            // Buat atau perbarui pengumuman adopsi.
            $announcement = AdoptionAnnouncement::withTrashed()
                ->where('animal_id', $animal->id)
                ->first();

            if (!$announcement) {
                $announcement = new AdoptionAnnouncement();
            } elseif ($announcement->trashed()) {
                $announcement->restore();
            }

            $reviewStatus = $data['review_status'] ?? 'approved';
            $pubStatus = $data['publication_status'] ?? 'published';

            $announcement->fill([
                'animal_id' => $animal->id,
                'title' => $data['title'],
                'slug' => Str::slug($data['title']) . '-' . $animal->id,
                'story' => $data['story'],
                'adoption_reason' => $data['adoption_reason'],
                'adoption_requirements' => $data['adoption_requirements']
                    ?? 'Bersedia memberikan perawatan dan lingkungan yang layak bagi hewan.',
                'urgency_level' => $data['urgency_level'] ?? 'normal',
                'province' => $data['province'],
                'city' => $data['city'],
                'district' => $data['district'] ?? null,
                'review_status' => $reviewStatus,
                'publication_status' => $pubStatus,
                'published_at' => $pubStatus === 'published'
                    ? ($announcement->published_at ?? now())
                    : null,
                'expires_at' => $pubStatus === 'published'
                    ? ($announcement->expires_at ?? now()->addDays(60))
                    : null,
            ]);

            $announcement->save();

            $count++;
        }

        $this->command->info(
            "{$count} data hewan dan pengumuman adopsi berhasil diproses."
        );
    }

    private function getAnimalData(): array
    {
        return [
            // ===== KUCING (20 ekor) =====
            [
                'type' => 'Kucing', 'name' => 'Mochi', 'breed' => 'Domestic Shorthair', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2022-06-15',
                'description' => 'Mochi adalah kucing betina yang sangat manja dan suka dipeluk. Ia sangat cocok untuk keluarga dengan anak-anak.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Mencari Rumah Baru untuk Mochi si Kucing Manja',
                'story' => 'Mochi sudah bersama kami selama 2 tahun dan sangat sehat. Kami terpaksa melepasnya karena kami akan pindah ke luar negeri.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'normal',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Gubeng',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Oreo', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '1 tahun 3 bulan', 'birth_date' => '2023-08-20',
                'description' => 'Oreo kucing hitam putih yang aktif dan suka bermain. Sudah terbiasa hidup di dalam rumah.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Oreo Kucing Hitam Putih Aktif Butuh Rumah Sayang',
                'story' => 'Pemilik tidak sanggup merawat lagi karena kesibukan kerja. Oreo sangat jinak dan tidak pernah mencakar.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'normal',
                'province' => 'Jawa Timur', 'city' => 'Malang', 'district' => 'Lowokwaru',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Luna', 'breed' => 'Persia', 'sex' => 'female',
                'age_description' => '3 tahun', 'birth_date' => '2021-03-10',
                'description' => 'Luna adalah kucing Persia dengan bulu lebat dan cantik. Sangat pendiam dan kalem.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Luna Kucing Persia Cantik Mencari Rumah Baru',
                'story' => 'Luna perlu rumah yang tenang karena kami memiliki bayi baru. Ia sangat bersih dan terawat.',
                'adoption_reason' => 'Ada anggota keluarga baru yang alergi', 'urgency_level' => 'urgent',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Kebayoran Baru',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Simba', 'breed' => 'Maine Coon', 'sex' => 'male',
                'age_description' => '4 tahun', 'birth_date' => '2020-11-05',
                'description' => 'Simba adalah kucing Maine Coon yang besar dan gagah. Sangat sayang dengan pemiliknya dan senang bermain.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Simba Kucing Maine Coon Gagah Butuh Adopter Berdedikasi',
                'story' => 'Kami pindah ke apartemen yang tidak mengizinkan hewan peliharaan. Simba sangat sehat dan terawat.',
                'adoption_reason' => 'Pindah ke tempat yang tidak memperbolehkan hewan peliharaan', 'urgency_level' => 'urgent',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Coblong',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Kopi', 'breed' => 'Domestic Longhair', 'sex' => 'male',
                'age_description' => '6 bulan', 'birth_date' => '2024-05-01',
                'description' => 'Kopi adalah anak kucing berusia 6 bulan yang sangat lucu dan playful. Cocok untuk adopter pemula.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'partial', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kopi Anak Kucing 6 Bulan Lucu Siap Diadopsi',
                'story' => 'Kopi ditemukan di depan rumah dalam kondisi baik. Sudah divaksin pertama. Butuh rumah yang penuh kasih sayang.',
                'adoption_reason' => 'Hewan temuan, tidak memiliki pemilik tetap', 'urgency_level' => 'normal',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Banyumanik',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Vanilla', 'breed' => 'Angora', 'sex' => 'female',
                'age_description' => '5 tahun', 'birth_date' => '2019-07-20',
                'description' => 'Vanilla adalah kucing Angora berbulu putih yang cantik. Sangat lembut dan suka tidur di pangkuan.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Vanilla Angora Putih Elegan Butuh Rumah Baru',
                'story' => 'Pemilik lama meninggal dunia. Keluarga tidak bisa merawat. Vanilla sangat terawat dan dimanjakan.',
                'adoption_reason' => 'Pemilik meninggal dunia', 'urgency_level' => 'very_urgent',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Pusat', 'district' => 'Menteng',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Kunyit', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '8 bulan', 'birth_date' => '2023-12-10',
                'description' => 'Kunyit adalah anak kucing oranye yang sangat aktif dan lucu. Suka bermain bola dan mengejar laser.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'partial', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kunyit si Kucing Oranye Aktif Mencari Keluarga Baru',
                'story' => 'Kunyit adalah kucing kampung yang diselamatkan sejak bayi. Sangat jinak dan suka manusia.',
                'adoption_reason' => 'Terlalu banyak hewan peliharaan di rumah', 'urgency_level' => 'normal',
                'province' => 'Yogyakarta', 'city' => 'Yogyakarta', 'district' => 'Gondokusuman',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Misty', 'breed' => 'Scottish Fold', 'sex' => 'female',
                'age_description' => '2 tahun 6 bulan', 'birth_date' => '2022-01-15',
                'description' => 'Misty adalah Scottish Fold yang menggemaskan dengan telinga lipatnya. Sangat pendiam dan kalem.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Misty Scottish Fold Menggemaskan Butuh Adopter',
                'story' => 'Kami memiliki terlalu banyak kucing. Misty perlu rumah yang bisa memberikan perhatian penuh.',
                'adoption_reason' => 'Terlalu banyak hewan peliharaan di rumah', 'urgency_level' => 'normal',
                'province' => 'Bali', 'city' => 'Denpasar', 'district' => 'Denpasar Selatan',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Shadow', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2021-09-30',
                'description' => 'Shadow adalah kucing hitam pekat yang sangat cerdas. Bisa membuka pintu sendiri!',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Shadow Kucing Hitam Cerdas Siap Adopsi',
                'story' => 'Shadow perlu rumah baru karena pemilik harus pindah kerja ke luar kota jauh.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'normal',
                'province' => 'Sumatera Selatan', 'city' => 'Palembang', 'district' => 'Ilir Barat I',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Totol', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '1 tahun 8 bulan', 'birth_date' => '2023-02-14',
                'description' => 'Totol adalah kucing belang tiga yang sangat menawan. Sangat suka berinteraksi dengan manusia.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Totol Kucing Belang Tiga yang Menawan Butuh Rumah Baru',
                'story' => 'Totol diselamatkan dari jalanan dan sudah divaksinasi lengkap. Sangat sehat dan lincah.',
                'adoption_reason' => 'Hewan temuan, tidak memiliki pemilik tetap', 'urgency_level' => 'normal',
                'province' => 'Jawa Timur', 'city' => 'Sidoarjo', 'district' => 'Waru',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Bubble', 'breed' => 'British Shorthair', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2022-07-07',
                'description' => 'Bubble adalah British Shorthair abu-abu yang gemoy dan lucu. Sangat suka dielus dan dimanja.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Bubble British Shorthair Abu-abu Gemoy Mencari Keluarga',
                'story' => 'Pemilik akan menikah dan pasangan tidak suka kucing. Bubble sangat terawat dan bersih.',
                'adoption_reason' => 'Pasangan tidak suka hewan peliharaan', 'urgency_level' => 'urgent',
                'province' => 'Jawa Barat', 'city' => 'Bekasi', 'district' => 'Bekasi Utara',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Gula', 'breed' => 'Domestic Shorthair', 'sex' => 'female',
                'age_description' => '4 bulan', 'birth_date' => '2024-07-10',
                'description' => 'Gula adalah anak kucing krem yang masih kecil dan lucu. Sangat aktif dan suka bermain.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'partial', 'sterilization_status' => 'not_sterilized',
                'title' => 'Gula Anak Kucing Krem Mungil Butuh Kasih Sayang',
                'story' => 'Gula ditemukan sendirian di gudang. Tidak ada induk. Sudah mulai makan makanan padat.',
                'adoption_reason' => 'Hewan temuan, tidak memiliki pemilik tetap', 'urgency_level' => 'very_urgent',
                'province' => 'Jawa Tengah', 'city' => 'Solo', 'district' => 'Banjarsari',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Tiger', 'breed' => 'Bengal', 'sex' => 'male',
                'age_description' => '1 tahun', 'birth_date' => '2023-11-01',
                'description' => 'Tiger adalah kucing Bengal dengan corak belang yang eksotis. Sangat aktif dan butuh ruang bermain luas.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Tiger Kucing Bengal Eksotis Mencari Rumah dengan Halaman',
                'story' => 'Tiger membutuhkan ruang yang lebih luas dari yang kami miliki sekarang.',
                'adoption_reason' => 'Rumah tidak memadai untuk hewan aktif', 'urgency_level' => 'normal',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Barat', 'district' => 'Kebon Jeruk',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Comel', 'breed' => 'Domestic Shorthair', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2022-05-05',
                'description' => 'Comel adalah kucing kampung berwarna kuning keemasan yang sangat jinak dan suka manusia.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'partial', 'sterilization_status' => 'sterilized',
                'title' => 'Comel Kucing Kuning Jinak Butuh Rumah Baru',
                'story' => 'Comel adalah kucing kampung yang sudah lama tinggal di rumah. Sangat jinak dan tidak pernah menggaruk.',
                'adoption_reason' => 'Pindah ke tempat yang tidak memperbolehkan hewan peliharaan', 'urgency_level' => 'urgent',
                'province' => 'Kalimantan Timur', 'city' => 'Samarinda', 'district' => 'Samarinda Ulu',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Nebula', 'breed' => 'Ragdoll', 'sex' => 'female',
                'age_description' => '3 tahun 6 bulan', 'birth_date' => '2021-01-20',
                'description' => 'Nebula adalah Ragdoll berbulu panjang yang cantik dengan mata biru memukau. Sangat tenang dan lembut.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Nebula Ragdoll Bermata Biru Memukau Mencari Keluarga Baru',
                'story' => 'Pemilik perlu perawatan medis jangka panjang dan tidak bisa merawat Nebula. Sangat membutuhkan keluarga baru segera.',
                'adoption_reason' => 'Pemilik sakit, tidak sanggup merawat', 'urgency_level' => 'very_urgent',
                'province' => 'Sumatera Utara', 'city' => 'Medan', 'district' => 'Medan Baru',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Panda', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '10 bulan', 'birth_date' => '2023-10-25',
                'description' => 'Panda adalah kucing hitam putih yang terlihat seperti panda. Sangat lucu dan aktif bermain.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'partial', 'sterilization_status' => 'not_sterilized',
                'title' => 'Panda si Kucing Hitam Putih Lucu Butuh Diadopsi',
                'story' => 'Panda lahir dari induk kucing liar yang kami rawat. Sudah jinak dan butuh keluarga tetap.',
                'adoption_reason' => 'Terlalu banyak hewan peliharaan di rumah', 'urgency_level' => 'normal',
                'province' => 'Jawa Timur', 'city' => 'Gresik', 'district' => 'Kebomas',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Sakura', 'breed' => 'Japanese Bobtail', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2022-04-01',
                'description' => 'Sakura adalah kucing unik dengan ekor pendek alami. Sangat aktif dan suka eksplorasi.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Sakura Japanese Bobtail Unik Butuh Rumah Aktif',
                'story' => 'Pemilik mendapat pekerjaan di luar negeri dan tidak bisa membawa Sakura.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'province' => 'Banten', 'city' => 'Tangerang', 'district' => 'Cipondoh',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Whisker', 'breed' => 'Siberian', 'sex' => 'male',
                'age_description' => '5 tahun', 'birth_date' => '2019-08-14',
                'description' => 'Whisker adalah kucing Siberian berbulu tebal yang gagah. Cocok untuk adopter yang suka kucing besar.',
                'health_condition' => 'Sehat, perlu perawatan bulu rutin', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Whisker Kucing Siberian Berbulu Tebal Mencari Keluarga',
                'story' => 'Pemilik memiliki anak yang alergi bulu kucing. Whisker sangat jinak meski berbadan besar.',
                'adoption_reason' => 'Ada anggota keluarga baru yang alergi', 'urgency_level' => 'normal',
                'province' => 'Jawa Barat', 'city' => 'Bogor', 'district' => 'Bogor Tengah',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kucing', 'name' => 'Kecap', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '7 bulan', 'birth_date' => '2024-03-05',
                'description' => 'Kecap adalah anak kucing coklat kehitaman yang sangat lincah dan suka bermain. Belum pernah sakit.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'partial', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kecap Anak Kucing Coklat Lincah Siap Adopsi',
                'story' => 'Kecap ditemukan di kandang burung tetangga. Sudah divaksin pertama dan perlu vaksin lanjutan.',
                'adoption_reason' => 'Hewan temuan, tidak memiliki pemilik tetap', 'urgency_level' => 'normal',
                'province' => 'Jawa Timur', 'city' => 'Pasuruan', 'district' => 'Pandaan',
                'review_status' => 'pending', 'publication_status' => 'draft',
            ],
            [
                'type' => 'Kucing', 'name' => 'Merak', 'breed' => 'Turkish Van', 'sex' => 'male',
                'age_description' => '1 tahun 2 bulan', 'birth_date' => '2023-08-10',
                'description' => 'Merak adalah kucing Turkish Van yang suka air. Unik dan sangat jarang ditemukan di Indonesia.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Merak Turkish Van Suka Air Mencari Rumah Baru',
                'story' => 'Pemilik tidak memiliki waktu cukup untuk merawat Merak yang butuh banyak interaksi.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'normal',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Utara', 'district' => 'Kelapa Gading',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],

            // ===== ANJING (15 ekor) =====
            [
                'type' => 'Anjing', 'name' => 'Buddy', 'breed' => 'Golden Retriever', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2021-05-20',
                'description' => 'Buddy adalah Golden Retriever yang ramah dan suka bermain. Cocok untuk keluarga dengan anak-anak.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Buddy Golden Retriever Ramah Butuh Keluarga Baru',
                'story' => 'Pemilik tidak lagi mampu membiayai perawatan anjing besar. Buddy sangat terlatih dan penurut.',
                'adoption_reason' => 'Tidak mampu membiayai perawatan', 'urgency_level' => 'normal',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Rungkut',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Max', 'breed' => 'Labrador Retriever', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2022-08-15',
                'description' => 'Max adalah Labrador hitam yang sangat cerdas dan terlatih. Sudah mengerti perintah dasar.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Max Labrador Retriever Cerdas dan Terlatih Mencari Adopter',
                'story' => 'Pemilik akan pindah ke apartemen. Max sangat aktif dan butuh halaman untuk berlari.',
                'adoption_reason' => 'Pindah ke tempat yang tidak memperbolehkan hewan peliharaan', 'urgency_level' => 'urgent',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Timur', 'district' => 'Duren Sawit',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Biscuit', 'breed' => 'Pomeranian', 'sex' => 'female',
                'age_description' => '2 tahun 6 bulan', 'birth_date' => '2022-02-10',
                'description' => 'Biscuit adalah Pomeranian mungil yang imut dan sangat suka dimanja. Sangat kecil dan mudah dibawa.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Biscuit Pomeranian Imut Manja Mencari Keluarga Penyayang',
                'story' => 'Biscuit sangat terawat dan perlu keluarga yang bisa memberikan waktu dan perhatian.',
                'adoption_reason' => 'Pemilik sering bepergian', 'urgency_level' => 'normal',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Cibeunying Kaler',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Rocky', 'breed' => 'German Shepherd', 'sex' => 'male',
                'age_description' => '4 tahun', 'birth_date' => '2020-10-01',
                'description' => 'Rocky adalah Herder yang gagah dan terlatih. Sudah lulus basic obedience training. Cocok sebagai anjing penjaga.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Rocky German Shepherd Terlatih Butuh Rumah dengan Halaman Luas',
                'story' => 'Pemilik mendapat tugas ke luar negeri selama beberapa tahun dan tidak bisa membawa Rocky.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'province' => 'Sumatera Utara', 'city' => 'Medan', 'district' => 'Medan Polonia',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Cookie', 'breed' => 'Shih Tzu', 'sex' => 'female',
                'age_description' => '5 tahun', 'birth_date' => '2019-04-15',
                'description' => 'Cookie adalah Shih Tzu dengan bulu indah yang sudah terlatih. Sangat suka diperhatikan.',
                'health_condition' => 'Sehat, perlu grooming rutin', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Cookie Shih Tzu Berbulu Indah Butuh Adopter Perhatian',
                'story' => 'Pemilik harus pindah ke kota lain dan tidak bisa membawa Cookie.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'normal',
                'province' => 'Yogyakarta', 'city' => 'Sleman', 'district' => 'Depok',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Bruno', 'breed' => 'Beagle', 'sex' => 'male',
                'age_description' => '3 tahun 6 bulan', 'birth_date' => '2021-04-20',
                'description' => 'Bruno adalah Beagle yang energetik dan suka menjelajah. Cocok untuk keluarga aktif yang suka outdoor.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Bruno Beagle Energetik Butuh Keluarga Aktif',
                'story' => 'Bruno perlu aktivitas fisik yang banyak. Pemilik tidak lagi aktif berolahraga.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'normal',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Pedurungan',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Princess', 'breed' => 'Maltese', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2022-09-01',
                'description' => 'Princess adalah Maltese putih bersih yang sangat cantik dan manja. Sangat suka dipeluk dan dikagumi.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Princess Maltese Putih Cantik Manja Mencari Keluarga Baru',
                'story' => 'Pemilik harus merawat orang tua yang sakit dan tidak punya waktu untuk Princess.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'urgent',
                'province' => 'Bali', 'city' => 'Badung', 'district' => 'Kuta',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Titan', 'breed' => 'Siberian Husky', 'sex' => 'male',
                'age_description' => '2 tahun 8 bulan', 'birth_date' => '2022-03-14',
                'description' => 'Titan adalah Husky dengan mata biru yang memukau. Aktif, cerdas, namun butuh perhatian ekstra.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Titan Siberian Husky Bermata Biru Butuh Adopter Berpengalaman',
                'story' => 'Titan sangat aktif dan perlu ruang gerak luas. Pemilik tinggal di apartemen kecil.',
                'adoption_reason' => 'Rumah tidak memadai untuk hewan aktif', 'urgency_level' => 'urgent',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Cilandak',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Peanut', 'breed' => 'Chihuahua', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2021-12-05',
                'description' => 'Peanut adalah Chihuahua mungil dengan kepribadian besar. Sangat berani dan protektif.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Peanut Chihuahua Mungil Pemberani Mencari Keluarga',
                'story' => 'Pemilik memiliki anjing besar baru yang tidak cocok dengan Peanut.',
                'adoption_reason' => 'Tidak cocok dengan hewan peliharaan lain di rumah', 'urgency_level' => 'normal',
                'province' => 'Jawa Barat', 'city' => 'Depok', 'district' => 'Sukmajaya',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Coklat', 'breed' => 'Anjing Kampung', 'sex' => 'female',
                'age_description' => '1 tahun', 'birth_date' => '2023-06-01',
                'description' => 'Coklat adalah anjing kampung yang sangat setia dan jinak. Sudah divaksinasi dan siap diadopsi.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Coklat Anjing Kampung Setia dan Jinak Butuh Rumah',
                'story' => 'Coklat ditemukan di tempat sampah saat masih puppy. Sudah dirawat selama setahun dan sangat sehat.',
                'adoption_reason' => 'Hewan temuan, tidak memiliki pemilik tetap', 'urgency_level' => 'normal',
                'province' => 'Jawa Timur', 'city' => 'Mojokerto', 'district' => 'Prajurit Kulon',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Snoopy', 'breed' => 'Dachshund', 'sex' => 'male',
                'age_description' => '4 tahun', 'birth_date' => '2020-07-14',
                'description' => 'Snoopy adalah Dachshund dengan tubuh panjang yang lucu. Suka bermain dan sangat sayang dengan anak-anak.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Snoopy Dachshund Lucu Butuh Keluarga Baru',
                'story' => 'Pemilik mendapat pekerjaan di luar negeri. Snoopy sangat terlatih dan pendiam di dalam rumah.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Pusat', 'district' => 'Tanah Abang',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Bima', 'breed' => 'Anjing Kintamani', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2022-11-20',
                'description' => 'Bima adalah anjing Kintamani asli Bali yang gagah dan setia. Sangat cocok sebagai anjing penjaga rumah.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Bima Anjing Kintamani Gagah Setia Butuh Adopter',
                'story' => 'Pemilik akan pindah ke Jawa dan tidak ingin membawa Bima jauh dari tanah aslinya.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'normal',
                'province' => 'Bali', 'city' => 'Bangli', 'district' => 'Kintamani',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Bonnie', 'breed' => 'Border Collie', 'sex' => 'female',
                'age_description' => '3 tahun', 'birth_date' => '2021-02-28',
                'description' => 'Bonnie adalah Border Collie yang sangat cerdas dan aktif. Butuh aktivitas mental dan fisik yang tinggi.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Bonnie Border Collie Super Cerdas Butuh Adopter Aktif',
                'story' => 'Bonnie sangat cerdas dan butuh stimulasi mental terus menerus. Pemilik tidak punya waktu cukup.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'normal',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Arcamanik',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Spot', 'breed' => 'Dalmatian', 'sex' => 'male',
                'age_description' => '1 tahun 6 bulan', 'birth_date' => '2023-05-10',
                'description' => 'Spot adalah Dalmatian dengan bintik khas yang sangat menarik perhatian. Aktif dan perlu banyak olahraga.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Spot Dalmatian Berbintik Aktif Mencari Keluarga',
                'story' => 'Pemilik meninggal dunia dan keluarga tidak sanggup merawat Spot.',
                'adoption_reason' => 'Pemilik meninggal dunia', 'urgency_level' => 'very_urgent',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Wonokromo',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Anjing', 'name' => 'Puding', 'breed' => 'Poodle', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2022-07-19',
                'description' => 'Puding adalah Poodle mini yang sangat cerdas dan hypoallergenic. Cocok untuk penderita alergi.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Puding Poodle Mini Hypoallergenic Sangat Cerdas',
                'story' => 'Pemilik mendapat tawaran pekerjaan impian di kota berbeda dan harus segera pindah.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'urgent',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Pasar Minggu',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],

            // ===== KELINCI (5 ekor) =====
            [
                'type' => 'Kelinci', 'name' => 'Snowball', 'breed' => 'Holland Lop', 'sex' => 'female',
                'age_description' => '1 tahun', 'birth_date' => '2023-07-01',
                'description' => 'Snowball adalah kelinci Holland Lop berbulu putih dengan telinga terkulai yang sangat menggemaskan.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Snowball Kelinci Holland Lop Putih Menggemaskan Butuh Adopter',
                'story' => 'Pemilik perlu pindah ke kos-kosan yang tidak memperbolehkan hewan peliharaan.',
                'adoption_reason' => 'Pindah ke tempat yang tidak memperbolehkan hewan peliharaan', 'urgency_level' => 'normal',
                'province' => 'Jawa Tengah', 'city' => 'Yogyakarta', 'district' => 'Umbulharjo',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kelinci', 'name' => 'Carrot', 'breed' => 'Rex', 'sex' => 'male',
                'age_description' => '8 bulan', 'birth_date' => '2024-01-15',
                'description' => 'Carrot adalah kelinci Rex dengan bulu yang sangat lembut seperti beludru. Sangat tenang dan mudah dirawat.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Carrot Kelinci Rex Berbulu Lembut Mencari Rumah Baru',
                'story' => 'Pemilik memiliki anak yang alergi terhadap bulu kelinci. Carrot sangat jinak dan mudah dirawat.',
                'adoption_reason' => 'Ada anggota keluarga baru yang alergi', 'urgency_level' => 'normal',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Sukasari',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kelinci', 'name' => 'Fluffy', 'breed' => 'Angora', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2022-10-10',
                'description' => 'Fluffy adalah kelinci Angora dengan bulu sangat lebat dan indah. Butuh perawatan bulu rutin.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Fluffy Kelinci Angora Berbulu Lebat Butuh Adopter Telaten',
                'story' => 'Pemilik tidak memiliki waktu untuk merawat bulu Fluffy yang butuh grooming rutin.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'normal',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Barat', 'district' => 'Tambora',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],

            // ===== HAMSTER (5 ekor) =====
            [
                'type' => 'Hamster', 'name' => 'Nugget', 'breed' => 'Syrian Hamster', 'sex' => 'male',
                'age_description' => '6 bulan', 'birth_date' => '2024-05-20',
                'description' => 'Nugget adalah hamster Suriah berwarna golden yang sangat aktif di malam hari. Cocok untuk yang tinggal sendiri.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Nugget Hamster Suriah Golden Lucu Butuh Adopter',
                'story' => 'Pemilik akan bepergian ke luar negeri lama dan tidak ada yang bisa merawat.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Tambaksari',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Hamster', 'name' => 'Chip', 'breed' => 'Roborovski Hamster', 'sex' => 'male',
                'age_description' => '4 bulan', 'birth_date' => '2024-07-01',
                'description' => 'Chip adalah hamster Roborovski yang sangat kecil dan lincah. Sangat aktif dan lucu untuk ditonton.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Chip Hamster Roborovski Mini Super Aktif Butuh Adopter',
                'story' => 'Pemilik tidak sanggup merawat lagi karena pindah ke asrama yang melarang hewan peliharaan.',
                'adoption_reason' => 'Pindah ke tempat yang tidak memperbolehkan hewan peliharaan', 'urgency_level' => 'normal',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Tembalang',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Hamster', 'name' => 'Peach', 'breed' => 'Winter White', 'sex' => 'female',
                'age_description' => '5 bulan', 'birth_date' => '2024-06-10',
                'description' => 'Peach adalah hamster Winter White yang bisa berubah warna di musim dingin. Sangat jinak dan mudah dipegang.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Peach Hamster Winter White Jinak Siap Diadopsi',
                'story' => 'Pemilik memiliki terlalu banyak hamster dan tidak mampu merawat semuanya.',
                'adoption_reason' => 'Terlalu banyak hewan peliharaan di rumah', 'urgency_level' => 'normal',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Buah Batu',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],

            // ===== BURUNG (8 ekor) =====
            [
                'type' => 'Lovebird', 'name' => 'Romeo', 'breed' => 'Lovebird Violet', 'sex' => 'male',
                'age_description' => '1 tahun 6 bulan', 'birth_date' => '2023-02-01',
                'description' => 'Romeo adalah Lovebird Violet yang sangat cantik dan rajin berkicau. Suaranya merdu dan menenangkan.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Romeo Lovebird Violet Cantik Berkicau Butuh Rumah Baru',
                'story' => 'Pemilik harus pindah ke luar kota dan tidak bisa membawa Romeo bersama.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'normal',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Benowo',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kenari', 'name' => 'Kuning', 'breed' => 'Yorkshire Canary', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2022-08-20',
                'description' => 'Kuning adalah kenari Yorkshire dengan suara yang sangat merdu. Sudah terlatih untuk lomba.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kuning Kenari Yorkshire Juara Butuh Adopter Pecinta Burung',
                'story' => 'Pemilik tidak lagi aktif di komunitas burung. Kuning butuh adopter yang akan melatihnya terus.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'normal',
                'province' => 'Jawa Tengah', 'city' => 'Solo', 'district' => 'Jebres',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Cockatiel', 'name' => 'Coco', 'breed' => 'Cockatiel Normal Gray', 'sex' => 'female',
                'age_description' => '3 tahun', 'birth_date' => '2021-04-05',
                'description' => 'Coco adalah Cockatiel yang pandai bersiul dan bisa menirukan suara. Sangat interaktif dan penurut.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Coco Cockatiel Pandai Bersiul Butuh Adopter Penyayang',
                'story' => 'Pemilik memiliki bayi baru dan takut Coco mengganggu. Coco sangat jinak dan terlatih.',
                'adoption_reason' => 'Ada anggota keluarga baru yang alergi', 'urgency_level' => 'normal',
                'province' => 'Bali', 'city' => 'Denpasar', 'district' => 'Denpasar Barat',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Lovebird', 'name' => 'Pelangi', 'breed' => 'Lovebird Lutino', 'sex' => 'female',
                'age_description' => '1 tahun', 'birth_date' => '2023-09-01',
                'description' => 'Pelangi adalah Lovebird Lutino berwarna kuning cerah yang sangat indah. Senang bermain dan berkicau.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Pelangi Lovebird Lutino Kuning Cerah Siap Diadopsi',
                'story' => 'Pemilik memiliki terlalu banyak burung dan Pelangi butuh perhatian lebih.',
                'adoption_reason' => 'Terlalu banyak hewan peliharaan di rumah', 'urgency_level' => 'normal',
                'province' => 'Jawa Timur', 'city' => 'Sidoarjo', 'district' => 'Buduran',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],

            // ===== REPTIL (5 ekor) =====
            [
                'type' => 'Kura-kura', 'name' => 'Gong', 'breed' => 'Sulcata Tortoise', 'sex' => 'male',
                'age_description' => '5 tahun', 'birth_date' => '2019-01-01',
                'description' => 'Gong adalah kura-kura darat Afrika Sulcata yang besar dan sehat. Sangat jinak dan suka daun-daunan.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Gong Kura-kura Sulcata Besar dan Jinak Butuh Adopter',
                'story' => 'Gong semakin besar dan kami tidak punya halaman cukup luas. Butuh rumah dengan lahan yang luas.',
                'adoption_reason' => 'Rumah tidak memadai untuk hewan aktif', 'urgency_level' => 'normal',
                'province' => 'Jawa Barat', 'city' => 'Bogor', 'district' => 'Bogor Selatan',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Leopard Gecko', 'name' => 'Zigzag', 'breed' => 'Leopard Gecko Blizzard', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2022-06-01',
                'description' => 'Zigzag adalah Leopard Gecko dengan corak bintik unik. Sangat jinak dan mudah dipelihara.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Zigzag Leopard Gecko Jinak Butuh Adopter Reptil Lover',
                'story' => 'Pemilik tidak memiliki waktu untuk merawat Zigzag dengan baik.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'normal',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Timur', 'district' => 'Cipayung',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Kura-kura', 'name' => 'Ninja', 'breed' => 'Red Ear Slider', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2021-05-15',
                'description' => 'Ninja adalah kura-kura air Red Ear Slider yang aktif. Butuh akuarium besar dengan sistem filter.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Ninja Kura-kura Red Ear Slider Aktif Butuh Adopter',
                'story' => 'Ninja membutuhkan setup akuarium yang lebih besar. Pemilik tidak mampu upgrade kandang.',
                'adoption_reason' => 'Rumah tidak memadai untuk hewan aktif', 'urgency_level' => 'normal',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Semarang Tengah',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],

            // ===== IKAN (5 ekor) =====
            [
                'type' => 'Ikan Cupang', 'name' => 'Flame', 'breed' => 'Halfmoon Betta', 'sex' => 'male',
                'age_description' => '8 bulan', 'birth_date' => '2024-02-01',
                'description' => 'Flame adalah ikan cupang Halfmoon dengan warna merah menyala yang sangat indah.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Flame Ikan Cupang Halfmoon Merah Menyala Butuh Adopter',
                'story' => 'Pemilik akan pindah kos dan tidak diizinkan membawa aquarium. Flame sangat sehat dan aktif.',
                'adoption_reason' => 'Pindah ke tempat yang tidak memperbolehkan hewan peliharaan', 'urgency_level' => 'urgent',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Mulyorejo',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Ikan Cupang', 'name' => 'Galaxy', 'breed' => 'Crowntail Betta', 'sex' => 'male',
                'age_description' => '6 bulan', 'birth_date' => '2024-04-01',
                'description' => 'Galaxy adalah ikan cupang Crowntail dengan warna biru ungu seperti galaksi. Sangat cantik.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Galaxy Cupang Crowntail Berwarna Galaksi Siap Diadopsi',
                'story' => 'Pemilik memiliki terlalu banyak ikan cupang dan perlu mengurangi koleksi.',
                'adoption_reason' => 'Terlalu banyak hewan peliharaan di rumah', 'urgency_level' => 'normal',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Antapani',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
            [
                'type' => 'Ikan Koi', 'name' => 'Ryu', 'breed' => 'Kohaku Koi', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2021-01-01',
                'description' => 'Ryu adalah ikan Koi Kohaku dengan corak merah putih yang sangat cantik. Sudah cukup besar.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Ryu Ikan Koi Kohaku Cantik Butuh Kolam yang Lebih Besar',
                'story' => 'Ryu semakin besar dan kolam kami tidak lagi cukup. Butuh adopter dengan kolam yang besar.',
                'adoption_reason' => 'Rumah tidak memadai untuk hewan aktif', 'urgency_level' => 'normal',
                'province' => 'Jawa Barat', 'city' => 'Sukabumi', 'district' => 'Sukabumi',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],

            // ===== MARMUT (3 ekor) =====
            [
                'type' => 'Marmut', 'name' => 'Bonbon', 'breed' => 'American Guinea Pig', 'sex' => 'female',
                'age_description' => '1 tahun', 'birth_date' => '2023-08-05',
                'description' => 'Bonbon adalah marmut yang sangat jinak dan suka dielus. Sangat cocok untuk anak-anak.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'not_vaccinated', 'sterilization_status' => 'not_sterilized',
                'title' => 'Bonbon Marmut Jinak Cocok untuk Anak-anak Butuh Adopter',
                'story' => 'Pemilik akan pindah ke luar kota dan tidak bisa membawa Bonbon.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'normal',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Gajahmungkur',
                'review_status' => 'approved', 'publication_status' => 'published',
            ],
        ];
    }
}
