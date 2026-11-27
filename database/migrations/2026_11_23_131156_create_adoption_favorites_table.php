<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_favorites', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('adoption_announcement_id')
                ->constrained('adoption_announcements')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(
                ['user_id', 'adoption_announcement_id'],
                'af_user_announcement_unique'
            );

            $table->index('adoption_announcement_id', 'af_announcement_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_favorites');
    }
};
