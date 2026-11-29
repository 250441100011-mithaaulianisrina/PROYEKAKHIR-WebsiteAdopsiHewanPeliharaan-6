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
        $notesSuffix = filled($this->notes) ? ' Catatan: ' . trim($this->notes) : '';
        $animalName = $this->announcement->animal?->name ?? 'satwa';
        $memberName = $this->announcement->animal?->user?->name ?? 'Member';

        $message = match ($this->status) {
            'approved' => 'Pengumuman adopsi "' . $this->announcement->title . '" telah disetujui dan diterbitkan ke katalog publik.',
            'rejected' => 'Pengumuman adopsi "' . $this->announcement->title . '" ditolak.' . $notesSuffix,
            'revision_requested' => 'Pengumuman adopsi "' . $this->announcement->title . '" perlu diperbaiki.' . $notesSuffix,
            'resubmitted' => "Member {$memberName} telah memperbaiki dan mengirim ulang pengumuman \"{$this->announcement->title}\" untuk hewan {$animalName}.",
            'deadline_updated' => 'Deadline pengumuman adopsi "' . $this->announcement->title . '" telah diperbarui oleh tim AnimalFriends.',
            'urgency_updated' => 'Tingkat urgensi pengumuman adopsi "' . $this->announcement->title . '" telah diperbarui.',
            default => 'Status pengumuman adopsi "' . $this->announcement->title . '" telah diperbarui.',
        };

        return [
            'type' => 'announcement_status',
            'announcement_id' => $this->announcement->id,
            'announcement_title' => $this->announcement->title,
            'animal_name' => $animalName,
            'member_name' => $memberName,
            'status' => $this->status,
            'message' => $message,
            'notes' => $this->notes,
            'action_url' => $this->status === 'resubmitted'
                ? route('announcement-reviews.show', $this->announcement)
                : null,
            'action_label' => $this->status === 'resubmitted'
                ? 'Periksa Pengumuman'
                : null,
        ];
    }
}
