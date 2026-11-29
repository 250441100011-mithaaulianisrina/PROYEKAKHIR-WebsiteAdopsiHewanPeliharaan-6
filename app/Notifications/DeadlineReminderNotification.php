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
        public string $recipientRole = 'Member',
        public bool $isExpired = false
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

        $urgencyLabel = $this->announcement->computedUrgencyLabel();
        $clampedDays = max(0, (int) $this->remainingDays);

        if ($this->isExpired) {
            $title = 'Deadline Terlewati';
            $message = in_array($this->recipientRole, ['Super Admin', 'Petugas'], true)
                ? "Pengumuman adopsi {$animalName} telah melewati deadline ({$deadlineFormatted}). Mohon tindak lanjuti dengan meminta konfirmasi kepada pemilik mengenai ketersediaan hewan dan keputusan selanjutnya."
                : "Pengumuman adopsi {$animalName} telah melewati deadline ({$deadlineFormatted}). Mohon konfirmasi apakah hewan masih tersedia, sudah diadopsi melalui pihak lain, atau pengumuman perlu diperpanjang maupun ditindaklanjuti.";
        } else {
            $title = "Pengingat Deadline H-{$clampedDays}";
            if ($clampedDays === 0) {
                $message = "Pengumuman adopsi {$animalName} mencapai batas waktu hari ini ({$deadlineFormatted}). Mohon segera lakukan konfirmasi mengenai ketersediaan hewan. Urgensi: {$urgencyLabel}.";
            } else {
                $message = "Pengumuman adopsi {$animalName} akan berakhir dalam {$clampedDays} hari ({$deadlineFormatted}). Mohon pastikan informasi ketersediaan hewan masih sesuai. Urgensi: {$urgencyLabel}.";
            }
        }

        $url = match ($this->recipientRole) {
            'Super Admin' => route('super-admin.announcements.show', $this->announcement),
            'Petugas' => route('announcement-reviews.show', $this->announcement),
            default => route('public.announcements.show', $this->announcement->slug),
        };

        return [
            'type' => 'deadline_h5_reminder',
            'title' => $title,
            'message' => $message,
            'announcement_id' => $this->announcement->id,
            'animal_name' => $animalName,
            'urgency' => $urgencyLabel,
            'deadline_wib' => $deadlineFormatted,
            'remaining_days' => $clampedDays,
            'is_expired' => $this->isExpired,
            'url' => $url,
        ];
    }
}
