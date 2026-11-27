<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_applications', function (Blueprint $table) {
            $table->id();

            $table->foreignId('adoption_announcement_id')
                ->constrained('adoption_announcements')
                ->restrictOnDelete();

            $table->foreignId('applicant_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('reason');
            $table->text('experience')->nullable();
            $table->text('living_environment')->nullable();
            $table->text('care_plan')->nullable();

            $table->string('status')->default('pending');
            $table->text('review_notes')->nullable();

            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index([
                'adoption_announcement_id',
                'status',
            ]);

            $table->index([
                'applicant_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_applications');
    }
};
