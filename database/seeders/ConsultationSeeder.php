<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use Illuminate\Database\Seeder;

class ConsultationSeeder extends Seeder
{
    /**
     * Seed 3 initial consultations for Chat Internal from Member accounts:
     * Mitha (Ann 4 – Luna), Kaila (Ann 2 – Mochi), Darren (Ann 3 – Oreo).
     *
     * Idempotent: skips a consultation if the conversation already has messages.
     * Notifications are skipped if one already exists for the same staff + conversation.
     *
     * Run: php artisan db:seed --class=ConsultationSeeder
     */
    public function run(): void
    {
        // --- Members ---
        $mitha  = User::where('email', 'mitha@gmail.com')->first();
        $kaila  = User::where('email', 'kaila@gmail.com')->first();
        $darren = User::where('email', 'dharreen@gmail.com')->first();

        // --- Consultations to seed ---
        // Rule: member must NOT be the owner of the chosen announcement's animal.
        // Mitha (ID:3) owns animals on Ann 1,2,5,8 → use Ann 4 (Luna, owner: Darren)
        // Kaila  (ID:4) owns animals on Ann 3,6,9 → use Ann 2 (Mochi, owner: Mitha)
        // Darren (ID:5) owns animals on Ann 4,7,10 → use Ann 3 (Oreo, owner: Kaila)
        $consultations = [
            [
                'member'          => $mitha,
                'announcement_id' => 4,
                'member_name'     => 'Mitha',
                'message'         => 'Halo, saya tertarik dengan hewan ini. Saya ingin memastikan, apakah kondisinya saat ini sehat dan sudah pernah mendapatkan vaksinasi? Kalau boleh tahu, apakah ada riwayat penyakit atau perawatan khusus yang perlu diketahui sebelum mengajukan adopsi?',
            ],
            [
                'member'          => $kaila,
                'announcement_id' => 2,
                'member_name'     => 'Kaila',
                'message'         => 'Selamat siang, saya ingin bertanya sedikit mengenai hewan ini. Bagaimana sifatnya sehari-hari, apakah cukup mudah beradaptasi dengan lingkungan baru? Saya juga ingin tahu apakah hewan ini sudah terbiasa berada di sekitar orang yang belum dikenalnya.',
            ],
            [
                'member'          => $darren,
                'announcement_id' => 3,
                'member_name'     => 'Darren',
                'message'         => 'Halo, saya tertarik untuk mengadopsi hewan ini. Apakah saat ini hewannya masih tersedia untuk diadopsi? Selain itu, apakah ada persyaratan khusus dari pemilik yang perlu saya persiapkan sebelum mengajukan permohonan adopsi?',
            ],
        ];

        // --- Active staff (Super Admin + Petugas) for notifications ---
        $staff = User::role(['Super Admin', 'Petugas'])
            ->where('is_active', true)
            ->get();

        foreach ($consultations as $item) {
            if (! $item['member']) {
                $this->command->warn("Member '{$item['member_name']}' tidak ditemukan, dilewati.");
                continue;
            }

            // Find or create the conversation (idempotent via unique key)
            $conversation = Conversation::firstOrCreate(
                [
                    'member_id'                => $item['member']->id,
                    'adoption_announcement_id' => $item['announcement_id'],
                ],
                [
                    'status'          => Conversation::STATUS_NEW_QUESTION,
                    'is_active'       => true,
                    'last_message_at' => now(),
                    'last_message_by' => $item['member']->id,
                ]
            );

            // Only create the initial message if conversation has no messages yet
            if ($conversation->messages()->count() > 0) {
                $this->command->info("Melewati {$item['member_name']} — percakapan sudah memiliki pesan.");
                continue;
            }

            // Create the initial message from the member
            $message = Message::create([
                'conversation_id' => $conversation->id,
                'sender_id'       => $item['member']->id,
                'message'         => $item['message'],
            ]);

            // Update conversation's last_message metadata
            $conversation->update([
                'last_message_at' => now(),
                'last_message_by' => $item['member']->id,
            ]);

            $this->command->info("Konsultasi {$item['member_name']} (Conv #{$conversation->id}) berhasil dibuat.");

            // Send notifications to all active staff (idempotent: skip if already notified)
            foreach ($staff as $staffMember) {
                $alreadyNotified = $staffMember->notifications()
                    ->where('type', NewMessageNotification::class)
                    ->where('data->conversation_id', $conversation->id)
                    ->exists();

                if (! $alreadyNotified) {
                    $staffMember->notify(new NewMessageNotification($message));
                    $this->command->info("  → Notifikasi dikirim ke {$staffMember->name}.");
                } else {
                    $this->command->line("  → Notifikasi untuk {$staffMember->name} sudah ada, dilewati.");
                }
            }
        }

        $this->command->info('ConsultationSeeder selesai.');
    }
}
