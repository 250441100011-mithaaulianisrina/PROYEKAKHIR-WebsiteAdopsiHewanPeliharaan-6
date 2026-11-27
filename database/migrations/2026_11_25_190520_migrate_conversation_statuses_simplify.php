<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menyederhanakan status lama (waiting_owner_confirmation & waiting_member_response)
     * menjadi satu status utama: waiting_response. Tidak menghapus data apa pun.
     */
    public function up(): void
    {
        DB::table('conversations')
            ->whereIn('status', ['waiting_owner_confirmation', 'waiting_member_response'])
            ->update(['status' => 'waiting_response']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Tidak ada rollback destruktif agar data tetap aman
    }
};
