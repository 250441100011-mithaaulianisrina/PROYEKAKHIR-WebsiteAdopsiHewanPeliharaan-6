<?php

namespace Tests\Feature;

use App\Models\AdoptionAnnouncement;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalPhoto;
use App\Models\AnimalType;
use App\Models\User;
use App\Notifications\AnnouncementStatusNotification;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnnouncementRevisionPhotoFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $petugas;
    private User $member;
    private AnimalCategory $category;
    private AnimalType $type;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->superAdmin = User::factory()->create(['name' => 'Super Admin Galeri']);
        $this->superAdmin->assignRole('Super Admin');

        $this->petugas = User::factory()->create(['name' => 'Petugas Galeri']);
        $this->petugas->assignRole('Petugas');

        $this->member = User::factory()->create(['name' => 'Member Pengusul']);
        $this->member->assignRole('Member');

        $this->category = AnimalCategory::create(['name' => 'Mamalia', 'slug' => 'mamalia-galeri']);
        $this->type = AnimalType::create([
            'animal_category_id' => $this->category->id,
            'name' => 'Kucing',
            'slug' => 'kucing-galeri',
        ]);
    }

    /**
     * Membuat file gambar JPEG sintetis dengan pola visual unik agar lolos deteksi duplikasi hash perseptual.
     */
    private function makeDistinctFakePhoto(string $filename, int $seed): UploadedFile
    {
        $img = imagecreatetruecolor(120, 120);
        $bg = imagecolorallocate($img, 240, 240, 240);
        imagefill($img, 0, 0, $bg);

        $dark = imagecolorallocate($img, 20 + ($seed * 30) % 180, 40 + ($seed * 50) % 180, 60 + ($seed * 70) % 180);
        $light = imagecolorallocate($img, 250, 180 - ($seed * 20) % 120, 80 + ($seed * 25) % 140);

        // Gambar pola geometris berbeda berdasarkan seed
        if ($seed % 3 === 0) {
            imagefilledrectangle($img, 10, 10, 110, 55, $dark);
            imagefilledellipse($img, 60, 85, 70, 40, $light);
        } elseif ($seed % 3 === 1) {
            imagefilledrectangle($img, 10, 10, 55, 110, $dark);
            imagefilledrectangle($img, 65, 20, 110, 100, $light);
        } else {
            imagefilledellipse($img, 40, 40, 60, 60, $dark);
            imagefilledrectangle($img, 50, 60, 115, 115, $light);
        }

        // Tambahkan garis diagonal unik
        imageline($img, ($seed * 13) % 100, 0, 119 - (($seed * 17) % 100), 119, $dark);

        ob_start();
        imagejpeg($img, null, 90);
        $binary = ob_get_clean();
        imagedestroy($img);

        return UploadedFile::fake()->createWithContent($filename, $binary);
    }

    /**
     * @return array{animal: Animal, announcement: AdoptionAnnouncement, photos: array<int, AnimalPhoto>}
     */
    private function createRevisionRequestedAnimal(int $initialPhotoCount = 3): array
    {
        $animal = Animal::create([
            'user_id' => $this->member->id,
            'animal_type_id' => $this->type->id,
            'name' => 'Mochi',
            'sex' => 'female',
            'age_description' => '1 Tahun',
            'description' => 'Deskripsi awal.',
            'health_condition' => 'Sehat.',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
        ]);

        $photos = [];
        for ($i = 0; $i < $initialPhotoCount; $i++) {
            $path = "animals/{$animal->id}/old_{$i}.jpg";
            Storage::disk('public')->put($path, 'fake-old-image-' . $i);
            $photos[] = AnimalPhoto::create([
                'animal_id' => $animal->id,
                'photo_path' => $path,
                'is_primary' => $i === 0,
                'sort_order' => $i,
            ]);
        }

        $announcement = AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Adopsi Mochi',
            'slug' => 'adopsi-mochi-' . uniqid(),
            'story' => 'Cerita awal.',
            'adoption_reason' => 'Alasan awal.',
            'adoption_requirements' => 'Syarat awal.',
            'province' => 'Jawa Barat',
            'city' => 'Bandung',
            'district' => 'Coblong',
            'urgency_level' => 'normal',
            'review_status' => 'revision_requested',
            'publication_status' => 'unpublished',
            'expires_at' => now()->addDays(25),
            'initial_expires_at' => now()->addDays(25),
        ]);

        return compact('animal', 'announcement', 'photos');
    }

    private function basePayload(Animal $animal, AdoptionAnnouncement $announcement, array $overrides = []): array
    {
        return array_merge([
            'animal_category_id' => $this->category->id,
            'animal_type_id' => $this->type->id,
            'name' => $animal->name,
            'sex' => $animal->sex,
            'age_description' => $animal->age_description,
            'health_condition' => $animal->health_condition,
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
            'description' => 'Deskripsi yang sudah diperbaiki.',
            'title' => 'Adopsi Mochi Diperbarui',
            'story' => $announcement->story,
            'adoption_reason' => $announcement->adoption_reason,
            'adoption_requirements' => $announcement->adoption_requirements,
            'province' => $announcement->province,
            'city' => $announcement->city,
            'district' => $announcement->district,
            'expires_at' => now()->addDays(25)->toDateString(),
            'photo_gallery_managed' => '1',
            'photo_consent' => '1',
        ], $overrides);
    }

    public function test_edit_page_matches_create_gallery_and_consent_statement(): void
    {
        Storage::fake('public');
        ['animal' => $animal] = $this->createRevisionRequestedAnimal(3);

        $this->actingAs($this->member)
            ->get(route('member.animals.edit', $animal))
            ->assertOk()
            ->assertSee('Galeri Foto Hewan')
            ->assertSee('semua foto menampilkan hewan yang sama dengan data yang dimasukkan, bukan foto hasil unduhan atau milik hewan lain, dan setiap foto merupakan sudut atau tampilan yang berbeda.')
            ->assertSee('retained_photo_ids[]', false)
            ->assertSee('primary_photo', false)
            ->assertSee('Kirim Ulang Perbaikan ke Petugas');
    }

    public function test_resubmit_without_changing_photos_only_checking_consent_succeeds_and_notifies_staff(): void
    {
        Storage::fake('public');
        ['animal' => $animal, 'announcement' => $announcement, 'photos' => $photos] = $this->createRevisionRequestedAnimal(3);

        $retainedIds = collect($photos)->pluck('id')->all();

        $this->actingAs($this->member)
            ->put(route('member.animals.update', $animal), $this->basePayload($animal, $announcement, [
                'retained_photo_ids' => $retainedIds,
                'primary_photo' => 'existing:' . $photos[1]->id,
            ]))
            ->assertRedirect(route('member.animals.show', $animal))
            ->assertSessionHas('success');

        // 3 old photos preserved, primary updated to photo #2
        $freshPhotos = $animal->photos()->orderBy('sort_order')->get();
        $this->assertCount(3, $freshPhotos);
        $this->assertTrue((bool) $freshPhotos->firstWhere('id', $photos[1]->id)->is_primary);
        foreach ($photos as $old) {
            Storage::disk('public')->assertExists($old->photo_path);
        }

        // Status back to pending & not in public catalog
        $announcement->refresh();
        $this->assertSame('pending', $announcement->review_status);
        $this->assertSame('unpublished', $announcement->publication_status);
        $this->get(route('public.announcements.index'))->assertOk()->assertDontSee('Adopsi Mochi Diperbarui');

        // Petugas & Super Admin both receive exactly 1 unread resubmitted notification
        foreach ([$this->petugas, $this->superAdmin] as $staff) {
            $notifs = $staff->notifications()
                ->where('type', AnnouncementStatusNotification::class)
                ->where('data->status', 'resubmitted')
                ->get();
            $this->assertCount(1, $notifs);
            $notif = $notifs->first();
            $this->assertNull($notif->read_at);
            $this->assertStringContainsString('Mochi', $notif->data['message']);
            $this->assertStringContainsString($this->member->name, $notif->data['message']);
            $this->assertSame(route('announcement-reviews.show', $announcement), $notif->data['action_url']);
        }

        // Petugas sees announcement in pending queue and can open detail
        $this->actingAs($this->petugas)
            ->get(route('announcement-reviews.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Adopsi Mochi Diperbarui');

        $this->actingAs($this->petugas)
            ->get(route('announcement-reviews.show', $announcement))
            ->assertOk()
            ->assertSee('Deskripsi yang sudah diperbaiki.');
    }

    public function test_replace_one_old_photo_with_one_new_photo(): void
    {
        Storage::fake('public');
        ['animal' => $animal, 'announcement' => $announcement, 'photos' => $photos] = $this->createRevisionRequestedAnimal(3);

        // Keep photo 1 and 2, remove photo 0 (which was primary), add 1 new photo and set it primary
        $newPhoto = $this->makeDistinctFakePhoto('new1.jpg', 1);

        $this->actingAs($this->member)
            ->put(route('member.animals.update', $animal), $this->basePayload($animal, $announcement, [
                'retained_photo_ids' => [$photos[1]->id, $photos[2]->id],
                'photos' => [$newPhoto],
                'primary_photo' => 'new:0',
            ]))
            ->assertRedirect(route('member.animals.show', $animal))
            ->assertSessionHas('success');

        $freshPhotos = $animal->photos()->get();
        $this->assertCount(3, $freshPhotos);
        $this->assertDatabaseMissing('animal_photos', ['id' => $photos[0]->id]);
        Storage::disk('public')->assertMissing($photos[0]->photo_path);
        Storage::disk('public')->assertExists($photos[1]->photo_path);
        Storage::disk('public')->assertExists($photos[2]->photo_path);

        $added = $freshPhotos->whereNotIn('id', [$photos[1]->id, $photos[2]->id])->first();
        $this->assertNotNull($added);
        $this->assertTrue((bool) $added->is_primary);
        Storage::disk('public')->assertExists($added->photo_path);
    }

    public function test_add_new_photo_without_deleting_old_photos(): void
    {
        Storage::fake('public');
        ['animal' => $animal, 'announcement' => $announcement, 'photos' => $photos] = $this->createRevisionRequestedAnimal(3);

        $newPhoto = $this->makeDistinctFakePhoto('extra.jpg', 2);

        $this->actingAs($this->member)
            ->put(route('member.animals.update', $animal), $this->basePayload($animal, $announcement, [
                'retained_photo_ids' => collect($photos)->pluck('id')->all(),
                'photos' => [$newPhoto],
                'primary_photo' => 'existing:' . $photos[0]->id,
            ]))
            ->assertRedirect(route('member.animals.show', $animal))
            ->assertSessionHas('success');

        $this->assertCount(4, $animal->photos()->get());
    }

    public function test_remove_multiple_old_photos_and_add_replacements(): void
    {
        Storage::fake('public');
        ['animal' => $animal, 'announcement' => $announcement, 'photos' => $photos] = $this->createRevisionRequestedAnimal(4);

        // Remove 3 old photos, keep 1, add 2 new -> total 3
        $this->actingAs($this->member)
            ->put(route('member.animals.update', $animal), $this->basePayload($animal, $announcement, [
                'retained_photo_ids' => [$photos[3]->id],
                'photos' => [
                    $this->makeDistinctFakePhoto('rep1.jpg', 3),
                    $this->makeDistinctFakePhoto('rep2.jpg', 4),
                ],
                'primary_photo' => 'existing:' . $photos[3]->id,
            ]))
            ->assertRedirect(route('member.animals.show', $animal))
            ->assertSessionHas('success');

        $fresh = $animal->photos()->get();
        $this->assertCount(3, $fresh);
        $this->assertTrue((bool) $fresh->firstWhere('id', $photos[3]->id)->is_primary);
        Storage::disk('public')->assertMissing($photos[0]->photo_path);
        Storage::disk('public')->assertMissing($photos[1]->photo_path);
        Storage::disk('public')->assertMissing($photos[2]->photo_path);
        Storage::disk('public')->assertExists($photos[3]->photo_path);
    }

    public function test_validation_rejects_fewer_than_3_photos_more_than_6_photos_and_unchecked_consent(): void
    {
        Storage::fake('public');
        ['animal' => $animal, 'announcement' => $announcement, 'photos' => $photos] = $this->createRevisionRequestedAnimal(3);

        // < 3 photos (only 2 kept, 0 new)
        $this->actingAs($this->member)
            ->put(route('member.animals.update', $animal), $this->basePayload($animal, $announcement, [
                'retained_photo_ids' => [$photos[0]->id, $photos[1]->id],
            ]))
            ->assertSessionHasErrors('photos');
        $this->assertCount(3, $animal->photos()->get());
        $this->assertSame('revision_requested', $announcement->fresh()->review_status);

        // > 6 photos (3 kept + 4 new = 7)
        $this->actingAs($this->member)
            ->put(route('member.animals.update', $animal), $this->basePayload($animal, $announcement, [
                'retained_photo_ids' => collect($photos)->pluck('id')->all(),
                'photos' => [
                    $this->makeDistinctFakePhoto('a.jpg', 1),
                    $this->makeDistinctFakePhoto('b.jpg', 2),
                    $this->makeDistinctFakePhoto('c.jpg', 3),
                    $this->makeDistinctFakePhoto('d.jpg', 4),
                ],
            ]))
            ->assertSessionHasErrors('photos');
        $this->assertCount(3, $animal->photos()->get());

        // Missing photo_consent
        $payloadNoConsent = $this->basePayload($animal, $announcement, [
            'retained_photo_ids' => collect($photos)->pluck('id')->all(),
        ]);
        unset($payloadNoConsent['photo_consent']);

        $this->actingAs($this->member)
            ->put(route('member.animals.update', $animal), $payloadNoConsent)
            ->assertSessionHasErrors('photo_consent');
        $this->assertSame('revision_requested', $announcement->fresh()->review_status);

        // No notifications sent on failed validation
        $this->assertSame(0, $this->petugas->notifications()->count());
        $this->assertSame(0, $this->superAdmin->notifications()->count());
    }
}
