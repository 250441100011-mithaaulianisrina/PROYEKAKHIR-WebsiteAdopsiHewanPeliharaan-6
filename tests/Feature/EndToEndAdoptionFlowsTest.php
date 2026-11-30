<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\AdoptionHandover;
use App\Models\AdoptionStatusHistory;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\AnnouncementChangeHistory;
use App\Models\AnnouncementReview;
use App\Models\User;
use App\Notifications\AdoptionApplicationNotification;
use App\Notifications\AdoptionHandoverNotification;
use App\Notifications\AnnouncementStatusNotification;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndAdoptionFlowsTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $petugas;
    private User $owner;
    private User $adopter;
    private User $otherMember;
    private AnimalCategory $category;
    private AnimalType $type;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->superAdmin = User::factory()->create(['name' => 'Super Admin Uji']);
        $this->superAdmin->assignRole('Super Admin');

        $this->petugas = User::factory()->create(['name' => 'Petugas Uji']);
        $this->petugas->assignRole('Petugas');

        $this->owner = User::factory()->create([
            'name' => 'Member Pemilik',
            'phone' => '081234567890',
            'address' => 'Jl. Melati No. 1',
            'city' => 'Bandung',
        ]);
        $this->owner->assignRole('Member');

        $this->adopter = User::factory()->create([
            'name' => 'Member Adopter',
            'phone' => '081298765432',
            'address' => 'Jl. Kenanga No. 2',
            'city' => 'Jakarta Selatan',
        ]);
        $this->adopter->assignRole('Member');

        $this->otherMember = User::factory()->create(['name' => 'Member Lain']);
        $this->otherMember->assignRole('Member');

        $this->category = AnimalCategory::create(['name' => 'Mamalia', 'slug' => 'mamalia-uji']);
        $this->type = AnimalType::create([
            'animal_category_id' => $this->category->id,
            'name' => 'Kucing Domestik',
            'slug' => 'kucing-domestik-uji',
        ]);
    }

    private function createPendingAnnouncement(string $name = 'Bobi', string $slug = 'adopsi-bobi'): AdoptionAnnouncement
    {
        $animal = Animal::create([
            'user_id' => $this->owner->id,
            'animal_type_id' => $this->type->id,
            'name' => $name,
            'sex' => 'male',
            'age_description' => '1 Tahun',
            'description' => 'Sehat, aktif, dan ramah.',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'Sudah Vaksin',
            'sterilization_status' => 'Belum Steril',
        ]);

        return AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => "Adopsi {$name}",
            'slug' => $slug,
            'province' => 'Jawa Barat',
            'city' => 'Bandung',
            'urgency_level' => 'normal',
            'review_status' => 'pending',
            'publication_status' => 'unpublished',
            'expires_at' => now()->addDays(25),
            'initial_expires_at' => now()->addDays(25),
        ]);
    }

    private function makeAdoptionApplication(AdoptionAnnouncement $announcement, User $applicant, string $status = 'pending'): AdoptionApplication
    {
        return AdoptionApplication::create([
            'adoption_announcement_id' => $announcement->id,
            'applicant_id' => $applicant->id,
            'reason' => 'Ingin merawat dengan penuh kasih.',
            'experience' => 'Berpengalaman memelihara hewan.',
            'living_environment' => 'Rumah berhalaman aman.',
            'care_plan' => 'Pakan berkualitas dan cek dokter hewan.',
            'status' => $status,
            'submitted_at' => now(),
        ]);
    }

    public function test_adoption_application_narratives_reject_numeric_only_and_accept_numbers_in_text(): void
    {
        $announcement = $this->createPendingAnnouncement('Simba', 'adopsi-simba-validasi');
        $announcement->update([
            'review_status' => 'approved',
            'publication_status' => 'published',
            'published_at' => now(),
        ]);

        $applicationUrl = route('member.applications.store', $announcement->slug);
        $payload = [
            'applicant_phone' => '081298765432',
            'applicant_age' => 25,
            'applicant_address' => 'Jl. Kenanga No. 2',
            'applicant_city' => 'Jakarta Selatan',
            'housing_type' => 'Rumah Sendiri',
            'housing_permission' => 'yes',
            'has_pet_experience' => 'yes',
            'reason' => 'Saya ingin memberi rumah aman untuk Simba dan merawatnya setiap hari.',
            'care_plan' => 'Saya akan membawa Simba ke klinik dalam 24 jam jika sakit.',
            'financial_readiness' => 'Saya siapkan Rp 500.000 per bulan untuk pakan dan vaksin.',
        ];

        foreach (['reason', 'care_plan', 'financial_readiness'] as $field) {
            $numericOnlyPayload = $payload;
            $numericOnlyPayload[$field] = str_repeat('1234567890', 2);

            $this->withSession([])
                ->actingAs($this->adopter)
                ->from(route('member.applications.create', $announcement->slug))
                ->post($applicationUrl, $numericOnlyPayload)
                ->assertSessionHasErrors($field);
        }

        $this->withSession([])
            ->actingAs($this->adopter)
            ->post($applicationUrl, $payload)
            ->assertSessionHas('success');

        $this->assertDatabaseHas('adoption_applications', [
            'adoption_announcement_id' => $announcement->id,
            'applicant_id' => $this->adopter->id,
        ]);
    }

    public function test_announcement_approve_publishes_to_catalog_removes_from_pending_and_prevents_duplicates(): void
    {
        $announcement = $this->createPendingAnnouncement('Milo', 'adopsi-milo');

        // Confirm review show page renders targetForm properly
        $this->actingAs($this->petugas)
            ->get(route('announcement-reviews.show', $announcement))
            ->assertOk()
            ->assertSee("targetForm: '#form-approve'", false)
            ->assertSee("targetForm: '#form-revision'", false)
            ->assertSee("targetForm: '#form-reject'", false);

        // Approve
        $this->actingAs($this->petugas)
            ->patch(route('announcement-reviews.approve', $announcement), [
                'notes' => 'Data lengkap dan memenuhi syarat.',
            ])
            ->assertRedirect(route('announcement-reviews.index'))
            ->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('approved', $announcement->review_status);
        $this->assertSame('published', $announcement->publication_status);
        $this->assertNotNull($announcement->published_at);

        // Appears in public catalog
        $this->get(route('public.announcements.index'))
            ->assertOk()
            ->assertSee('Milo');

        // Disappears from pending review queue
        $this->actingAs($this->petugas)
            ->get(route('announcement-reviews.index', ['status' => 'pending']))
            ->assertOk()
            ->assertDontSee('Milo');

        // Owner receives approval notification
        $notif = $this->owner->notifications()
            ->where('type', AnnouncementStatusNotification::class)
            ->first();
        $this->assertNotNull($notif);
        $this->assertSame('approved', $notif->data['status']);

        // Review & History saved with actor identity
        $this->assertDatabaseHas('announcement_reviews', [
            'adoption_announcement_id' => $announcement->id,
            'reviewer_id' => $this->petugas->id,
            'decision' => 'approved',
        ]);
        $this->assertDatabaseHas('announcement_change_histories', [
            'adoption_announcement_id' => $announcement->id,
            'changed_by' => $this->petugas->id,
            'new_value' => 'approved / published',
        ]);

        // Double-approve is blocked (no duplicate review or notification)
        $this->actingAs($this->superAdmin)
            ->patch(route('announcement-reviews.approve', $announcement))
            ->assertSessionHasErrors('announcement');

        $this->assertSame(1, AnnouncementReview::where('adoption_announcement_id', $announcement->id)->count());
        $this->assertSame(1, $this->owner->notifications()->where('type', AnnouncementStatusNotification::class)->count());
    }

    public function test_announcement_revision_and_member_resubmission_returns_to_pending_queue(): void
    {
        Storage::fake('public');
        $announcement = $this->createPendingAnnouncement('Coco', 'adopsi-coco');

        // Petugas requests revision (requires notes)
        $this->actingAs($this->petugas)
            ->patch(route('announcement-reviews.request-revision', $announcement), [
                'notes' => 'Mohon perjelas deskripsi kondisi kesehatan hewan.',
            ])
            ->assertRedirect(route('announcement-reviews.index'))
            ->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('revision_requested', $announcement->review_status);
        $this->assertSame('unpublished', $announcement->publication_status);

        // Exits pending queue
        $this->actingAs($this->petugas)
            ->get(route('announcement-reviews.index', ['status' => 'pending']))
            ->assertOk()
            ->assertDontSee('Coco');

        // Owner receives notification containing revision notes
        $notif = $this->owner->notifications()
            ->where('type', AnnouncementStatusNotification::class)
            ->first();
        $this->assertNotNull($notif);
        $this->assertSame('revision_requested', $notif->data['status']);
        $this->assertStringContainsString('Mohon perjelas deskripsi kondisi kesehatan hewan.', $notif->data['notes']);

        // Owner sees revision notes on management page
        $this->actingAs($this->owner)
            ->get(route('member.animals.show', $announcement->animal))
            ->assertOk()
            ->assertSee('Mohon perjelas deskripsi kondisi kesehatan hewan.');

        // Duplicate revision request is blocked
        $this->actingAs($this->superAdmin)
            ->patch(route('announcement-reviews.request-revision', $announcement), [
                'notes' => 'Catatan ulang.',
            ])
            ->assertSessionHasErrors('announcement');

        // Member edits and resubmits announcement
        $this->actingAs($this->owner)
            ->put(route('member.animals.update', $announcement->animal), [
                'animal_category_id' => $this->category->id,
                'animal_type_id' => $this->type->id,
                'name' => 'Coco Revisi',
                'sex' => 'female',
                'age_description' => '1.5 Tahun',
                'health_condition' => 'Sehat dan sudah diperiksa dokter hewan.',
                'vaccination_status' => 'complete',
                'sterilization_status' => 'sterilized',
                'description' => 'Sudah diperbaiki lengkap sesuai catatan petugas.',
                'title' => 'Adopsi Coco Revisi',
                'story' => 'Coco dirawat dengan baik sejak kecil dan terbiasa di dalam rumah.',
                'adoption_reason' => 'Pemilik pindah tugas ke luar kota.',
                'adoption_requirements' => 'Adopter wajib menyayangi satwa dan memiliki lingkungan aman.',
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'district' => 'Coblong',
                'expires_at' => now()->addDays(25)->toDateString(),
                'photo_consent' => '1',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('pending', $announcement->review_status);

        // Back in pending queue
        $this->actingAs($this->petugas)
            ->get(route('announcement-reviews.index', ['status' => 'pending']))
            ->assertOk()
            ->assertSee('Coco Revisi');
    }

    public function test_announcement_rejection_removes_from_pending_hides_from_public_and_notifies_owner(): void
    {
        $announcement = $this->createPendingAnnouncement('Rocky', 'adopsi-rocky');

        // Empty notes rejected by validation
        $this->actingAs($this->superAdmin)
            ->patch(route('announcement-reviews.reject', $announcement), ['notes' => ''])
            ->assertSessionHasErrors('notes');

        // Valid rejection
        $this->actingAs($this->superAdmin)
            ->patch(route('announcement-reviews.reject', $announcement), [
                'notes' => 'Indikasi jual beli komersial yang melanggar kebijakan.',
            ])
            ->assertRedirect(route('announcement-reviews.index'))
            ->assertSessionHas('success');

        $announcement->refresh();
        $this->assertSame('rejected', $announcement->review_status);
        $this->assertSame('unpublished', $announcement->publication_status);

        // Not in public catalog & not in pending queue
        $this->get(route('public.announcements.index'))->assertOk()->assertDontSee('Rocky');
        $this->actingAs($this->superAdmin)
            ->get(route('announcement-reviews.index', ['status' => 'pending']))
            ->assertOk()
            ->assertDontSee('Rocky');

        // Owner receives rejection notification with reason
        $notif = $this->owner->notifications()->where('type', AnnouncementStatusNotification::class)->first();
        $this->assertNotNull($notif);
        $this->assertSame('rejected', $notif->data['status']);
        $this->assertSame('Indikasi jual beli komersial yang melanggar kebijakan.', $notif->data['notes']);

        // Owner sees rejection info on management page
        $this->actingAs($this->owner)
            ->get(route('member.animals.show', $announcement->animal))
            ->assertOk()
            ->assertSee('Indikasi jual beli komersial yang melanggar kebijakan.');

        // Duplicate reject blocked
        $this->actingAs($this->superAdmin)
            ->patch(route('announcement-reviews.reject', $announcement), [
                'notes' => 'Tolak ulang.',
            ])
            ->assertSessionHasErrors('announcement');
    }

    public function test_application_review_in_review_revision_rejection_and_approval_with_handover_creation(): void
    {
        $announcement = $this->createPendingAnnouncement('Luna', 'adopsi-luna');
        $announcement->update([
            'review_status' => 'approved',
            'publication_status' => 'published',
            'published_at' => now(),
        ]);

        $app1 = $this->makeAdoptionApplication($announcement, $this->adopter);
        $app2 = $this->makeAdoptionApplication($announcement, $this->otherMember);

        // Petugas review show page renders targetForm properly
        $this->actingAs($this->petugas)
            ->get(route('petugas.applications.show', $app1))
            ->assertOk()
            ->assertSee("targetForm: '#form-approve-app'", false)
            ->assertSee("targetForm: '#form-review-app'", false)
            ->assertSee("targetForm: '#form-revision-app'", false)
            ->assertSee("targetForm: '#form-reject-app'", false);

        // 1. Mark in_review
        $this->actingAs($this->petugas)
            ->patch(route('petugas.applications.update-status', $app1), [
                'status' => 'in_review',
                'notes' => 'Sedang verifikasi wawancara WhatsApp.',
            ])
            ->assertRedirect(route('petugas.applications.show', $app1))
            ->assertSessionHas('success');

        $app1->refresh();
        $this->assertSame('in_review', $app1->status);
        $this->assertTrue(
            $this->adopter->notifications()
                ->where('type', AdoptionApplicationNotification::class)
                ->where('data->status', 'in_review')
                ->exists()
        );

        // 2. Request revision on app1
        $this->actingAs($this->superAdmin)
            ->patch(route('petugas.applications.update-status', $app1), [
                'status' => 'revision_requested',
                'notes' => 'Mohon unggah ulang foto KTP yang lebih jelas.',
            ])
            ->assertRedirect();

        $app1->refresh();
        $this->assertSame('revision_requested', $app1->status);
        $revNotif = $this->adopter->notifications()
            ->where('type', AdoptionApplicationNotification::class)
            ->where('data->status', 'revision_requested')
            ->first();
        $this->assertNotNull($revNotif);
        $this->assertSame('Mohon unggah ulang foto KTP yang lebih jelas.', $revNotif->data['notes']);

        // 3. Reject app2 -> cannot be approved or moved to handover afterwards
        $this->actingAs($this->petugas)
            ->patch(route('petugas.applications.update-status', $app2), [
                'status' => 'rejected',
                'notes' => 'Lingkungan tempat tinggal belum memenuhi syarat keamanan.',
            ])
            ->assertRedirect();

        $app2->refresh();
        $this->assertSame('rejected', $app2->status);
        $this->assertNull($app2->handover);
        $rejNotif = $this->otherMember->notifications()
            ->where('type', AdoptionApplicationNotification::class)
            ->where('data->status', 'rejected')
            ->first();
        $this->assertNotNull($rejNotif);
        $this->assertSame('Lingkungan tempat tinggal belum memenuhi syarat keamanan.', $rejNotif->data['notes']);

        // Rejected app cannot be approved
        $this->actingAs($this->superAdmin)
            ->patch(route('petugas.applications.update-status', $app2), [
                'status' => 'approved',
                'notes' => 'Coba setujui paksa.',
            ])
            ->assertSessionHasErrors('status');
        $this->assertNull(AdoptionHandover::where('adoption_application_id', $app2->id)->first());

        // 4. Approve app1 -> creates handover without duplication
        $this->actingAs($this->superAdmin)
            ->patch(route('petugas.applications.update-status', $app1), [
                'status' => 'approved',
                'notes' => 'Selamat, Anda dinyatakan layak.',
            ])
            ->assertRedirect();

        $app1->refresh();
        $this->assertSame('approved', $app1->status);
        $handovers = AdoptionHandover::where('adoption_application_id', $app1->id)->get();
        $this->assertCount(1, $handovers);
        $this->assertSame('waiting_confirmation', $handovers->first()->status);

        // Double approve blocked
        $this->actingAs($this->petugas)
            ->patch(route('petugas.applications.update-status', $app1), [
                'status' => 'approved',
                'notes' => 'Setujui lagi.',
            ])
            ->assertSessionHasErrors('status');
        $this->assertCount(1, AdoptionHandover::where('adoption_application_id', $app1->id)->get());

        // History saved with actor
        $this->assertDatabaseHas('adoption_status_histories', [
            'adoption_application_id' => $app1->id,
            'changed_by' => $this->superAdmin->id,
            'new_status' => 'approved',
        ]);
    }

    public function test_handover_requires_both_confirmations_before_staff_validation_and_enforces_authorization(): void
    {
        $announcement = $this->createPendingAnnouncement('Neko', 'adopsi-neko');
        $announcement->update([
            'review_status' => 'approved',
            'publication_status' => 'published',
            'published_at' => now(),
        ]);

        $app = $this->makeAdoptionApplication($announcement, $this->adopter);
        $otherApp = $this->makeAdoptionApplication($announcement, $this->otherMember);

        $this->actingAs($this->petugas)
            ->patch(route('petugas.applications.update-status', $app), [
                'status' => 'approved',
            ])
            ->assertRedirect();

        $handover = AdoptionHandover::where('adoption_application_id', $app->id)->firstOrFail();

        // Staff CANNOT complete handover when 0 confirmations exist
        $this->actingAs($this->superAdmin)
            ->patch(route('handovers.staff-complete', $handover))
            ->assertSessionHas('error');
        $this->assertSame('waiting_confirmation', $handover->fresh()->status);
        $this->assertSame('published', $announcement->fresh()->publication_status);

        // Unauthorized Member cannot access review/handover endpoints
        $this->actingAs($this->otherMember)
            ->patch(route('announcement-reviews.approve', $announcement))
            ->assertForbidden();
        $this->actingAs($this->otherMember)
            ->patch(route('petugas.applications.update-status', $app), ['status' => 'approved'])
            ->assertForbidden();
        $this->actingAs($this->otherMember)
            ->get(route('handovers.show', $handover))
            ->assertForbidden();
        $this->actingAs($this->adopter)
            ->post(route('handovers.confirm-owner', $handover))
            ->assertForbidden();
        $this->actingAs($this->owner)
            ->post(route('handovers.confirm-adopter', $handover))
            ->assertForbidden();

        // Owner confirms handover
        $this->actingAs($this->owner)
            ->post(route('handovers.confirm-owner', $handover), [
                'notes' => 'Hewan diserahkan dalam kondisi sehat.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $handover->refresh();
        $this->assertNotNull($handover->owner_confirmed_at);
        $this->assertSame($this->owner->id, $handover->owner_confirmed_by);
        $this->assertSame('partially_confirmed', $handover->status);

        // Staff STILL CANNOT complete when only owner confirmed
        $this->actingAs($this->petugas)
            ->patch(route('handovers.staff-complete', $handover))
            ->assertSessionHas('error');
        $this->assertSame('partially_confirmed', $handover->fresh()->status);
        $this->assertSame('published', $announcement->fresh()->publication_status);

        // Adopter confirms receipt
        $this->actingAs($this->adopter)
            ->post(route('handovers.confirm-adopter', $handover), [
                'notes' => 'Hewan diterima dengan selamat.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $handover->refresh();
        $this->assertNotNull($handover->adopter_confirmed_at);
        $this->assertSame($this->adopter->id, $handover->adopter_confirmed_by);
        $this->assertSame('partially_confirmed', $handover->status);

        // Staff now sees validation button & completes handover
        $this->actingAs($this->superAdmin)
            ->get(route('handovers.show', $handover))
            ->assertOk()
            ->assertSee('Validasi &amp; Nyatakan Resmi Teradopsi', false);

        $this->actingAs($this->superAdmin)
            ->patch(route('handovers.staff-complete', $handover), [
                'staff_notes' => 'Validasi lengkap oleh Super Admin.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $handover->refresh();
        $this->assertSame('completed', $handover->status);
        $this->assertSame($this->superAdmin->id, $handover->staff_completed_by);
        $this->assertNotNull($handover->staff_validated_at);
        $this->assertNotNull($handover->completed_at);
        $this->assertSame('adopted', $announcement->fresh()->publication_status);
        $this->assertSame('cancelled', $otherApp->fresh()->status);

        // Both parties received completion notification
        $this->assertTrue(
            $this->owner->notifications()
                ->where('type', AdoptionHandoverNotification::class)
                ->where('data->event', 'completed')
                ->exists()
        );
        $this->assertTrue(
            $this->adopter->notifications()
                ->where('type', AdoptionHandoverNotification::class)
                ->where('data->event', 'completed')
                ->exists()
        );

        // ActivityLog recorded
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => 'AdoptionHandover',
            'subject_id' => $handover->id,
            'action' => 'handover_staff_completed',
            'user_id' => $this->superAdmin->id,
        ]);
    }
}
