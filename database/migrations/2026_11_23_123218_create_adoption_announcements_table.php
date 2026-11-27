<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_announcements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('animal_id')
                ->constrained('animals')
                ->restrictOnDelete();

            $table->string('title');
            $table->string('slug')->unique();
            $table->text('story')->nullable();
            $table->text('adoption_requirements')->nullable();

            // Lokasi umum, bukan alamat lengkap pemilik
            $table->string('province');
            $table->string('city');
            $table->string('district')->nullable();

            // Status pemeriksaan
            $table->string('review_status')->default('pending');

            // Status penayangan pengumuman
            $table->string('publication_status')->default('unpublished');

            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['review_status', 'publication_status']);
            $table->index(['province', 'city']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_announcements');
    }
};
