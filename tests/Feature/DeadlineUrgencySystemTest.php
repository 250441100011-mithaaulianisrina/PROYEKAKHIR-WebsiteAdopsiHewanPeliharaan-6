<?php

namespace Tests\Feature;

use App\Models\AdoptionAnnouncement;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DeadlineUrgencySystemTest extends TestCase
{
    use RefreshDatabase;

    private const TZ = 'Asia/Jakarta';

    private User $superAdmin;
    private User $petugas;
    private User $owner;
    private User $otherMember;
    private AnimalType $type;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->superAdmin = User::factory()->create(['is_active' => true]);
        $this->superAdmin->assignRole('Super Admin');

        $this->petugas = User::factory()->create(['is_active' => true]);
        $this->petugas->assignRole('Petugas');

        $this->owner = User::factory()->create(['is_active' => true]);
        $this->owner->assignRole('Member');

        $this->otherMember = User::factory()->create(['is_active' => true]);
        $this->otherMember->assignRole('Member');

        $category = AnimalCategory::create(['name' => 'Mamalia', 'slug' => 'mamalia']);
        $this->type = AnimalType::create([
            'animal_category_id' => $category->id,
            'name' => 'Kucing',
            'slug' => 'kucing',
        ]);
    }

    private function makeAnnouncement(Carbon $deadlineWib, string $name = 'Mochi'): AdoptionAnnouncement
    {
        $animal = Animal::create([
            'user_id' => $this->owner->id,
            'animal_type_id' => $this->type->id,
            'name' => $name,
            'sex' => 'female',
            'age_description' => '1 Tahun',
            'description' => 'Sehat dan aktif',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'Sudah Vaksin',
            'sterilization_status' => 'Sudah Steril',
        ]);

        return AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => "Adopsi {$name}",
            'slug' => 'adopsi-' . strtolower($name) . '-' . uniqid(),
            'story' => 'Cerita hewan.',
            'adoption_reason' => 'Pindah rumah.',
            'adoption_requirements' => 'Penyayang hewan.',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'review_status' => 'approved',
            'publication_status' => 'published',
            'published_at' => now(),
            'expires_at' => $deadlineWib->copy()->timezone(config('app.timezone', 'UTC')),
        ]);
    }

    public function test_automatic_urgency_thresholds_and_remaining_days(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 29, 10, 0, 0, self::TZ));
        $nowWib = Carbon::now(self::TZ);

        // 1. > 21 hari => Normal
        $a22 = $this->makeAnnouncement($nowWib->copy()->addDays(22)->endOfDay(), 'A22');
        $this->assertSame('normal', $a22->computedUrgencyStatus());
        $this->assertSame('Normal', $a22->computedUrgencyLabel());
        $this->assertSame(22, $a22->remainingDaysClampedWib());

        // 2. 21 hari => Mendesak
        $a21 = $this->makeAnnouncement($nowWib->copy()->addDays(21)->endOfDay(), 'A21');
        $this->assertSame('urgent', $a21->computedUrgencyStatus());
        $this->assertSame('Mendesak', $a21->computedUrgencyLabel());
        $this->assertSame(21, $a21->remainingDaysClampedWib());

        // 3. 15 hari => Mendesak
        $a15 = $this->makeAnnouncement($nowWib->copy()->addDays(15)->endOfDay(), 'A15');
        $this->assertSame('urgent', $a15->computedUrgencyStatus());
        $this->assertSame(15, $a15->remainingDaysClampedWib());

        // 4. 14 hari => Sangat Mendesak
        $a14 = $this->makeAnnouncement($nowWib->copy()->addDays(14)->endOfDay(), 'A14');
        $this->assertSame('very_urgent', $a14->computedUrgencyStatus());
        $this->assertSame('Sangat Mendesak', $a14->computedUrgencyLabel());
        $this->assertSame(14, $a14->remainingDaysClampedWib());

        // 5. 7 hari => Sangat Mendesak
        $a7 = $this->makeAnnouncement($nowWib->copy()->addDays(7)->endOfDay(), 'A7');
        $this->assertSame('very_urgent', $a7->computedUrgencyStatus());
        $this->assertSame(7, $a7->remainingDaysClampedWib());

        // 6. Hari ini (H-0) => Sangat Mendesak, sisa 0 hari
        $a0 = $this->makeAnnouncement($nowWib->copy()->endOfDay(), 'A0');
        $this->assertSame('very_urgent', $a0->computedUrgencyStatus());
        $this->assertSame(0, $a0->remainingDaysClampedWib());

        // 7. Kemarin => Terlewati, sisa 0 hari (tidak negatif)
        $aExp = $this->makeAnnouncement($nowWib->copy()->subDay()->endOfDay(), 'AExp');
        $this->assertSame('expired', $aExp->computedUrgencyStatus());
        $this->assertSame('Terlewati', $aExp->computedUrgencyLabel());
        $this->assertSame(0, $aExp->remainingDaysClampedWib());

        Carbon::setTestNow();
    }

    public function test_member_form_does_not_allow_manual_urgency_selection(): void
    {
        Storage::fake('public');

        // Form create tidak menampilkan select urgency_level
        $this->actingAs($this->owner)
            ->get(route('member.animals.create'))
            ->assertOk()
            ->assertSee('Status Urgensi Otomatis')
            ->assertDontSee('name="urgency_level"', false);

        // Buat 3 foto GD dengan pola berbeda agar lolos perceptual hash AnimalPhotoValidator
        $photos = [];
        foreach ([[220, 40, 40], [40, 120, 220], [40, 180, 90]] as $i => $rgb) {
            $img = imagecreatetruecolor(240, 240);
            imagefilledrectangle($img, 0, 0, 240, 240, imagecolorallocate($img, $rgb[0], $rgb[1], $rgb[2]));
            $accent = imagecolorallocate($img, 255 - $rgb[0], 255 - $rgb[1], 255 - $rgb[2]);
            if ($i === 0) {
                imagefilledellipse($img, 60, 60, 100, 100, $accent);
            } elseif ($i === 1) {
                imagefilledrectangle($img, 120, 20, 220, 200, $accent);
            } else {
                imagefilledpolygon($img, [20, 220, 120, 20, 220, 220], $accent);
            }
            ob_start();
            imagejpeg($img);
            $bytes = ob_get_clean();
            imagedestroy($img);
            $photos[] = UploadedFile::fake()->createWithContent("pet{$i}.jpg", $bytes);
        }

        // Meskipun request mengirim urgency_level=very_urgent, sistem mengabaikannya dan menghitung dari deadline (+30 hari => normal)
        $this->actingAs($this->owner)
            ->post(route('member.animals.store'), [
                'animal_category_id' => $this->type->animal_category_id,
                'animal_type_id' => $this->type->id,
                'name' => 'Biscuit',
                'sex' => 'male',
                'age_description' => '2 Tahun',
                'description' => 'Kucing lucu dan sehat.',
                'health_condition' => 'Sehat',
                'vaccination_status' => 'complete',
                'sterilization_status' => 'sterilized',
                'photos' => $photos,
                'photo_consent' => '1',
                'title' => 'Adopsi Biscuit',
                'story' => 'Butuh keluarga baru.',
                'adoption_reason' => 'Pindah rumah.',
                'adoption_requirements' => 'Siap merawat.',
                'urgency_level' => 'very_urgent', // harus diabaikan!
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'expires_at' => now()->addDays(30)->format('Y-m-d'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $created = AdoptionAnnouncement::where('title', 'Adopsi Biscuit')->firstOrFail();
        $this->assertSame('normal', $created->urgency_level);
    }

    public function test_staff_can_update_deadline_recalculating_urgency_but_cannot_edit_urgency_manually(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 29, 10, 0, 0, self::TZ));
        $nowWib = Carbon::now(self::TZ);

        $announcement = $this->makeAnnouncement($nowWib->copy()->subDays(2)->endOfDay(), 'Oyen');
        $this->assertSame('expired', $announcement->computedUrgencyStatus());

        // Petugas & Super Admin tidak bisa mengubah urgensi manual
        $this->actingAs($this->petugas)->patch(route('announcement-reviews.update-urgency', $announcement), [
            'urgency_level' => 'normal',
            'reason' => 'Tes ubah manual',
        ])->assertForbidden();

        $this->actingAs($this->superAdmin)->patch(route('announcement-reviews.update-urgency', $announcement), [
            'urgency_level' => 'normal',
            'reason' => 'Tes ubah manual',
        ])->assertForbidden();

        // Petugas memperpanjang deadline menjadi +30 hari => otomatis berubah dari Terlewati -> Normal
        $this->actingAs($this->petugas)->patch(route('announcement-reviews.update-deadline', $announcement), [
            'expires_at' => $nowWib->copy()->addDays(30)->format('Y-m-d'),
            'owner_approved' => '1',
            'reason' => 'Pemilik mengonfirmasi hewan masih tersedia dan minta perpanjangan.',
        ])->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('normal', $announcement->computedUrgencyStatus());
        $this->assertSame('normal', $announcement->urgency_level);

        // Super Admin mengubah deadline ke +18 hari => otomatis berubah menjadi Mendesak
        $this->actingAs($this->superAdmin)->patch(route('announcement-reviews.update-deadline', $announcement), [
            'expires_at' => $nowWib->copy()->addDays(18)->format('Y-m-d'),
            'owner_approved' => '1',
            'reason' => 'Penyesuaian jadwal pemilik.',
        ])->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('urgent', $announcement->computedUrgencyStatus());

        Carbon::setTestNow();
    }

    public function test_public_catalog_and_detail_show_terlewati_warning_to_guests_and_members(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 29, 10, 0, 0, self::TZ));
        $nowWib = Carbon::now(self::TZ);

        $expired = $this->makeAnnouncement($nowWib->copy()->subDays(2)->endOfDay(), 'KikoExpired');

        // Guest melihat kartu katalog dengan label Terlewati & pesan ringkas
        $this->get(route('public.announcements.index'))
            ->assertOk()
            ->assertSee('KikoExpired')
            ->assertSee('Terlewati')
            ->assertSee('Deadline telah terlewati. Menunggu konfirmasi pemilik mengenai ketersediaan hewan.');

        // Member melihat detail dengan peringatan lengkap & sisa 0 hari
        $this->actingAs($this->otherMember)
            ->get(route('public.announcements.show', $expired->slug))
            ->assertOk()
            ->assertSee('Terlewati')
            ->assertSee('Sisa 0 hari')
            ->assertSee('Pengumuman adopsi ini telah melewati batas waktu yang ditentukan.');

        Carbon::setTestNow();
    }

    public function test_expired_notification_sent_once_to_all_three_roles_and_resends_if_extended_and_expired_again(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 11, 29, 10, 0, 0, self::TZ));
        $nowWib = Carbon::now(self::TZ);

        $expired = $this->makeAnnouncement($nowWib->copy()->subDay()->endOfDay(), 'LuluExpired');

        Artisan::call('animals:send-h5-reminders');

        // Ketiga role wajib menerima notifikasi Terlewati
        $this->assertSame(1, $this->owner->notifications()->where('data->is_expired', true)->count());
        $this->assertSame(1, $this->petugas->notifications()->where('data->is_expired', true)->count());
        $this->assertSame(1, $this->superAdmin->notifications()->where('data->is_expired', true)->count());

        // Jalankan ulang => tidak ada duplikasi
        Artisan::call('animals:send-h5-reminders');
        $this->assertSame(1, $this->owner->notifications()->where('data->is_expired', true)->count());
        $this->assertSame(1, $this->petugas->notifications()->where('data->is_expired', true)->count());
        $this->assertSame(1, $this->superAdmin->notifications()->where('data->is_expired', true)->count());

        // Perpanjang deadline ke besok, lalu lewati lagi => notifikasi Terlewati dikirim ulang untuk periode deadline baru
        $this->actingAs($this->petugas)->patch(route('announcement-reviews.update-deadline', $expired), [
            'expires_at' => $nowWib->copy()->addDay()->format('Y-m-d'),
            'owner_approved' => '1',
            'reason' => 'Perpanjangan 1 hari.',
        ]);

        Carbon::setTestNow($nowWib->copy()->addDays(2)->setTime(10, 0));
        Artisan::call('animals:send-h5-reminders');

        $this->assertSame(2, $this->owner->notifications()->where('data->is_expired', true)->count());
        $this->assertSame(2, $this->petugas->notifications()->where('data->is_expired', true)->count());
        $this->assertSame(2, $this->superAdmin->notifications()->where('data->is_expired', true)->count());

        Carbon::setTestNow();
    }
}
