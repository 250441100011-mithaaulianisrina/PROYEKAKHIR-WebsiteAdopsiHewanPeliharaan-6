<?php

namespace App\Notifications;

use App\Models\AdoptionHandover;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdoptionHandoverNotification extends Notification
{
    use Queueable;

    public function __construct(
        public AdoptionHandover $handover,
        public string $event
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $message = match ($this->event) {
            'owner_confirmed' => 'Pemilik hewan telah mengonfirmasi serah terima adopsi.',
            'adopter_confirmed' => 'Adopter telah mengonfirmasi penerimaan hewan.',
            'completed' => 'Proses serah terima adopsi telah selesai.',
            default => 'Ada pembaruan terkait proses serah terima adopsi.',
        };

        return [
            'type' => 'adoption_handover',
            'event' => $this->event,
            'handover_id' => $this->handover->id,
            'application_id' => $this->handover->adoption_application_id,
            'status' => $this->handover->status,
            'message' => $message,
        ];
    }
}
