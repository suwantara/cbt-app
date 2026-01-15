<?php

/**
 * ============================================================================
 * MIGRATION: CREATE LEARNING_ACTIVITIES TABLE
 * ============================================================================
 *
 * Tabel ini menyimpan rekap aktivitas belajar siswa.
 * Digunakan untuk tracking progress dan engagement siswa.
 *
 * RELASI:
 * - Setiap activity DIMILIKI oleh satu student (users)
 * - Setiap activity terkait dengan satu material
 *
 * FITUR:
 * - Tracking kapan siswa mengakses materi
 * - Tracking durasi belajar (dalam detik)
 * - Status completion (sudah selesai/belum)
 * - Dapat digunakan untuk laporan progress belajar
 * ============================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_activities', function (Blueprint $table) {
            $table->id();

            // Relasi ke student
            $table->foreignId('student_id')
                  ->constrained('users')
                  ->onDelete('cascade');     // Jika siswa dihapus, aktivitas juga dihapus

            // Relasi ke material
            $table->foreignId('material_id')
                  ->constrained('materials')
                  ->onDelete('cascade');     // Jika materi dihapus, aktivitas juga dihapus

            // Waktu akses materi
            $table->timestamp('accessed_at');

            // Durasi belajar dalam detik
            // Contoh: 300 = 5 menit
            $table->integer('duration_seconds')->default(0);

            // Status completion
            $table->boolean('is_completed')->default(false);

            $table->timestamps();

            // Index untuk query rekap per siswa dan per materi
            $table->index(['student_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_activities');
    }
};
