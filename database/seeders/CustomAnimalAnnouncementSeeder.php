<?php

namespace Database\Seeders;

use App\Models\AdoptionAnnouncement;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalPhoto;
use App\Models\AnimalType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Seeder khusus untuk 2 data demonstrasi Pengumuman Adopsi dengan jenis hewan kustom (Lainnya).
 *
 * Aman dijalankan berulang kali (idempoten): hanya mengelola 2 data demonstrasi
 * berdasarkan slug uniknya tanpa mengubah atau menghapus data pengguna/pengumuman lain.
 */
class CustomAnimalAnnouncementSeeder extends Seeder
{
    public function run(): void
    {
        $nowWib = Carbon::now('Asia/Jakarta');

        $items = [
            [
                'key' => 'solana',
                'owner_email' => 'rizky.ramadhan@example.com',
                'category_name' => 'Burung',
                'custom_type' => 'Sun Conure',
                'animal' => [
                    'name' => 'Solana',
                    'sex' => 'female',
                    'birth_date' => $nowWib->copy()->subMonths(14)->toDateString(),
                    'age_description' => '1 tahun 2 bulan',
                    'description' => 'Solana adalah burung Sun Conure betina yang sangat ceria, jinak (hand-fed), dan sudah terbiasa berinteraksi dengan manusia sejak kecil. Bulunya berwarna kuning keemasan dan oranye cerah dengan gradasi hijau kebiruan di ujung sayap yang sehat dan mengilap. Ia senang bertengger di bahu, merespons panggilan namanya, dan menikmati waktu bermain di luar kandang pada pagi serta sore hari.',
                    'health_condition' => 'Sehat, aktif, nafsu makan sangat baik (pelet burung paruh bengkok, pepaya, apel, dan biji-bijian secukupnya). Bulu rapi tanpa rontok berlebihan, mata jernih, dan pernapasan bersih.',
                    'special_needs' => 'Membutuhkan stimulasi mainan kunyah kayu alami serta interaksi sosial minimal 1–2 jam per hari agar tidak stres.',
                    'vaccination_status' => 'unknown',
                    'sterilization_status' => 'unknown',
                ],
                'announcement' => [
                    'slug' => 'adopsi-solana-sun-conure-surabaya',
                    'title' => 'Solana — Sun Conure Jinak & Ceria Mencari Keluarga Baru di Surabaya',
                    'story' => 'Solana saya rawat sejak masih anakan (lolohan) di rumah. Ia sangat menyukai suasana pagi hari di dekat jendela yang teduh dan suka menirukan siulan lembut saat diajak mengobrol. Karena kesibukan pekerjaan luar kota yang semakin padat, saya ingin mencarikan adopter penyayang burung yang memiliki waktu cukup untuk menemani kesehariannya.',
                    'adoption_reason' => 'Pemilik sering berdinas ke luar kota sehingga intensitas interaksi harian untuk Solana berkurang.',
                    'adoption_requirements' => "1. Diutamakan berdomisili di Surabaya atau sekitarnya agar mudah memantau adaptasi.\n2. Sudah memiliki atau bersedia menyediakan kandang luas khusus burung paruh bengkok beserta tenggeran kayu alami.\n3. Bersedia memberikan pakan pelet berkualitas dan buah segar setiap hari.\n4. Komitmen tidak memperjualbelikan kembali Solana.",
                    'province' => 'Jawa Timur',
                    'city' => 'Surabaya',
                    'district' => 'Gubeng',
                    'days_until_deadline' => 25,
                ],
            ],
            [
                'key' => 'karamel',
                'owner_email' => 'dewi.anggraini@example.com',
                'category_name' => 'Reptil',
                'custom_type' => 'Crested Gecko',
                'animal' => [
                    'name' => 'Karamel',
                    'sex' => 'male',
                    'birth_date' => $nowWib->copy()->subMonths(18)->toDateString(),
                    'age_description' => '1 tahun 6 bulan',
                    'description' => 'Karamel adalah Crested Gecko jantan bermotif harlequin warna karamel-krem dengan jambul (crest) khas di atas mata dan sepanjang punggungnya. Ekornya masih utuh dan sehat. Karamel terbiasa ditangani dengan lembut (calm temperament) selama beberapa menit di malam hari saat ia mulai aktif, serta hidup nyaman di dalam terarium bioaktif bersuhu sejuk.',
                    'health_condition' => 'Sehat, berat badan ideal, proses ganti kulit (shedding) selalu tuntas sempurna, dan rutin mengonsumsi bubur buah khusus gecko (CGD) serta jangkrik kecil yang dilapisi kalsium.',
                    'special_needs' => 'Membutuhkan kelembapan terarium terjaga (60–80%) dengan penyemprotan air bersih pagi dan malam, serta suhu ruangan stabil 22–26°C tanpa paparan panas berlebih.',
                    'vaccination_status' => 'unknown',
                    'sterilization_status' => 'unknown',
                ],
                'announcement' => [
                    'slug' => 'adopsi-karamel-crested-gecko-sidoarjo',
                    'title' => 'Karamel — Crested Gecko Harlequin Sehat & Tenang di Sidoarjo',
                    'story' => 'Karamel sudah bersama saya selama lebih dari satu tahun dan terawat dengan baik di terarium tanaman hidup. Menjelang kepindahan keluarga ke luar pulau yang tidak memungkinkan membawa reptil eksotis dalam perjalanan udara, saya mencari adopter bertanggung jawab yang memahami perawatan Crested Gecko.',
                    'adoption_reason' => 'Pemilik akan pindah domisili ke luar pulau sehingga tidak memungkinkan membawa Karamel.',
                    'adoption_requirements' => "1. Memahami atau bersedia mempelajari perawatan dasar Crested Gecko (suhu, kelembapan, dan pakan CGD).\n2. Menyiapkan terarium vertikal berukuran minimal 30x30x45 cm dengan ventilasi baik dan tempat persembunyian.\n3. Bersedia mengirimkan kabar foto kondisi Karamel pada bulan pertama setelah adopsi.\n4. Khusus adopter yang serius merawat jangka panjang.",
                    'province' => 'Jawa Timur',
                    'city' => 'Sidoarjo',
                    'district' => 'Waru',
                    'days_until_deadline' => 18,
                ],
            ],
        ];

        foreach ($items as $item) {
            $owner = User::where('email', $item['owner_email'])->firstOrFail();

            $category = AnimalCategory::where('name', $item['category_name'])->firstOrFail();

            $otherType = AnimalType::where('animal_category_id', $category->id)
                ->where('name', 'Lainnya')
                ->firstOrFail();

            // Pastikan jenis kustom benar-benar belum ada di tabel animal_types kategori tersebut
            $existsAsStandardType = AnimalType::where('animal_category_id', $category->id)
                ->whereRaw('LOWER(TRIM(name)) = ?', [mb_strtolower($item['custom_type'])])
                ->exists();

            if ($existsAsStandardType) {
                $this->command?->warn("Jenis '{$item['custom_type']}' sudah tersedia di kategori {$category->name}; dilewati.");
                continue;
            }

            DB::transaction(function () use ($item, $owner, $otherType, $nowWib) {
                $existingAnnouncement = AdoptionAnnouncement::where('slug', $item['announcement']['slug'])->first();

                if ($existingAnnouncement) {
                    $animal = $existingAnnouncement->animal;
                    $animal->update(array_merge($item['animal'], [
                        'user_id' => $owner->id,
                        'animal_type_id' => $otherType->id,
                        'breed' => $item['custom_type'],
                    ]));
                } else {
                    $animal = Animal::create(array_merge($item['animal'], [
                        'user_id' => $owner->id,
                        'animal_type_id' => $otherType->id,
                        'breed' => $item['custom_type'],
                    ]));
                }

                $expiresAt = $nowWib->copy()->addDays($item['announcement']['days_until_deadline'])->endOfDay();

                $announcementData = [
                    'animal_id' => $animal->id,
                    'title' => $item['announcement']['title'],
                    'slug' => $item['announcement']['slug'],
                    'story' => $item['announcement']['story'],
                    'adoption_reason' => $item['announcement']['adoption_reason'],
                    'adoption_requirements' => $item['announcement']['adoption_requirements'],
                    'urgency_level' => AdoptionAnnouncement::calculateUrgencyStatus($expiresAt),
                    'province' => $item['announcement']['province'],
                    'city' => $item['announcement']['city'],
                    'district' => $item['announcement']['district'],
                    'review_status' => 'pending',
                    'publication_status' => 'unpublished',
                    'published_at' => null,
                    'expires_at' => $expiresAt,
                ];

                if ($existingAnnouncement) {
                    $existingAnnouncement->update($announcementData);
                } else {
                    AdoptionAnnouncement::create($announcementData);
                }

                $this->syncLocalPhotos($animal, $item['key']);
            });
        }

        $this->command?->info('CustomAnimalAnnouncementSeeder: 2 pengumuman jenis hewan kustom (pending & unpublished) siap.');
    }

    private function syncLocalPhotos(Animal $animal, string $key): void
    {
        $sourceDir = database_path("seeders/assets/custom-demo/{$key}");
        $files = File::exists($sourceDir)
            ? collect(File::files($sourceDir))
                ->filter(fn (\SplFileInfo $f) => in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true))
                ->sortBy(fn (\SplFileInfo $f) => $f->getFilename(), SORT_NATURAL)
                ->values()
            : collect();

        if ($files->isEmpty()) {
            return;
        }

        $animal->photos()->delete();

        foreach ($files as $index => $file) {
            $storagePath = "animals/custom-demo/{$key}/" . $file->getFilename();
            Storage::disk('public')->put($storagePath, File::get($file->getPathname()));

            AnimalPhoto::create([
                'animal_id' => $animal->id,
                'photo_path' => $storagePath,
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);
        }
    }
}
