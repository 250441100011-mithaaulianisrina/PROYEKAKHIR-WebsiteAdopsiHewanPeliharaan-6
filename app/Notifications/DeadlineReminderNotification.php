<?php

namespace App\Notifications;

use App\Models\AdoptionAnnouncement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class DeadlineReminderNotification extends Notification
{
    use Queueable;

    public function __construct(
        public AdoptionAnnouncement $announcement,
        public int $remainingDays,
        public string $recipientRole = 'Member'
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $animalName = $this->announcement->animal->name ?? $this->announcement->title;
        $deadlineWib = $this->announcement->deadlineAtWib();
        $deadlineFormatted = $deadlineWib
            ? $deadlineWib->translatedFormat('d M Y, H:i') . ' WIB'
            : '-';

        $urgencyLabel = match ($this->announcement->urgency_level) {
            'very_urgent' => 'Sangat Mendesak',
            'urgent' => 'Mendesak',
            default => 'Normal',
        };

        $daysText = $this->remainingDays === 0
            ? 'hari ini'
            : "dalam {$this->remainingDays} hari";

        $message = "Pengumuman adopsi {$animalName} akan mencapai batas waktu {$daysText} ({$deadlineFormatted}). "
            . "Urgensi: {$urgencyLabel}. Sampai saat ini proses adopsi belum selesai. "
            . "Silakan persiapkan langkah berikutnya dan pertimbangkan koordinasi dengan mitra AnimalFriends apabila diperlukan.";

        $url = match ($this->recipientRole) {
            'Super Admin' => route('super-admin.announcements.show', $this->announcement),
            'Petugas' => route('petugas.coordinations.index'),
            default => route('public.announcements.show', $this->announcement->slug),
        };

        $clampedDays = max(0, (int) $this->remainingDays);

        return [
            'type' => 'deadline_h5_reminder',
            'title' => "Pengingat Deadline H-{$clampedDays}",
            'message' => $message,
            'announcement_id' => $this->announcement->id,
            'animal_name' => $animalName,
            'urgency' => $urgencyLabel,
            'deadline_wib' => $deadlineFormatted,
            'remaining_days' => $this->remainingDays,
            'url' => $url,
        ];
    }
}
