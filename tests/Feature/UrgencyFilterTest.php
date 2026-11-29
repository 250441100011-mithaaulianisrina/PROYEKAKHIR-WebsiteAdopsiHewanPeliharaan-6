<?php

namespace Tests\Feature;

use App\Models\AdoptionAnnouncement;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class UrgencyFilterTest extends TestCase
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

        $this->superAdmin = User::factory()->create(['is_active' => true]);
        $this->superAdmin->assignRole('Super Admin');

        $this->petugas = User::factory()->create(['is_active' => true]);
        $this->petugas->assignRole('Petugas');

        $this->member = User::factory()->create(['is_active' => true]);
        $this->member->assignRole('Member');

        $this->category = AnimalCategory::create([
            'name' => 'Kucing',
            'slug' => 'kucing',
            'is_active' => true,
        ]);

        $this->type = AnimalType::create([
            'animal_category_id' => $this->category->id,
            'name' => 'Domestik',
            'slug' => 'domestik',
            'is_active' => true,
        ]);
    }

    private function createAnnouncement(string $animalName, string $title, int $daysOffset, string $reviewStatus = 'approved', string $pubStatus = 'published', ?string $forceStaleUrgency = null): AdoptionAnnouncement
    {
        $animal = Animal::create([
            'user_id' => $this->member->id,
            'animal_type_id' => $this->type->id,
            'name' => $animalName,
            'sex' => 'male',
            'age_description' => '1 tahun',
            'description' => 'Sehat dan aktif',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
        ]);

        $expiresAt = Carbon::now('Asia/Jakarta')->addDays($daysOffset)->endOfDay();

        $announcement = $animal->adoptionAnnouncements()->create([
            'title' => $title,
            'slug' => str()->slug($title) . '-' . uniqid(),
            'story' => 'Cerita hewan',
            'adoption_reason' => 'Butuh rumah baru',
            'adoption_requirements' => 'Penyayang hewan',
            'urgency_level' => 'normal',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'review_status' => $reviewStatus,
            'publication_status' => $pubStatus,
            'published_at' => $pubStatus === 'published' ? now() : null,
            'expires_at' => $expiresAt,
        ]);

        if ($forceStaleUrgency !== null) {
            AdoptionAnnouncement::whereKey($announcement->id)->update(['urgency_level' => $forceStaleUrgency]);
            $announcement->refresh();
        }

        return $announcement;
    }

    public function test_public_catalog_supports_all_six_urgency_options_and_live_expired_calculation(): void
    {
        $this->createAnnouncement('MochiNormal', 'Adopsi Mochi Normal', 30);
        $this->createAnnouncement('BobaUrgent', 'Adopsi Boba Mendesak', 18);
        $this->createAnnouncement('LuluVeryUrgent', 'Adopsi Lulu Sangat Mendesak', 5);
        // Simulate stale DB urgency_level = 'normal' even though expires_at is in the past
        $this->createAnnouncement('KikoExpired', 'Adopsi Kiko Terlewati', -3, 'approved', 'published', 'normal');

        $catalogResponse = $this->get(route('public.announcements.index'));
        $catalogResponse->assertOk()
            ->assertSee('Semua Urgensi')
            ->assertSee('Normal')
            ->assertSee('Mendesak')
            ->assertSee('Sangat Mendesak')
            ->assertSee('Mendesak + Sangat Mendesak')
            ->assertSee('Terlewati');

        $this->get(route('public.announcements.index', ['urgency' => 'expired']))
            ->assertOk()
            ->assertSee('KikoExpired')
            ->assertDontSee('MochiNormal')
            ->assertDontSee('BobaUrgent')
            ->assertDontSee('LuluVeryUrgent');

        $this->get(route('public.announcements.index', ['urgency' => 'urgent_all']))
            ->assertOk()
            ->assertSee('BobaUrgent')
            ->assertSee('LuluVeryUrgent')
            ->assertDontSee('MochiNormal')
            ->assertDontSee('KikoExpired');

        // Combined with search query and category
        $this->get(route('public.announcements.index', [
            'urgency' => 'expired',
            'q' => 'KikoExpired',
            'category' => $this->category->id,
        ]))
            ->assertOk()
            ->assertSee('KikoExpired');
    }

    public function test_super_admin_and_petugas_catalog_filter_expired_using_live_deadline(): void
    {
        $this->createAnnouncement('MochiNormal', 'SA Mochi Normal', 30);
        $this->createAnnouncement('KikoExpired', 'SA Kiko Terlewati', -2, 'approved', 'published', 'normal');

        foreach (['super-admin.announcements.index' => $this->superAdmin, 'petugas.announcements.index' => $this->petugas] as $routeName => $user) {
            $this->actingAs($user)
                ->get(route($routeName, ['urgency' => 'expired']))
                ->assertOk()
                ->assertSee('SA Kiko Terlewati')
                ->assertDontSee('SA Mochi Normal');
        }
    }

    public function test_petugas_review_page_supports_urgency_filter_including_expired(): void
    {
        $this->createAnnouncement('PendingNormal', 'Review Pending Normal', 30, 'pending', 'unpublished');
        $this->createAnnouncement('PendingExpired', 'Review Pending Terlewati', -1, 'pending', 'unpublished', 'normal');

        $this->actingAs($this->petugas)
            ->get(route('announcement-reviews.index', ['status' => 'pending', 'urgency' => 'expired']))
            ->assertOk()
            ->assertSee('Terlewati')
            ->assertSee('Mendesak + Sangat Mendesak')
            ->assertSee('Review Pending Terlewati')
            ->assertDontSee('Review Pending Normal');
    }

    public function test_member_animals_page_supports_urgency_filter_including_expired(): void
    {
        $this->createAnnouncement('MemberNormal', 'Member Hewan Normal', 30, 'approved', 'published');
        $this->createAnnouncement('MemberExpired', 'Member Hewan Terlewati', -4, 'approved', 'published', 'normal');

        $this->actingAs($this->member)
            ->get(route('member.animals.index', ['status' => 'approved', 'urgency' => 'expired']))
            ->assertOk()
            ->assertSee('Terlewati')
            ->assertSee('Mendesak + Sangat Mendesak')
            ->assertSee('MemberExpired')
            ->assertDontSee('MemberNormal');
    }
}
