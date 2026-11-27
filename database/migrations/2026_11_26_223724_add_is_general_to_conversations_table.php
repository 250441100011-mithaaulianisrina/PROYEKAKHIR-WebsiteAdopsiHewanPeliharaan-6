<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            // Flag untuk menandai percakapan umum (tidak terikat pada pengumuman tertentu)
            // Setiap Member hanya memiliki satu percakapan aktif dengan Tim AnimalFriends
            $table->boolean('is_general')->default(false)->after('member_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropColumn('is_general');
        });
    }
};
