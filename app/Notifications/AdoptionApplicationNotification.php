<?php

namespace App\Notifications;

use App\Models\AdoptionApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdoptionApplicationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public AdoptionApplication $application,
        public string $event
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $animalName = $this->application->announcement?->animal?->name ?? 'satwa';
        $notes = $this->application->review_notes;
        $notesSuffix = filled($notes) ? ' Catatan: ' . trim($notes) : '';

        $statusMessage = match ($this->application->status) {
            'in_review' => 'Permohonan adopsi Anda untuk "' . $animalName . '" sedang ditinjau oleh Petugas.',
            'approved' => 'Selamat! Permohonan adopsi Anda untuk "' . $animalName . '" disetujui. Silakan lanjutkan ke tahap Serah Terima Adopsi.',
            'revision_requested' => 'Permohonan adopsi Anda untuk "' . $animalName . '" memerlukan perbaikan.' . $notesSuffix,
            'rejected' => 'Mohon maaf, permohonan adopsi Anda untuk "' . $animalName . '" ditolak.' . $notesSuffix,
            default => 'Status permohonan adopsi kamu telah diperbarui menjadi ' . $this->application->status . '.',
        };

        $message = match ($this->event) {
            'new_application' => 'Ada permohonan adopsi baru untuk pengumuman "' . $this->application->announcement->title . '".',
            'status_updated' => $statusMessage,
            default => 'Ada pembaruan terkait permohonan adopsi kamu.',
        };

        return [
            'type' => 'adoption_application',
            'event' => $this->event,
            'application_id' => $this->application->id,
            'announcement_id' => $this->application->adoption_announcement_id,
            'applicant_id' => $this->application->applicant_id,
            'status' => $this->application->status,
            'notes' => $notes,
            'message' => $message,
        ];
    }
}
