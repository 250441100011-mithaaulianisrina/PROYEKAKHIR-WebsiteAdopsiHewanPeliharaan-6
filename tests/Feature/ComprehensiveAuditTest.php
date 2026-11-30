<?php

namespace Tests\Feature;

use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\AdoptionFavorite;
use App\Models\AdoptionHandover;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\Article;
use App\Models\Conversation;
use App\Models\Faq;
use App\Models\Message;
use App\Models\Partner;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ComprehensiveAuditTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $petugas;
    private User $memberA;
    private User $memberB;
    private User $memberC;
    private AnimalCategory $category;
    private AnimalType $type;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->superAdmin = User::factory()->create(['is_active' => true, 'name' => 'Super Admin Test']);
        $this->superAdmin->assignRole('Super Admin');

        $this->petugas = User::factory()->create(['is_active' => true, 'name' => 'Petugas Test']);
        $this->petugas->assignRole('Petugas');

        $this->memberA = User::factory()->create(['is_active' => true, 'name' => 'Member A', 'phone' => '08111111111', 'city' => 'Jakarta', 'province' => 'DKI Jakarta', 'address' => 'Jl. A']);
        $this->memberA->assignRole('Member');

        $this->memberB = User::factory()->create(['is_active' => true, 'name' => 'Member B', 'phone' => '08222222222', 'city' => 'Bandung', 'province' => 'Jawa Barat', 'address' => 'Jl. B']);
        $this->memberB->assignRole('Member');

        $this->memberC = User::factory()->create(['is_active' => true, 'name' => 'Member C']);
        $this->memberC->assignRole('Member');

        $this->category = AnimalCategory::create(['name' => 'Mamalia', 'slug' => 'mamalia', 'is_active' => true]);
        $this->type = AnimalType::create(['animal_category_id' => $this->category->id, 'name' => 'Kucing', 'slug' => 'kucing', 'is_active' => true]);
    }

    public function test_member_cannot_view_another_members_favorites_for_any_user_id(): void
    {
        foreach ([
            [$this->memberB, $this->memberA],
            [$this->memberC, $this->memberB],
        ] as [$viewer, $owner]) {
            $this->actingAs($viewer)
                ->get(route('member.favorites.show', $owner))
                ->assertForbidden();
        }

        $this->actingAs($this->memberA)
            ->get(route('member.favorites.show', $this->memberA))
            ->assertOk();

        $this->actingAs($this->memberB)
            ->get('/member/favorit/999999999')
            ->assertNotFound();
    }

    public function test_member_cannot_view_another_members_dashboard_for_any_user_id(): void
    {
        foreach ([
            [$this->memberB, $this->memberA],
            [$this->memberC, $this->memberB],
        ] as [$viewer, $owner]) {
            $this->actingAs($viewer)
                ->get(route('member.dashboard.user', $owner))
                ->assertForbidden();
        }

        $this->actingAs($this->memberA)
            ->get(route('member.dashboard.user', $this->memberA))
            ->assertOk();

        $this->actingAs($this->memberB)
            ->get('/member/dashboard/999999999')
            ->assertNotFound();
    }

    public function test_staff_dashboards_return_forbidden_for_valid_member_ids(): void
    {
        $this->actingAs($this->superAdmin)
            ->get(route('super-admin.dashboard.member', $this->memberA))
            ->assertForbidden();

        $this->actingAs($this->petugas)
            ->get(route('petugas.dashboard.member', $this->memberA))
            ->assertForbidden();

        $this->actingAs($this->superAdmin)
            ->get('/super-admin/dashboard/999999999')
            ->assertNotFound();

        $this->actingAs($this->petugas)
            ->get('/petugas/dashboard/999999999')
            ->assertNotFound();
    }

    public function test_member_cannot_view_another_members_adoption_history_for_any_user_id(): void
    {
        foreach ([
            [$this->memberB, $this->memberA],
            [$this->memberC, $this->memberB],
        ] as [$viewer, $owner]) {
            $this->actingAs($viewer)
                ->get(route('member.adoptions.history.user', $owner))
                ->assertForbidden();
        }

        $this->actingAs($this->memberA)
            ->get(route('member.adoptions.history.user', $this->memberA))
            ->assertOk();

        $this->actingAs($this->memberB)
            ->get('/member/riwayat-adopsi/999999999')
            ->assertNotFound();
    }

    public function test_member_owned_menu_urls_use_member_ids_consistently(): void
    {
        $memberOwnedMenuUrls = [
            route('member.dashboard.user', $this->memberA),
            route('member.animals.user', $this->memberA),
            route('member.applications.user', $this->memberA),
            route('member.adoptions.history.user', $this->memberA),
            route('member.favorites.show', $this->memberA),
            route('handovers.user', $this->memberA),
            route('conversations.user', $this->memberA),
            route('notifications.user', $this->memberA),
            route('profile.user', $this->memberA),
        ];

        foreach ($memberOwnedMenuUrls as $url) {
            $this->actingAs($this->memberB)->get($url)->assertForbidden();
            $this->actingAs($this->memberA)->get($url)->assertOk();
        }

        foreach ([
            '/member/dashboard/999999999',
            '/member/hewan/pemilik/999999999',
            '/member/pengajuan-adopsi/999999999',
            '/member/riwayat-adopsi/999999999',
            '/member/favorit/999999999',
            '/serah-terima/pengguna/999999999',
            '/percakapan/pengguna/999999999',
            '/notifikasi/999999999',
            '/profile/999999999',
        ] as $url) {
            $this->actingAs($this->memberB)->get($url)->assertNotFound();
        }
    }

    public function test_profile_text_fields_reject_numeric_only_values_but_allow_numbers_with_letters(): void
    {
        $profileData = [
            'name' => '123456',
            'email' => $this->memberA->email,
            'phone' => '08111111111',
            'address' => '123456',
            'city' => '123',
            'province' => '456',
        ];

        $this->actingAs($this->memberA)
            ->from(route('profile.edit'))
            ->patch(route('profile.update'), $profileData)
            ->assertSessionHasErrors(['name', 'address', 'city', 'province']);

        $profileData['name'] = 'Member A 2';
        $profileData['address'] = 'Jl. A No. 2';
        $profileData['city'] = 'Jakarta 2';
        $profileData['province'] = 'DKI Jakarta 1';

        $this->actingAs($this->memberA)
            ->patch(route('profile.update'), $profileData)
            ->assertSessionHasNoErrors();
    }

    public function test_text_validation_ignores_html_tags_when_checking_for_letters(): void
    {
        $rules = ['content' => [new \App\Rules\ContainsLetters()]];

        $this->assertFalse(Validator::make(['content' => '<p>12345</p>'], $rules)->passes());
        $this->assertTrue(Validator::make(['content' => '<p>Hewan 2026</p>'], $rules)->passes());
    }

    public function test_partner_coordination_can_be_saved_without_an_outcome(): void
    {
        $animal = Animal::create([
            'user_id' => $this->memberA->id,
            'animal_type_id' => $this->type->id,
            'name' => 'Bubu',
            'sex' => 'male',
            'age_description' => '1 tahun',
            'description' => 'Kucing sehat',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
        ]);
        $announcement = AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Adopsi Bubu',
            'slug' => 'adopsi-bubu-koordinasi',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
        ]);
        $partner = Partner::create([
            'name' => 'Shelter Kita',
            'slug' => 'shelter-kita-koordinasi',
            'partnership_status' => 'active',
        ]);

        $this->actingAs($this->petugas)
            ->post(route('petugas.coordinations.store'), [
                'partner_id' => $partner->id,
                'adoption_announcement_id' => $announcement->id,
                'contact_method' => 'whatsapp',
                'contact_date' => now()->toDateString(),
                'purpose' => 'Koordinasi penampungan darurat',
                'follow_up_status' => 'pending',
            ])
            ->assertRedirect(route('petugas.coordinations.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('partner_coordinations', [
            'partner_id' => $partner->id,
            'outcome' => 'pending_confirmation',
        ]);
    }

    public function test_guest_public_pages_and_auth_redirects(): void
    {
        $animal = Animal::create([
            'user_id' => $this->memberA->id,
            'animal_type_id' => $this->type->id,
            'name' => 'Bubu',
            'sex' => 'male',
            'age_description' => '1 tahun',
            'description' => 'Kucing sehat',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
        ]);
        $announcement = AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Adopsi Bubu',
            'slug' => 'adopsi-bubu',
            'story' => 'Cerita Bubu',
            'adoption_reason' => 'Pindah',
            'adoption_requirements' => 'Sayang hewan',
            'urgency_level' => 'normal',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'expires_at' => now()->addDays(10),
            'review_status' => 'approved',
            'publication_status' => 'published',
            'published_at' => now(),
        ]);
        $article = Article::create([
            'author_id' => $this->superAdmin->id,
            'title' => 'Merawat Hewan',
            'slug' => 'merawat-hewan',
            'category' => 'Perawatan',
            'excerpt' => 'Ringkasan',
            'content' => 'Isi artikel',
            'status' => 'published',
            'is_published' => true,
            'published_at' => now(),
        ]);
        Faq::create(['question' => 'Tanya?', 'answer' => 'Jawab.', 'category' => 'Umum', 'sort_order' => 1, 'is_active' => true]);
        $partner = Partner::create([
            'name' => 'Shelter Kita',
            'slug' => 'shelter-kita',
            'type' => 'shelter',
            'contact_person' => 'Ani',
            'phone' => '0812345',
            'address' => 'Jl. Mitra',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'description' => 'Deskripsi',
            'partnership_status' => 'active',
            'is_verified' => true,
        ]);

        // Public pages must return 200
        foreach ([
            route('home'),
            route('public.announcements.index'),
            route('public.announcements.index', ['search' => 'Bubu', 'sort' => 'urgent']),
            route('public.announcements.show', $announcement->slug),
            route('articles.public'),
            route('articles.show', $article->slug),
            route('faqs.public'),
            route('partners.public'),
            route('partners.show', $partner->slug),
            route('login'),
            route('register'),
            route('password.request'),
        ] as $url) {
            $this->get($url)->assertOk();
        }

        // Public API endpoints
        $this->getJson('/api/v1/animals')->assertOk();
        $this->getJson('/api/v1/categories')->assertOk();
        $this->getJson('/api/v1/statistics')->assertOk();

        // Guest favorite action redirects to login with info
        $this->get(route('public.announcements.action', [$announcement->slug, 'favorite']))
            ->assertRedirect(route('login'))
            ->assertSessionHas('info');

        // 404 on missing public slugs
        $this->get('/pengumuman-adopsi/tidak-ada-slug')->assertNotFound();
        $this->get('/artikel/tidak-ada-slug')->assertNotFound();
        $this->get('/mitra/tidak-ada-slug')->assertNotFound();

        // Protected routes redirect guest to login
        foreach ([
            route('dashboard'),
            route('member.dashboard'),
            route('petugas.dashboard'),
            route('super-admin.dashboard'),
            route('profile.edit'),
            route('notifications.index'),
            route('handovers.index'),
            route('conversations.index'),
            route('announcement-reviews.index'),
            route('petugas.applications.index'),
            route('super-admin.users.index'),
            route('super-admin.roles.index'),
        ] as $protectedUrl) {
            $this->get($protectedUrl)->assertRedirect(route('login'));
        }
    }

    public function test_role_based_access_control_across_all_roles(): void
    {
        $superAdminOnlyUrls = [
            route('super-admin.dashboard'),
            route('super-admin.announcements.index'),
            route('super-admin.users.index'),
            route('super-admin.roles.index'),
            route('super-admin.categories.index'),
            route('super-admin.partners.index'),
            route('super-admin.articles.index'),
            route('super-admin.faqs.index'),
            route('super-admin.reports.index'),
            route('super-admin.reports.print'),
            route('super-admin.activity-logs.index'),
            route('super-admin.conversations.index'),
        ];

        $petugasUrls = [
            route('petugas.dashboard'),
            route('petugas.announcements.index'),
            route('petugas.categories.index'),
            route('petugas.reports.index'),
            route('petugas.users.index'),
            route('petugas.conversations.index'),
            route('announcement-reviews.index'),
            route('petugas.applications.index'),
            route('petugas.coordinations.index'),
        ];

        $memberUrls = [
            route('member.dashboard'),
            route('member.animals.index'),
            route('member.animals.create'),
            route('member.applications.index'),
            route('member.adoptions.history'),
            route('member.favorites.index'),
        ];

        $sharedAuthUrls = [
            route('profile.edit'),
            route('notifications.index'),
            route('handovers.index'),
            route('conversations.index'),
        ];

        // 1. Member: allowed on Member + Shared, 403 on Petugas & Super Admin
        foreach (array_merge($memberUrls, $sharedAuthUrls) as $url) {
            $this->actingAs($this->memberA)->get($url)->assertOk();
        }
        foreach (array_merge($petugasUrls, $superAdminOnlyUrls) as $url) {
            $this->actingAs($this->memberA)->get($url)->assertForbidden();
        }

        // 2. Petugas: allowed on Petugas + Shared, 403 on Member-only & Super Admin-only
        foreach (array_merge($petugasUrls, $sharedAuthUrls) as $url) {
            $this->actingAs($this->petugas)->get($url)->assertOk();
        }
        foreach (array_merge($memberUrls, $superAdminOnlyUrls) as $url) {
            $this->actingAs($this->petugas)->get($url)->assertForbidden();
        }

        // 3. Super Admin: allowed on Super Admin + Shared + Operational Petugas routes, 403 on Member-only
        $superAdminAllowed = array_merge($superAdminOnlyUrls, $sharedAuthUrls, [
            route('announcement-reviews.index'),
            route('petugas.applications.index'),
            route('petugas.coordinations.index'),
            route('petugas.conversations.index'),
        ]);
        foreach ($superAdminAllowed as $url) {
            $this->actingAs($this->superAdmin)->get($url)->assertOk();
        }
        foreach ($memberUrls as $url) {
            $this->actingAs($this->superAdmin)->get($url)->assertForbidden();
        }
    }

    public function test_idor_and_ownership_protection(): void
    {
        $animal = Animal::create([
            'user_id' => $this->memberA->id,
            'animal_type_id' => $this->type->id,
            'name' => 'Luna',
            'sex' => 'female',
            'age_description' => '8 bulan',
            'description' => 'Lucu',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'not_sterilized',
        ]);
        $announcement = AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Adopsi Luna',
            'slug' => 'adopsi-luna',
            'story' => 'Cerita',
            'adoption_reason' => 'Alasan',
            'adoption_requirements' => 'Syarat',
            'urgency_level' => 'normal',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta',
            'expires_at' => now()->addDays(10),
            'review_status' => 'revision_requested',
            'publication_status' => 'unpublished',
        ]);

        // Member B cannot view/edit/update/delete Member A's animal
        $this->actingAs($this->memberB)->get(route('member.animals.show', $animal))->assertForbidden();
        $this->actingAs($this->memberB)->get(route('member.animals.edit', $animal))->assertForbidden();
        $this->actingAs($this->memberB)->put(route('member.animals.update', $animal), [])->assertForbidden();
        $this->actingAs($this->memberB)->delete(route('member.animals.destroy', $animal))->assertForbidden();

        // Member B's application cannot be viewed/cancelled by Member C
        $application = AdoptionApplication::create([
            'adoption_announcement_id' => $announcement->id,
            'applicant_id' => $this->memberB->id,
            'status' => 'pending',
            'reason' => 'Ingin merawat',
            'experience' => 'Ada',
            'living_environment' => 'Rumah',
            'care_plan' => 'Baik',
        ]);
        $this->actingAs($this->memberC)->get(route('member.applications.show', $application))->assertForbidden();
        $this->actingAs($this->memberC)->patch(route('member.applications.cancel', $application))->assertForbidden();

        // Handover between Member A (owner) & Member B (adopter) cannot be accessed by Member C
        $handover = AdoptionHandover::create([
            'adoption_application_id' => $application->id,
            'status' => 'waiting_confirmation',
        ]);
        $this->actingAs($this->memberC)->get(route('handovers.show', $handover))->assertForbidden();
        $this->actingAs($this->memberC)->post(route('handovers.confirm-owner', $handover))->assertForbidden();
        $this->actingAs($this->memberC)->post(route('handovers.confirm-adopter', $handover))->assertForbidden();
        $this->actingAs($this->memberA)->post(route('handovers.confirm-adopter', $handover))->assertForbidden();
        $this->actingAs($this->memberB)->post(route('handovers.confirm-owner', $handover))->assertForbidden();

        // Conversation belonging to Member A cannot be accessed by Member B
        $conversation = Conversation::create([
            'member_id' => $this->memberA->id,
            'adoption_announcement_id' => $announcement->id,
            'status' => Conversation::STATUS_IN_PROGRESS,
            'is_active' => true,
        ]);
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $this->memberA->id,
            'message' => 'Pesan rahasia Member A',
        ]);
        $this->actingAs($this->memberB)->get(route('conversations.show', $conversation))->assertForbidden();
        $this->actingAs($this->memberB)->post(route('conversations.messages.send', $conversation), ['message' => 'Hack'])->assertForbidden();
        $this->actingAs($this->memberB)->patch(route('conversations.messages.edit', [$conversation, $message]), ['message' => 'Hack'])->assertForbidden();
    }

    public function test_full_end_to_end_adoption_and_handover_workflow(): void
    {
        Storage::fake('public');

        // 1. Member A creates an animal + announcement
        $photos = [];
        $colors = [[220, 80, 60], [60, 180, 90], [70, 110, 220]];
        foreach ($colors as $idx => [$r, $g, $b]) {
            $im = imagecreatetruecolor(120, 120);
            $bg = imagecolorallocate($im, $r, $g, $b);
            imagefill($im, 0, 0, $bg);
            $fg = imagecolorallocate($im, 255 - $r, 255 - $g, 255 - $b);
            imagefilledrectangle($im, 15 + ($idx * 25), 15, 55 + ($idx * 25), 95, $fg);
            ob_start();
            imagejpeg($im, null, 85);
            $bytes = ob_get_clean();
            imagedestroy($im);
            $photos[] = UploadedFile::fake()->createWithContent('p' . ($idx + 1) . '.jpg', $bytes);
        }
        $createRes = $this->actingAs($this->memberA)->post(route('member.animals.store'), [
            'animal_category_id' => $this->category->id,
            'animal_type_id' => $this->type->id,
            'name' => 'Oyen',
            'sex' => 'male',
            'age_description' => '1 tahun',
            'description' => 'Kucing oranye aktif.',
            'health_condition' => 'Sehat dan lincah.',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
            'photos' => $photos,
            'photo_consent' => '1',
            'title' => 'Adopsi Oyen Si Manis',
            'story' => 'Oyen ditemukan dan dirawat dengan baik.',
            'adoption_reason' => 'Pemilik pindah ke luar negeri.',
            'adoption_requirements' => 'Komitmen merawat selamanya.',
            'urgency_level' => 'urgent',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Pusat',
            'expires_at' => now()->addDays(20)->format('Y-m-d'),
        ]);
        $createRes->assertSessionHas('success');

        $animal = Animal::where('name', 'Oyen')->firstOrFail();
        $announcement = AdoptionAnnouncement::where('animal_id', $animal->id)->firstOrFail();
        $this->assertSame('pending', $announcement->review_status);

        // 2. Petugas requests revision
        $this->actingAs($this->petugas)->patch(route('announcement-reviews.request-revision', $announcement), [
            'notes' => 'Mohon lengkapi deskripsi kebiasaan makan Oyen.',
        ])->assertSessionHas('success');
        $this->assertSame('revision_requested', $announcement->fresh()->review_status);

        // 3. Member A edits & resubmits
        $this->actingAs($this->memberA)->put(route('member.animals.update', $animal), [
            'animal_type_id' => $this->type->id,
            'name' => 'Oyen',
            'sex' => 'male',
            'age_description' => '1 tahun',
            'description' => 'Kucing oranye aktif dan suka dry food.',
            'health_condition' => 'Sehat dan lincah.',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
            'photo_consent' => '1',
            'title' => 'Adopsi Oyen Si Manis',
            'story' => 'Oyen ditemukan dan dirawat dengan baik.',
            'adoption_reason' => 'Pemilik pindah ke luar negeri.',
            'adoption_requirements' => 'Komitmen merawat selamanya.',
            'urgency_level' => 'urgent',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Pusat',
            'expires_at' => now()->addDays(20)->format('Y-m-d'),
        ])->assertSessionHas('success');
        $this->assertSame('pending', $announcement->fresh()->review_status);

        // 4. Petugas approves announcement
        $this->actingAs($this->petugas)->patch(route('announcement-reviews.approve', $announcement), [
            'notes' => 'Data lengkap dan valid.',
        ])->assertSessionHas('success');
        $announcement->refresh();
        $this->assertSame('approved', $announcement->review_status);
        $this->assertSame('published', $announcement->publication_status);

        // 5. Appears in public catalog
        $this->get(route('public.announcements.show', $announcement->slug))->assertOk()->assertSee('Oyen');

        // 6. Member B toggles favorite
        $this->actingAs($this->memberB)->post(route('member.favorites.toggle', $announcement))->assertSessionHas('success');
        $this->assertDatabaseHas('adoption_favorites', [
            'user_id' => $this->memberB->id,
            'adoption_announcement_id' => $announcement->id,
        ]);

        // 7. Member A cannot apply to own animal
        $this->actingAs($this->memberA)->get(route('member.applications.create', $announcement->slug))
            ->assertRedirect(route('public.announcements.show', $announcement->slug))
            ->assertSessionHas('error');

        // 8. Member B submits adoption application
        $this->actingAs($this->memberB)->post(route('member.applications.store', $announcement->slug), [
            'applicant_phone' => '08222222222',
            'applicant_age' => 25,
            'applicant_address' => 'Jl. Merdeka 12',
            'applicant_city' => 'Bandung',
            'housing_type' => 'Rumah Pribadi',
            'housing_permission' => 'yes',
            'has_pet_experience' => 'yes',
            'financial_readiness' => 'Siap sepenuhnya menanggung biaya pakan dan dokter hewan.',
            'reason' => 'Saya ingin memberikan rumah yang hangat dan penuh kasih sayang untuk Oyen.',
            'care_plan' => 'Vaksinasi rutin, pemeriksaan dokter hewan berkala, dan makanan berkualitas.',
        ])->assertSessionHas('success');

        $application = AdoptionApplication::where('applicant_id', $this->memberB->id)->firstOrFail();
        $this->assertSame('pending', $application->status);

        // 9. Petugas approves application -> Handover created
        $this->actingAs($this->petugas)->patch(route('petugas.applications.update-status', $application), [
            'status' => 'approved',
            'notes' => 'Calon adopter sangat layak.',
        ])->assertSessionHas('success');
        $this->assertSame('approved', $application->fresh()->status);
        $handover = AdoptionHandover::where('adoption_application_id', $application->id)->firstOrFail();

        // 10. Owner & Adopter confirm handover -> partially_confirmed; Staff validates -> Completed & Announcement becomes adopted
        $this->actingAs($this->memberA)->post(route('handovers.confirm-owner', $handover), [
            'notes' => 'Sudah diserahkan ke adopter.',
        ])->assertSessionHas('success');
        $this->assertSame('partially_confirmed', $handover->fresh()->status);

        $this->actingAs($this->memberB)->post(route('handovers.confirm-adopter', $handover), [
            'notes' => 'Sudah diterima dengan baik.',
        ])->assertSessionHas('success');

        // Masih partially_confirmed sebelum validasi akhir Petugas/Super Admin
        $this->assertSame('partially_confirmed', $handover->fresh()->status);

        // Petugas melakukan validasi akhir -> Resmi Teradopsi (completed)
        $this->actingAs($this->petugas)->patch(route('handovers.staff-complete', $handover), [
            'staff_notes' => 'Validasi akhir selesai.',
        ])->assertSessionHas('success');

        $this->assertSame('completed', $handover->fresh()->status);
        $this->assertSame($this->petugas->id, $handover->fresh()->staff_completed_by);
        $this->assertSame('adopted', $announcement->fresh()->publication_status);

        // 11. Appears in Member A & Member B adoption history
        $this->actingAs($this->memberA)->get(route('member.adoptions.history'))->assertOk()->assertSee('Oyen');
        $this->actingAs($this->memberB)->get(route('member.adoptions.history'))->assertOk()->assertSee('Oyen');
    }

    public function test_super_admin_crud_and_role_lock(): void
    {
        // Super Admin role permissions are locked
        $superAdminRole = Role::findByName('Super Admin');
        $this->actingAs($this->superAdmin)
            ->post(route('super-admin.roles.sync-permissions', $superAdminRole), ['permissions' => []])
            ->assertSessionHas('error');

        // Super Admin creates & deletes User
        $this->actingAs($this->superAdmin)->post(route('super-admin.users.store'), [
            'name' => 'Akun Baru',
            'email' => 'akunbaru@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'role' => 'Member',
            'phone' => '08123456789',
        ])->assertSessionHas('success');
        $newUser = User::where('email', 'akunbaru@example.com')->firstOrFail();
        $this->assertTrue($newUser->hasRole('Member'));

        // Super Admin cannot delete self
        $this->actingAs($this->superAdmin)->delete(route('super-admin.users.destroy', $this->superAdmin))
            ->assertSessionHas('error');
    }

    public function test_article_create_form_renders_link_toolbar_without_text_leak(): void
    {
        $this->actingAs($this->superAdmin)
            ->get(route('super-admin.articles.index'))
            ->assertOk()
            ->assertSee("insertTag('create-article-content', '<a href=&quot;https://&quot;>', '</a>')", false)
            ->assertDontSee("') class=\"px-2 py-0.5 rounded", false);
    }

    public function test_article_delete_button_keeps_confirmation_handler_intact(): void
    {
        $article = Article::create([
            'author_id' => $this->superAdmin->id,
            'title' => 'Artikel "Hewan" & Teman',
            'slug' => 'artikel-hewan-teman-delete-test',
            'category' => 'Edukasi',
            'excerpt' => 'Ringkasan artikel.',
            'content' => 'Isi artikel.',
            'status' => 'published',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $response = $this->actingAs($this->superAdmin)
            ->get(route('super-admin.articles.index'));

        $handlerMatched = preg_match(
            '/<button\b(?=[^>]*title="Hapus Artikel")[^>]*(?:@click|x-on:click)="([^"]*)"[^>]*>/s',
            $response->getContent(),
            $matches
        );

        $this->assertSame(1, $handlerMatched);
        $clickHandler = $matches[1];
        $this->assertStringContainsString("targetForm: '#del-art-{$article->id}'", $clickHandler);
        $this->assertStringContainsString('open-confirm-modal', $clickHandler);
    }

    public function test_all_detail_pages_and_pdf_exports(): void
    {
        $animal = Animal::create([
            'user_id' => $this->memberA->id,
            'animal_type_id' => $this->type->id,
            'name' => 'Milo',
            'sex' => 'male',
            'age_description' => '2 tahun',
            'description' => 'Sehat',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
        ]);
        $announcement = AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Adopsi Milo',
            'slug' => 'adopsi-milo',
            'story' => 'Cerita Milo',
            'adoption_reason' => 'Alasan',
            'adoption_requirements' => 'Syarat',
            'urgency_level' => 'urgent',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta',
            'expires_at' => now()->addDays(10),
            'review_status' => 'approved',
            'publication_status' => 'published',
            'published_at' => now(),
        ]);
        $application = AdoptionApplication::create([
            'adoption_announcement_id' => $announcement->id,
            'applicant_id' => $this->memberB->id,
            'status' => 'approved',
            'reason' => 'Ingin merawat Milo dengan baik.',
            'experience' => 'Pernah memelihara kucing.',
            'living_environment' => 'Status tempat tinggal: rumah_sendiri.',
            'care_plan' => 'Rencana perawatan lengkap.',
        ]);
        $handover = AdoptionHandover::create([
            'adoption_application_id' => $application->id,
            'status' => 'waiting_confirmation',
        ]);
        $conversation = Conversation::create([
            'member_id' => $this->memberB->id,
            'adoption_announcement_id' => $announcement->id,
            'status' => Conversation::STATUS_IN_PROGRESS,
            'is_active' => true,
        ]);

        // Detail pages for Member
        $this->actingAs($this->memberA)->get(route('member.animals.show', $animal))->assertOk();
        $this->actingAs($this->memberB)->get(route('member.applications.show', $application))->assertOk();
        $this->actingAs($this->memberB)->get(route('handovers.show', $handover))->assertOk();
        $this->actingAs($this->memberB)->get(route('conversations.show', $conversation))->assertOk();

        // Detail pages & PDF for Petugas
        $this->actingAs($this->petugas)->get(route('announcement-reviews.show', $announcement))->assertOk();
        $this->actingAs($this->petugas)->get(route('petugas.announcements.show', $announcement))->assertOk();
        $this->actingAs($this->petugas)->get(route('petugas.applications.show', $application))->assertOk();
        $this->actingAs($this->petugas)->get(route('petugas.users.show', $this->memberA))->assertOk();
        $this->actingAs($this->petugas)->get(route('handovers.show', $handover))->assertOk();
        $this->actingAs($this->petugas)->get(route('conversations.show', $conversation))->assertOk();
        $this->actingAs($this->petugas)->get(route('petugas.reports.print'))->assertOk();
        $this->actingAs($this->petugas)->get(route('petugas.reports.pdf'))->assertOk();

        // Detail pages & PDF for Super Admin
        $this->actingAs($this->superAdmin)->get(route('super-admin.announcements.show', $announcement))->assertOk();
        $this->actingAs($this->superAdmin)->get(route('super-admin.reports.pdf'))->assertOk();
    }
}
