<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adoption_handovers', function (Blueprint $table) {
            // Mencatat siapa Petugas/Super Admin yang melakukan validasi akhir
            $table->foreignId('staff_completed_by')
                ->nullable()
                ->after('staff_notes')
                ->constrained('users')
                ->nullOnDelete();

            // Waktu validasi akhir oleh staff (berbeda dari completed_at yang bisa datang dari auto-finalize)
            $table->timestamp('staff_validated_at')
                ->nullable()
                ->after('staff_completed_by');
        });
    }

    public function down(): void
    {
        Schema::table('adoption_handovers', function (Blueprint $table) {
            $table->dropForeign(['staff_completed_by']);
            $table->dropColumn(['staff_completed_by', 'staff_validated_at']);
        });
    }
};
