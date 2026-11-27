<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (!Schema::hasColumn('conversations', 'owner_confirmation_status')) {
                $table->string('owner_confirmation_status', 40)
                    ->default('not_contacted')
                    ->after('status');
            }
            if (!Schema::hasColumn('conversations', 'owner_confirmed_at')) {
                $table->timestamp('owner_confirmed_at')
                    ->nullable()
                    ->after('owner_confirmation_status');
            }
            if (!Schema::hasColumn('conversations', 'owner_confirmed_by')) {
                $table->foreignId('owner_confirmed_by')
                    ->nullable()
                    ->after('owner_confirmed_at')
                    ->constrained('users')
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('conversations', 'owner_confirmation_channel')) {
                $table->string('owner_confirmation_channel', 50)
                    ->nullable()
                    ->after('owner_confirmed_by');
            }
            if (!Schema::hasColumn('conversations', 'owner_confirmation_summary')) {
                $table->text('owner_confirmation_summary')
                    ->nullable()
                    ->after('owner_confirmation_channel');
            }
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            if (Schema::hasColumn('conversations', 'owner_confirmed_by')) {
                $table->dropConstrainedForeignId('owner_confirmed_by');
            }
            $cols = array_filter([
                'owner_confirmation_status',
                'owner_confirmed_at',
                'owner_confirmation_channel',
                'owner_confirmation_summary',
            ], fn ($c) => Schema::hasColumn('conversations', $c));

            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
