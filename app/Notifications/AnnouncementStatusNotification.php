<?php

namespace App\Notifications;

use App\Models\AdoptionAnnouncement;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AnnouncementStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public AdoptionAnnouncement $announcement,
        public string $status,
        public ?string $notes = null
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = match ($this->status) {
            'approved' => 'Pengumuman adopsi "' . $this->announcement->title . '" telah disetujui.',
            'rejected' => 'Pengumuman adopsi "' . $this->announcement->title . '" ditolak.',
            'revision_requested' => 'Pengumuman adopsi "' . $this->announcement->title . '" perlu diperbaiki. Silakan periksa catatan dari Petugas.',
            'deadline_updated' => 'Deadline pengumuman adopsi "' . $this->announcement->title . '" telah diperbarui oleh tim AnimalFriends.',
            'urgency_updated' => 'Tingkat urgensi pengumuman adopsi "' . $this->announcement->title . '" telah diperbarui.',
            default => 'Status pengumuman adopsi "' . $this->announcement->title . '" telah diperbarui.',
        };

        return [
            'type' => 'announcement_status',
            'announcement_id' => $this->announcement->id,
            'announcement_title' => $this->announcement->title,
            'status' => $this->status,
            'message' => $message,
            'notes' => $this->notes,
        ];
    }
}
