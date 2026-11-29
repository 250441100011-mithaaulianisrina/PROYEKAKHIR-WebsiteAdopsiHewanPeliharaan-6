<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\AdoptionApplication;
use App\Models\AdoptionHandover;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HandoverWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $petugas;
    private User $memberA;
    private User $memberB;
    private User $memberC;
    private AdoptionAnnouncement $announcement;
    private AdoptionApplication $application;
    private AdoptionApplication $otherApplication;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);

        $this->superAdmin = User::factory()->create(['name' => 'Super Admin Test']);
        $this->superAdmin->assignRole('Super Admin');

        $this->petugas = User::factory()->create(['name' => 'Petugas Test']);
        $this->petugas->assignRole('Petugas');

        $this->memberA = User::factory()->create(['name' => 'Member A Pemilik']);
        $this->memberA->assignRole('Member');

        $this->memberB = User::factory()->create(['name' => 'Member B Adopter']);
        $this->memberB->assignRole('Member');

        $this->memberC = User::factory()->create(['name' => 'Member C Lain']);
        $this->memberC->assignRole('Member');

        $category = AnimalCategory::create(['name' => 'Mamalia', 'slug' => 'mamalia']);
        $type = AnimalType::create([
            'animal_category_id' => $category->id,
            'name' => 'Kucing',
            'slug' => 'kucing',
        ]);

        $animal = Animal::create([
            'user_id' => $this->memberA->id,
            'animal_type_id' => $type->id,
            'name' => 'Mochi',
            'sex' => 'female',
            'age_description' => '1 Tahun',
            'description' => 'Kucing ramah dan sehat.',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'Sudah Vaksin',
            'sterilization_status' => 'Sudah Steril',
        ]);

        $this->announcement = AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Adopsi Mochi Kucing Manis',
            'slug' => 'adopsi-mochi-kucing-manis',
            'province' => 'DKI Jakarta',
            'city' => 'Jakarta',
            'urgency_level' => 'normal',
            'review_status' => 'approved',
            'publication_status' => 'published',
            'published_at' => now(),
        ]);

        $this->application = AdoptionApplication::create([
            'adoption_announcement_id' => $this->announcement->id,
            'applicant_id' => $this->memberB->id,
            'reason' => 'Ingin merawat Mochi dengan penuh kasih.',
            'experience' => 'Berpengalaman memelihara kucing 3 tahun.',
            'living_environment' => 'Rumah berhalaman aman.',
            'care_plan' => 'Pakan berkualitas dan kontrol dokter hewan rutin.',
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        $this->otherApplication = AdoptionApplication::create([
            'adoption_announcement_id' => $this->announcement->id,
            'applicant_id' => $this->memberC->id,
            'reason' => 'Ingin mengadopsi juga.',
            'experience' => 'Pemula.',
            'living_environment' => 'Apartemen.',
            'care_plan' => 'Rutin.',
            'status' => 'pending',
            'submitted_at' => now(),
        ]);
    }

    public function test_complete_four_stage_handover_workflow_and_permissions(): void
    {
        // 1. Petugas approves Member B's application -> Handover created + Notifications sent
        $this->actingAs($this->petugas)
            ->patch(route('petugas.applications.update-status', $this->application), [
                'status' => 'approved',
                'notes' => 'Berkas lengkap dan layak.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $handover = AdoptionHandover::where('adoption_application_id', $this->application->id)->firstOrFail();
        $this->assertSame('waiting_confirmation', $handover->status);

        // Owner and Adopter received handover ready notifications; Member C did not
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->memberA->id,
            'type' => \App\Notifications\AdoptionHandoverNotification::class,
        ]);
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $this->memberB->id,
            'type' => \App\Notifications\AdoptionHandoverNotification::class,
        ]);
        $this->assertDatabaseMissing('notifications', [
            'notifiable_id' => $this->memberC->id,
            'type' => \App\Notifications\AdoptionHandoverNotification::class,
        ]);

        // 2. Menu & Index visibility: Member A and Member B see Mochi with their role badge; Member C does not
        $this->actingAs($this->memberA)
            ->get(route('handovers.index'))
            ->assertOk()
            ->assertSee('Serah Terima Adopsi')
            ->assertSee('Mochi')
            ->assertSee('Peran: Pemilik');

        $this->actingAs($this->memberB)
            ->get(route('handovers.index'))
            ->assertOk()
            ->assertSee('Mochi')
            ->assertSee('Peran: Adopter');

        $this->actingAs($this->memberC)
            ->get(route('handovers.index'))
            ->assertOk()
            ->assertDontSee('Mochi');

        // 3. Show page button & role boundaries
        $this->actingAs($this->memberA)
            ->get(route('handovers.show', $handover))
            ->assertOk()
            ->assertSee('Konfirmasi Hewan Telah Diserahkan')
            ->assertDontSee('Konfirmasi Hewan Telah Diterima')
            ->assertDontSee('Validasi &amp; Nyatakan Resmi Teradopsi', false);

        $this->actingAs($this->memberB)
            ->get(route('handovers.show', $handover))
            ->assertOk()
            ->assertSee('Konfirmasi Hewan Telah Diterima')
            ->assertDontSee('Konfirmasi Hewan Telah Diserahkan')
            ->assertDontSee('Validasi &amp; Nyatakan Resmi Teradopsi', false);

        $this->actingAs($this->memberC)->get(route('handovers.show', $handover))->assertForbidden();

        // Cross-role & unauthorized server-side rejections
        $this->actingAs($this->memberA)->post(route('handovers.confirm-adopter', $handover))->assertForbidden();
        $this->actingAs($this->memberB)->post(route('handovers.confirm-owner', $handover))->assertForbidden();
        $this->actingAs($this->memberA)->patch(route('handovers.staff-complete', $handover))->assertForbidden();
        $this->actingAs($this->memberB)->patch(route('handovers.staff-complete', $handover))->assertForbidden();
        $this->actingAs($this->memberC)->post(route('handovers.confirm-owner', $handover))->assertForbidden();
        $this->actingAs($this->memberC)->post(route('handovers.confirm-adopter', $handover))->assertForbidden();

        // 4. Stage 2: Member A confirms handover
        $this->actingAs($this->memberA)
            ->post(route('handovers.confirm-owner', $handover), [
                'notes' => 'Mochi sudah diserahkan beserta buku vaksin.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $handover->refresh();
        $this->assertNotNull($handover->owner_confirmed_at);
        $this->assertSame($this->memberA->id, $handover->owner_confirmed_by);
        $this->assertSame('partially_confirmed', $handover->status);

        // Duplicate owner confirmation blocked
        $this->actingAs($this->memberA)
            ->post(route('handovers.confirm-owner', $handover))
            ->assertSessionHas('error');

        // 5. Stage 3: Member B confirms receipt -> STILL partially_confirmed (NOT auto-completed!)
        $this->actingAs($this->memberB)
            ->post(route('handovers.confirm-adopter', $handover), [
                'notes' => 'Mochi sudah tiba dengan sehat di rumah.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $handover->refresh();
        $this->assertNotNull($handover->adopter_confirmed_at);
        $this->assertSame($this->memberB->id, $handover->adopter_confirmed_by);
        $this->assertSame('partially_confirmed', $handover->status);
        $this->assertNull($handover->completed_at);
        $this->assertSame('published', $this->announcement->fresh()->publication_status);

        // Staff notified that handover is ready for final validation
        $this->assertTrue(
            $this->petugas->notifications()
                ->where('data->event', 'ready_for_validation')
                ->where('data->handover_id', $handover->id)
                ->exists()
        );
        $this->assertTrue(
            $this->superAdmin->notifications()
                ->where('data->event', 'ready_for_validation')
                ->where('data->handover_id', $handover->id)
                ->exists()
        );

        // Duplicate adopter confirmation blocked
        $this->actingAs($this->memberB)
            ->post(route('handovers.confirm-adopter', $handover))
            ->assertSessionHas('error');

        // 6. Stage 4: Petugas performs final validation -> completed ('Resmi Teradopsi')
        $this->actingAs($this->petugas)
            ->patch(route('handovers.staff-complete', $handover), [
                'staff_notes' => 'Terverifikasi lengkap oleh Petugas.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $handover->refresh();
        $this->assertSame('completed', $handover->status);
        $this->assertSame($this->petugas->id, $handover->staff_completed_by);
        $this->assertNotNull($handover->staff_validated_at);
        $this->assertNotNull($handover->completed_at);
        $this->assertSame('adopted', $this->announcement->fresh()->publication_status);
        $this->assertSame('cancelled', $this->otherApplication->fresh()->status);

        // Both Member A and Member B receive completed notification
        $this->assertTrue(
            $this->memberA->notifications()
                ->where('data->event', 'completed')
                ->where('data->handover_id', $handover->id)
                ->exists()
        );
        $this->assertTrue(
            $this->memberB->notifications()
                ->where('data->event', 'completed')
                ->where('data->handover_id', $handover->id)
                ->exists()
        );

        // Activity logs recorded
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => 'AdoptionHandover',
            'subject_id' => $handover->id,
            'action' => 'handover_staff_completed',
        ]);

        // Re-confirming after completed is blocked
        $this->actingAs($this->petugas)
            ->patch(route('handovers.staff-complete', $handover))
            ->assertSessionHas('error');
    }

    public function test_unapproved_application_handover_cannot_be_confirmed(): void
    {
        $handover = AdoptionHandover::create([
            'adoption_application_id' => $this->otherApplication->id,
            'status' => 'waiting_confirmation',
        ]);

        $this->actingAs($this->memberA)
            ->post(route('handovers.confirm-owner', $handover))
            ->assertSessionHas('error');

        $this->actingAs($this->memberC)
            ->post(route('handovers.confirm-adopter', $handover))
            ->assertSessionHas('error');

        $this->actingAs($this->superAdmin)
            ->patch(route('handovers.staff-complete', $handover))
            ->assertSessionHas('error');

        $this->assertSame('waiting_confirmation', $handover->fresh()->status);
    }
}
