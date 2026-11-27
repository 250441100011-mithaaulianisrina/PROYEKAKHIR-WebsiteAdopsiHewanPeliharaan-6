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
        if (!Schema::hasTable('application_documents')) {
            Schema::create('application_documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('adoption_application_id')->constrained('adoption_applications')->cascadeOnDelete();
                $table->string('document_type')->default('ktp'); // ktp, residence_permit, house_photo, other
                $table->string('file_path');
                $table->string('original_name');
                $table->unsignedInteger('file_size')->default(0); // in KB
                $table->string('mime_type')->nullable();
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_documents');
    }
};
