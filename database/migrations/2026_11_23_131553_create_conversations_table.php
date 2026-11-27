<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('adoption_application_id')
                ->constrained('adoption_applications')
                ->cascadeOnDelete();

            $table->foreignId('owner_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('adopter_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->timestamp('last_message_at')->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                'adoption_application_id',
                'conv_application_unique'
            );

            $table->index('owner_id', 'conv_owner_idx');
            $table->index('adopter_id', 'conv_adopter_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
