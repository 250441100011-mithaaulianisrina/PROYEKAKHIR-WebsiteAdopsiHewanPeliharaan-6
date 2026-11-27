<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_status_histories', function (Blueprint $table) {
            $table->id();

            $table->foreignId('adoption_application_id')
                ->constrained('adoption_applications')
                ->cascadeOnDelete();

            $table->foreignId('changed_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('old_status')->nullable();
            $table->string('new_status');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(
                ['adoption_application_id', 'created_at'],
                'ash_app_created_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_status_histories');
    }
};
