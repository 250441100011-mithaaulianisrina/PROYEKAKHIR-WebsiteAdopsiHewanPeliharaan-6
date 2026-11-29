<?php

namespace Tests\Feature;

use App\Models\AdoptionAnnouncement;
use App\Models\Animal;
use App\Models\AnimalCategory;
use App\Models\AnimalType;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

/**
 * Pengingat deadline dikirim SETIAP HARI dari H-5 sampai H-0 (WIB),
 * hanya untuk pengumuman mendesak, dan label "H-N" selalu sesuai hari pengiriman.
 */
class DailyDeadlineReminderTest extends TestCase
{
    use RefreshDatabase;

    private const TZ = 'Asia/Jakarta';

    private User $admin;

    private User $petugas;

    private User $owner;

    private AnimalType $type;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->admin = User::factory()->create(['is_active' => true]);
        $this->admin->assignRole('Super Admin');

        $this->petugas = User::factory()->create(['is_active' => true]);
        $this->petugas->assignRole('Petugas');

        $this->owner = User::factory()->create(['is_active' => true]);
        $this->owner->assignRole('Member');

        $category = AnimalCategory::create(['name' => 'Mamalia', 'slug' => 'mamalia', 'is_active' => true]);
        $this->type = AnimalType::create([
            'animal_category_id' => $category->id,
            'name' => 'Kucing',
            'slug' => 'kucing',
            'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /** Batas waktu: 3 Desember 2026 pukul 17:00 WIB. */
    private function deadline(): Carbon
    {
        return Carbon::create(2026, 12, 3, 17, 0, 0, self::TZ);
    }

    private function at(int $month, int $day, int $hour = 9): void
    {
        Carbon::setTestNow(Carbon::create(2026, $month, $day, $hour, 0, 0, self::TZ));
    }

    private function makeAnnouncement(string $urgency = 'urgent', ?Carbon $expiresAt = null): AdoptionAnnouncement
    {
        $animal = Animal::create([
            'user_id' => $this->owner->id,
            'animal_type_id' => $this->type->id,
            'name' => 'Mochi',
            'sex' => 'female',
            'age_description' => '1 tahun',
            'description' => 'Kucing jinak dan sehat.',
            'health_condition' => 'Sehat',
            'vaccination_status' => 'complete',
            'sterilization_status' => 'sterilized',
        ]);

        return AdoptionAnnouncement::create([
            'animal_id' => $animal->id,
            'title' => 'Cari Adopter untuk Mochi',
            'slug' => 'cari-adopter-mochi',
            'story' => 'Mochi butuh rumah baru.',
            'adoption_reason' => 'Pindah tugas.',
            'adoption_requirements' => 'Sayang hewan.',
            'urgency_level' => $urgency,
            'province' => 'Jawa Timur',
            'city' => 'Surabaya',
            'expires_at' => $expiresAt ?? $this->deadline(),
            'review_status' => 'approved',
            'publication_status' => 'published',
        ]);
    }

    private function runReminders(): void
    {
        Artisan::call('animals:send-h5-reminders');
    }

    private function titles(User $user): array
    {
        // reorder(): relasi notifications() bawaan Laravel sudah latest(), di sini dibalik jadi kronologis.
        return $user->fresh()->notifications()
            ->reorder('created_at')
            ->get()
            ->map(fn ($n) => $n->data['title'])
            ->all();
    }

    public function test_reminder_is_sent_every_day_from_h5_to_h0_with_accurate_labels(): void
    {
        $this->makeAnnouncement();

        // H-6: belum masuk jendela pengingat
        $this->at(11, 27);
        $this->runReminders();
        $this->assertSame([], $this->titles($this->admin));

        // H-5 s.d. H-0: satu notifikasi baru setiap hari
        foreach ([[11, 28], [11, 29], [11, 30], [12, 1], [12, 2], [12, 3]] as [$m, $d]) {
            $this->at($m, $d);
            $this->runReminders();
        }

        $expected = [
            'Pengingat Deadline H-5',
            'Pengingat Deadline H-4',
            'Pengingat Deadline H-3',
            'Pengingat Deadline H-2',
            'Pengingat Deadline H-1',
            'Pengingat Deadline H-0',
        ];

        $this->assertSame($expected, $this->titles($this->admin));
        $this->assertSame($expected, $this->titles($this->petugas));
        $this->assertSame($expected, $this->titles($this->owner));
    }

    public function test_scheduler_running_hourly_does_not_duplicate_within_the_same_day(): void
    {
        $this->makeAnnouncement();

        foreach ([0, 6, 9, 13, 17, 23] as $hour) {
            $this->at(11, 28, $hour);
            $this->runReminders();
        }

        $this->assertSame(['Pengingat Deadline H-5'], $this->titles($this->admin));
    }

    public function test_label_matches_the_day_it_was_sent_even_if_first_run_is_late(): void
    {
        // Kasus yang dilaporkan: pengingat pertama baru terkirim saat H-4, lalu masuk H-3.
        $this->makeAnnouncement();

        $this->at(11, 29);
        $this->runReminders();
        $this->assertSame(['Pengingat Deadline H-4'], $this->titles($this->admin));

        $this->at(11, 30);
        $this->runReminders();
        $this->assertSame(
            ['Pengingat Deadline H-4', 'Pengingat Deadline H-3'],
            $this->titles($this->admin)
        );
    }

    public function test_no_reminder_after_deadline_has_passed(): void
    {
        $this->makeAnnouncement();

        $this->at(12, 4, 8);
        $this->runReminders();

        // Notifikasi Terlewati dikirim tepat satu kali saat melewati deadline
        $this->assertSame(['Deadline Terlewati'], $this->titles($this->admin));

        // Menjalankan ulang tidak mengirim duplikat
        $this->runReminders();
        $this->assertSame(['Deadline Terlewati'], $this->titles($this->admin));
    }

    public function test_normal_urgency_announcements_are_not_reminded(): void
    {
        // Deadline > 21 hari (Normal) tidak dikirimi pengingat H-5..H-0
        $this->makeAnnouncement('normal', Carbon::create(2027, 1, 15, 23, 59, 59, self::TZ));

        $this->at(11, 29);
        $this->runReminders();

        $this->assertSame([], $this->titles($this->admin));
        $this->assertSame([], $this->titles($this->owner));
    }

    public function test_very_urgent_announcements_are_reminded(): void
    {
        $this->makeAnnouncement('very_urgent');

        $this->at(11, 30);
        $this->runReminders();

        $this->assertSame(['Pengingat Deadline H-3'], $this->titles($this->admin));
    }

    public function test_extending_the_deadline_recalculates_and_resends_on_the_same_day(): void
    {
        $announcement = $this->makeAnnouncement();

        $this->at(11, 30);
        $this->runReminders();
        $this->assertSame(['Pengingat Deadline H-3'], $this->titles($this->admin));

        // Deadline dimajukan jadi besok (H-1); pengingat harus dihitung ulang walau masih hari yang sama.
        $announcement->update(['expires_at' => Carbon::create(2026, 12, 1, 17, 0, 0, self::TZ)]);
        $this->runReminders();

        $this->assertSame(
            ['Pengingat Deadline H-3', 'Pengingat Deadline H-1'],
            $this->titles($this->admin)
        );
    }

    public function test_inactive_owner_does_not_receive_reminder_but_staff_still_do(): void
    {
        $this->owner->update(['is_active' => false]);
        $this->makeAnnouncement();

        $this->at(11, 30);
        $this->runReminders();

        $this->assertSame(['Pengingat Deadline H-3'], $this->titles($this->admin));
        $this->assertSame([], $this->titles($this->owner));
    }
}