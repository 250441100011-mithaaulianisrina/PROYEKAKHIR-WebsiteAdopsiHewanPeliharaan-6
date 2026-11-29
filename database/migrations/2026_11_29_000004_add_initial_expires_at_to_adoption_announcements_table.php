<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adoption_announcements', function (Blueprint $table) {
            $table->timestamp('initial_expires_at')->nullable()->after('expires_at');
        });

        // Isi deadline awal dari nilai expires_at yang sudah ada tanpa mengubah data deadline berlaku
        DB::table('adoption_announcements')
            ->whereNull('initial_expires_at')
            ->whereNotNull('expires_at')
            ->update([
                'initial_expires_at' => DB::raw('expires_at'),
            ]);
    }

    public function down(): void
    {
        Schema::table('adoption_announcements', function (Blueprint $table) {
            $table->dropColumn('initial_expires_at');
        });
    }
};
