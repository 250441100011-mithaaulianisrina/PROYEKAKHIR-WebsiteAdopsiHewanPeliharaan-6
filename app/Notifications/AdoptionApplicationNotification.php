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
        $message = match ($this->event) {
            'new_application' => 'Ada permohonan adopsi baru untuk pengumuman "' . $this->application->announcement->title . '".',
            'status_updated' => 'Status permohonan adopsi kamu telah diperbarui menjadi ' . $this->application->status . '.',
            default => 'Ada pembaruan terkait permohonan adopsi kamu.',
        };

        return [
            'type' => 'adoption_application',
            'event' => $this->event,
            'application_id' => $this->application->id,
            'announcement_id' => $this->application->adoption_announcement_id,
            'applicant_id' => $this->application->applicant_id,
            'status' => $this->application->status,
            'message' => $message,
        ];
    }
}
