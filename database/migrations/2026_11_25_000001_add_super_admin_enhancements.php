<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            if (!Schema::hasColumn('articles', 'status')) {
                $table->string('status', 30)->default('published')->after('is_published');
            }
            if (!Schema::hasColumn('articles', 'scheduled_at')) {
                $table->timestamp('scheduled_at')->nullable()->after('published_at');
            }
        });

        // Sinkronkan status artikel yang sudah ada
        if (Schema::hasColumn('articles', 'status')) {
            DB::table('articles')->where('is_published', true)->update(['status' => 'published']);
            DB::table('articles')->where('is_published', false)->update(['status' => 'draft']);
        }

        Schema::table('adoption_announcements', function (Blueprint $table) {
            if (!Schema::hasColumn('adoption_announcements', 'h5_notified_at')) {
                $table->timestamp('h5_notified_at')->nullable()->after('expires_at');
            }
            if (!Schema::hasColumn('adoption_announcements', 'h5_notified_deadline')) {
                $table->timestamp('h5_notified_deadline')->nullable()->after('h5_notified_at');
            }
        });

        Schema::table('partners', function (Blueprint $table) {
            if (!Schema::hasColumn('partners', 'cover_photo_path')) {
                $table->string('cover_photo_path')->nullable()->after('logo_path');
            }
            if (!Schema::hasColumn('partners', 'social_links')) {
                $table->text('social_links')->nullable()->after('website');
            }
        });

        Schema::table('animal_type_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('animal_type_requests', 'reason')) {
                $table->text('reason')->nullable()->after('requested_name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $cols = array_filter(['status', 'scheduled_at'], fn ($c) => Schema::hasColumn('articles', $c));
            if ($cols) $table->dropColumn($cols);
        });

        Schema::table('adoption_announcements', function (Blueprint $table) {
            $cols = array_filter(['h5_notified_at', 'h5_notified_deadline'], fn ($c) => Schema::hasColumn('adoption_announcements', $c));
            if ($cols) $table->dropColumn($cols);
        });

        Schema::table('partners', function (Blueprint $table) {
            $cols = array_filter(['cover_photo_path', 'social_links'], fn ($c) => Schema::hasColumn('partners', $c));
            if ($cols) $table->dropColumn($cols);
        });

        Schema::table('animal_type_requests', function (Blueprint $table) {
            if (Schema::hasColumn('animal_type_requests', 'reason')) {
                $table->dropColumn('reason');
            }
        });
    }
};
