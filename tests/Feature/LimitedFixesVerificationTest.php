<?php

namespace Tests\Feature;

use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\ApplicationDocument;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LimitedFixesVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function createPublishedAnnouncement(?User $owner = null, ?string $expiresAt = null): AdoptionAnnouncement
    {
        $owner ??= User::factory()->create(['is_active' => true]);
        if (!$owner->hasRole('Member')) {
            $owner->assignRole('Member');
        }

        $category = AnimalCategory::create([
            'name' => 'Mamalia ' . uniqid(),
            'slug' => 'mamalia-' . uniqid(),
            'description' => 'Kategori mamalia',
            'is_active' => true,
        ]);

        $type = AnimalType::create([
            'animal_category_id' => $category->id,
            'name' => 'Kucing ' . uniqid(),
            'slug' => 'kucing-' . uniqid(),
            'is_active' => true,
        ]);

        $animal = Animal::create([
            'user_id' => $owner->id,
            'animal_type_id' => $type->id,
            'name' => 'Mochi ' . rand(10, 99),
            'breed' => 'Domestik',
            'sex' => 'female',
            'age_description' => '1 tahun',
            'size' => 'medium',
            'color' => 'Putih Oranye',
            'description' => 'Kucing sehat, jinak, dan aktif bermain di dalam rumah.',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
        ]);

        return AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Adopsi ' . $animal->name,
            'slug' => 'adopsi-' . uniqid(),
            'story' => 'Mochi membutuhkan rumah baru yang penuh kasih sayang dan aman.',
            'adoption_reason' => 'Pemilik pindah ke luar kota dan tidak bisa membawa hewan.',
            'adoption_requirements' => 'Wajib indoor dan rutin memberi kabar kondisi hewan.',
            'urgency_level' => 'normal',
            'province' => 'Jawa Timur',
            'city' => 'Surabaya',
            'review_status' => 'approved',
            'publication_status' => 'published',
            'published_at' => now()->subDays(2),
            'expires_at' => $expiresAt ?? now()->addDays(20)->toDateString(),
        ]);
    }

    public function test_member_petugas_and_super_admin_can_open_application_document_while_unauthorized_member_is_forbidden(): void
    {
        Storage::fake('public');

        $owner = User::factory()->create(['is_active' => true]);
        $owner->assignRole('Member');

        $applicant = User::factory()->create(['is_active' => true]);
        $applicant->assignRole('Member');

        $otherMember = User::factory()->create(['is_active' => true]);
        $otherMember->assignRole('Member');

        $petugas = User::factory()->create(['is_active' => true]);
        $petugas->assignRole('Petugas');

        $superAdmin = User::factory()->create(['is_active' => true]);
        $superAdmin->assignRole('Super Admin');

        $announcement = $this->createPublishedAnnouncement($owner);

        $file = UploadedFile::fake()->image('ktp-pemohon.jpg', 600, 400);

        $response = $this->actingAs($applicant)->post(route('member.applications.store', $announcement->slug), [
            'applicant_phone' => '081234567890',
            'applicant_age' => 25,
            'applicant_address' => 'Jl. Melati No. 12 Surabaya',
            'applicant_city' => 'Surabaya',
            'housing_type' => 'Rumah Sendiri',
            'housing_permission' => 'yes',
            'has_pet_experience' => 'yes',
            'reason' => 'Saya ingin merawat kucing ini dengan penuh kasih sayang di rumah.',
            'care_plan' => 'Rutin membawa ke klinik hewan terdekat jika sakit dan vaksinasi.',
            'financial_readiness' => 'Sanggup memenuhi kebutuhan pakan dan medis secara rutin.',
            'document' => $file,
        ]);

        $response->assertRedirect(route('member.applications.index'));

        $application = AdoptionApplication::where('applicant_id', $applicant->id)->firstOrFail();
        $document = ApplicationDocument::where('adoption_application_id', $application->id)->firstOrFail();

        Storage::disk('public')->assertExists($document->file_path);

        // Member pemilik pengajuan dapat membuka dokumen
        $this->actingAs($applicant)
            ->get(route('member.applications.document', $document))
            ->assertOk();

        // Petugas dapat melihat link route review dokumen dan membukanya
        $this->actingAs($petugas)
            ->get(route('petugas.applications.show', $application))
            ->assertOk()
            ->assertSee(route('petugas.applications.document', $document), false);

        $this->actingAs($petugas)
            ->get(route('petugas.applications.document', $document))
            ->assertOk();

        // Super Admin dapat membuka dokumen yang sama melalui route review
        $this->actingAs($superAdmin)
            ->get(route('petugas.applications.document', $document))
            ->assertOk();

        // Member lain tidak berhak mengakses dokumen privat
        $this->actingAs($otherMember)
            ->get(route('member.applications.document', $document))
            ->assertForbidden();

        $this->actingAs($otherMember)
            ->get(route('petugas.applications.document', $document))
            ->assertForbidden();
    }

    public function test_application_form_preserves_old_input_on_validation_error_and_renders_safe_submit_handler(): void
    {
        $member = User::factory()->create(['is_active' => true]);
        $member->assignRole('Member');

        $announcement = $this->createPublishedAnnouncement();

        $this->actingAs($member)
            ->get(route('member.applications.create', $announcement->slug))
            ->assertOk()
            ->assertSee('submitForm($event)', false)
            ->assertSee('@af-validation-failed.window', false);

        $response = $this->actingAs($member)
            ->from(route('member.applications.create', $announcement->slug))
            ->post(route('member.applications.store', $announcement->slug), [
                'applicant_phone' => '089876543210',
                'applicant_age' => 27,
                'applicant_address' => 'Jl. Anggrek No. 88 Malang',
                'applicant_city' => 'Malang',
                'housing_type' => 'Rumah Keluarga',
                'housing_permission' => 'yes',
                'has_pet_experience' => 'yes',
                'reason' => 'Terlalu pendek',
                'care_plan' => 'Rencana perawatan hewan secara rutin di klinik terdekat setiap bulan.',
                'financial_readiness' => 'Siap penuh untuk biaya pakan dan perawatan kesehatan.',
            ]);

        $response->assertRedirect(route('member.applications.create', $announcement->slug));
        $response->assertSessionHasErrors('reason');
        $response->assertSessionHasInput('applicant_phone', '089876543210');
        $response->assertSessionHasInput('applicant_address', 'Jl. Anggrek No. 88 Malang');
        $response->assertSessionHasInput('reason', 'Terlalu pendek');
        $this->assertDatabaseCount('adoption_applications', 0);
    }

    public function test_promote_animal_form_preserves_old_input_on_validation_error_and_renders_safe_submit_handler(): void
    {
        $member = User::factory()->create(['is_active' => true]);
        $member->assignRole('Member');

        $this->actingAs($member)
            ->get(route('member.animals.create'))
            ->assertOk()
            ->assertSee('submitForm($event)', false)
            ->assertSee('@af-validation-failed.window', false)
            ->assertSee(route('member.animals.index'), false);

        $response = $this->actingAs($member)
            ->from(route('member.animals.create'))
            ->post(route('member.animals.store'), [
                'name' => 'Solana Test',
                'title' => 'Judul Singkat',
                'city' => 'Sidoarjo',
                'province' => 'Jawa Timur',
            ]);

        $response->assertRedirect(route('member.animals.create'));
        $response->assertSessionHasInput('name', 'Solana Test');
        $response->assertSessionHasInput('city', 'Sidoarjo');
        $this->assertDatabaseCount('animals', 0);
    }

    public function test_expired_announcement_shows_notice_instead_of_404_and_blocks_application_form(): void
    {
        $member = User::factory()->create(['is_active' => true]);
        $member->assignRole('Member');

        $expiredAnnouncement = $this->createPublishedAnnouncement(null, now()->subDays(2)->toDateString());
        $activeAnnouncement = $this->createPublishedAnnouncement(null, now()->addDays(15)->toDateString());

        $expectedNotice = 'Hewan ini memiliki status Terlewati sehingga ketersediaannya belum dapat dipastikan. Silakan tunggu konfirmasi lebih lanjut sebelum mengajukan permohonan adopsi. Anda juga dapat bertanya terlebih dahulu kepada Tim AnimalFriends melalui fitur konsultasi untuk memastikan ketersediaan hewan ini.';

        // Halaman detail hewan berstatus Terlewati tampil 200 dengan tombol peringatan & fitur konsultasi
        $this->actingAs($member)
            ->get(route('public.announcements.show', $expiredAnnouncement->slug))
            ->assertOk()
            ->assertSee('Terlewati')
            ->assertSee('showExpiredAdoptionNotice()', false)
            ->assertSee($expectedNotice)
            ->assertSee('Tanya Lebih Lanjut');

        // Akses langsung URL form pengajuan tidak boleh 404, melainkan redirect kembali dengan pesan
        $this->actingAs($member)
            ->get(route('member.applications.create', $expiredAnnouncement->slug))
            ->assertRedirect(route('public.announcements.show', $expiredAnnouncement->slug))
            ->assertSessionHas('expired_adoption_notice', $expectedNotice);

        $this->actingAs($member)
            ->post(route('member.applications.store', $expiredAnnouncement->slug), [])
            ->assertRedirect(route('public.announcements.show', $expiredAnnouncement->slug))
            ->assertSessionHas('expired_adoption_notice', $expectedNotice);

        // Hewan berstatus aktif tetap dapat membuka form pengajuan
        $this->actingAs($member)
            ->get(route('member.applications.create', $activeAnnouncement->slug))
            ->assertOk();
    }
}
