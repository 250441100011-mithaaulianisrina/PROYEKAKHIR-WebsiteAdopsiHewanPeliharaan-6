<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adoption_announcements', function (Blueprint $table) {
            if (!Schema::hasColumn('adoption_announcements', 'expired_notified_at')) {
                $table->timestamp('expired_notified_at')->nullable()->after('h5_notified_deadline');
            }
            if (!Schema::hasColumn('adoption_announcements', 'expired_notified_deadline')) {
                $table->timestamp('expired_notified_deadline')->nullable()->after('expired_notified_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('adoption_announcements', function (Blueprint $table) {
            $cols = array_filter(['expired_notified_at', 'expired_notified_deadline'], fn ($c) => Schema::hasColumn('adoption_announcements', $c));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
