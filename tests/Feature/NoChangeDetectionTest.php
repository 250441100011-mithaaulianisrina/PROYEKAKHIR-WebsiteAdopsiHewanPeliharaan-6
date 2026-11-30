<?php

namespace Tests\Feature;

use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\Article;
use App\Models\ChatSetting;
use App\Models\Conversation;
use App\Models\Faq;
use App\Models\Message;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class NoChangeDetectionTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $petugas;
    private User $member;

    protected function setUp(): void
    {
        parent::setUp();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $petugasRole = Role::firstOrCreate(['name' => 'Petugas', 'guard_name' => 'web']);
        $memberRole = Role::firstOrCreate(['name' => 'Member', 'guard_name' => 'web']);

        $permissions = [
            'profile.update-own',
            'animals.update-own',
            'applications.create',
            'faqs.manage',
            'partners.manage',
            'articles.manage',
            'users.update',
            'roles.update',
            'animal-categories.manage',
            'animal-types.manage',
            'adoption-announcements.review',
            'applications.view-all',
            'applications.view-own',
            'applications.update-status',
            'conversations.view-own',
            'conversations.manage',
            'messages.send-own',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $superAdminRole->syncPermissions($permissions);
        $petugasRole->syncPermissions([
            'animal-categories.manage',
            'animal-types.manage',
            'adoption-announcements.review',
            'applications.view-all',
            'applications.view-own',
            'applications.update-status',
            'conversations.view-own',
            'conversations.manage',
        ]);
        $memberRole->syncPermissions(['profile.update-own', 'animals.update-own', 'applications.create', 'applications.view-own', 'conversations.view-own', 'messages.send-own']);

        $this->superAdmin = User::factory()->create(['is_active' => true]);
        $this->superAdmin->assignRole($superAdminRole);

        $this->petugas = User::factory()->create(['is_active' => true]);
        $this->petugas->assignRole($petugasRole);

        $this->member = User::factory()->create([
            'is_active' => true,
            'phone' => '08123456789',
            'address' => 'Jl. Melati No. 1',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
        ]);
        $this->member->assignRole($memberRole);
    }

    public function test_profile_update_no_change_and_with_change(): void
    {
        $originalUpdatedAt = now()->subDay();
        User::whereKey($this->member->id)->update(['updated_at' => $originalUpdatedAt]);
        $this->member->refresh();

        $noChange = $this->actingAs($this->member)->patch(route('profile.update'), [
            'name' => $this->member->name,
            'email' => $this->member->email,
            'phone' => $this->member->phone,
            'address' => $this->member->address,
            'city' => $this->member->city,
            'province' => $this->member->province,
        ]);

        $noChange->assertSessionHas('info');
        $noChange->assertSessionMissing('success');
        $this->assertEquals($originalUpdatedAt->format('Y-m-d H:i:s'), $this->member->fresh()->updated_at->format('Y-m-d H:i:s'));

        $changed = $this->actingAs($this->member)->patch(route('profile.update'), [
            'name' => 'Nama Member Baru',
            'email' => $this->member->email,
            'phone' => $this->member->phone,
            'address' => $this->member->address,
            'city' => $this->member->city,
            'province' => $this->member->province,
        ]);

        $changed->assertSessionHas('success');
        $changed->assertSessionMissing('info');
        $this->assertSame('Nama Member Baru', $this->member->fresh()->name);
    }

    public function test_password_update_no_change_and_with_change(): void
    {
        $oldHash = $this->member->password;

        $noChange = $this->actingAs($this->member)->put(route('password.update'), [
            'current_password' => 'password',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $noChange->assertSessionHas('info');
        $noChange->assertSessionMissing('success');
        $this->assertSame($oldHash, $this->member->fresh()->password);

        $changed = $this->actingAs($this->member)->put(route('password.update'), [
            'current_password' => 'password',
            'password' => 'PasswordBaru123!',
            'password_confirmation' => 'PasswordBaru123!',
        ]);

        $changed->assertSessionHas('status', 'password-updated');
        $changed->assertSessionMissing('info');
        $this->assertTrue(Hash::check('PasswordBaru123!', $this->member->fresh()->password));
    }

    public function test_faq_update_no_change_and_with_change(): void
    {
        $faq = Faq::create([
            'question' => 'Bagaimana cara adopsi?',
            'answer' => 'Isi formulir pengajuan adopsi.',
            'category' => 'Adopsi',
            'sort_order' => 1,
            'is_active' => true,
        ]);
        $originalUpdatedAt = now()->subDay();
        Faq::whereKey($faq->id)->update(['updated_at' => $originalUpdatedAt]);

        $noChange = $this->actingAs($this->superAdmin)->patch(route('super-admin.faqs.update', $faq), [
            'question' => 'Bagaimana cara adopsi?',
            'answer' => 'Isi formulir pengajuan adopsi.',
            'category' => 'Adopsi',
            'sort_order' => 1,
            'is_active' => '1',
        ]);

        $noChange->assertSessionHas('info');
        $noChange->assertSessionMissing('success');
        $this->assertEquals($originalUpdatedAt->format('Y-m-d H:i:s'), $faq->fresh()->updated_at->format('Y-m-d H:i:s'));

        $changed = $this->actingAs($this->superAdmin)->patch(route('super-admin.faqs.update', $faq), [
            'question' => 'Bagaimana cara adopsi hewan?',
            'answer' => 'Isi formulir pengajuan adopsi.',
            'category' => 'Adopsi',
            'sort_order' => 1,
            'is_active' => '1',
        ]);

        $changed->assertSessionHas('success');
        $changed->assertSessionMissing('info');
        $this->assertSame('Bagaimana cara adopsi hewan?', $faq->fresh()->question);
        $this->assertSame(1, Faq::count());
    }

    public function test_partner_update_no_change_and_with_change(): void
    {
        $partner = Partner::create([
            'name' => 'Shelter Harapan',
            'slug' => 'shelter-harapan-101',
            'type' => 'shelter',
            'contact_person' => 'Budi',
            'phone' => '081234567890',
            'whatsapp' => '081234567890',
            'email' => 'shelter@example.com',
            'website' => 'https://example.com',
            'address' => 'Jl. Kebangsaan No. 5',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'description' => 'Shelter penyelamat hewan.',
            'services_description' => null,
            'partnership_status' => 'active',
            'is_verified' => true,
        ]);
        $originalUpdatedAt = now()->subDay();
        Partner::whereKey($partner->id)->update(['updated_at' => $originalUpdatedAt]);

        $payload = [
            'name' => 'Shelter Harapan',
            'type' => 'shelter',
            'contact_person' => 'Budi',
            'phone' => '081234567890',
            'whatsapp' => '081234567890',
            'email' => 'shelter@example.com',
            'website' => 'https://example.com',
            'address' => 'Jl. Kebangsaan No. 5',
            'city' => 'Bandung',
            'province' => 'Jawa Barat',
            'description' => 'Shelter penyelamat hewan.',
            'services_description' => '',
            'partnership_status' => 'active',
            'is_verified' => '1',
        ];

        $noChange = $this->actingAs($this->superAdmin)->patch(route('super-admin.partners.update', $partner), $payload);
        $noChange->assertSessionHas('info');
        $noChange->assertSessionMissing('success');
        $this->assertEquals($originalUpdatedAt->format('Y-m-d H:i:s'), $partner->fresh()->updated_at->format('Y-m-d H:i:s'));

        $payload['city'] = 'Bogor';
        $changed = $this->actingAs($this->superAdmin)->patch(route('super-admin.partners.update', $partner), $payload);
        $changed->assertSessionHas('success');
        $changed->assertSessionMissing('info');
        $this->assertSame('Bogor', $partner->fresh()->city);
    }

    public function test_article_update_no_change_and_with_change(): void
    {
        $publishedAt = now()->startOfMinute();
        $article = Article::create([
            'author_id' => $this->superAdmin->id,
            'title' => 'Tips Merawat Kucing',
            'slug' => 'tips-merawat-kucing',
            'category' => 'Perawatan',
            'excerpt' => 'Panduan dasar merawat kucing di rumah.',
            'content' => 'Konten lengkap perawatan kucing.',
            'status' => 'published',
            'is_published' => true,
            'published_at' => $publishedAt,
            'scheduled_at' => null,
        ]);
        $originalUpdatedAt = now()->subDay();
        Article::whereKey($article->id)->update(['updated_at' => $originalUpdatedAt]);

        $payload = [
            'title' => 'Tips Merawat Kucing',
            'slug' => 'tips-merawat-kucing',
            'category' => 'Perawatan',
            'excerpt' => 'Panduan dasar merawat kucing di rumah.',
            'content' => 'Konten lengkap perawatan kucing.',
            'published_at' => $publishedAt->format('Y-m-d\TH:i'),
            'scheduled_at' => '',
        ];

        $noChange = $this->actingAs($this->superAdmin)->patch(route('super-admin.articles.update', $article), $payload);
        $noChange->assertSessionHas('info');
        $noChange->assertSessionMissing('success');
        $this->assertEquals($originalUpdatedAt->format('Y-m-d H:i:s'), $article->fresh()->updated_at->format('Y-m-d H:i:s'));

        $payload['title'] = 'Tips Merawat Kucing Persia';
        $changed = $this->actingAs($this->superAdmin)->patch(route('super-admin.articles.update', $article), $payload);
        $changed->assertSessionHas('success');
        $changed->assertSessionMissing('info');
        $this->assertSame('Tips Merawat Kucing Persia', $article->fresh()->title);
    }

    public function test_article_content_edit_does_not_change_schedule_unless_requested(): void
    {
        $publishedAt = now()->startOfMinute();
        $scheduledAt = now()->addDay()->startOfMinute();
        $article = Article::create([
            'author_id' => $this->superAdmin->id,
            'title' => 'Panduan Anjing',
            'slug' => 'panduan-anjing-jadwal',
            'category' => 'Perawatan',
            'excerpt' => 'Ringkasan panduan.',
            'content' => 'Isi panduan.',
            'status' => 'published',
            'is_published' => true,
            'published_at' => $publishedAt,
            'scheduled_at' => $scheduledAt,
        ]);

        $this->actingAs($this->superAdmin)
            ->get(route('super-admin.articles.index'))
            ->assertOk()
            ->assertSee('Terjadwal')
            ->assertDontSee(route('articles.show', $article->slug), false)
            ->assertSee(':disabled="!editArt.updatePublicationSchedule"', false);

        $this->actingAs($this->superAdmin)
            ->patch(route('super-admin.articles.update', $article), [
                'title' => 'Panduan Anjing Diperbarui',
                'slug' => $article->slug,
                'category' => $article->category,
                'excerpt' => $article->excerpt,
                'content' => $article->content,
            ])
            ->assertSessionHas('success');

        $article->refresh();
        $this->assertSame('Panduan Anjing Diperbarui', $article->title);
        $this->assertEquals($publishedAt->format('Y-m-d H:i:s'), $article->published_at->format('Y-m-d H:i:s'));
        $this->assertEquals($scheduledAt->format('Y-m-d H:i:s'), $article->scheduled_at->format('Y-m-d H:i:s'));

        $newPublishedAt = now()->startOfMinute();
        $this->actingAs($this->superAdmin)
            ->patch(route('super-admin.articles.update', $article), [
                'title' => $article->title,
                'slug' => $article->slug,
                'category' => $article->category,
                'excerpt' => $article->excerpt,
                'content' => $article->content,
                'published_at' => $newPublishedAt->format('Y-m-d\TH:i'),
                'scheduled_at' => '',
            ])
            ->assertSessionHas('success');

        $article->refresh();
        $this->assertNull($article->scheduled_at);
        $this->assertEquals($newPublishedAt->format('Y-m-d H:i:s'), $article->published_at->format('Y-m-d H:i:s'));
    }

    public function test_user_role_status_update_no_change_and_with_change(): void
    {
        $originalUpdatedAt = now()->subDay();
        User::whereKey($this->member->id)->update(['updated_at' => $originalUpdatedAt]);

        $noChange = $this->actingAs($this->superAdmin)->patch(route('super-admin.users.update', $this->member), [
            'role' => 'Member',
            'is_active' => '1',
        ]);
        $noChange->assertSessionHas('info');
        $noChange->assertSessionMissing('success');
        $this->assertEquals($originalUpdatedAt->format('Y-m-d H:i:s'), $this->member->fresh()->updated_at->format('Y-m-d H:i:s'));

        $changed = $this->actingAs($this->superAdmin)->patch(route('super-admin.users.update', $this->member), [
            'role' => 'Petugas',
            'is_active' => '1',
        ]);
        $changed->assertSessionHas('success');
        $changed->assertSessionMissing('info');
        $this->assertTrue($this->member->fresh()->hasRole('Petugas'));
    }

    public function test_category_and_type_update_no_change_and_with_change(): void
    {
        $category = AnimalCategory::create([
            'name' => 'Mamalia',
            'slug' => 'mamalia',
            'description' => 'Hewan menyusui',
            'is_active' => true,
        ]);
        $type = AnimalType::create([
            'animal_category_id' => $category->id,
            'name' => 'Kucing',
            'slug' => 'kucing',
            'description' => 'Kucing domestik',
            'is_active' => true,
        ]);

        $noChangeCat = $this->actingAs($this->superAdmin)->patch(route('super-admin.categories.update', $category), [
            'name' => 'Mamalia',
            'description' => 'Hewan menyusui',
            'is_active' => '1',
        ]);
        $noChangeCat->assertSessionHas('info');
        $noChangeCat->assertSessionMissing('success');

        $changedCat = $this->actingAs($this->superAdmin)->patch(route('super-admin.categories.update', $category), [
            'name' => 'Mamalia Darat',
            'description' => 'Hewan menyusui',
            'is_active' => '1',
        ]);
        $changedCat->assertSessionHas('success');
        $this->assertSame('Mamalia Darat', $category->fresh()->name);

        $noChangeType = $this->actingAs($this->superAdmin)->patch(route('super-admin.types.update', $type), [
            'animal_category_id' => $category->id,
            'name' => 'Kucing',
            'description' => 'Kucing domestik',
            'is_active' => '1',
        ]);
        $noChangeType->assertSessionHas('info');
        $noChangeType->assertSessionMissing('success');

        $changedType = $this->actingAs($this->superAdmin)->patch(route('super-admin.types.update', $type), [
            'animal_category_id' => $category->id,
            'name' => 'Kucing Kampung',
            'description' => 'Kucing domestik',
            'is_active' => '1',
        ]);
        $changedType->assertSessionHas('success');
        $this->assertSame('Kucing Kampung', $type->fresh()->name);
    }

    public function test_role_permissions_sync_no_change_and_with_change(): void
    {
        $petugasRole = Role::findByName('Petugas');
        $currentPerms = $petugasRole->permissions->pluck('name')->toArray();

        $noChange = $this->actingAs($this->superAdmin)->post(route('super-admin.roles.sync-permissions', $petugasRole), [
            'permissions' => $currentPerms,
        ]);
        $noChange->assertSessionHas('info');
        $noChange->assertSessionMissing('success');

        $newPerms = array_merge($currentPerms, ['faqs.manage']);
        $changed = $this->actingAs($this->superAdmin)->post(route('super-admin.roles.sync-permissions', $petugasRole), [
            'permissions' => $newPerms,
        ]);
        $changed->assertSessionHas('success');
        $this->assertTrue($petugasRole->fresh()->hasPermissionTo('faqs.manage'));
    }

    public function test_chat_settings_update_no_change_and_with_change(): void
    {
        $setting = ChatSetting::current();
        $originalUpdatedAt = now()->subDay();
        ChatSetting::whereKey($setting->id)->update(['updated_at' => $originalUpdatedAt]);

        $noChange = $this->actingAs($this->superAdmin)->patch(route('super-admin.conversations.settings'), [
            'is_enabled' => $setting->is_enabled ? '1' : '0',
            'polling_interval_seconds' => $setting->polling_interval_seconds,
            'welcome_banner_text' => $setting->welcome_banner_text,
        ]);
        $noChange->assertSessionHas('info');
        $noChange->assertSessionMissing('success');
        $this->assertEquals($originalUpdatedAt->format('Y-m-d H:i:s'), $setting->fresh()->updated_at->format('Y-m-d H:i:s'));

        $changed = $this->actingAs($this->superAdmin)->patch(route('super-admin.conversations.settings'), [
            'is_enabled' => $setting->is_enabled ? '1' : '0',
            'polling_interval_seconds' => 15,
            'welcome_banner_text' => 'Selamat datang di konsultasi!',
        ]);
        $changed->assertSessionHas('success');
        $this->assertSame(15, $setting->fresh()->polling_interval_seconds);
    }

    public function test_animal_update_and_application_revise_no_change_and_with_change(): void
    {
        $category = AnimalCategory::create(['name' => 'Mamalia', 'slug' => 'mamalia', 'is_active' => true]);
        $type = AnimalType::create(['animal_category_id' => $category->id, 'name' => 'Kucing', 'slug' => 'kucing', 'is_active' => true]);

        $animal = Animal::create([
            'user_id' => $this->member->id,
            'animal_type_id' => $type->id,
            'name' => 'Mochi',
            'breed' => null,
            'sex' => 'female',
            'birth_date' => null,
            'age_description' => '1 tahun',
            'description' => 'Kucing jinak dan sehat.',
            'health_condition' => 'Sehat walafiat',
            'special_needs' => null,
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
        ]);

        $expiresAt = now()->addDays(14)->startOfDay();
        $announcement = AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Cari Adopter untuk Mochi',
            'slug' => 'cari-adopter-mochi',
            'story' => 'Mochi butuh rumah baru.',
            'adoption_reason' => 'Pindah tugas keluar kota.',
            'adoption_requirements' => 'Sayang hewan dan berkomitmen.',
            'urgency_level' => 'normal',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'district' => null,
            'expires_at' => $expiresAt,
            'review_status' => 'revision_requested',
            'publication_status' => 'unpublished',
        ]);

        $payload = [
            'animal_type_id' => $type->id,
            'name' => 'Mochi',
            'breed' => '',
            'sex' => 'female',
            'birth_date' => '',
            'age_description' => '1 tahun',
            'description' => 'Kucing jinak dan sehat.',
            'health_condition' => 'Sehat walafiat',
            'special_needs' => '',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
            'photo_consent' => '1',
            'title' => 'Cari Adopter untuk Mochi',
            'story' => 'Mochi butuh rumah baru.',
            'adoption_reason' => 'Pindah tugas keluar kota.',
            'adoption_requirements' => 'Sayang hewan dan berkomitmen.',
            'urgency_level' => 'normal',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta Selatan',
            'district' => '',
            'expires_at' => $expiresAt->format('Y-m-d'),
        ];

        $noChangeAnimal = $this->actingAs($this->member)->put(route('member.animals.update', $animal), $payload);
        $noChangeAnimal->assertSessionHas('info');
        $noChangeAnimal->assertSessionMissing('success');

        $payload['name'] = 'Mochi Gemoy';
        $changedAnimal = $this->actingAs($this->member)->put(route('member.animals.update', $animal), $payload);
        $changedAnimal->assertSessionHas('success');
        $this->assertSame('Mochi Gemoy', $animal->fresh()->name);

        // Application review status update test (Petugas)
        $applicant = User::factory()->create(['is_active' => true]);
        $applicant->assignRole('Member');

        $application = AdoptionApplication::create([
            'adoption_announcement_id' => $announcement->id,
            'applicant_id' => $applicant->id,
            'status' => 'in_review',
            'reason' => 'Ingin merawat kucing dengan penuh kasih sayang.',
            'experience' => 'Pernah memelihara kucing 5 tahun.',
            'living_environment' => 'Rumah pribadi.',
            'care_plan' => 'Memberi makan dan vaksin rutin.',
            'review_notes' => 'Sedang diperiksa.',
        ]);

        $noChangeAppStatus = $this->actingAs($this->petugas)->patch(route('petugas.applications.update-status', $application), [
            'status' => 'in_review',
            'notes' => 'Sedang diperiksa.',
        ]);
        $noChangeAppStatus->assertSessionHas('info');
        $noChangeAppStatus->assertSessionMissing('success');

        $changedAppStatus = $this->actingAs($this->petugas)->patch(route('petugas.applications.update-status', $application), [
            'status' => 'approved',
            'notes' => 'Layak menjadi adopter.',
        ]);
        $changedAppStatus->assertSessionHas('success');
        $this->assertSame('approved', $application->fresh()->status);

        // Application revise test (Member)
        $reviseApp = AdoptionApplication::create([
            'adoption_announcement_id' => $announcement->id,
            'applicant_id' => $applicant->id,
            'status' => 'revision_requested',
            'reason' => 'Ingin merawat kucing dengan penuh kasih sayang.',
            'experience' => 'Pernah memelihara kucing 5 tahun.',
            'living_environment' => "Status tempat tinggal: rumah_sendiri.\nIzin lingkungan memelihara: Ya (Diizinkan).\nAlamat: Jl. Merdeka 10, Surabaya",
            'care_plan' => 'Memberi makan dan vaksin rutin.',
        ]);
        $applicant->update(['phone' => '081122334455', 'address' => 'Jl. Merdeka 10', 'city' => 'Surabaya']);

        $revisePayload = [
            'applicant_phone' => '081122334455',
            'applicant_address' => 'Jl. Merdeka 10',
            'applicant_city' => 'Surabaya',
            'housing_type' => 'rumah_sendiri',
            'housing_permission' => 'yes',
            'pet_experience' => 'Pernah memelihara kucing 5 tahun.',
            'motivation' => 'Ingin merawat kucing dengan penuh kasih sayang.',
            'revision_note' => '',
        ];

        $noChangeRevise = $this->actingAs($applicant)->patch(route('member.applications.revise', $reviseApp), $revisePayload);
        $noChangeRevise->assertSessionHas('info');
        $noChangeRevise->assertSessionMissing('success');

        $revisePayload['motivation'] = 'Ingin memberikan rumah yang sangat nyaman dan aman untuk Mochi.';
        $changedRevise = $this->actingAs($applicant)->patch(route('member.applications.revise', $reviseApp), $revisePayload);
        $changedRevise->assertSessionHas('success');
        $this->assertSame('in_review', $reviseApp->fresh()->status);
        $this->assertSame('Ingin memberikan rumah yang sangat nyaman dan aman untuk Mochi.', $reviseApp->fresh()->reason);
    }

    public function test_petugas_review_and_conversation_updates_no_change_and_with_change(): void
    {
        $category = AnimalCategory::create(['name' => 'Mamalia', 'slug' => 'mamalia', 'is_active' => true]);
        $type = AnimalType::create(['animal_category_id' => $category->id, 'name' => 'Kucing', 'slug' => 'kucing', 'is_active' => true]);
        $animal = Animal::create([
            'user_id' => $this->member->id,
            'animal_type_id' => $type->id,
            'name' => 'Ciko',
            'sex' => 'male',
            'age_description' => '2 tahun',
            'description' => 'Sehat',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
        ]);
        $announcement = AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Adopsi Ciko',
            'slug' => 'adopsi-ciko',
            'story' => 'Butuh rumah',
            'adoption_reason' => 'Pindah',
            'adoption_requirements' => 'Sayang hewan',
            'urgency_level' => 'normal',
            'province' => 'Jawa Barat',
            'city' => 'Depok',
            'expires_at' => now()->addDays(10),
            'review_status' => 'approved',
            'publication_status' => 'published',
        ]);

        // Manual urgency change is forbidden (urgency is computed automatically from deadline)
        $this->actingAs($this->petugas)->patch(route('announcement-reviews.update-urgency', $announcement), [
            'urgency_level' => 'urgent',
            'reason' => 'Mencoba ubah urgensi manual.',
        ])->assertForbidden();

        // Conversation status, owner confirmation, and edit message
        $conversation = Conversation::create([
            'member_id' => $this->member->id,
            'adoption_announcement_id' => $announcement->id,
            'status' => Conversation::STATUS_IN_PROGRESS,
            'owner_confirmation_status' => Conversation::OWNER_CONFIRMATION_NOT_CONTACTED,
            'is_active' => true,
        ]);
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $this->member->id,
            'message' => 'Halo admin, saya mau tanya.',
        ]);

        $noChangeConvStatus = $this->actingAs($this->petugas)->patch(route('conversations.status.update', $conversation), [
            'status' => Conversation::STATUS_IN_PROGRESS,
        ]);
        $noChangeConvStatus->assertSessionHas('info');

        $changedConvStatus = $this->actingAs($this->petugas)->patch(route('conversations.status.update', $conversation), [
            'status' => Conversation::STATUS_COMPLETED,
        ]);
        $changedConvStatus->assertSessionHas('success');
        $this->assertSame(Conversation::STATUS_COMPLETED, $conversation->fresh()->status);

        $noChangeOwnerConf = $this->actingAs($this->petugas)->patch(route('conversations.owner-confirmation.update', $conversation), [
            'owner_confirmation_status' => Conversation::OWNER_CONFIRMATION_NOT_CONTACTED,
        ]);
        $noChangeOwnerConf->assertSessionHas('info');

        $changedOwnerConf = $this->actingAs($this->petugas)->patch(route('conversations.owner-confirmation.update', $conversation), [
            'owner_confirmation_status' => Conversation::OWNER_CONFIRMATION_CONFIRMED,
            'owner_confirmation_channel' => 'WhatsApp',
            'owner_confirmation_summary' => 'Pemilik setuju dihubungi adopter.',
        ]);
        $changedOwnerConf->assertSessionHas('success');
        $this->assertSame(Conversation::OWNER_CONFIRMATION_CONFIRMED, $conversation->fresh()->owner_confirmation_status);

        // Re-activate conversation to test editMessage
        $conversation->refresh();
        $conversation->update(['status' => Conversation::STATUS_IN_PROGRESS, 'is_active' => true]);

        $noChangeMsg = $this->actingAs($this->member)->patch(route('conversations.messages.edit', [$conversation, $message]), [
            'message' => 'Halo admin, saya mau tanya.',
        ]);
        $noChangeMsg->assertSessionHas('info');

        $changedMsg = $this->actingAs($this->member)->patch(route('conversations.messages.edit', [$conversation, $message]), [
            'message' => 'Halo admin, saya mau tanya soal Ciko.',
        ]);
        $changedMsg->assertSessionHas('success');
        $this->assertSame('Halo admin, saya mau tanya soal Ciko.', $message->fresh()->message);
    }
}
