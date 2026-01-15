<?php

/**
 * ============================================================================
 * MIGRATION: CREATE CLASSROOMS TABLE
 * ============================================================================
 *
 * Tabel ini menyimpan data kelas/mata pelajaran dalam sistem E-Learning.
 *
 * RELASI:
 * - Setiap kelas DIMILIKI oleh satu teacher (teacher_id -> users.id)
 * - Setiap kelas MEMILIKI banyak students (via pivot table class_student)
 * - Setiap kelas MEMILIKI banyak materials
 *
 * FITUR:
 * - Guru dapat membuat multiple kelas
 * - Kelas dapat diaktifkan/dinonaktifkan (is_active)
 * - Siswa dapat enroll ke kelas yang aktif
 * ============================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();

            // Informasi dasar kelas
            $table->string('name');                    // Nama kelas (contoh: "Matematika Dasar")
            $table->string('code')->unique();          // Kode kelas untuk enrollment (contoh: "MTK-001")
            $table->text('description')->nullable();   // Deskripsi kelas

            // Relasi ke guru/pengajar
            $table->foreignId('teacher_id')
                  ->constrained('users')
                  ->onDelete('cascade');               // Jika guru dihapus, kelas juga dihapus

            // Status kelas
            $table->boolean('is_active')->default(true); // Kelas aktif/tidak

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};
