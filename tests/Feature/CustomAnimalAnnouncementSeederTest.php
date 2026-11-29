<?php

namespace Tests\Feature;

use App\Models\AdoptionAnnouncement;
use App\Models\AnimalType;
use App\Models\User;
use Database\Seeders\AnimalCategorySeeder;
use Database\Seeders\CustomAnimalAnnouncementSeeder;
use Database\Seeders\MemberSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UserAccountSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CustomAnimalAnnouncementSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_custom_animal_announcement_seeder_creates_two_idempotent_pending_announcements(): void
    {
        $this->seed([
            RolePermissionSeeder::class,
            UserAccountSeeder::class,
            MemberSeeder::class,
            AnimalCategorySeeder::class,
        ]);

        // Run twice to verify idempotency
        $this->seed(CustomAnimalAnnouncementSeeder::class);
        $this->seed(CustomAnimalAnnouncementSeeder::class);

        $announcements = AdoptionAnnouncement::with(['animal.user', 'animal.animalType.animalCategory', 'animal.photos'])
            ->whereIn('slug', [
                'adopsi-solana-sun-conure-surabaya',
                'adopsi-karamel-crested-gecko-sidoarjo',
            ])
            ->get()
            ->keyBy('slug');

        $this->assertCount(2, $announcements);

        $solana = $announcements['adopsi-solana-sun-conure-surabaya'];
        $karamel = $announcements['adopsi-karamel-crested-gecko-sidoarjo'];

        // Different Member owners
        $this->assertNotEquals($solana->animal->user_id, $karamel->animal->user_id);

        // Categories & custom types
        $this->assertSame('Burung', $solana->animal->animalType->animalCategory->name);
        $this->assertSame('Lainnya', $solana->animal->animalType->name);
        $this->assertSame('Sun Conure', $solana->animal->breed);
        $this->assertFalse(AnimalType::where('name', 'Sun Conure')->exists());

        $this->assertSame('Reptil', $karamel->animal->animalType->animalCategory->name);
        $this->assertSame('Lainnya', $karamel->animal->animalType->name);
        $this->assertSame('Crested Gecko', $karamel->animal->breed);
        $this->assertFalse(AnimalType::where('name', 'Crested Gecko')->exists());

        // Status: pending & unpublished
        foreach ([$solana, $karamel] as $announcement) {
            $this->assertSame('pending', $announcement->review_status);
            $this->assertSame('unpublished', $announcement->publication_status);
            $this->assertNull($announcement->published_at);

            // 3 photos, 1 primary, files exist in public disk
            $this->assertCount(3, $announcement->animal->photos);
            $this->assertSame(1, $announcement->animal->photos->where('is_primary', true)->count());
            foreach ($announcement->animal->photos as $photo) {
                $this->assertTrue(Storage::disk('public')->exists($photo->photo_path));
            }
        }

        // Not visible in public catalog
        $this->get(route('public.announcements.index'))
            ->assertOk()
            ->assertDontSee('Solana')
            ->assertDontSee('Karamel');

        // Visible in Petugas Verifikasi Pengumuman (tab pending) + detail page shows custom type
        $petugas = User::role('Petugas')->firstOrFail();
        $this->actingAs($petugas)
            ->get(route('announcement-reviews.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Solana')
            ->assertSee('Karamel');

        $this->actingAs($petugas)
            ->get(route('announcement-reviews.show', $solana))
            ->assertOk()
            ->assertSee('Sun Conure');

        $this->actingAs($petugas)
            ->get(route('announcement-reviews.show', $karamel))
            ->assertOk()
            ->assertSee('Crested Gecko');

        // Visible in Super Admin Manajemen Pengumuman (review_status = pending)
        $superAdmin = User::role('Super Admin')->firstOrFail();
        $this->actingAs($superAdmin)
            ->get(route('super-admin.announcements.index', ['review_status' => 'pending']))
            ->assertOk()
            ->assertSee('Solana')
            ->assertSee('Karamel');
    }
}
