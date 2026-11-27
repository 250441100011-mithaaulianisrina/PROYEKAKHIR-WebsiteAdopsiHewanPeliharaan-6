<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class AnimalFriendsResetPassword extends ResetPassword
{
    /**
     * Build the mail representation of the notification in Indonesian.
     */
    protected function buildMailMessage($url): MailMessage
    {
        $expireMinutes = (int) config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        return (new MailMessage)
            ->subject('Permintaan Reset Password Akun AnimalFriends')
            ->greeting('Halo, Sahabat AnimalFriends!')
            ->line('Kami menerima permintaan untuk mengatur ulang password akun AnimalFriends Anda.')
            ->action('Reset Password Sekarang', $url)
            ->line("Tautan reset password ini hanya berlaku selama {$expireMinutes} menit dan hanya dapat digunakan satu kali demi keamanan akun Anda.")
            ->line('Jika Anda tidak pernah merasa meminta reset password, Anda dapat mengabaikan email ini dengan aman — password akun Anda tidak akan berubah.')
            ->salutation('Salam hangat penuh kasih, Tim AnimalFriends');
    }
}
