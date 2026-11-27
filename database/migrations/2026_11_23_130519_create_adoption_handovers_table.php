<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_handovers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('adoption_application_id')
                ->unique()
                ->constrained('adoption_applications')
                ->restrictOnDelete();

            $table->foreignId('owner_confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('adopter_confirmed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('owner_confirmed_at')->nullable();
            $table->timestamp('adopter_confirmed_at')->nullable();

            $table->string('status')->default('waiting_confirmation');

            $table->text('owner_notes')->nullable();
            $table->text('adopter_notes')->nullable();
            $table->text('staff_notes')->nullable();

            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            $table->index('status', 'ah_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_handovers');
    }
};
