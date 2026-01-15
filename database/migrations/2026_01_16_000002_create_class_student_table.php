<?php

/**
 * ============================================================================
 * MIGRATION: CREATE CLASS_STUDENT PIVOT TABLE
 * ============================================================================
 *
 * Pivot table untuk relasi MANY-TO-MANY antara classrooms dan students.
 *
 * RELASI:
 * - Satu classroom dapat memiliki banyak students
 * - Satu student dapat enroll di banyak classrooms
 *
 * FITUR:
 * - Menyimpan tanggal enrollment (kapan siswa bergabung)
 * - Unique constraint mencegah double enrollment
 * ============================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_student', function (Blueprint $table) {
            $table->id();

            // Foreign key ke classrooms
            $table->foreignId('classroom_id')
                  ->constrained('classrooms')
                  ->onDelete('cascade');     // Jika kelas dihapus, enrollment juga dihapus

            // Foreign key ke users (student)
            $table->foreignId('student_id')
                  ->constrained('users')
                  ->onDelete('cascade');     // Jika siswa dihapus, enrollment juga dihapus

            // Timestamp enrollment
            $table->timestamp('enrolled_at')->useCurrent();

            // Timestamps for withTimestamps()
            $table->timestamps();

            // Mencegah siswa enroll 2x di kelas yang sama
            $table->unique(['classroom_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_student');
    }
};
