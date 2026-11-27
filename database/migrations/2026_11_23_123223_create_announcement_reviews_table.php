<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('adoption_announcement_id')
                ->constrained('adoption_announcements')
                ->cascadeOnDelete();

            $table->foreignId('reviewer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('decision');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index([
                'adoption_announcement_id',
                'created_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_reviews');
    }
};
