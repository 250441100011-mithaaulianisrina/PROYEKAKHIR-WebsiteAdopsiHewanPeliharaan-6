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
        if (!Schema::hasTable('partner_coordinations')) {
            Schema::create('partner_coordinations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('partner_id')->constrained('partners')->cascadeOnDelete();
                $table->foreignId('adoption_announcement_id')->nullable()->constrained('adoption_announcements')->nullOnDelete();
                $table->foreignId('staff_id')->constrained('users')->cascadeOnDelete();
                $table->timestamp('contact_date')->useCurrent();
                $table->string('contact_method')->default('whatsapp'); // whatsapp, phone, email, direct
                $table->string('purpose')->default('urgent_shelter_request');
                $table->string('outcome')->default('pending_confirmation'); // willing_to_help, unable_to_help, pending_capacity, alternative_offered
                $table->text('staff_notes')->nullable();
                $table->string('follow_up_status')->default('pending'); // pending, completed, unresolved
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partner_coordinations');
    }
};
