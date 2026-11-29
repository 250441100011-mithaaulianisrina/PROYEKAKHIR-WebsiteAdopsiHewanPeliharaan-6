<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\AdoptionHandover;
use App\Models\AdoptionStatusHistory;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalPhoto;
use App\Models\AnimalType;
use App\Models\AnimalTypeRequest;
use App\Models\AnnouncementReview;
use App\Models\ApplicationDocument;
use App\Models\User;
use App\Notifications\AdoptionApplicationNotification;
use App\Notifications\AdoptionHandoverNotification;
use App\Notifications\AnnouncementStatusNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Seeder data demonstrasi terintegrasi untuk dashboard Member, Petugas, dan Super Admin.
 *
 * Idempotent: aman dijalankan berulang kali tanpa menduplikasi data atau notifikasi,
 * dan tidak menimpa akun Member atau 80 hewan & foto yang sudah ada.
 */
class DemoDashboardSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::role('Super Admin')->first();
        $petugas = User::role('Petugas')->first();
        $members = User::role('Member')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        if (! $superAdmin || ! $petugas || $members->count() < 10) {
            $this->command->warn('Akun Super Admin, Petugas, atau Member belum mencukupi.');
            return;
        }

        // 1. Pastikan dokumen contoh lokal tersedia untuk ApplicationDocument
        $demoDocPath = $this->ensureDemoDocumentExists();

        // 2. Tambah 7 hewan & pengumuman demonstrasi (4 pending, 3 revision_requested)
        $this->seedExtraReviewAnnouncements($members, $petugas);

        // 3. Tambah riwayat AnnouncementReview & notifikasi untuk sampel pengumuman approved
        $this->seedApprovedAnnouncementReviews($petugas, $superAdmin);

        // 4. Tambah 20 Permohonan Adopsi (pending:5, in_review:5, approved:7, revision_requested:3)
        //    beserta ApplicationDocument, AdoptionStatusHistory, dan notifikasi terkait
        $approvedApps = $this->seedAdoptionApplications($members, $petugas, $superAdmin, $demoDocPath);

        // 5. Tambah Serah Terima Adopsi (4 Menunggu Konfirmasi, 3 Selesai Resmi)
        $this->seedAdoptionHandovers($approvedApps, $petugas, $superAdmin);

        // 6. Tambah 5 Usulan Jenis Satwa (status pending) + notifikasi Petugas & Super Admin
        $this->seedAnimalTypeRequests($members, $petugas, $superAdmin);

        // 7. Tambah notifikasi untuk pengumuman pending (Kecap + 4 pengumuman baru) ke Petugas & Super Admin
        $this->seedPendingAnnouncementStaffNotifications($petugas, $superAdmin);

        $this->command->info('DemoDashboardSeeder selesai dijalankan secara idempotent.');
    }

    private function ensureDemoDocumentExists(): string
    {
        $relPath = 'applications/demo/dokumen-persyaratan-adopsi.pdf';
        if (! Storage::disk('public')->exists($relPath)) {
            $pdfContent = "%PDF-1.4\n1 0 obj<< /Type /Catalog /Pages 2 0 R >>endobj\n"
                . "2 0 obj<< /Type /Pages /Kids [3 0 R] /Count 1 >>endobj\n"
                . "3 0 obj<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>endobj\n"
                . "4 0 obj<< /Length 74 >>stream\nBT /F1 14 Tf 50 760 Td (Dokumen Persyaratan Adopsi - AnimalFriends Demo) Tj ET\nendstream\nendobj\n"
                . "5 0 obj<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>endobj\n"
                . "xref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000241 00000 n \n0000000365 00000 n \n"
                . "trailer<< /Size 6 /Root 1 0 R >>\nstartxref\n435\n%%EOF\n";
            Storage::disk('public')->put($relPath, $pdfContent);
        }
        return $relPath;
    }

    private function seedExtraReviewAnnouncements($members, User $petugas): void
    {
        $specs = [
            // 4 pending + unpublished
            [
                'key' => '81-boba', 'type' => 'Kelinci', 'name' => 'Boba', 'breed' => 'Holland Lop',
                'sex' => 'female', 'age' => '11 bulan', 'urgency' => 'normal', 'member_idx' => 0,
                'review_status' => 'pending', 'pub_status' => 'unpublished', 'days_ago' => 1,
                'title' => 'Boba Kelinci Holland Lop Cokelat Siap Cari Keluarga Baru',
                'desc' => 'Boba kelinci betina yang jinak, suka makan timothy hay, dan sudah terbiasa litter box.',
                'health' => 'Sehat, gigi dan telinga bersih', 'reason' => 'Pemilik pindah ke apartemen',
                'req' => 'Kandang luas beralas rata dan pakan hay harian.', 'prov' => 'Jawa Timur', 'city' => 'Surabaya',
            ],
            [
                'key' => '82-zuzu', 'type' => 'Kucing', 'name' => 'Zuzu', 'breed' => 'Siamese',
                'sex' => 'male', 'age' => '1 tahun 6 bulan', 'urgency' => 'urgent', 'member_idx' => 1,
                'review_status' => 'pending', 'pub_status' => 'unpublished', 'days_ago' => 2,
                'title' => 'Zuzu Kucing Siamese Bermata Biru Mencari Rumah Indoor',
                'desc' => 'Zuzu kucing Siamese aktif, vokal, dan sangat senang menemani pemilik di dalam rumah.',
                'health' => 'Sehat, vaksin F3 lengkap', 'reason' => 'Tugas dinas luar pulau jangka panjang',
                'req' => 'Wajib full indoor dan rutin update kondisi 1 bulan sekali.', 'prov' => 'DKI Jakarta', 'city' => 'Jakarta Selatan',
            ],
            [
                'key' => '83-chiko', 'type' => 'Lovebird', 'name' => 'Chiko', 'breed' => 'Fischer Lovebird',
                'sex' => 'male', 'age' => '1 tahun', 'urgency' => 'normal', 'member_idx' => 2,
                'review_status' => 'pending', 'pub_status' => 'unpublished', 'days_ago' => 2,
                'title' => 'Chiko Lovebird Fischer Hijau Lincah Butuh Sangkar Baru',
                'desc' => 'Chiko rajin berkicau setiap pagi dan terbiasa makan milet serta jagung muda.',
                'health' => 'Sehat, bulu cerah dan sayap aktif', 'reason' => 'Mengurangi jumlah burung di rumah',
                'req' => 'Sangkar bersih ukuran memadai dan dijemur pagi secara rutin.', 'prov' => 'Jawa Barat', 'city' => 'Bandung',
            ],
            [
                'key' => '84-momo', 'type' => 'Hamster', 'name' => 'Momo', 'breed' => 'Campbell Dwarf',
                'sex' => 'female', 'age' => '5 bulan', 'urgency' => 'normal', 'member_idx' => 3,
                'review_status' => 'pending', 'pub_status' => 'unpublished', 'days_ago' => 3,
                'title' => 'Momo Hamster Campbell Mini Jinak untuk Pemelihara Telaten',
                'desc' => 'Momo hamster mini yang tenang, tidak menggigit, dan aktif di roda lari malam hari.',
                'health' => 'Sehat, bulu bersih', 'reason' => 'Pemilik melanjutkan kuliah di luar kota',
                'req' => 'Satu kandang satu hamster (soliter) dan alas bebas debu.', 'prov' => 'DI Yogyakarta', 'city' => 'Yogyakarta',
            ],
            // 3 revision_requested + unpublished
            [
                'key' => '85-tyson', 'type' => 'Anjing', 'name' => 'Tyson', 'breed' => 'Pug',
                'sex' => 'male', 'age' => '2 tahun 3 bulan', 'urgency' => 'urgent', 'member_idx' => 4,
                'review_status' => 'revision_requested', 'pub_status' => 'unpublished', 'days_ago' => 4,
                'title' => 'Tyson Anjing Pug Ramah dan Kalem Mencari Keluarga Penyayang',
                'desc' => 'Tyson adalah Pug yang ramah terhadap anak-anak dan terbiasa tidur di dalam ruangan.',
                'health' => 'Sehat, rutin kontrol lipatan wajah', 'reason' => 'Anggota keluarga memiliki alergi bulu',
                'req' => 'Wajib ruangan sejuk/ber-AC dan tidak ditempatkan di luar rumah.', 'prov' => 'Banten', 'city' => 'Tangerang Selatan',
                'review_note' => 'Mohon lengkapi detail riwayat vaksin tahunan terakhir dan jelaskan kebiasaan makan Tyson.',
            ],
            [
                'key' => '86-jade', 'type' => 'Iguana', 'name' => 'Jade', 'breed' => 'Green Iguana',
                'sex' => 'male', 'age' => '1 tahun 8 bulan', 'urgency' => 'normal', 'member_idx' => 5,
                'review_status' => 'revision_requested', 'pub_status' => 'unpublished', 'days_ago' => 6,
                'title' => 'Jade Green Iguana Jinak Butuh Terarium Luas & Sinar UVB',
                'desc' => 'Jade terbiasa makan sawi, kangkung, dan labu serta jinak saat ditangani perlahan.',
                'health' => 'Sehat, ekor utuh', 'reason' => 'Renovasi ruang peliharaan di rumah',
                'req' => 'Wajib punya terarium tinggi dengan lampu UVA/UVB memadai.', 'prov' => 'Jawa Tengah', 'city' => 'Semarang',
                'review_note' => 'Mohon tambahkan informasi ukuran terarium minimal yang disyaratkan bagi calon adopter.',
            ],
            [
                'key' => '87-pearl', 'type' => 'Ikan Cupang', 'name' => 'Pearl', 'breed' => 'Platinum White Betta',
                'sex' => 'male', 'age' => '7 bulan', 'urgency' => 'normal', 'member_idx' => 6,
                'review_status' => 'revision_requested', 'pub_status' => 'unpublished', 'days_ago' => 8,
                'title' => 'Pearl Ikan Cupang Putih Elegan Siap Pindah Akuarium',
                'desc' => 'Pearl memiliki sirip putih bersih mengembang rapi dan sangat aktif.',
                'health' => 'Sehat, bebas fin rot', 'reason' => 'Pindah kos yang membatasi akuarium',
                'req' => 'Akuarium minimal 10 liter dan tidak digabung dengan cupang jantan lain.', 'prov' => 'Jawa Timur', 'city' => 'Malang',
                'review_note' => 'Harap cantumkan metode serah terima atau pengantaran ikan yang aman di sekitar Malang.',
            ],
        ];

        foreach ($specs as $s) {
            $type = AnimalType::where('name', $s['type'])->first();
            if (! $type) {
                continue;
            }

            $owner = $members[$s['member_idx'] % $members->count()];
            $createdAt = Carbon::now('Asia/Jakarta')->subDays($s['days_ago']);

            $animal = Animal::withTrashed()->firstOrNew([
                'animal_type_id' => $type->id,
                'name' => $s['name'],
            ]);
            if ($animal->trashed()) {
                $animal->restore();
            }
            if (! $animal->exists) {
                $animal->user_id = $owner->id;
            }
            $animal->fill([
                'breed' => $s['breed'],
                'sex' => $s['sex'],
                'age_description' => $s['age'],
                'description' => $s['desc'],
                'health_condition' => $s['health'],
                'vaccination_status' => in_array($s['type'], ['Kucing', 'Anjing']) ? 'complete' : 'unknown',
                'sterilization_status' => 'not_sterilized',
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
            $animal->save();

            // Pasang foto lokal dari animals/seeded/{key}/photo-*.jpg
            $localDir = storage_path('app/public/animals/seeded/' . $s['key']);
            $files = is_dir($localDir) ? (glob($localDir . '/photo-*.jpg') ?: []) : [];
            sort($files);
            foreach ($files as $idx => $file) {
                AnimalPhoto::updateOrCreate(
                    ['animal_id' => $animal->id, 'sort_order' => $idx],
                    [
                        'photo_path' => 'animals/seeded/' . $s['key'] . '/' . basename($file),
                        'is_primary' => $idx === 0,
                        'caption' => "Foto {$animal->name} " . ($idx + 1),
                    ]
                );
            }

            $ann = AdoptionAnnouncement::withTrashed()->firstOrNew(['animal_id' => $animal->id]);
            if ($ann->trashed()) {
                $ann->restore();
            }
            $ann->fill([
                'title' => $s['title'],
                'slug' => Str::slug($s['title']) . '-' . $animal->id,
                'story' => $s['desc'] . ' Saat ini sedang menunggu proses verifikasi tim AnimalFriends.',
                'adoption_reason' => $s['reason'],
                'adoption_requirements' => $s['req'],
                'urgency_level' => $s['urgency'],
                'province' => $s['prov'],
                'city' => $s['city'],
                'review_status' => $s['review_status'],
                'publication_status' => $s['pub_status'],
                'published_at' => null,
                'expires_at' => null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
            $ann->save();

            if ($s['review_status'] === 'revision_requested') {
                AnnouncementReview::updateOrCreate(
                    [
                        'adoption_announcement_id' => $ann->id,
                        'decision' => 'revision_requested',
                    ],
                    [
                        'reviewer_id' => $petugas->id,
                        'notes' => $s['review_note'],
                        'created_at' => $createdAt->copy()->addHours(6),
                        'updated_at' => $createdAt->copy()->addHours(6),
                    ]
                );

                $this->notifyOnce(
                    $owner,
                    'demo_ann_rev_' . $ann->id,
                    new AnnouncementStatusNotification($ann, 'revision_requested', $s['review_note']),
                    $createdAt->copy()->addHours(6)
                );
            }
        }

        // Pastikan Sunny yang sudah revision_requested juga punya catatan AnnouncementReview & notifikasi
        $sunny = AdoptionAnnouncement::where('review_status', 'revision_requested')
            ->whereHas('animal', fn ($q) => $q->where('name', 'Sunny'))
            ->first();
        if ($sunny) {
            $note = 'Mohon unggah foto sangkar terbaru dan lengkapi keterangan pakan harian Sunny.';
            AnnouncementReview::updateOrCreate(
                ['adoption_announcement_id' => $sunny->id, 'decision' => 'revision_requested'],
                ['reviewer_id' => $petugas->id, 'notes' => $note]
            );
            $this->notifyOnce(
                $sunny->animal->user,
                'demo_ann_rev_' . $sunny->id,
                new AnnouncementStatusNotification($sunny, 'revision_requested', $note),
                now()->subDays(2)
            );
        }
    }

    private function seedApprovedAnnouncementReviews(User $petugas, User $superAdmin): void
    {
        $approvedAnns = AdoptionAnnouncement::with('animal.user')
            ->where('review_status', 'approved')
            ->orderBy('id')
            ->take(15)
            ->get();

        foreach ($approvedAnns as $idx => $ann) {
            $reviewer = $idx % 3 === 0 ? $superAdmin : $petugas;
            $reviewedAt = Carbon::now('Asia/Jakarta')->subDays(3 + ($idx * 4));

            AnnouncementReview::updateOrCreate(
                [
                    'adoption_announcement_id' => $ann->id,
                    'decision' => 'approved',
                ],
                [
                    'reviewer_id' => $reviewer->id,
                    'notes' => 'Data hewan, galeri foto, dan syarat adopter lengkap serta memenuhi standar AnimalFriends.',
                    'created_at' => $reviewedAt,
                    'updated_at' => $reviewedAt,
                ]
            );

            $this->notifyOnce(
                $ann->animal->user,
                'demo_ann_app_' . $ann->id,
                new AnnouncementStatusNotification($ann, 'approved'),
                $reviewedAt
            );

            $this->recordLogOnce(
                $reviewer,
                'announcement_approved',
                "Menyetujui dan menerbitkan pengumuman adopsi '{$ann->title}'",
                $ann,
                $reviewedAt
            );
        }
    }

    private function seedAdoptionApplications($members, User $petugas, User $superAdmin, string $demoDocPath): array
    {
        // Ambil 3 pengumuman yang sudah adopted (Kiko, Geko, Dumpling) untuk 3 handover Selesai Resmi
        $adoptedAnns = AdoptionAnnouncement::with('animal.user')
            ->where('publication_status', 'adopted')
            ->orderBy('id')
            ->get();

        // Ambil pengumuman published yang bervariasi untuk aplikasi pending, in_review, revision_requested, dan approved (waiting handover)
        $publishedAnns = AdoptionAnnouncement::with('animal.user')
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->orderBy('id')
            ->get();

        $appSpecs = [];

        // 3 aplikasi APPROVED pada pengumuman adopted (menghasilkan 3 Serah Terima Selesai Resmi across 3 months)
        $completedMonthsAgo = [0, 1, 2];
        foreach ($adoptedAnns->take(3) as $idx => $ann) {
            $appSpecs[] = [
                'key' => 'completed_' . $ann->id,
                'announcement' => $ann,
                'status' => 'approved',
                'months_ago' => $completedMonthsAgo[$idx] ?? $idx,
                'days_offset' => 5 + ($idx * 3),
                'reason' => 'Saya memiliki pengalaman memelihara jenis satwa ini dan siap memberikan perawatan terbaik serta lingkungan yang aman.',
                'experience' => 'Berpengalaman lebih dari 3 tahun merawat hewan peliharaan serupa dengan kontrol rutin dokter hewan.',
                'living' => 'Rumah permanen dengan halaman berpagar aman dan area indoor bersih berventilasi baik.',
                'care' => 'Memberikan pakan berkualitas sesuai kebutuhan spesies, menjaga kebersihan kandang/area bermain, dan rutin vaksin/cek kesehatan.',
                'review_notes' => 'Profil calon adopter sangat sesuai, dokumen terverifikasi, dan komitmen perawatan jelas.',
            ];
        }

        // 4 aplikasi APPROVED pada pengumuman published (untuk 4 Serah Terima Menunggu Konfirmasi)
        foreach ($publishedAnns->slice(0, 4)->values() as $idx => $ann) {
            $appSpecs[] = [
                'key' => 'approved_pub_' . $ann->id,
                'announcement' => $ann,
                'status' => 'approved',
                'months_ago' => 0,
                'days_offset' => 2 + $idx,
                'reason' => 'Keluarga kami siap menyambut anggota baru dan berkomitmen penuh merawat seumur hidup.',
                'experience' => 'Pernah memelihara hewan serupa selama 2 tahun dan memahami kebutuhan nutrisi serta kebersihannya.',
                'living' => 'Rumah keluarga yang tenang, bebas asap rokok, dan aman bagi hewan peliharaan.',
                'care' => 'Menyediakan area khusus yang nyaman, jadwal makan teratur, serta pemeriksaan kesehatan berkala.',
                'review_notes' => 'Permohonan disetujui. Silakan lanjutkan ke tahap konfirmasi serah terima antara pemilik dan adopter.',
            ];
        }

        // 5 aplikasi IN_REVIEW (Sedang Ditinjau) — termasuk beberapa ke pengumuman populer yang sama
        $inReviewTargets = [
            $publishedAnns->get(4),
            $publishedAnns->get(5),
            $publishedAnns->get(0), // multiple applicant on #1
            $publishedAnns->get(6),
            $publishedAnns->get(7),
        ];
        foreach ($inReviewTargets as $idx => $ann) {
            if (! $ann) {
                continue;
            }
            $appSpecs[] = [
                'key' => 'in_review_' . $idx . '_' . $ann->id,
                'announcement' => $ann,
                'status' => 'in_review',
                'months_ago' => $idx >= 3 ? 1 : 0,
                'days_offset' => 3 + $idx,
                'reason' => 'Ingin mengadopsi sahabat baru untuk menemani aktivitas di rumah dengan penuh kasih sayang.',
                'experience' => 'Sudah mempelajari panduan perawatan dan berkonsultasi dengan dokter hewan terdekat.',
                'living' => 'Hunian pribadi dengan ruang aman dan ventilasi sejuk.',
                'care' => 'Pakan harian terukur, kebersihan terjaga, dan bersedia memberikan update foto berkala.',
                'review_notes' => 'Sedang dalam tahap peninjauan kelayakan lingkungan tempat tinggal oleh Petugas.',
            ];
        }

        // 5 aplikasi PENDING (Diajukan)
        $pendingTargets = [
            $publishedAnns->get(8),
            $publishedAnns->get(9),
            $publishedAnns->get(1), // multiple applicant on #2
            $publishedAnns->get(10),
            $publishedAnns->get(11),
        ];
        foreach ($pendingTargets as $idx => $ann) {
            if (! $ann) {
                continue;
            }
            $appSpecs[] = [
                'key' => 'pending_' . $idx . '_' . $ann->id,
                'announcement' => $ann,
                'status' => 'pending',
                'months_ago' => 0,
                'days_offset' => $idx + 1,
                'reason' => 'Saya sangat tertarik mengadopsi dan siap memenuhi seluruh persyaratan yang ditetapkan pemilik.',
                'experience' => 'Memiliki pengalaman merawat hewan peliharaan keluarga sejak kecil.',
                'living' => 'Rumah berpagar aman dan seluruh anggota keluarga menyetujui rencana adopsi.',
                'care' => 'Menjaga pola makan, kebersihan, serta berkomitmen tidak memindahtangankan hewan.',
                'review_notes' => null,
            ];
        }

        // 3 aplikasi REVISION_REQUESTED (Perlu Revisi)
        $revTargets = [
            $publishedAnns->get(12),
            $publishedAnns->get(13),
            $publishedAnns->get(14),
        ];
        foreach ($revTargets as $idx => $ann) {
            if (! $ann) {
                continue;
            }
            $appSpecs[] = [
                'key' => 'rev_' . $idx . '_' . $ann->id,
                'announcement' => $ann,
                'status' => 'revision_requested',
                'months_ago' => 1,
                'days_offset' => 6 + $idx,
                'reason' => 'Ingin memberikan rumah baru yang aman dan nyaman bagi hewan kesayangan ini.',
                'experience' => 'Pemula yang sudah membaca panduan perawatan lengkap di AnimalFriends.',
                'living' => 'Rumah kontrakan yang mengizinkan hewan peliharaan.',
                'care' => 'Bersedia menyediakan perlengkapan lengkap sebelum serah terima.',
                'review_notes' => 'Mohon unggah foto area tempat tinggal atau surat izin tertulis pemilik hunian agar proses review dapat dilanjutkan.',
            ];
        }

        $approvedResults = [];
        $memberCount = $members->count();

        foreach ($appSpecs as $idx => $spec) {
            /** @var AdoptionAnnouncement $ann */
            $ann = $spec['announcement'];
            $ownerId = $ann->animal->user_id;

            // Pilih applicant yang bukan pemilik pengumuman dan tersebar ke banyak akun Member
            $applicant = null;
            for ($step = 0; $step < $memberCount; $step++) {
                $cand = $members[($idx + $step) % $memberCount];
                if ($cand->id !== $ownerId) {
                    $already = AdoptionApplication::where('adoption_announcement_id', $ann->id)
                        ->where('applicant_id', $cand->id)
                        ->exists();
                    if (! $already || AdoptionApplication::where('adoption_announcement_id', $ann->id)->where('applicant_id', $cand->id)->where('reason', $spec['reason'])->exists()) {
                        $applicant = $cand;
                        break;
                    }
                }
            }
            if (! $applicant) {
                continue;
            }

            $submittedAt = Carbon::now('Asia/Jakarta')
                ->subMonths($spec['months_ago'])
                ->subDays($spec['days_offset']);
            $reviewedAt = $spec['status'] === 'pending'
                ? null
                : $submittedAt->copy()->addHours(18);
            $reviewer = $idx % 3 === 0 ? $superAdmin : $petugas;

            $app = AdoptionApplication::firstOrNew([
                'adoption_announcement_id' => $ann->id,
                'applicant_id' => $applicant->id,
            ]);

            $app->fill([
                'reason' => $spec['reason'],
                'experience' => $spec['experience'],
                'living_environment' => $spec['living'],
                'care_plan' => $spec['care'],
                'status' => $spec['status'],
                'review_notes' => $spec['review_notes'],
                'submitted_at' => $submittedAt,
                'reviewed_at' => $reviewedAt,
                'created_at' => $submittedAt,
                'updated_at' => $reviewedAt ?? $submittedAt,
            ]);
            $app->save();

            // Dokumen persyaratan (KTP + Bukti Lingkungan)
            ApplicationDocument::updateOrCreate(
                ['adoption_application_id' => $app->id, 'document_type' => 'ktp'],
                [
                    'file_path' => $demoDocPath,
                    'original_name' => 'KTP-' . Str::slug($applicant->name) . '.pdf',
                    'file_size' => 1024,
                    'mime_type' => 'application/pdf',
                    'notes' => 'Dokumen identitas calon adopter',
                ]
            );
            ApplicationDocument::updateOrCreate(
                ['adoption_application_id' => $app->id, 'document_type' => 'home_photo'],
                [
                    'file_path' => $demoDocPath,
                    'original_name' => 'Bukti-Lingkungan-' . Str::slug($applicant->name) . '.pdf',
                    'file_size' => 1024,
                    'mime_type' => 'application/pdf',
                    'notes' => 'Lampiran kesiapan lingkungan tempat tinggal',
                ]
            );

            // Riwayat status
            AdoptionStatusHistory::updateOrCreate(
                [
                    'adoption_application_id' => $app->id,
                    'new_status' => 'pending',
                ],
                [
                    'changed_by' => $applicant->id,
                    'old_status' => null,
                    'notes' => 'Permohonan adopsi diajukan oleh calon adopter.',
                    'created_at' => $submittedAt,
                    'updated_at' => $submittedAt,
                ]
            );

            if (in_array($spec['status'], ['in_review', 'approved', 'revision_requested'], true)) {
                AdoptionStatusHistory::updateOrCreate(
                    [
                        'adoption_application_id' => $app->id,
                        'new_status' => 'in_review',
                    ],
                    [
                        'changed_by' => $reviewer->id,
                        'old_status' => 'pending',
                        'notes' => 'Permohonan mulai ditinjau oleh tim AnimalFriends.',
                        'created_at' => $submittedAt->copy()->addHours(6),
                        'updated_at' => $submittedAt->copy()->addHours(6),
                    ]
                );
            }

            if (in_array($spec['status'], ['approved', 'revision_requested'], true)) {
                AdoptionStatusHistory::updateOrCreate(
                    [
                        'adoption_application_id' => $app->id,
                        'new_status' => $spec['status'],
                    ],
                    [
                        'changed_by' => $reviewer->id,
                        'old_status' => 'in_review',
                        'notes' => $spec['review_notes'],
                        'created_at' => $reviewedAt,
                        'updated_at' => $reviewedAt,
                    ]
                );
            }

            // Notifikasi ke pemilik hewan (permohonan baru) & ke Petugas/Super Admin bila pending
            $this->notifyOnce(
                $ann->animal->user,
                'demo_app_owner_' . $app->id,
                new AdoptionApplicationNotification($app, 'new_application'),
                $submittedAt
            );

            if ($spec['status'] === 'pending') {
                foreach ([$petugas, $superAdmin] as $staff) {
                    $this->notifyCustomOnce(
                        $staff,
                        'demo_app_staff_' . $app->id . '_' . $staff->id,
                        [
                            'type' => 'adoption_application',
                            'application_id' => $app->id,
                            'announcement_id' => $ann->id,
                            'title' => 'Permohonan Adopsi Baru Menunggu Review',
                            'message' => "{$applicant->name} mengajukan permohonan adopsi untuk {$ann->animal->name} ({$ann->title}).",
                        ],
                        $submittedAt
                    );
                }
            } else {
                // Notifikasi pembaruan status ke pemohon
                $this->notifyOnce(
                    $applicant,
                    'demo_app_status_' . $app->id . '_' . $spec['status'],
                    new AdoptionApplicationNotification($app, 'status_updated'),
                    $reviewedAt ?? $submittedAt
                );

                $this->recordLogOnce(
                    $reviewer,
                    'application_' . $spec['status'],
                    "Memperbarui status permohonan #{$app->id} ({$applicant->name} -> {$ann->animal->name}) menjadi {$spec['status']}",
                    $app,
                    $reviewedAt ?? $submittedAt
                );
            }

            if ($spec['status'] === 'approved') {
                $approvedResults[] = [
                    'application' => $app,
                    'is_adopted' => $ann->publication_status === 'adopted',
                    'completed_at' => $submittedAt->copy()->addDays(2),
                ];
            }
        }

        return $approvedResults;
    }

    private function seedAdoptionHandovers(array $approvedItems, User $petugas, User $superAdmin): void
    {
        $waitingIdx = 0;

        foreach ($approvedItems as $item) {
            /** @var AdoptionApplication $app */
            $app = $item['application'];
            $owner = $app->announcement->animal->user;
            $adopter = $app->applicant;

            if ($item['is_adopted']) {
                $completedAt = $item['completed_at'];
                $ownerConfirmedAt = $completedAt->copy()->subHours(4);
                $adopterConfirmedAt = $completedAt;

                $handover = AdoptionHandover::updateOrCreate(
                    ['adoption_application_id' => $app->id],
                    [
                        'owner_confirmed_by' => $owner->id,
                        'adopter_confirmed_by' => $adopter->id,
                        'owner_confirmed_at' => $ownerConfirmedAt,
                        'adopter_confirmed_at' => $adopterConfirmedAt,
                        'status' => 'completed',
                        'owner_notes' => 'Hewan sudah diserahkan dalam kondisi sehat beserta buku/perlengkapan dasar.',
                        'adopter_notes' => 'Hewan telah diterima dengan baik dan selamat tiba di rumah baru.',
                        'staff_notes' => 'Serah terima terverifikasi selesai resmi oleh kedua belah pihak.',
                        'completed_at' => $completedAt,
                        'created_at' => $ownerConfirmedAt->copy()->subHours(12),
                        'updated_at' => $completedAt,
                    ]
                );

                $this->notifyOnce(
                    $owner,
                    'demo_ho_done_owner_' . $handover->id,
                    new AdoptionHandoverNotification($handover, 'completed'),
                    $completedAt
                );
                $this->notifyOnce(
                    $adopter,
                    'demo_ho_done_adopter_' . $handover->id,
                    new AdoptionHandoverNotification($handover, 'completed'),
                    $completedAt
                );
                $this->recordLogOnce(
                    $petugas,
                    'handover_completed',
                    "Serah terima adopsi #{$handover->id} untuk {$app->announcement->animal->name} selesai resmi.",
                    $handover,
                    $completedAt
                );
            } else {
                // 4 proses serah terima Menunggu Konfirmasi (2 waiting_confirmation, 2 partially_confirmed)
                $waitingIdx++;
                $baseTime = Carbon::now('Asia/Jakarta')->subDays($waitingIdx);

                if ($waitingIdx <= 2) {
                    $handover = AdoptionHandover::updateOrCreate(
                        ['adoption_application_id' => $app->id],
                        [
                            'owner_confirmed_by' => null,
                            'adopter_confirmed_by' => null,
                            'owner_confirmed_at' => null,
                            'adopter_confirmed_at' => null,
                            'status' => 'waiting_confirmation',
                            'staff_notes' => 'Menunggu jadwal & konfirmasi serah terima dari pemilik dan adopter.',
                            'completed_at' => null,
                            'created_at' => $baseTime,
                            'updated_at' => $baseTime,
                        ]
                    );

                    foreach ([$owner, $adopter] as $party) {
                        $this->notifyCustomOnce(
                            $party,
                            'demo_ho_wait_' . $handover->id . '_' . $party->id,
                            [
                                'type' => 'adoption_handover',
                                'handover_id' => $handover->id,
                                'application_id' => $app->id,
                                'status' => 'waiting_confirmation',
                                'message' => "Proses serah terima untuk {$app->announcement->animal->name} menunggu konfirmasi Anda.",
                            ],
                            $baseTime
                        );
                    }
                } elseif ($waitingIdx === 3) {
                    // Pemilik sudah konfirmasi, menunggu adopter
                    $handover = AdoptionHandover::updateOrCreate(
                        ['adoption_application_id' => $app->id],
                        [
                            'owner_confirmed_by' => $owner->id,
                            'adopter_confirmed_by' => null,
                            'owner_confirmed_at' => $baseTime,
                            'adopter_confirmed_at' => null,
                            'status' => 'partially_confirmed',
                            'owner_notes' => 'Hewan sudah diantarkan ke rumah adopter dalam kondisi sehat.',
                            'staff_notes' => 'Pemilik sudah konfirmasi, menunggu konfirmasi penerimaan dari adopter.',
                            'completed_at' => null,
                            'created_at' => $baseTime->copy()->subHours(6),
                            'updated_at' => $baseTime,
                        ]
                    );

                    $this->notifyOnce(
                        $adopter,
                        'demo_ho_part_owner_' . $handover->id,
                        new AdoptionHandoverNotification($handover, 'owner_confirmed'),
                        $baseTime
                    );
                } else {
                    // Adopter sudah konfirmasi, menunggu pemilik
                    $handover = AdoptionHandover::updateOrCreate(
                        ['adoption_application_id' => $app->id],
                        [
                            'owner_confirmed_by' => null,
                            'adopter_confirmed_by' => $adopter->id,
                            'owner_confirmed_at' => null,
                            'adopter_confirmed_at' => $baseTime,
                            'status' => 'partially_confirmed',
                            'adopter_notes' => 'Hewan sudah kami terima dengan baik dan langsung beradaptasi.',
                            'staff_notes' => 'Adopter sudah konfirmasi, menunggu konfirmasi akhir dari pemilik.',
                            'completed_at' => null,
                            'created_at' => $baseTime->copy()->subHours(6),
                            'updated_at' => $baseTime,
                        ]
                    );

                    $this->notifyOnce(
                        $owner,
                        'demo_ho_part_adopter_' . $handover->id,
                        new AdoptionHandoverNotification($handover, 'adopter_confirmed'),
                        $baseTime
                    );
                }

                // Notifikasi ke Petugas & Super Admin untuk pemantauan serah terima aktif
                foreach ([$petugas, $superAdmin] as $staff) {
                    $this->notifyCustomOnce(
                        $staff,
                        'demo_ho_staff_' . $handover->id . '_' . $staff->id,
                        [
                            'type' => 'adoption_handover',
                            'handover_id' => $handover->id,
                            'application_id' => $app->id,
                            'status' => $handover->status,
                            'message' => "Serah terima {$app->announcement->animal->name} berstatus menunggu konfirmasi lengkap.",
                        ],
                        $baseTime
                    );
                }
            }
        }
    }

    private function seedAnimalTypeRequests($members, User $petugas, User $superAdmin): void
    {
        $proposals = [
            [
                'category' => 'Mamalia',
                'requested_name' => 'Musang Pandan Jinak',
                'reason' => 'Banyak anggota komunitas yang memelihara musang pandan jinak dan ingin mencari adopter berpengalaman melalui AnimalFriends.',
                'member_idx' => 0,
                'days_ago' => 1,
            ],
            [
                'category' => 'Burung',
                'requested_name' => 'Sun Conure',
                'reason' => 'Burung paruh bengkok Sun Conure cukup populer di kalangan pecinta burung hias dan belum tersedia di daftar pilihan.',
                'member_idx' => 1,
                'days_ago' => 2,
            ],
            [
                'category' => 'Reptil',
                'requested_name' => 'Gargoyle Gecko',
                'reason' => 'Jenis gecko pemeliharaan populer selain Leopard dan Crested Gecko yang sering dicari penghobi terarium.',
                'member_idx' => 4,
                'days_ago' => 3,
            ],
            [
                'category' => 'Ikan',
                'requested_name' => 'Ikan Louhan',
                'reason' => 'Banyak penghobi akuarium air tawar yang perlu mencarikan rumah akuarium baru untuk Ikan Louhan.',
                'member_idx' => 7,
                'days_ago' => 4,
            ],
            [
                'category' => 'Invertebrata',
                'requested_name' => 'Kumbang Badak Hias',
                'reason' => 'Kolektor serangga hias membutuhkan kategori jenis satwa spesifik untuk rehoming kumbang peliharaan.',
                'member_idx' => 10,
                'days_ago' => 5,
            ],
        ];

        foreach ($proposals as $p) {
            $cat = AnimalCategory::where('name', $p['category'])->first();
            if (! $cat) {
                continue;
            }
            $requester = $members[$p['member_idx'] % $members->count()];
            $createdAt = Carbon::now('Asia/Jakarta')->subDays($p['days_ago']);

            $req = AnimalTypeRequest::updateOrCreate(
                [
                    'animal_category_id' => $cat->id,
                    'requested_name' => $p['requested_name'],
                ],
                [
                    'user_id' => $requester->id,
                    'reason' => $p['reason'],
                    'status' => 'pending',
                    'reviewer_id' => null,
                    'reviewer_notes' => null,
                    'reviewed_at' => null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]
            );

            foreach ([$petugas, $superAdmin] as $staff) {
                $this->notifyCustomOnce(
                    $staff,
                    'demo_type_req_' . $req->id . '_' . $staff->id,
                    [
                        'type' => 'animal_type_request',
                        'type_request_id' => $req->id,
                        'title' => 'Usulan Jenis Satwa Baru',
                        'message' => "{$requester->name} mengusulkan jenis satwa baru '{$req->requested_name}' pada kategori {$cat->name} (menunggu pemeriksaan).",
                    ],
                    $createdAt
                );
            }
        }
    }

    private function seedPendingAnnouncementStaffNotifications(User $petugas, User $superAdmin): void
    {
        $pendings = AdoptionAnnouncement::with('animal.user')
            ->where('review_status', 'pending')
            ->get();

        foreach ($pendings as $ann) {
            $ownerName = $ann->animal->user->name ?? 'Member';
            foreach ([$petugas, $superAdmin] as $staff) {
                $this->notifyCustomOnce(
                    $staff,
                    'demo_ann_pending_' . $ann->id . '_' . $staff->id,
                    [
                        'type' => 'announcement_status',
                        'announcement_id' => $ann->id,
                        'announcement_title' => $ann->title,
                        'status' => 'pending',
                        'message' => "Pengumuman baru '{$ann->title}' oleh {$ownerName} telah diajukan dan menunggu verifikasi.",
                    ],
                    $ann->created_at ?? now()
                );
            }
        }
    }

    private function notifyOnce(User $recipient, string $demoKey, $notificationInstance, Carbon $timestamp): void
    {
        $exists = DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $recipient->id)
            ->where('data->demo_seed_key', $demoKey)
            ->exists();

        if ($exists) {
            return;
        }

        $payload = $notificationInstance->toArray($recipient);
        $payload['demo_seed_key'] = $demoKey;

        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => get_class($notificationInstance),
            'notifiable_type' => User::class,
            'notifiable_id' => $recipient->id,
            'data' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'read_at' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }

    private function notifyCustomOnce(User $recipient, string $demoKey, array $payload, Carbon $timestamp): void
    {
        $exists = DB::table('notifications')
            ->where('notifiable_type', User::class)
            ->where('notifiable_id', $recipient->id)
            ->where('data->demo_seed_key', $demoKey)
            ->exists();

        if ($exists) {
            return;
        }

        $payload['demo_seed_key'] = $demoKey;

        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\DemoSystemNotification',
            'notifiable_type' => User::class,
            'notifiable_id' => $recipient->id,
            'data' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'read_at' => null,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }

    private function recordLogOnce(User $actor, string $action, string $description, $subject, Carbon $timestamp): void
    {
        $exists = ActivityLog::where('action', $action)
            ->where('subject_type', class_basename($subject))
            ->where('subject_id', $subject->getKey())
            ->exists();

        if ($exists) {
            return;
        }

        ActivityLog::create([
            'user_id' => $actor->id,
            'user_name' => $actor->name,
            'role' => $actor->getRoleNames()->first() ?? 'Petugas',
            'action' => $action,
            'subject_type' => class_basename($subject),
            'subject_id' => $subject->getKey(),
            'description' => $description,
            'properties' => ['demo_seeded' => true],
            'ip_address' => '127.0.0.1',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
    }
}
