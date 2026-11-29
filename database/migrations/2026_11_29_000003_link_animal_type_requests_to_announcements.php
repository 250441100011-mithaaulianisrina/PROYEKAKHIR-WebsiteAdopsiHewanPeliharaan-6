<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('animal_type_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('animal_type_requests', 'animal_id')) {
                $table->foreignId('animal_id')
                    ->nullable()
                    ->after('user_id')
                    ->constrained('animals')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('animal_type_requests', 'adoption_announcement_id')) {
                $table->foreignId('adoption_announcement_id')
                    ->nullable()
                    ->after('animal_id')
                    ->constrained('adoption_announcements')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('animal_type_requests', 'resolved_animal_type_id')) {
                $table->foreignId('resolved_animal_type_id')
                    ->nullable()
                    ->after('reviewed_at')
                    ->constrained('animal_types')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('animal_type_requests', function (Blueprint $table) {
            if (Schema::hasColumn('animal_type_requests', 'resolved_animal_type_id')) {
                $table->dropConstrainedForeignId('resolved_animal_type_id');
            }
            if (Schema::hasColumn('animal_type_requests', 'adoption_announcement_id')) {
                $table->dropConstrainedForeignId('adoption_announcement_id');
            }
            if (Schema::hasColumn('animal_type_requests', 'animal_id')) {
                $table->dropConstrainedForeignId('animal_id');
            }
        });
    }
};
