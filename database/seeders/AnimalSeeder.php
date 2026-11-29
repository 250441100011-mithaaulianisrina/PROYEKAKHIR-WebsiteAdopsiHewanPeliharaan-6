<?php

namespace Database\Seeders;

use App\Models\AdoptionAnnouncement;
use App\Models\Animal;
use App\Models\AnimalPhoto;
use App\Models\AnimalType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Seeder data hewan, foto, dan pengumuman adopsi yang banyak dan bervariasi.
 *
 * Menghasilkan 80 data hewan di seluruh kategori (Mamalia, Burung, Reptil, Ikan,
 * Amfibi, Invertebrata), dengan 75 kartu berstatus approved + published agar
 * katalog publik menampilkan tepat 75 card adopsi, serta variasi syarat & ketentuan.
 *
 * Foto disimpan lokal di storage/app/public/animals/seeded/{key}/photo-{n}.jpg
 * dan diunduh terpisah via download_seeded_galleries.php sebelum seeder dijalankan.
 */
class AnimalSeeder extends Seeder
{
    /**
     * Foto placeholder per jenis hewan — dipakai sebagai fallback saat
     * foto lokal dari download_seeded_galleries.php belum tersedia.
     *
     * @var array<string, array<int, string>>
     */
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
            'https://images.unsplash.com/photo-1535241749838-299277b6305f?w=600&q=80',
        ],
        'Hamster' => [
            'https://images.unsplash.com/photo-1425082661705-1834bfd09dca?w=600&q=80',
            'https://images.unsplash.com/photo-1548681528-6a5c45b66b42?w=600&q=80',
            'https://images.unsplash.com/photo-1548767797-d8c844163c4c?w=600&q=80',
        ],
        'Lovebird' => [
            'https://images.unsplash.com/photo-1522858547137-f1dcec554f55?w=600&q=80',
            'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=600&q=80',
            'https://images.unsplash.com/photo-1591198936750-16d8e15edb9e?w=600&q=80',
        ],
        'Kenari' => [
            'https://images.unsplash.com/photo-1591198936750-16d8e15edb9e?w=600&q=80',
            'https://images.unsplash.com/photo-1522858547137-f1dcec554f55?w=600&q=80',
            'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=600&q=80',
        ],
        'Kura-kura' => [
            'https://images.unsplash.com/photo-1437622368342-7a3d73a34c8f?w=600&q=80',
            'https://images.unsplash.com/photo-1591457895370-aea43db55fdc?w=600&q=80',
            'https://images.unsplash.com/photo-1504450874802-0ba2bcd9b5ae?w=600&q=80',
        ],
        'Ikan Cupang' => [
            'https://images.unsplash.com/photo-1522069169874-c58ec4b76be5?w=600&q=80',
            'https://images.unsplash.com/photo-1584265549882-284e7e30b875?w=600&q=80',
            'https://images.unsplash.com/photo-1535591273668-578e31182c4f?w=600&q=80',
        ],
        'default' => [
            'https://images.unsplash.com/photo-1548767797-d8c844163c4c?w=600&q=80',
            'https://images.unsplash.com/photo-1474511320723-9a56873867b5?w=600&q=80',
            'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?w=600&q=80',
        ],
    ];

    /**
     * Fallback foto berdasarkan nama kategori jika jenis spesifik belum terdaftar.
     *
     * @var array<string, string>
     */
    private array $categoryPhotoFallback = [
        'Mamalia' => 'Hamster',
        'Burung' => 'Lovebird',
        'Reptil' => 'Kura-kura',
        'Ikan' => 'Ikan Cupang',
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
                'Tidak ada user dengan role Member aktif. Jalankan UserAccountSeeder dan MemberSeeder terlebih dahulu.'
            );

            return;
        }

        $animals = $this->getAnimalData();
        $count = 0;
        $publishedCount = 0;

        foreach ($animals as $index => $data) {
            $type = AnimalType::with('animalCategory')
                ->where('name', $data['type'])
                ->first();

            if (! $type) {
                $this->command->warn("Jenis hewan '{$data['type']}' tidak ditemukan. Data dilewati.");

                continue;
            }

            $animal = Animal::withTrashed()
                ->where('animal_type_id', $type->id)
                ->where('name', $data['name'])
                ->first();

            if (! $animal) {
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

            // ── Local photo logic ──────────────────────────────────────────────
            // Key matches the folder created by download_seeded_galleries.php:
            //   {NN}-{slug}  where NN = 1-based position in getAnimalData()
            $seederKey = sprintf('%02d', $index + 1) . '-' . Str::slug($data['name']);
            $localDir  = storage_path("app/public/animals/seeded/{$seederKey}");

            // Collect local photo paths in sort order
            $photoPaths = [];
            if (is_dir($localDir)) {
                $files = glob($localDir . '/photo-*.jpg') ?: [];
                sort($files); // photo-1 < photo-2 < …
                foreach ($files as $file) {
                    $photoPaths[] = 'animals/seeded/' . $seederKey . '/' . basename($file);
                }
            }

            // Fallback to Unsplash placeholders if gallery not yet downloaded
            if (empty($photoPaths)) {
                $categoryName = $type->animalCategory?->name;
                $photoKey     = isset($this->photosByType[$data['type']])
                    ? $data['type']
                    : ($this->categoryPhotoFallback[$categoryName] ?? 'default');
                $photoPaths   = $this->photosByType[$photoKey] ?? $this->photosByType['default'];
            }

            // ── Ownership protection ───────────────────────────────────────────
            // Skip photo update entirely if any existing photo is a member upload.
            // Member uploads follow the pattern:  animals/{userId}/filename
            // (not animals/seeded/… and not an http URL)
            $hasMemberUpload = AnimalPhoto::where('animal_id', $animal->id)
                ->where('photo_path', 'not like', 'http%')
                ->where('photo_path', 'not like', 'animals/seeded/%')
                ->where('photo_path', '<>', '')
                ->exists();

            if (! $hasMemberUpload) {
                foreach ($photoPaths as $i => $path) {
                    AnimalPhoto::updateOrCreate(
                        [
                            'animal_id'  => $animal->id,
                            'sort_order' => $i,
                        ],
                        [
                            'photo_path' => $path,
                            'is_primary' => $i === 0,
                            'caption'    => "Foto {$animal->name} " . ($i + 1),
                        ]
                    );
                }
                // Remove any extra photos left over from previous shorter sets
                AnimalPhoto::where('animal_id', $animal->id)
                    ->where('sort_order', '>=', count($photoPaths))
                    ->delete();
            }

            $announcement = AdoptionAnnouncement::withTrashed()
                ->where('animal_id', $animal->id)
                ->first();

            if (! $announcement) {
                $announcement = new AdoptionAnnouncement();
            } elseif ($announcement->trashed()) {
                $announcement->restore();
            }

            $reviewStatus = $data['review_status'] ?? 'approved';
            $pubStatus = $data['publication_status'] ?? 'published';
            $publishedAt = in_array($pubStatus, ['published', 'adopted'], true)
                ? now()->subHours(($index * 5) + 1)
                : null;
            $expiresAt = $pubStatus === 'published'
                ? now()->addDays($data['expires_in_days'] ?? (20 + ($index % 45)))
                : null;

            $announcement->fill([
                'animal_id' => $animal->id,
                'title' => $data['title'],
                'slug' => Str::slug($data['title']) . '-' . $animal->id,
                'story' => $data['story'],
                'adoption_reason' => $data['adoption_reason'],
                'adoption_requirements' => $data['adoption_requirements'],
                'urgency_level' => $data['urgency_level'] ?? 'normal',
                'province' => $data['province'],
                'city' => $data['city'],
                'district' => $data['district'] ?? null,
                'review_status' => $reviewStatus,
                'publication_status' => $pubStatus,
                'published_at' => $publishedAt,
                'expires_at' => $expiresAt,
            ]);

            $announcement->save();

            $count++;
            if ($reviewStatus === 'approved' && $pubStatus === 'published') {
                $publishedCount++;
            }
        }

        $this->command->info(
            "{$count} data hewan dan pengumuman adopsi berhasil diproses ({$publishedCount} tayang di katalog publik)."
        );
    }

    /**
     * Daftar 80 data hewan & pengumuman adopsi yang bervariasi.
     * 75 berstatus approved+published (tampil di katalog), 3 adopted, 2 unpublished.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getAnimalData(): array
    {
        return [
            // ===== KUCING (20 ekor) =====
            [
                'type' => 'Kucing', 'name' => 'Mochi', 'breed' => 'Domestic Shorthair', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2024-06-15',
                'description' => 'Mochi adalah kucing betina yang sangat manja, sudah terbiasa litter box, dan ramah terhadap anak-anak.',
                'health_condition' => 'Sehat, bebas kutu dan jamur', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Mencari Rumah Baru untuk Mochi si Kucing Manja',
                'story' => 'Mochi sudah bersama kami selama 2 tahun dan sangat terawat. Kami terpaksa melepasnya karena akan pindah tugas ke luar negeri.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Dipelihara full indoor dengan jendela berpelindung, bersedia memberi update foto sebulan sekali, dan tidak untuk dikembangbiakkan.',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Gubeng',
            ],
            [
                'type' => 'Kucing', 'name' => 'Oreo', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '1 tahun 3 bulan', 'birth_date' => '2025-08-20',
                'description' => 'Oreo kucing hitam putih yang aktif, penasaran, dan sangat jinak saat digendong.',
                'health_condition' => 'Sehat, nafsu makan baik', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Oreo Kucing Hitam Putih Aktif Butuh Rumah Sayang',
                'story' => 'Pemilik tidak sanggup memberi waktu bermain karena jam kerja lembur setiap hari. Oreo tidak pernah mencakar.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Adopter wajib berkomitmen mensterilkan Oreo dalam 3 bulan ke depan dan memberi pakan kering berkualitas.',
                'province' => 'Jawa Timur', 'city' => 'Malang', 'district' => 'Lowokwaru',
            ],
            [
                'type' => 'Kucing', 'name' => 'Luna', 'breed' => 'Persia', 'sex' => 'female',
                'age_description' => '3 tahun', 'birth_date' => '2023-03-10',
                'description' => 'Luna adalah kucing Persia berbulu lebat, berkarakter tenang, kalem, dan suka disisir setiap sore.',
                'health_condition' => 'Sehat, mata bersih tanpa belekan berlebih', 'special_needs' => 'Perlu penyisiran bulu minimal 3x seminggu',
                'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Luna Kucing Persia Cantik Mencari Rumah Tenang',
                'story' => 'Luna membutuhkan suasana rumah yang tenang karena anggota keluarga kami mengalami alergi bulu kucing.',
                'adoption_reason' => 'Ada anggota keluarga yang alergi', 'urgency_level' => 'urgent', 'expires_in_days' => 5,
                'adoption_requirements' => 'Berpengalaman merawat kucing berbulu panjang, menyediakan ruangan ber-AC atau sejuk, dan rutin grooming bulanan.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Kebayoran Baru',
            ],
            [
                'type' => 'Kucing', 'name' => 'Simba', 'breed' => 'Maine Coon', 'sex' => 'male',
                'age_description' => '4 tahun', 'birth_date' => '2022-11-05',
                'description' => 'Simba adalah Maine Coon bertubuh besar dan gagah, sangat penyayang dan suka mengikuti pemiliknya di rumah.',
                'health_condition' => 'Sehat, berat badan 6,8 kg ideal', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Simba Kucing Maine Coon Gagah Butuh Adopter Berdedikasi',
                'story' => 'Kami pindah ke apartemen yang melarang hewan peliharaan. Simba sudah terbiasa hidup di dalam rumah.',
                'adoption_reason' => 'Pindah ke tempat yang tidak mengizinkan hewan', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Memiliki rumah cukup luas, sanggup memenuhi kebutuhan pakan ras besar, dan bersedia di-home-visit sebelum serah terima.',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Coblong',
            ],
            [
                'type' => 'Kucing', 'name' => 'Kopi', 'breed' => 'Domestic Longhair', 'sex' => 'male',
                'age_description' => '6 bulan', 'birth_date' => '2026-05-01',
                'description' => 'Kopi anak kucing cokelat tua yang sangat playful, ramah, dan cocok untuk adopter pemula.',
                'health_condition' => 'Sehat, sudah obat cacing', 'vaccination_status' => 'incomplete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kopi Anak Kucing 6 Bulan Lucu Siap Diadopsi',
                'story' => 'Kopi diselamatkan dari teras ruko dan sudah dirawat selama 2 bulan hingga lincah dan bersih.',
                'adoption_reason' => 'Hewan rescue mencari keluarga tetap', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Bersedia melanjutkan vaksinasi F3 dosis kedua di dokter hewan dan menjaga Kopi di dalam rumah.',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Banyumanik',
            ],
            [
                'type' => 'Kucing', 'name' => 'Vanilla', 'breed' => 'Angora', 'sex' => 'female',
                'age_description' => '5 tahun', 'birth_date' => '2021-07-20',
                'description' => 'Vanilla adalah kucing Angora putih bersih dengan sifat lembut dan suka tidur di pangkuan.',
                'health_condition' => 'Sehat, pemeriksaan ginjal normal', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Vanilla Angora Putih Elegan Butuh Keluarga Baru',
                'story' => 'Pemilik sebelumnya wafat dan keluarga belum memungkinkan merawatnya secara penuh.',
                'adoption_reason' => 'Pemilik meninggal dunia', 'urgency_level' => 'very_urgent', 'expires_in_days' => 4,
                'adoption_requirements' => 'Diutamakan keluarga tanpa anjing galak, mau merawat kucing senior dengan penuh kasih, dan melampirkan izin anggota keluarga.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Pusat', 'district' => 'Menteng',
            ],
            [
                'type' => 'Kucing', 'name' => 'Kunyit', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '8 bulan', 'birth_date' => '2026-03-10',
                'description' => 'Kunyit adalah kucing oranye ceria yang suka mengejar bola dan ramah dengan kucing lain.',
                'health_condition' => 'Sehat dan aktif', 'vaccination_status' => 'incomplete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kunyit si Kucing Oranye Aktif Mencari Keluarga Baru',
                'story' => 'Diselamatkan sejak kecil, kini Kunyit sudah mandiri, makan dry food, dan pandai memakai pasir gumpal.',
                'adoption_reason' => 'Jumlah kucing asuh di rumah sudah penuh', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Adopter berdomisili di DIY/sekitarnya, wajib menyediakan litter box bersih, dan tidak membiarkan berkeliaran di jalan raya.',
                'province' => 'DI Yogyakarta', 'city' => 'Yogyakarta', 'district' => 'Gondokusuman',
            ],
            [
                'type' => 'Kucing', 'name' => 'Misty', 'breed' => 'Scottish Fold', 'sex' => 'female',
                'age_description' => '2 tahun 6 bulan', 'birth_date' => '2024-01-15',
                'description' => 'Misty bertelinga lipat menggemaskan, sangat kalem, tidak berisik, dan suka ditemani saat bekerja.',
                'health_condition' => 'Sehat, sendi dicek normal', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Misty Scottish Fold Menggemaskan Butuh Adopter',
                'story' => 'Kami perlu mengurangi jumlah peliharaan agar Misty mendapatkan perhatian personal yang lebih maksimal.',
                'adoption_reason' => 'Terlalu banyak hewan peliharaan di rumah', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Wajib menjaga di dalam ruangan, tidak melepas tanpa pengawasan, dan bersedia konsultasi rutin ke klinik hewan.',
                'province' => 'Bali', 'city' => 'Denpasar', 'district' => 'Denpasar Selatan',
            ],
            [
                'type' => 'Kucing', 'name' => 'Shadow', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2023-09-30',
                'description' => 'Shadow kucing hitam pekat berbulu mengkilap, cerdas, dan sangat setia pada pengasuhnya.',
                'health_condition' => 'Sehat, vaksin rabies lengkap', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Shadow Kucing Hitam Cerdas Siap Adopsi',
                'story' => 'Pemilik dipindahtugaskan ke luar pulau dalam waktu dekat sehingga tidak dapat membawa Shadow.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Tidak percaya mitos negatif tentang kucing hitam, berkomitmen memelihara seumur hidup, dan siap menjemput di lokasi.',
                'province' => 'Sumatera Selatan', 'city' => 'Palembang', 'district' => 'Ilir Barat I',
            ],
            [
                'type' => 'Kucing', 'name' => 'Totol', 'breed' => 'Domestic Shorthair', 'sex' => 'female',
                'age_description' => '1 tahun 8 bulan', 'birth_date' => '2025-03-14',
                'description' => 'Totol adalah kucing belang tiga (calico) yang ramah dan suka menyapa tamu.',
                'health_condition' => 'Sehat, steril dan vaksin aman', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Totol Kucing Calico Ramah Butuh Rumah Tetap',
                'story' => 'Totol dirawat setelah tersesat di komplek perumahan dan kini siap menjadi sahabat keluarga.',
                'adoption_reason' => 'Hewan rescue siap adopsi', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Bersedia menandatangani surat komitmen adopsi, menyediakan makanan dan air bersih, serta mengirim kabar pasca-adopsi.',
                'province' => 'Jawa Timur', 'city' => 'Sidoarjo', 'district' => 'Waru',
            ],
            [
                'type' => 'Kucing', 'name' => 'Bubble', 'breed' => 'British Shorthair', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2024-07-07',
                'description' => 'Bubble berbulu abu-abu padat, pipi tembam, suka dielus kepala dan tidur di sofa.',
                'health_condition' => 'Sehat dan bersih', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Bubble British Shorthair Abu-abu Mencari Keluarga',
                'story' => 'Pemilik mengalami perubahan kondisi tempat tinggal sehingga mencari pengasuh baru yang bertanggung jawab.',
                'adoption_reason' => 'Perubahan situasi tempat tinggal', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Rumah bebas asap rokok, pakan bebas pewarna, dan bersedia menunjukkan lingkungan tempat tinggal melalui video.',
                'province' => 'Jawa Barat', 'city' => 'Bekasi', 'district' => 'Bekasi Utara',
            ],
            [
                'type' => 'Kucing', 'name' => 'Gula', 'breed' => 'Domestic Shorthair', 'sex' => 'female',
                'age_description' => '4 bulan', 'birth_date' => '2026-07-10',
                'description' => 'Gula anak kucing berwarna krem yang mungil, lincah, dan sudah bisa makan makanan basah maupun kering.',
                'health_condition' => 'Sehat, baru selesai obat cacing', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Gula Anak Kucing Krem Mungil Butuh Kasih Sayang',
                'story' => 'Gula ditemukan sendirian di dekat taman kota dan saat ini tinggal di foster sementara.',
                'adoption_reason' => 'Hewan temuan, belum memiliki pemilik tetap', 'urgency_level' => 'very_urgent', 'expires_in_days' => 3,
                'adoption_requirements' => 'Adopter wajib melakukan vaksinasi pertama saat usia mencukupi dan menjaga Gula di dalam rumah.',
                'province' => 'Jawa Tengah', 'city' => 'Surakarta', 'district' => 'Banjarsari',
            ],
            [
                'type' => 'Kucing', 'name' => 'Tiger', 'breed' => 'Bengal', 'sex' => 'male',
                'age_description' => '1 tahun', 'birth_date' => '2025-11-01',
                'description' => 'Tiger kucing Bengal bercorak tutul eksotis, energik, dan suka memanjat cat tree.',
                'health_condition' => 'Sehat, atletis dan aktif', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Tiger Kucing Bengal Eksotis Mencari Rumah dengan Area Bermain',
                'story' => 'Tiger sangat enerjik dan membutuhkan pemilik yang punya waktu bermain setiap hari.',
                'adoption_reason' => 'Rumah saat ini kurang ruang bermain', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Memiliki cat tree atau area aman untuk bermain, paham karakter ras Bengal, dan tidak untuk dijadikan indukan komersial.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Barat', 'district' => 'Kebon Jeruk',
            ],
            [
                'type' => 'Kucing', 'name' => 'Comel', 'breed' => 'Domestic Shorthair', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2024-05-05',
                'description' => 'Comel kucing kampung kuning keemasan yang kalem, penurut, dan akrab dengan kucing lain.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'incomplete', 'sterilization_status' => 'sterilized',
                'title' => 'Comel Kucing Kuning Jinak Butuh Rumah Baru',
                'story' => 'Pemilik pindah ke hunian sewa yang tidak mengizinkan hewan peliharaan.',
                'adoption_reason' => 'Pindah ke tempat yang melarang hewan', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Adopter berdomisili di Kalimantan Timur, bersedia menyediakan kandang adaptasi sementara, dan wajib indoor.',
                'province' => 'Kalimantan Timur', 'city' => 'Samarinda', 'district' => 'Samarinda Ulu',
            ],
            [
                'type' => 'Kucing', 'name' => 'Nebula', 'breed' => 'Ragdoll', 'sex' => 'female',
                'age_description' => '3 tahun 6 bulan', 'birth_date' => '2023-05-20',
                'description' => 'Nebula Ragdoll bermata biru cerah dengan bulu halus, sangat santai ketika digendong.',
                'health_condition' => 'Sehat, kontrol dokter hewan rutin', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Nebula Ragdoll Bermata Biru Mencari Keluarga Baru',
                'story' => 'Pemilik menjalani perawatan medis jangka panjang sehingga tidak dapat merawat Nebula secara optimal.',
                'adoption_reason' => 'Pemilik sakit, tidak sanggup merawat', 'urgency_level' => 'very_urgent',
                'adoption_requirements' => 'Sanggup menanggung biaya pakan dan grooming rutin, tidak memelihara di luar pagar, dan siap berkomunikasi pasca-adopsi.',
                'province' => 'Sumatera Utara', 'city' => 'Medan', 'district' => 'Medan Baru',
            ],
            [
                'type' => 'Kucing', 'name' => 'Panda', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '10 bulan', 'birth_date' => '2026-01-25',
                'description' => 'Panda kucing hitam putih berpola unik di wajah, sangat ceria dan cepat akrab.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'incomplete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Panda si Kucing Hitam Putih Lucu Siap Diadopsi',
                'story' => 'Lahir dari induk yang diselamatkan di lingkungan kampus dan sudah jinak sepenuhnya.',
                'adoption_reason' => 'Jumlah hewan peliharaan di rumah terlalu banyak', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Bersedia melengkapi vaksin dan steril saat usia 1 tahun serta mengirim kabar minimal 3 bulan pertama.',
                'province' => 'Jawa Timur', 'city' => 'Gresik', 'district' => 'Kebomas',
            ],
            [
                'type' => 'Kucing', 'name' => 'Sakura', 'breed' => 'Japanese Bobtail', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2024-04-01',
                'description' => 'Sakura memiliki ekor pendek alami yang unik, aktif, bersih, dan pintar.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Sakura Japanese Bobtail Unik Butuh Rumah Aktif',
                'story' => 'Pemilik mendapat beasiswa studi di luar negeri dan tidak dapat membawa Sakura.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Menyayangi kucing, wajib izin orang tua/pasangan, dan tidak memindahtangankan ke pihak lain tanpa info.',
                'province' => 'Banten', 'city' => 'Tangerang', 'district' => 'Cipondoh',
            ],
            [
                'type' => 'Kucing', 'name' => 'Whisker', 'breed' => 'Siberian', 'sex' => 'male',
                'age_description' => '5 tahun', 'birth_date' => '2021-08-14',
                'description' => 'Whisker berbulu lebat, sangat tenang, tidak agresif, dan suka berada di dekat manusia.',
                'health_condition' => 'Sehat, perlu sisir bulu rutin', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Whisker Kucing Siberian Berbulu Tebal Mencari Keluarga',
                'story' => 'Anak di rumah terdiagnosis alergi bulu sehingga keluarga mencarikan rumah baru terbaik.',
                'adoption_reason' => 'Anggota keluarga alergi bulu', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Memahami perawatan bulu panjang dan tidak memiliki riwayat alergi hewan di keluarga.',
                'province' => 'Jawa Barat', 'city' => 'Bogor', 'district' => 'Bogor Tengah',
            ],
            [
                'type' => 'Kucing', 'name' => 'Kecap', 'breed' => 'Domestic Shorthair', 'sex' => 'male',
                'age_description' => '7 bulan', 'birth_date' => '2026-04-05',
                'description' => 'Kecap anak kucing cokelat kehitaman yang lincah, rasa ingin tahunya tinggi, dan ramah.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'incomplete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kecap Anak Kucing Coklat Lincah Siap Adopsi',
                'story' => 'Ditemukan di area gudang dalam kondisi sehat, sudah dimandikan dan diberi obat cacing.',
                'adoption_reason' => 'Hewan temuan', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Sanggup merawat dengan penuh tanggung jawab dan melakukan vaksinasi lengkap.',
                'province' => 'Jawa Timur', 'city' => 'Pasuruan', 'district' => 'Pandaan',
                'review_status' => 'pending', 'publication_status' => 'unpublished',
            ],
            [
                'type' => 'Kucing', 'name' => 'Merak', 'breed' => 'Turkish Van', 'sex' => 'male',
                'age_description' => '1 tahun 2 bulan', 'birth_date' => '2025-09-10',
                'description' => 'Merak adalah kucing Turkish Van unik yang senang bermain air dan suka berinteraksi.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Merak Turkish Van Suka Air Mencari Rumah Baru',
                'story' => 'Pemilik sering berdinas luar kota sehingga Merak sering kesepian di rumah.',
                'adoption_reason' => 'Kesibukan dinas luar kota', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Adopter punya cukup waktu berinteraksi setiap hari dan bersedia menjaga kebersihan area bermain.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Utara', 'district' => 'Kelapa Gading',
            ],

            // ===== ANJING (16 ekor) =====
            [
                'type' => 'Anjing', 'name' => 'Buddy', 'breed' => 'Golden Retriever', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2023-05-20',
                'description' => 'Buddy adalah Golden Retriever ramah, mengerti perintah duduk dan salaman, serta sangat sabar pada anak-anak.',
                'health_condition' => 'Sehat, bebas kutu dan jamur', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Buddy Golden Retriever Ramah Butuh Keluarga Baru',
                'story' => 'Pemilik pindah ke hunian yang lebih kecil sehingga Buddy membutuhkan halaman yang lebih leluasa.',
                'adoption_reason' => 'Rumah tidak memadai untuk ras besar', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Memiliki halaman berpagar aman, sanggup mengajak jalan pagi/sore rutin, dan tidak dirantai terus-menerus.',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Rungkut',
            ],
            [
                'type' => 'Anjing', 'name' => 'Max', 'breed' => 'Labrador Retriever', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2024-08-15',
                'description' => 'Max Labrador hitam yang cerdas, patuh, dan senang bermain lempar tangkap bola.',
                'health_condition' => 'Sehat, vaksin Eurican lengkap', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Max Labrador Retriever Cerdas Mencari Adopter',
                'story' => 'Pemilik harus pindah ke apartemen yang melarang anjing berukuran sedang-besar.',
                'adoption_reason' => 'Pindah ke tempat yang tidak mengizinkan hewan', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Rumah dengan pagar minimal 1,5 meter, keluarga menyetujui, dan tidak untuk anjing rantai/kandang sempit.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Timur', 'district' => 'Duren Sawit',
            ],
            [
                'type' => 'Anjing', 'name' => 'Biscuit', 'breed' => 'Pomeranian', 'sex' => 'female',
                'age_description' => '2 tahun 6 bulan', 'birth_date' => '2024-02-10',
                'description' => 'Biscuit adalah Pomeranian mungil yang ceria, bersih, dan terbiasa tinggal di dalam ruangan.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Biscuit Pomeranian Imut Manja Mencari Keluarga Penyayang',
                'story' => 'Pemilik sering bepergian ke luar pulau sehingga ingin mencarikan keluarga yang selalu ada di rumah.',
                'adoption_reason' => 'Pemilik sering bepergian', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Dipelihara di dalam rumah (bukan teras terbuka), rutin grooming, dan bersedia video call pengecekan kondisi.',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Cibeunying Kaler',
            ],
            [
                'type' => 'Anjing', 'name' => 'Rocky', 'breed' => 'German Shepherd', 'sex' => 'male',
                'age_description' => '4 tahun', 'birth_date' => '2022-10-01',
                'description' => 'Rocky adalah Herder gagah yang sudah lulus pelatihan kepatuhan dasar, sigap, dan setia.',
                'health_condition' => 'Sehat, pinggul normal', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Rocky German Shepherd Terlatih Butuh Halaman Luas',
                'story' => 'Pemilik mendapat penugasan kerja ke luar negeri selama 3 tahun.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Diutamakan adopter berpengalaman memelihara anjing ras besar dan memiliki pekarangan luas berpagar.',
                'province' => 'Sumatera Utara', 'city' => 'Medan', 'district' => 'Medan Polonia',
            ],
            [
                'type' => 'Anjing', 'name' => 'Cookie', 'breed' => 'Shih Tzu', 'sex' => 'female',
                'age_description' => '5 tahun', 'birth_date' => '2021-04-15',
                'description' => 'Cookie Shih Tzu berbulu halus yang kalem dan senang berada di dekat pemiliknya.',
                'health_condition' => 'Sehat, perlu grooming rutin', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Cookie Shih Tzu Berbulu Indah Butuh Adopter Perhatian',
                'story' => 'Pemilik pindah kerja ke kota lain dan tinggal di mess kantor.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Sanggup merawat area mata dan bulu Cookie, tinggal di dalam rumah, serta tidak ditempatkan di kandang terus-menerus.',
                'province' => 'DI Yogyakarta', 'city' => 'Sleman', 'district' => 'Depok',
            ],
            [
                'type' => 'Anjing', 'name' => 'Bruno', 'breed' => 'Beagle', 'sex' => 'male',
                'age_description' => '3 tahun 6 bulan', 'birth_date' => '2023-04-20',
                'description' => 'Bruno Beagle energik yang suka berjalan santai dan memiliki penciuman tajam.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Bruno Beagle Energetik Butuh Keluarga Aktif',
                'story' => 'Bruno membutuhkan aktivitas fisik rutin yang tidak lagi bisa dipenuhi pemilik saat ini.',
                'adoption_reason' => 'Tidak sanggup merawat karena kesibukan', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Bersedia mengajak jalan harian memakai harness dan tidak membiarkan lepas tanpa tali di jalan umum.',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Pedurungan',
            ],
            [
                'type' => 'Anjing', 'name' => 'Princess', 'breed' => 'Maltese', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2024-09-01',
                'description' => 'Princess adalah Maltese putih bersih yang manja dan terbiasa tidur di kasur anjing indoor.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Princess Maltese Putih Cantik Mencari Keluarga Baru',
                'story' => 'Pemilik sedang merawat orang tua yang sakit sehingga waktu perawatan berkurang drastis.',
                'adoption_reason' => 'Keterbatasan waktu mengurus', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Adopter berdomisili di Bali, memelihara penuh di dalam rumah, dan berkomitmen menjaga kebersihan bulunya.',
                'province' => 'Bali', 'city' => 'Badung', 'district' => 'Kuta',
            ],
            [
                'type' => 'Anjing', 'name' => 'Titan', 'breed' => 'Siberian Husky', 'sex' => 'male',
                'age_description' => '2 tahun 8 bulan', 'birth_date' => '2024-03-14',
                'description' => 'Titan Husky bermata biru yang gagah, vokal, cerdas, dan butuh olahraga teratur.',
                'health_condition' => 'Sehat', 'special_needs' => 'Membutuhkan ruangan sejuk/AC dan olahraga teratur',
                'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Titan Siberian Husky Bermata Biru Butuh Adopter Berpengalaman',
                'story' => 'Apartemen pemilik saat ini terlalu sempit untuk kebutuhan gerak Titan.',
                'adoption_reason' => 'Rumah tidak memadai untuk hewan aktif', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Berpengalaman dengan ras Husky, menyediakan tempat ber-AC/sejuk, dan berkomitmen olahraga minimal 45 menit sehari.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Cilandak',
            ],
            [
                'type' => 'Anjing', 'name' => 'Peanut', 'breed' => 'Chihuahua', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2023-12-05',
                'description' => 'Peanut Chihuahua mungil yang pemberani, cepat waspada, dan sangat lengket pada pemiliknya.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Peanut Chihuahua Mungil Pemberani Mencari Keluarga',
                'story' => 'Peanut kurang cocok berbagi ruang dengan anjing besar baru di rumah sehingga perlu rumah tersendiri.',
                'adoption_reason' => 'Kurang cocok dengan hewan lain di rumah', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Diutamakan menjadi anjing tunggal di rumah tanpa balita agar merasa aman dan nyaman.',
                'province' => 'Jawa Barat', 'city' => 'Depok', 'district' => 'Sukmajaya',
            ],
            [
                'type' => 'Anjing', 'name' => 'Coklat', 'breed' => 'Anjing Kampung', 'sex' => 'female',
                'age_description' => '1 tahun', 'birth_date' => '2025-06-01',
                'description' => 'Coklat adalah anjing lokal yang setia, pintar menjaga rumah, dan ramah terhadap pemilik.',
                'health_condition' => 'Sehat, sudah steril dan vaksin', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Coklat Anjing Lokal Setia dan Jinak Butuh Rumah',
                'story' => 'Diselamatkan sejak puppy dan dirawat dengan baik hingga tumbuh sehat dan terlatih.',
                'adoption_reason' => 'Hewan rescue siap adopsi', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Tidak untuk dikonsumsi atau diperjualbelikan, wajib lingkungan aman berpagar, dan diberi pakan layak.',
                'province' => 'Jawa Timur', 'city' => 'Mojokerto', 'district' => 'Prajurit Kulon',
            ],
            [
                'type' => 'Anjing', 'name' => 'Snoopy', 'breed' => 'Dachshund', 'sex' => 'male',
                'age_description' => '4 tahun', 'birth_date' => '2022-07-14',
                'description' => 'Snoopy adalah Dachshund ramah yang suka bermain dan sudah terbiasa tinggal di dalam rumah.',
                'health_condition' => 'Sehat, tulang punggung terjaga baik', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Snoopy Dachshund Lucu Butuh Keluarga Baru',
                'story' => 'Pemilik pindah bekerja ke luar negeri dan ingin Snoopy tetap dirawat keluarga penyayang.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Menghindari aktivitas lompat tinggi untuk menjaga tulang belakangnya dan rutin kontrol vaksin tahunan.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Pusat', 'district' => 'Tanah Abang',
            ],
            [
                'type' => 'Anjing', 'name' => 'Bima', 'breed' => 'Anjing Kintamani', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2024-11-20',
                'description' => 'Bima anjing Kintamani asli Bali yang tangguh, waspada, dan sangat setia pada satu keluarga.',
                'health_condition' => 'Sehat dan kuat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Bima Anjing Kintamani Gagah Setia Butuh Adopter',
                'story' => 'Pemilik pindah ke luar pulau dan ingin Bima tetap tinggal di lingkungan yang sesuai.',
                'adoption_reason' => 'Pindah domisili keluar pulau', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Diutamakan adopter berdomisili di Bali dengan halaman cukup luas serta tidak dirantai permanen.',
                'province' => 'Bali', 'city' => 'Bangli', 'district' => 'Kintamani',
            ],
            [
                'type' => 'Anjing', 'name' => 'Bonnie', 'breed' => 'Border Collie', 'sex' => 'female',
                'age_description' => '3 tahun', 'birth_date' => '2023-02-28',
                'description' => 'Bonnie adalah Border Collie yang sangat cerdas, cepat menangkap instruksi, dan butuh stimulasi rutin.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Bonnie Border Collie Super Cerdas Butuh Adopter Aktif',
                'story' => 'Bonnie perlu aktivitas fisik dan permainan asah otak yang tidak bisa lagi dipenuhi pemilik lama.',
                'adoption_reason' => 'Kesibukan pemilik meningkat', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Adopter aktif berolahraga/outdoor, punya waktu melatih setiap hari, dan rumah memiliki halaman aman.',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Arcamanik',
            ],
            [
                'type' => 'Anjing', 'name' => 'Spot', 'breed' => 'Dalmatian', 'sex' => 'male',
                'age_description' => '1 tahun 6 bulan', 'birth_date' => '2025-05-10',
                'description' => 'Spot Dalmatian berbintik khas yang lincah dan senang berlari bersama pemiliknya.',
                'health_condition' => 'Sehat, pendengaran normal', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Spot Dalmatian Berbintik Aktif Mencari Keluarga',
                'story' => 'Pemilik meninggal dunia dan pihak keluarga mencari adopter baru yang siap merawat anjing aktif.',
                'adoption_reason' => 'Pemilik meninggal dunia', 'urgency_level' => 'very_urgent', 'expires_in_days' => 5,
                'adoption_requirements' => 'Wajib punya waktu jalan/jogging rutin dan bersedia memelihara seumur hidup tanpa diperjualbelikan.',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Wonokromo',
            ],
            [
                'type' => 'Anjing', 'name' => 'Puding', 'breed' => 'Poodle', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2024-07-19',
                'description' => 'Puding Poodle mini yang lembut, nyaris tidak rontok bulunya, dan terbiasa toilet training.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Puding Poodle Mini Hypoallergenic Sangat Cerdas',
                'story' => 'Pemilik pindah kerja ke kota lain dengan tempat tinggal yang tidak membolehkan hewan.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Bersedia grooming rutin tiap 4-6 minggu, tinggal indoor, dan mengirim kabar foto berkala.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Pasar Minggu',
            ],
            [
                'type' => 'Anjing', 'name' => 'Kiko', 'breed' => 'Corgi', 'sex' => 'male',
                'age_description' => '2 tahun 4 bulan', 'birth_date' => '2024-07-11',
                'description' => 'Kiko Pembroke Welsh Corgi yang ceria, ramah dengan orang baru, dan suka camilan sehat.',
                'health_condition' => 'Sehat dan sudah diadopsi', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Kiko Corgi Ceria yang Sudah Menemukan Keluarga',
                'story' => 'Kiko telah resmi berpindah ke keluarga barunya melalui proses adopsi AnimalFriends.',
                'adoption_reason' => 'Pindah domisili keluar kota', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menjaga berat badan ideal agar sendi tetap sehat dan rutin pemeriksaan dokter hewan.',
                'province' => 'Banten', 'city' => 'Tangerang Selatan', 'district' => 'Serpong',
                'review_status' => 'approved', 'publication_status' => 'adopted',
            ],

            // ===== KELINCI & MAMALIA KECIL (14 ekor) =====
            [
                'type' => 'Kelinci', 'name' => 'Snowball', 'breed' => 'Holland Lop', 'sex' => 'female',
                'age_description' => '1 tahun', 'birth_date' => '2025-07-01',
                'description' => 'Snowball kelinci Holland Lop putih bertelinga jatuh, jinak, dan sudah terbiasa litter tray.',
                'health_condition' => 'Sehat, gigi dan telinga bersih', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Snowball Kelinci Holland Lop Putih Menggemaskan',
                'story' => 'Pemilik pindah ke kos yang tidak mengizinkan hewan peliharaan.',
                'adoption_reason' => 'Pindah tempat tinggal', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Wajib menyediakan rumput hay (timothy hay) harian, alas kandang rata (bukan kawat tajam), dan ruang sejuk.',
                'province' => 'DI Yogyakarta', 'city' => 'Yogyakarta', 'district' => 'Umbulharjo',
            ],
            [
                'type' => 'Kelinci', 'name' => 'Carrot', 'breed' => 'Rex', 'sex' => 'male',
                'age_description' => '8 bulan', 'birth_date' => '2026-01-15',
                'description' => 'Carrot kelinci Rex berbulu lembut seperti beludru, tenang, dan mudah dipegang.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Carrot Kelinci Rex Berbulu Lembut Mencari Rumah',
                'story' => 'Ada anggota keluarga baru yang alergi bulu kelinci sehingga Carrot perlu rumah baru.',
                'adoption_reason' => 'Anggota keluarga alergi', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Tidak diumbar bebas di area rawan predator dan paham pola makan kelinci sehat (hay + pelet + sayuran aman).',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Sukasari',
            ],
            [
                'type' => 'Kelinci', 'name' => 'Fluffy', 'breed' => 'Angora', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2024-10-10',
                'description' => 'Fluffy kelinci Angora berbulu sangat lebat dan jinak saat disisir.',
                'health_condition' => 'Sehat', 'special_needs' => 'Perlu penyisiran dan pemangkasan bulu berkala',
                'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Fluffy Kelinci Angora Berbulu Lebat Butuh Adopter Telaten',
                'story' => 'Pemilik tidak memiliki cukup waktu merawat bulu panjang Fluffy agar tidak kusut.',
                'adoption_reason' => 'Kesibukan pemilik', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Telaten menyisir bulu agar tidak menggumpal dan menjaga suhu ruangan tidak terlalu panas.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Barat', 'district' => 'Tambora',
            ],
            [
                'type' => 'Kelinci', 'name' => 'Cinnamon', 'breed' => 'Netherland Dwarf', 'sex' => 'male',
                'age_description' => '1 tahun 2 bulan', 'birth_date' => '2025-09-12',
                'description' => 'Cinnamon kelinci mini berwarna cokelat kayu manis, lincah, dan senang bermain di playpen.',
                'health_condition' => 'Sehat, kuku terawat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Cinnamon Netherland Dwarf Mungil Siap Diadopsi',
                'story' => 'Pemilik melanjutkan studi keluar kota sehingga mencari pengasuh baru untuk Cinnamon.',
                'adoption_reason' => 'Melanjutkan studi di luar kota', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Ditempatkan di dalam ruangan atau playpen yang teduh serta rutin dibersihkan setiap hari.',
                'province' => 'Jawa Timur', 'city' => 'Malang', 'district' => 'Klojen',
            ],
            [
                'type' => 'Hamster', 'name' => 'Nugget', 'breed' => 'Syrian Hamster', 'sex' => 'male',
                'age_description' => '6 bulan', 'birth_date' => '2026-05-20',
                'description' => 'Nugget hamster Suriah warna golden yang jinak dan senang berlari di roda putar malam hari.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Nugget Hamster Suriah Golden Lucu Butuh Adopter',
                'story' => 'Pemilik pindah ke luar negeri sehingga seluruh perlengkapan dan kandang ikut diserahkan.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Wajib memelihara 1 ekor per kandang (soliter), menyediakan alas serbuk kayu bebas debu, dan roda ukuran minimal 20 cm.',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Tambaksari',
            ],
            [
                'type' => 'Hamster', 'name' => 'Chip', 'breed' => 'Roborovski Hamster', 'sex' => 'male',
                'age_description' => '4 bulan', 'birth_date' => '2026-07-01',
                'description' => 'Chip hamster Roborovski berukuran mini yang sangat gesit dan menarik diamati.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Chip Hamster Roborovski Mini Super Aktif',
                'story' => 'Pemilik pindah ke asrama kampus yang melarang hewan peliharaan.',
                'adoption_reason' => 'Pindah ke asrama', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menggunakan kandang akuarium/kontainer aman tanpa celah jeruji besar dan jauh dari jangkauan kucing.',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Tembalang',
            ],
            [
                'type' => 'Hamster', 'name' => 'Peach', 'breed' => 'Winter White', 'sex' => 'female',
                'age_description' => '5 bulan', 'birth_date' => '2026-06-10',
                'description' => 'Peach hamster Winter White yang sangat jinak di telapak tangan dan tidak suka menggigit.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Peach Hamster Winter White Jinak Siap Diadopsi',
                'story' => 'Indukan melahirkan banyak anakan sehingga sebagian dicarikan pemilik baru yang telaten.',
                'adoption_reason' => 'Terlalu banyak hewan peliharaan di rumah', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Tidak digabung dengan hamster berbeda jenis dan diberi pasir mandi khusus hamster.',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Buah Batu',
            ],
            [
                'type' => 'Marmut', 'name' => 'Bonbon', 'breed' => 'American Guinea Pig', 'sex' => 'female',
                'age_description' => '1 tahun', 'birth_date' => '2025-08-05',
                'description' => 'Bonbon marmut berbulu pendek tri-color yang jinak, vokal saat lapar, dan suka sayuran segar.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Bonbon Marmut Jinak Cocok untuk Keluarga',
                'story' => 'Pemilik pindah tugas ke luar kota dan tidak memungkinkan membawa kandang besar Bonbon.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menyediakan sumber vitamin C harian (paprika/sayuran aman) dan kandang luas minimal 90x60 cm.',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Gajahmungkur',
            ],
            [
                'type' => 'Marmut', 'name' => 'Choco', 'breed' => 'Abyssinian Guinea Pig', 'sex' => 'male',
                'age_description' => '1 tahun 4 bulan', 'birth_date' => '2025-07-18',
                'description' => 'Choco marmut Abyssinian berbulu jambul unik, aktif, dan senang diajak bermain di lantai.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Choco Marmut Abyssinian Unik Mencari Adopter',
                'story' => 'Pemilik sedang fokus skripsi dan praktikum di luar kota.',
                'adoption_reason' => 'Kesibukan kuliah di luar kota', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Rutin mengganti alas kandang agar kaki tetap bersih dan tidak lembap.',
                'province' => 'Jawa Timur', 'city' => 'Kediri', 'district' => 'Mojoroto',
            ],
            [
                'type' => 'Landak Mini', 'name' => 'Duri', 'breed' => 'Salt & Pepper Hedgehog', 'sex' => 'male',
                'age_description' => '11 bulan', 'birth_date' => '2025-12-20',
                'description' => 'Duri landak mini jinak yang sudah terbiasa dipegang tanpa menggulung berlebihan.',
                'health_condition' => 'Sehat, duri utuh tidak rontok', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Duri Landak Mini Jinak Mencari Adopter Telaten',
                'story' => 'Pemilik berpindah shift kerja malam sehingga jam interaksi tidak lagi cocok.',
                'adoption_reason' => 'Perubahan jadwal kerja', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Paham perawatan hewan nokturnal, menyediakan suhu ruangan stabil hangat, dan pakan serangga/cat food rendah lemak.',
                'province' => 'Jawa Barat', 'city' => 'Bekasi', 'district' => 'Bekasi Selatan',
            ],
            [
                'type' => 'Sugar Glider', 'name' => 'Piko', 'breed' => 'Classic Grey', 'sex' => 'male',
                'age_description' => '1 tahun 6 bulan', 'birth_date' => '2025-05-12',
                'description' => 'Piko sugar glider yang sudah bonding dengan manusia, tidak crabbing, dan suka berada di pouch.',
                'health_condition' => 'Sehat, bulu bersih', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Piko Sugar Glider Sudah Bonding Mencari Pengasuh',
                'story' => 'Pemilik pindah keluar negeri dan tidak bisa mengurus dokumen karantina satwa eksotis.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Berpengalaman merawat sugar glider, menjaga suhu kandang aman, dan rutin memberi pakan buah + protein seimbang.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Tebet',
            ],
            [
                'type' => 'Chinchilla', 'name' => 'Milo', 'breed' => 'Standard Grey Chinchilla', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2024-10-03',
                'description' => 'Milo chinchilla berbulu super halus yang lincah melompat di kandang bertingkat.',
                'health_condition' => 'Sehat, bebas jamur', 'special_needs' => 'Wajib ruangan ber-AC (maksimal 24°C) dan mandi pasir vulkanik',
                'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Milo Chinchilla Berbulu Halus Khusus Ruangan Sejuk',
                'story' => 'Pemilik mengurangi koleksi hewan eksotis karena renovasi rumah jangka panjang.',
                'adoption_reason' => 'Renovasi rumah', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Wajib memiliki ruangan ber-AC 24 jam, tidak memandikan dengan air, dan menyediakan pasir chinchilla khusus.',
                'province' => 'Banten', 'city' => 'Tangerang Selatan', 'district' => 'Pondok Aren',
            ],
            [
                'type' => 'Ferret', 'name' => 'Loki', 'breed' => 'Sable Ferret', 'sex' => 'male',
                'age_description' => '1 tahun 9 bulan', 'birth_date' => '2025-02-14',
                'description' => 'Loki ferret yang sangat ingin tahu, suka bermain terowongan kain, dan ramah.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'sterilized',
                'title' => 'Loki Ferret Aktif dan Jinak Mencari Rumah Aman',
                'story' => 'Loki butuh pengawasan saat bermain di luar kandang agar tidak masuk celah sempit.',
                'adoption_reason' => 'Kesibukan pemilik baru-baru ini', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Berpengalaman memelihara karnivora eksotis, lingkungan rumah ferret-proof, dan sanggup memberi pakan tinggi protein.',
                'province' => 'Bali', 'city' => 'Denpasar', 'district' => 'Denpasar Timur',
            ],
            [
                'type' => 'Tupai', 'name' => 'Kacang', 'breed' => 'Tupai Kekes', 'sex' => 'female',
                'age_description' => '1 tahun', 'birth_date' => '2025-11-11',
                'description' => 'Kacang tupai kekes jinak yang lincah dan terbiasa makan buah serta kacang-kacangan.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kacang Tupai Kekes Jinak Butuh Kandang Luas',
                'story' => 'Diselamatkan sejak kecil ketika jatuh dari pohon di halaman, kini sangat jinak.',
                'adoption_reason' => 'Mencari rumah permanen yang memadai', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menyediakan kandang tinggi berventilasi baik dan tidak ditempatkan dekat hewan pemangsa.',
                'province' => 'Jawa Barat', 'city' => 'Bogor', 'district' => 'Bogor Utara',
            ],

            // ===== BURUNG (9 ekor) =====
            [
                'type' => 'Lovebird', 'name' => 'Romeo', 'breed' => 'Lovebird Violet', 'sex' => 'male',
                'age_description' => '1 tahun 6 bulan', 'birth_date' => '2025-05-01',
                'description' => 'Romeo Lovebird Violet berbulu ungu kebiruan cerah dan rajin berkicau setiap pagi.',
                'health_condition' => 'Sehat, sayap dan paruh normal', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Romeo Lovebird Violet Cantik Berkicau Butuh Rumah Baru',
                'story' => 'Pemilik pindah kerja ke luar kota dan tidak memungkinkan membawa sangkar burung.',
                'adoption_reason' => 'Pindah kerja ke luar kota', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menyediakan sangkar bersih dengan tenggeran kayu aman serta rutin dijemur pagi 15 menit.',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Benowo',
            ],
            [
                'type' => 'Kenari', 'name' => 'Kuning', 'breed' => 'Yorkshire Canary', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2024-08-20',
                'description' => 'Kuning adalah kenari Yorkshire dengan suara gacor merdu dan terawat rapi.',
                'health_condition' => 'Sehat, bulu rapi tidak mabung', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kuning Kenari Yorkshire Merdu Butuh Pecinta Burung',
                'story' => 'Pemilik sudah tidak sempat merawat karena fokus mengurus usaha keluarga.',
                'adoption_reason' => 'Kesibukan usaha keluarga', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Rutin mengganti air minum dan memberi pakan biji kenari plus sayur segar seperti sawi/apel.',
                'province' => 'Jawa Tengah', 'city' => 'Surakarta', 'district' => 'Jebres',
            ],
            [
                'type' => 'Cockatiel', 'name' => 'Coco', 'breed' => 'Cockatiel Normal Gray', 'sex' => 'female',
                'age_description' => '3 tahun', 'birth_date' => '2023-04-05',
                'description' => 'Coco adalah Cockatiel jinak yang suka bertengger di bahu dan senang bersiul pelan.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Coco Cockatiel Jinak Pandai Bersiul Butuh Adopter',
                'story' => 'Keluarga baru saja memiliki bayi dan khawatir debu bulu burung memicu alergi.',
                'adoption_reason' => 'Kehadiran bayi baru di rumah', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Tidak memotong sayap secara sembarangan, sering diajak berinteraksi di dalam ruangan tertutup aman.',
                'province' => 'Bali', 'city' => 'Denpasar', 'district' => 'Denpasar Barat',
            ],
            [
                'type' => 'Lovebird', 'name' => 'Pelangi', 'breed' => 'Lovebird Lutino', 'sex' => 'female',
                'age_description' => '1 tahun', 'birth_date' => '2025-11-01',
                'description' => 'Pelangi Lovebird Lutino kuning cerah bermuka merah yang aktif bermain ayunan.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Pelangi Lovebird Lutino Kuning Cerah Siap Diadopsi',
                'story' => 'Jumlah burung di aviari pemilik sudah terlalu padat.',
                'adoption_reason' => 'Kandang terlalu padat', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Tidak ditempatkan di ruang berangin kencang atau dekat dapur serta tidak untuk breeding paksa.',
                'province' => 'Jawa Timur', 'city' => 'Sidoarjo', 'district' => 'Buduran',
            ],
            [
                'type' => 'Parkit', 'name' => 'Sky', 'breed' => 'Australian Budgie', 'sex' => 'male',
                'age_description' => '1 tahun 2 bulan', 'birth_date' => '2025-09-18',
                'description' => 'Sky burung parkit biru langit yang lincah, senang bermain cermin dan lonceng.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Sky Parkit Biru Langit Lincah Mencari Adopter',
                'story' => 'Pemilik pindah ke apartemen sehingga mencari pengasuh burung yang telaten.',
                'adoption_reason' => 'Pindah ke apartemen', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Sangkar minimal lebar 50 cm agar bisa mengepakkan sayap leluasa dan rutin dibersihkan.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Timur', 'district' => 'Matraman',
            ],
            [
                'type' => 'Parkit', 'name' => 'Lemon', 'breed' => 'Budgie Yellow', 'sex' => 'female',
                'age_description' => '10 bulan', 'birth_date' => '2026-01-12',
                'description' => 'Lemon parkit kuning kehijauan yang ceria dan ramah saat diberi milet langsung dari tangan.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Lemon Parkit Kuning Ceria Siap Menemani Hari Anda',
                'story' => 'Anak pemilik melanjutkan sekolah ke luar kota sehingga Lemon mencari teman baru.',
                'adoption_reason' => 'Pemilik sekolah di luar kota', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Bersedia merawat penuh kasih dan menyediakan mainan aman tanpa bahan beracun.',
                'province' => 'Jawa Barat', 'city' => 'Cirebon', 'district' => 'Kejaksan',
            ],
            [
                'type' => 'Merpati', 'name' => 'Putih', 'breed' => 'Merpati Pos', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2024-11-01',
                'description' => 'Putih adalah merpati pos berwarna putih bersih yang tenang dan sehat.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'complete', 'sterilization_status' => 'not_sterilized',
                'title' => 'Putih Merpati Pos Tenang Mencari Aviari Baru',
                'story' => 'Diselamatkan saat cedera ringan sayapnya dan kini sudah pulih sempurna.',
                'adoption_reason' => 'Hewan rescue yang telah pulih', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Memiliki kandang atau aviari yang cukup tinggi dan aman dari predator seperti kucing liar.',
                'province' => 'Jawa Tengah', 'city' => 'Magelang', 'district' => 'Magelang Tengah',
            ],
            [
                'type' => 'Perkutut', 'name' => 'Surya', 'breed' => 'Perkutut Lokal', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2023-10-15',
                'description' => 'Surya perkutut bersuara tenang dan merdu, cocok untuk suasana rumah yang adem.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Surya Perkutut Bersuara Adem Siap Diadopsi',
                'story' => 'Kakek pemilik sudah lanjut usia sehingga keluarga mencarikan perawat baru yang menyayangi burung.',
                'adoption_reason' => 'Pemilik lanjut usia', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Rutin mengganti air minum, memberi pakan ketan hitam/milet, dan ditempatkan di area teduh.',
                'province' => 'Jawa Timur', 'city' => 'Bangkalan', 'district' => 'Bangkalan',
            ],
            [
                'type' => 'Cockatiel', 'name' => 'Sunny', 'breed' => 'Cockatiel Lutino', 'sex' => 'male',
                'age_description' => '1 tahun 8 bulan', 'birth_date' => '2025-03-22',
                'description' => 'Sunny adalah Cockatiel Lutino berpipi oranye cerah yang jinak dan senang dielus kepalanya.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Sunny Cockatiel Lutino Jinak (Perlu Perbaikan Data)',
                'story' => 'Pemilik pindah domisili ke luar provinsi dan sedang melengkapi data foto sangkar.',
                'adoption_reason' => 'Pindah domisili keluar provinsi', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Paham perawatan burung paruh bengkok dan bersedia memberi pelet burung bernutrisi.',
                'province' => 'Lampung', 'city' => 'Bandar Lampung', 'district' => 'Kedaton',
                'review_status' => 'revision_requested', 'publication_status' => 'unpublished',
            ],

            // ===== REPTIL (8 ekor) =====
            [
                'type' => 'Kura-kura', 'name' => 'Gong', 'breed' => 'Sulcata Tortoise', 'sex' => 'male',
                'age_description' => '5 tahun', 'birth_date' => '2021-01-01',
                'description' => 'Gong kura-kura darat Sulcata sehat dengan tempurung mulus, suka rumput gajah dan kembang sepatu.',
                'health_condition' => 'Sehat, tempurung keras tanpa pyramiding berat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Gong Kura-kura Sulcata Besar dan Jinak Butuh Adopter',
                'story' => 'Ukuran Gong semakin besar sehingga membutuhkan pekarangan tanah berpagar yang lebih luas.',
                'adoption_reason' => 'Lahan rumah saat ini tidak lagi cukup', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Memiliki halaman terbuka terkena sinar matahari pagi dan pakan tinggi serat rendah protein.',
                'province' => 'Jawa Barat', 'city' => 'Bogor', 'district' => 'Bogor Selatan',
            ],
            [
                'type' => 'Leopard Gecko', 'name' => 'Zigzag', 'breed' => 'Leopard Gecko Blizzard', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2024-06-01',
                'description' => 'Zigzag Leopard Gecko jinak, ekor gemuk sehat, dan mudah diberi makan jangkrik atau ulat hongkong.',
                'health_condition' => 'Sehat, ganti kulit lancar', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Zigzag Leopard Gecko Jinak Butuh Adopter Reptil Lover',
                'story' => 'Pemilik sering lembur sehingga khawatir kurang optimal menjaga kebersihan terarium.',
                'adoption_reason' => 'Kesibukan pekerjaan', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menyediakan terarium kering dengan moist hide, kalsium D3, dan tidak menggunakan alas pasir halus.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Timur', 'district' => 'Cipayung',
            ],
            [
                'type' => 'Kura-kura', 'name' => 'Ninja', 'breed' => 'Red Ear Slider', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2023-05-15',
                'description' => 'Ninja kura-kura air Brazil yang aktif berenang dan rajin berjemur di batu basking.',
                'health_condition' => 'Sehat, mata dan tempurung bersih', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Ninja Kura-kura Brazil Aktif Butuh Kolam/Akuarium Besar',
                'story' => 'Ninja sudah tumbuh besar dan perlu akuarium atau kolam dengan sistem filter air bersih.',
                'adoption_reason' => 'Kapasitas akuarium lama sudah sempit', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Tidak dilepasliarkan ke sungai/danau alami (spesies invasif) dan wajib menyediakan area basking + lampu UVB.',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Semarang Tengah',
            ],
            [
                'type' => 'Bearded Dragon', 'name' => 'Draco', 'breed' => 'Central Bearded Dragon', 'sex' => 'male',
                'age_description' => '2 tahun 6 bulan', 'birth_date' => '2024-05-10',
                'description' => 'Draco Bearded Dragon yang kalem, terbiasa dipegang di tangan, dan lahap makan sayuran serta serangga.',
                'health_condition' => 'Sehat', 'special_needs' => 'Wajib lampu UVA/UVB dan basking spot hangat',
                'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Draco Bearded Dragon Kalem Khusus Penghobi Reptil',
                'story' => 'Pemilik pindah ke luar negeri sehingga seluruh setup kandang ikut diserahkan ke adopter terpilih.',
                'adoption_reason' => 'Pindah ke luar negeri', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Memiliki pengalaman merawat kadal gurun, rutin mengganti lampu UVB tiap 6 bulan, dan menyediakan pakan segar.',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Tegalsari',
            ],
            [
                'type' => 'Iguana', 'name' => 'Emerald', 'breed' => 'Green Iguana', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2024-11-18',
                'description' => 'Emerald iguana hijau pemakan sayur dan buah yang sudah jinak jika ditangani pelan.',
                'health_condition' => 'Sehat, kuku dirapikan', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Emerald Green Iguana Herbivora Mencari Rumah Luas',
                'story' => 'Ukuran Emerald bertambah panjang dan memerlukan kandang tinggi dengan dahan panjat.',
                'adoption_reason' => 'Butuh kandang lebih besar', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menyediakan kandang besar vertikal, sinar matahari/UVB cukup, dan diet 100% nabati sehat.',
                'province' => 'Sulawesi Selatan', 'city' => 'Makassar', 'district' => 'Panakkukang',
            ],
            [
                'type' => 'Leopard Gecko', 'name' => 'Saffron', 'breed' => 'Tangerine Leopard Gecko', 'sex' => 'female',
                'age_description' => '1 tahun 5 bulan', 'birth_date' => '2025-06-22',
                'description' => 'Saffron berwarna oranye cerah menawan, jinak, dan sangat mudah dirawat oleh pemula reptil.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Saffron Leopard Gecko Oranye Cerah Siap Adopsi',
                'story' => 'Pemilik mengurangi jumlah terarium karena pindah kamar kerja.',
                'adoption_reason' => 'Penataan ulang ruang rumah', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menjaga kebersihan kotak sembunyi lembap dan tidak menyatukan dengan gecko jantan tanpa rencana.',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Cicendo',
            ],
            [
                'type' => 'Bunglon', 'name' => 'Rango', 'breed' => 'Veiled Chameleon', 'sex' => 'male',
                'age_description' => '1 tahun 3 bulan', 'birth_date' => '2025-08-19',
                'description' => 'Rango bunglon berjambul dengan warna hijau cerah yang sehat dan minum dari tetesan air daun.',
                'health_condition' => 'Sehat', 'special_needs' => 'Memerlukan kandang kasa sirkulasi baik dan penyemprotan air rutin',
                'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Rango Veiled Chameleon Sehat Khusus Penghobi Telaten',
                'story' => 'Pemilik sering tugas lapangan sehingga jadwal penyemprotan kelembapan kurang terjaga.',
                'adoption_reason' => 'Sering dinas lapangan', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Paham kebutuhan kelembapan dan sistem tetes minum bunglon serta jarang dipegang agar tidak stres.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Jagakarsa',
            ],
            [
                'type' => 'Tokek', 'name' => 'Geko', 'breed' => 'Crested Gecko', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2024-09-28',
                'description' => 'Geko adalah Crested Gecko bertubuh mungil, aktif di malam hari, dan suka pakan bubur buah khusus.',
                'health_condition' => 'Sehat, ekor lengkap', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Geko Crested Gecko Ekor Utuh Siap Adopsi',
                'story' => 'Sudah menemukan pemilik baru yang merupakan kolektor terarium bioaktif.',
                'adoption_reason' => 'Pengurangan koleksi pribadi', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menyediakan terarium vertikal bertanaman aman dan menjaga kelembapan 60-75%.',
                'province' => 'Jawa Timur', 'city' => 'Malang', 'district' => 'Blimbing',
                'review_status' => 'approved', 'publication_status' => 'adopted',
            ],

            // ===== IKAN HIAS (7 ekor) =====
            [
                'type' => 'Ikan Cupang', 'name' => 'Flame', 'breed' => 'Halfmoon Betta', 'sex' => 'male',
                'age_description' => '8 bulan', 'birth_date' => '2026-03-01',
                'description' => 'Flame adalah cupang Halfmoon merah menyala dengan ekor mengembang simetris dan lincah.',
                'health_condition' => 'Sehat, sirip utuh tanpa fin rot', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Flame Ikan Cupang Halfmoon Merah Menyala Butuh Adopter',
                'story' => 'Pemilik pindah kos dan tidak diizinkan membawa rak akuarium.',
                'adoption_reason' => 'Pindah ke kos yang melarang akuarium', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Wajib memelihara di akuarium minimal 10 liter (bukan toples sempit), tidak digabung dengan cupang jantan lain, dan air diendapkan.',
                'province' => 'Jawa Timur', 'city' => 'Surabaya', 'district' => 'Mulyorejo',
            ],
            [
                'type' => 'Ikan Cupang', 'name' => 'Galaxy', 'breed' => 'Crowntail Betta', 'sex' => 'male',
                'age_description' => '6 bulan', 'birth_date' => '2026-05-01',
                'description' => 'Galaxy cupang Crowntail biru keunguan dengan sirip serit rapi dan agresif sehat.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Galaxy Cupang Crowntail Berwarna Galaksi Siap Diadopsi',
                'story' => 'Hasil perawatan hobi yang kini ingin dibagikan ke pemelihara baru yang telaten.',
                'adoption_reason' => 'Mengurangi jumlah akuarium di kamar', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Rutin mengganti 30% air tiap minggu memakai air bebas klorin dan memberi pakan secukupnya.',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Antapani',
            ],
            [
                'type' => 'Ikan Koi', 'name' => 'Ryu', 'breed' => 'Kohaku Koi', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2023-01-01',
                'description' => 'Ryu ikan Koi Kohaku corak merah putih bersih berukuran sekitar 38 cm dan sangat jinak.',
                'health_condition' => 'Sehat, berenang stabil', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Ryu Ikan Koi Kohaku Cantik Butuh Kolam Lebih Besar',
                'story' => 'Ryu semakin besar sehingga kolam minimalis kami tidak lagi cukup memadai.',
                'adoption_reason' => 'Kolam lama terlalu sempit', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Wajib memiliki kolam Koi berfilter biologis & aerasi baik dengan kedalaman minimal 80 cm.',
                'province' => 'Jawa Barat', 'city' => 'Sukabumi', 'district' => 'Cikole',
            ],
            [
                'type' => 'Ikan Mas Koki', 'name' => 'Gembul', 'breed' => 'Oranda Goldfish', 'sex' => 'female',
                'age_description' => '1 tahun 4 bulan', 'birth_date' => '2025-07-10',
                'description' => 'Gembul ikan mas koki Oranda jambul merah putih yang lucu dan berenang tenang.',
                'health_condition' => 'Sehat, gelembung renang normal', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Gembul Ikan Mas Koki Oranda Lucu Butuh Akuarium Luas',
                'story' => 'Pemilik membongkar akuarium ruang tamu karena renovasi lantai rumah.',
                'adoption_reason' => 'Renovasi ruang tamu', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Akuarium minimal 60 liter dengan filtrasi memadai serta tidak dicampur ikan agresif.',
                'province' => 'Riau', 'city' => 'Pekanbaru', 'district' => 'Tampan',
            ],
            [
                'type' => 'Ikan Guppy', 'name' => 'Pelangi Mini', 'breed' => 'Full Red Albino Guppy', 'sex' => 'male',
                'age_description' => '5 bulan', 'birth_date' => '2026-06-25',
                'description' => 'Pelangi Mini adalah guppy merah menyala dengan ekor lebar yang cocok untuk aquascape.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Pelangi Mini Guppy Full Red untuk Aquascape',
                'story' => 'Populasi akuarium tanaman air bertambah banyak sehingga siap dibagi ke adopter pecinta ikan hias.',
                'adoption_reason' => 'Populasi aquascape berlebih', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Tidak dilepas ke perairan umum dan ditempatkan di akuarium dengan filter lembut.',
                'province' => 'Kalimantan Barat', 'city' => 'Pontianak', 'district' => 'Pontianak Kota',
            ],
            [
                'type' => 'Ikan Discus', 'name' => 'Safir', 'breed' => 'Blue Diamond Discus', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2024-10-12',
                'description' => 'Safir ikan Discus biru metalik berbentuk bulat sempurna dan tenang.',
                'health_condition' => 'Sehat, terbiasa cacing beku & pelet', 'special_needs' => 'Suhu air stabil hangat 28-30°C dengan heater',
                'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Safir Blue Diamond Discus Khusus Penghobi Akuarium Air Hangat',
                'story' => 'Pemilik pindah kantor ke luar pulau sehingga sulit memelihara akuarium air tawar sensitif.',
                'adoption_reason' => 'Pindah kerja keluar pulau', 'urgency_level' => 'urgent',
                'adoption_requirements' => 'Berpengalaman menjaga parameter pH dan suhu air Discus dengan heater serta filter canister.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Barat', 'district' => 'Grogol Petamburan',
            ],
            [
                'type' => 'Ikan Arwana', 'name' => 'Naga', 'breed' => 'Silver Arowana', 'sex' => 'male',
                'age_description' => '3 tahun', 'birth_date' => '2023-09-05',
                'description' => 'Naga arwana silver berukuran 45 cm yang anggun, bersisik berkilau, dan tidak cacat mata.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Naga Arwana Silver Anggun Butuh Mega Tank',
                'story' => 'Naga membutuhkan akuarium sepanjang minimal 150 cm agar dapat berenang optimal.',
                'adoption_reason' => 'Ukuran ikan membesar melebihi akuarium lama', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Wajib memiliki akuarium bertutup rapat minimal 150x60x60 cm agar ikan tidak melompat keluar.',
                'province' => 'Sumatera Utara', 'city' => 'Medan', 'district' => 'Medan Johor',
            ],

            // ===== AMFIBI (3 ekor) =====
            [
                'type' => 'Axolotl', 'name' => 'Pinky', 'breed' => 'Leucistic Axolotl', 'sex' => 'female',
                'age_description' => '1 tahun 4 bulan', 'birth_date' => '2025-07-20',
                'description' => 'Pinky axolotl merah muda berinsang lebat yang lucu dan aktif mencari cacing darah.',
                'health_condition' => 'Sehat, insang utuh cerah', 'special_needs' => 'Memerlukan suhu air dingin 16-20°C (chiller)',
                'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Pinky Leucistic Axolotl Lucu Khusus Akuarium Dingin',
                'story' => 'Pemilik akan merantau sehingga mencari adopter yang sudah memiliki chiller akuarium.',
                'adoption_reason' => 'Pemilik merantau keluar kota', 'urgency_level' => 'urgent', 'expires_in_days' => 5,
                'adoption_requirements' => 'Wajib mempunyai chiller atau pendingin air stabil di bawah 21°C serta tidak memakai kerikil kecil yang bisa tertelan.',
                'province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Lengkong',
            ],
            [
                'type' => 'Katak', 'name' => 'Dumpling', 'breed' => 'White\'s Tree Frog', 'sex' => 'female',
                'age_description' => '2 tahun', 'birth_date' => '2024-11-09',
                'description' => 'Dumpling katak pohon Australia hijau gemoy yang jinak dan mudah dirawat dalam paludarium.',
                'health_condition' => 'Sehat, kulit lembap bersih', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Dumpling Katak Pohon Gemoy Butuh Terarium Lembap',
                'story' => 'Sudah diadopsi oleh penghobi paludarium bersertifikat komunitas.',
                'adoption_reason' => 'Pengurangan jumlah terarium', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Air minum bebas klorin dan terarium berventilasi seimbang agar bebas jamur.',
                'province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Setiabudi',
                'review_status' => 'approved', 'publication_status' => 'adopted',
            ],
            [
                'type' => 'Salamander', 'name' => 'Blaze', 'breed' => 'Fire-Bellied Newt', 'sex' => 'male',
                'age_description' => '1 tahun 8 bulan', 'birth_date' => '2025-03-18',
                'description' => 'Blaze salamander air perut merah yang tenang dan senang bersembunyi di antara lumut air.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Blaze Salamander Perut Merah untuk Paludarium Dingin',
                'story' => 'Pemilik memfokuskan diri pada tugas akhir dan mencarikan pengasuh amfibi berpengalaman.',
                'adoption_reason' => 'Kesibukan tugas akhir', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Akuarium tertutup rapat dengan area daratan dan air sejuk stabil di bawah 23°C.',
                'province' => 'Jawa Timur', 'city' => 'Malang', 'district' => 'Sukun',
            ],

            // ===== INVERTEBRATA (3 ekor) =====
            [
                'type' => 'Kelomang', 'name' => 'Kerang', 'breed' => 'Coenobita Perlatus', 'sex' => 'male',
                'age_description' => '2 tahun', 'birth_date' => '2024-06-12',
                'description' => 'Kerang kelomang darat stroberi aktif yang suka berganti cangkang dan memanjat kayu.',
                'health_condition' => 'Sehat', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Kerang Kelomang Darat Aktif Butuh Crabitat Lembap',
                'story' => 'Pemilik pindah rumah dan menyerahkan kelomang beserta cangkang cadangannya.',
                'adoption_reason' => 'Pindah rumah', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Menyediakan substrat pasir-cocopeat lembap dalam, dua wadah air tawar & air asin laut khusus, serta cangkang cadangan.',
                'province' => 'Sulawesi Utara', 'city' => 'Manado', 'district' => 'Wenang',
            ],
            [
                'type' => 'Tarantula', 'name' => 'Velvet', 'breed' => 'Brachypelma Hamorii', 'sex' => 'female',
                'age_description' => '3 tahun', 'birth_date' => '2023-08-25',
                'description' => 'Velvet tarantula Mexican Redknee yang kalem, warna oranye-hitam kontras, dan jarang menendang bulu.',
                'health_condition' => 'Sehat, pasca molting sempurna', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Velvet Tarantula Mexican Redknee Kalem Khusus Dewasa',
                'story' => 'Pemilik memiliki balita di rumah sehingga merasa lebih aman menyerahkan ke penghobi dewasa.',
                'adoption_reason' => 'Keamanan anak kecil di rumah', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Adopter wajib berusia minimal 21 tahun, berpengalaman araknida, serta kandang terkunci rapat jauh dari jangkauan anak.',
                'province' => 'Jawa Tengah', 'city' => 'Semarang', 'district' => 'Candisari',
            ],
            [
                'type' => 'Udang Hias', 'name' => 'Ruby', 'breed' => 'Red Cherry Shrimp', 'sex' => 'female',
                'age_description' => '4 bulan', 'birth_date' => '2026-07-15',
                'description' => 'Ruby koloni kecil udang hias merah cerah yang membantu membersihkan lumut halus di tanaman air.',
                'health_condition' => 'Sehat dan aktif merumput', 'vaccination_status' => 'unknown', 'sterilization_status' => 'not_sterilized',
                'title' => 'Ruby Udang Hias Red Cherry untuk Tank Tanaman Air',
                'story' => 'Koloni aquascape berkembang sehat dan sebagian siap dipindahkan ke tank baru.',
                'adoption_reason' => 'Kelebihan populasi aquascape', 'urgency_level' => 'normal',
                'adoption_requirements' => 'Akuarium bebas ikan predator udang, sudah cycling minimal 3 minggu, dan bebas kandungan tembaga.',
                'province' => 'Kalimantan Timur', 'city' => 'Balikpapan', 'district' => 'Balikpapan Selatan',
            ],
        ];
    }
}
