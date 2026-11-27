<?php

namespace App\Policies;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;

class ConversationPolicy
{
    public function view(User $user, Conversation $conversation): bool
    {
        if ($user->hasAnyRole(['Super Admin', 'Petugas'])) {
            return true;
        }

        return $user->id === $conversation->member_id;
    }

    public function sendMessage(User $user, Conversation $conversation): bool
    {
        if (!$this->view($user, $conversation)) {
            return false;
        }

        if ($conversation->status === Conversation::STATUS_COMPLETED || !$conversation->is_active) {
            return false;
        }

        return true;
    }

    public function editMessage(User $user, Conversation $conversation, Message $message): bool
    {
        if ($message->conversation_id !== $conversation->id || $conversation->status === Conversation::STATUS_COMPLETED || !$conversation->is_active) {
            return false;
        }

        return $user->id === $message->sender_id;
    }

    public function manageInternalNotes(User $user, Conversation $conversation): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Petugas']);
    }

    public function updateStatus(User $user, Conversation $conversation): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Petugas']);
    }

    public function delete(User $user, Conversation $conversation): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Petugas']);
    }

    public function manageStaffTools(User $user): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Petugas']);
    }

    public function manageConfig(User $user): bool
    {
        return $user->hasRole('Super Admin');
    }
}
