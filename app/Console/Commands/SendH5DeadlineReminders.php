<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use App\Models\AdoptionAnnouncement;
use App\Models\User;
use App\Notifications\DeadlineReminderNotification;
use Illuminate\Console\Command;

class SendH5DeadlineReminders extends Command
{
    protected $signature = 'animals:send-h5-reminders';

    protected $description = 'Mengirim notifikasi pengingat deadline adopsi setiap hari dari H-5 sampai H-0 serta saat Terlewati (Asia/Jakarta) ke Super Admin, Petugas, dan Member pemilik';

    public function handle(): int
    {
        $announcements = AdoptionAnnouncement::with(['animal.user'])
            ->where('review_status', 'approved')
            ->where('publication_status', 'published')
            ->whereNotNull('expires_at')
            ->get();

        $superAdmins = User::role('Super Admin')->where('is_active', true)->get();
        $petugasList = User::role('Petugas')->where('is_active', true)->get();

        $sentCount = 0;
        $expiredCount = 0;

        foreach ($announcements as $announcement) {
            /** @var AdoptionAnnouncement $announcement */
            $computedUrgency = $announcement->computedUrgencyStatus();
            if ($announcement->urgency_level !== $computedUrgency) {
                $announcement->update(['urgency_level' => $computedUrgency]);
            }

            $deadlineWib = $announcement->deadlineAtWib();
            $owner = $announcement->animal?->user;
            $animalName = $announcement->animal->name ?? $announcement->title;

            if ($announcement->needsH5NotificationWib()) {
                $remainingDays = max(0, (int) $announcement->daysUntilDeadlineWib());

                foreach ($superAdmins as $admin) {
                    $admin->notify(new DeadlineReminderNotification($announcement, $remainingDays, 'Super Admin', false));
                }

                foreach ($petugasList as $staff) {
                    $staff->notify(new DeadlineReminderNotification($announcement, $remainingDays, 'Petugas', false));
                }

                if ($owner && $owner->is_active) {
                    $owner->notify(new DeadlineReminderNotification($announcement, $remainingDays, 'Member', false));
                }

                $announcement->update([
                    'h5_notified_at' => now(),
                    'h5_notified_deadline' => $deadlineWib,
                ]);

                ActivityLog::create([
                    'user_id' => null,
                    'user_name' => 'Sistem Scheduler (H-5)',
                    'role' => 'System',
                    'action' => 'h5_deadline_reminder_sent',
                    'subject_type' => 'AdoptionAnnouncement',
                    'subject_id' => $announcement->id,
                    'description' => "Notifikasi pengingat H-{$remainingDays} dikirim untuk '{$animalName}' (Batas waktu: " . ($deadlineWib?->format('Y-m-d H:i') ?? '-') . ' WIB).',
                    'properties' => [
                        'remaining_days' => $remainingDays,
                        'deadline_wib' => $deadlineWib?->toIso8601String(),
                        'recipients_count' => $superAdmins->count() + $petugasList->count() + ($owner ? 1 : 0),
                    ],
                    'ip_address' => '127.0.0.1',
                ]);

                $sentCount++;
            } elseif ($announcement->needsExpiredNotificationWib()) {
                foreach ($superAdmins as $admin) {
                    $admin->notify(new DeadlineReminderNotification($announcement, 0, 'Super Admin', true));
                }

                foreach ($petugasList as $staff) {
                    $staff->notify(new DeadlineReminderNotification($announcement, 0, 'Petugas', true));
                }

                if ($owner && $owner->is_active) {
                    $owner->notify(new DeadlineReminderNotification($announcement, 0, 'Member', true));
                }

                $announcement->update([
                    'expired_notified_at' => now(),
                    'expired_notified_deadline' => $deadlineWib,
                ]);

                ActivityLog::create([
                    'user_id' => null,
                    'user_name' => 'Sistem Scheduler (Terlewati)',
                    'role' => 'System',
                    'action' => 'deadline_expired_notified',
                    'subject_type' => 'AdoptionAnnouncement',
                    'subject_id' => $announcement->id,
                    'description' => "Notifikasi deadline Terlewati dikirim untuk '{$animalName}' (Batas waktu: " . ($deadlineWib?->format('Y-m-d H:i') ?? '-') . ' WIB).',
                    'properties' => [
                        'deadline_wib' => $deadlineWib?->toIso8601String(),
                        'recipients_count' => $superAdmins->count() + $petugasList->count() + ($owner ? 1 : 0),
                    ],
                    'ip_address' => '127.0.0.1',
                ]);

                $expiredCount++;
            }
        }

        $this->info("Selesai memeriksa deadline. H-5..H-0 terkirim: {$sentCount} pengumuman. Terlewati terkirim: {$expiredCount} pengumuman.");

        return self::SUCCESS;
    }
}
