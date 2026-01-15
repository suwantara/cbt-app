<?php

/**
 * ============================================================================
 * MIGRATION: CREATE MATERIALS TABLE
 * ============================================================================
 *
 * Tabel ini menyimpan materi pembelajaran dalam sistem E-Learning.
 * Mendukung berbagai tipe materi: PDF, Video, dan Link eksternal.
 *
 * RELASI:
 * - Setiap material DIMILIKI oleh satu classroom
 * - Setiap material dapat diakses oleh students yang enrolled di classroom tersebut
 * - Setiap material memiliki banyak learning_activities (tracking)
 *
 * FITUR:
 * - Upload file PDF dan video ke storage
 * - Support link eksternal (YouTube, dll)
 * - Urutan materi dapat diatur (order)
 * - Materi dapat di-publish/unpublish
 * ============================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materials', function (Blueprint $table) {
            $table->id();

            // Relasi ke classroom
            $table->foreignId('classroom_id')
                  ->constrained('classrooms')
                  ->onDelete('cascade');     // Jika kelas dihapus, materi juga dihapus

            // Informasi materi
            $table->string('title');                     // Judul materi
            $table->text('description')->nullable();     // Deskripsi materi

            // Tipe materi: pdf, video, atau link eksternal
            $table->enum('type', ['pdf', 'video', 'link'])->default('pdf');

            // Path file untuk PDF/video yang diupload
            // Disimpan di: storage/app/public/materials/
            $table->string('file_path')->nullable();

            // URL untuk link eksternal (YouTube, Google Drive, dll)
            $table->string('external_url')->nullable();

            // Ukuran file dalam bytes (untuk informasi)
            $table->unsignedBigInteger('file_size')->nullable();

            // Urutan tampilan materi (semakin kecil = di atas)
            $table->integer('order')->default(0);

            // Status publish
            $table->boolean('is_published')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
