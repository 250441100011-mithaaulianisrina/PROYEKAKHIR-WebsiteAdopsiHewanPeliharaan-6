<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adoption_announcements', function (Blueprint $table) {
            $table->text('adoption_reason')->nullable()->after('story');

            $table->string('urgency_level', 20)
                ->default('normal')
                ->after('adoption_requirements');
        });
    }

    public function down(): void
    {
        Schema::table('adoption_announcements', function (Blueprint $table) {
            $table->dropColumn([
                'adoption_reason',
                'urgency_level',
            ]);
        });
    }
};
