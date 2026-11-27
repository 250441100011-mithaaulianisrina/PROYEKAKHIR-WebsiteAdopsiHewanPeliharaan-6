<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewMessageNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Message $message
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $preview = $this->message->message
            ? mb_substr($this->message->message, 0, 100)
            : '';

        $conversation = $this->message->conversation;
        $animalName = $conversation?->announcement?->animal?->name
            ?? $conversation?->application?->announcement?->animal?->name;

        $senderName = $this->message->sender?->name ?? 'Pengguna';
        $isStaffSender = $this->message->sender?->hasAnyRole(['Super Admin', 'Petugas']) ?? false;

        $title = $isStaffSender
            ? 'Balasan Baru dari Tim AnimalFriends'
            : 'Pesan Baru dari Member';

        $body = $isStaffSender
            ? 'Anda menerima balasan baru dari tim AnimalFriends. Buka konsultasi untuk melihat pesan.'
                . ($preview ? " (\"{$preview}\")" : '')
            : $senderName . ' mengirimkan pesan baru melalui konsultasi AnimalFriends.'
                . ($animalName ? " (Terkait: {$animalName})" : '')
                . ($preview ? " — \"{$preview}\"" : '');

        return [
            'type' => 'new_message',
            'title' => $title,
            'message_id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'url' => route('conversations.show', $this->message->conversation_id, false),
            'sender_id' => $this->message->sender_id,
            'sender_name' => $senderName,
            'animal_name' => $animalName,
            'message_preview' => $preview,
            'message' => $body,
        ];
    }
}
