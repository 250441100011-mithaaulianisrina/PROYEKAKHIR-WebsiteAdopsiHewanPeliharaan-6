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
            if (!Schema::hasColumn('conversations', 'status')) {
                $table->string('status', 30)->default('active')->after('is_active')->index('conv_status_idx');
            }
            if (!Schema::hasColumn('conversations', 'assigned_staff_id')) {
                $table->foreignId('assigned_staff_id')
                    ->nullable()
                    ->after('adopter_id')
                    ->constrained('users')
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('conversations', 'last_message_by')) {
                $table->foreignId('last_message_by')
                    ->nullable()
                    ->after('last_message_at')
                    ->constrained('users')
                    ->nullOnDelete();
            }
        });

        Schema::table('messages', function (Blueprint $table) {
            $table->text('message')->nullable()->change();

            if (!Schema::hasColumn('messages', 'attachment_path')) {
                $table->string('attachment_path')->nullable()->after('message');
            }
            if (!Schema::hasColumn('messages', 'attachment_name')) {
                $table->string('attachment_name')->nullable()->after('attachment_path');
            }
            if (!Schema::hasColumn('messages', 'attachment_mime')) {
                $table->string('attachment_mime', 100)->nullable()->after('attachment_name');
            }
            if (!Schema::hasColumn('messages', 'attachment_size')) {
                $table->unsignedInteger('attachment_size')->nullable()->after('attachment_mime');
            }
            if (!Schema::hasColumn('messages', 'edited_at')) {
                $table->timestamp('edited_at')->nullable()->after('read_at');
            }
        });

        if (!Schema::hasTable('conversation_internal_notes')) {
            Schema::create('conversation_internal_notes', function (Blueprint $table) {
                $table->id();
                $table->foreignId('conversation_id')
                    ->constrained('conversations')
                    ->cascadeOnDelete();
                $table->foreignId('author_id')
                    ->constrained('users')
                    ->restrictOnDelete();
                $table->text('note');
                $table->timestamps();

                $table->index(['conversation_id', 'created_at'], 'conv_notes_conv_created_idx');
            });
        }

        if (!Schema::hasTable('conversation_reads')) {
            Schema::create('conversation_reads', function (Blueprint $table) {
                $table->id();
                $table->foreignId('conversation_id')
                    ->constrained('conversations')
                    ->cascadeOnDelete();
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
                $table->timestamp('last_read_at')->nullable();
                $table->timestamps();

                $table->unique(['conversation_id', 'user_id'], 'conv_reads_conv_user_unique');
            });
        }

        if (!Schema::hasTable('chat_settings')) {
            Schema::create('chat_settings', function (Blueprint $table) {
                $table->id();
                $table->boolean('is_enabled')->default(true);
                $table->boolean('allow_attachments')->default(true);
                $table->unsignedInteger('max_attachment_kb')->default(3072);
                $table->unsignedInteger('polling_interval_seconds')->default(4);
                $table->string('welcome_banner_text', 500)->nullable();
                $table->timestamps();
            });

            DB::table('chat_settings')->insert([
                'is_enabled' => true,
                'allow_attachments' => true,
                'max_attachment_kb' => 3072,
                'polling_interval_seconds' => 4,
                'welcome_banner_text' => 'Diskusikan kesehatan, vaksinasi, lokasi, dan jadwal pertemuan adopsi satwa secara aman melalui Chat Internal AnimalFriends.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_settings');
        Schema::dropIfExists('conversation_reads');
        Schema::dropIfExists('conversation_internal_notes');

        Schema::table('messages', function (Blueprint $table) {
            $cols = array_filter([
                'attachment_path',
                'attachment_name',
                'attachment_mime',
                'attachment_size',
                'edited_at',
            ], fn ($c) => Schema::hasColumn('messages', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('conversations', function (Blueprint $table) {
            if (Schema::hasColumn('conversations', 'assigned_staff_id')) {
                $table->dropConstrainedForeignId('assigned_staff_id');
            }
            if (Schema::hasColumn('conversations', 'last_message_by')) {
                $table->dropConstrainedForeignId('last_message_by');
            }
            if (Schema::hasColumn('conversations', 'status')) {
                $table->dropIndex('conv_status_idx');
                $table->dropColumn('status');
            }
        });
    }
};
