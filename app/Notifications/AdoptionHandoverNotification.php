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
        $animalName = $this->handover->application?->announcement?->animal?->name ?? 'satwa';

        $message = match ($this->event) {
            'ready_for_handover_owner' => "Permohonan adopsi untuk {$animalName} telah disetujui. Silakan koordinasi serah terima dan konfirmasi penyerahan hewan.",
            'ready_for_handover_adopter' => "Selamat! Permohonan adopsi Anda untuk {$animalName} disetujui. Silakan lanjutkan koordinasi dan konfirmasi penerimaan hewan.",
            'owner_confirmed' => "Pemilik hewan telah mengonfirmasi penyerahan {$animalName}. Silakan konfirmasi penerimaan jika hewan sudah Anda terima.",
            'owner_confirmed_by_staff' => "Petugas telah mencatat konfirmasi penyerahan {$animalName} atas nama pemilik.",
            'adopter_confirmed' => "Adopter telah mengonfirmasi penerimaan {$animalName}.",
            'adopter_confirmed_by_staff' => "Petugas telah mencatat konfirmasi penerimaan {$animalName} atas nama adopter.",
            'ready_for_validation' => "Pemilik dan adopter telah mengonfirmasi serah terima {$animalName}. Transaksi siap untuk validasi akhir.",
            'completed' => "Serah terima {$animalName} telah divalidasi Petugas dan berstatus Resmi Teradopsi.",
            default => "Ada pembaruan terkait proses serah terima adopsi {$animalName}.",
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
