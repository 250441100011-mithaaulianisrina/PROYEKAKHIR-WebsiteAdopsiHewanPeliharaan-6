<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (!Schema::hasColumn('conversations', 'adoption_announcement_id')) {
                $table->foreignId('adoption_announcement_id')
                    ->nullable()
                    ->after('adoption_application_id')
                    ->constrained('adoption_announcements')
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('conversations', 'member_id')) {
                $table->foreignId('member_id')
                    ->nullable()
                    ->after('adoption_announcement_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            }
        });

        // Make legacy columns nullable safely so consultations do not require an application or owner_id
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropForeign(['adoption_application_id']);
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique('conv_application_unique');
        });

        Schema::table('conversations', function (Blueprint $table) {
            $table->unsignedBigInteger('adoption_application_id')->nullable()->change();
            $table->unsignedBigInteger('owner_id')->nullable()->change();
            $table->unsignedBigInteger('adopter_id')->nullable()->change();
            $table->string('status', 40)->default('new_question')->change();

            $table->foreign('adoption_application_id')
                ->references('id')
                ->on('adoption_applications')
                ->nullOnDelete();

            $table->unique(['member_id', 'adoption_announcement_id'], 'conv_member_announcement_unique');
        });

        // Migrate any existing rows without deleting data
        $existing = DB::table('conversations')->get();
        foreach ($existing as $row) {
            $announcementId = $row->adoption_announcement_id;
            if (!$announcementId && $row->adoption_application_id) {
                $announcementId = DB::table('adoption_applications')
                    ->where('id', $row->adoption_application_id)
                    ->value('adoption_announcement_id');
            }

            $statusMap = [
                'active' => 'in_progress',
                'waiting_response' => 'waiting_member_response',
                'needs_attention' => 'new_question',
                'completed' => 'completed',
            ];

            DB::table('conversations')
                ->where('id', $row->id)
                ->update([
                    'member_id' => $row->member_id ?? $row->adopter_id,
                    'adoption_announcement_id' => $announcementId,
                    'status' => $statusMap[$row->status] ?? ($row->status ?: 'new_question'),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropUnique('conv_member_announcement_unique');
            $table->dropForeign(['adoption_announcement_id']);
            $table->dropForeign(['member_id']);
            $table->dropColumn(['adoption_announcement_id', 'member_id']);
        });
    }
};
