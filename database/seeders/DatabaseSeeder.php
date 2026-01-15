<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\LearningActivity;
use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * ============================================================================
 * SEEDER: DATABASE SEEDER
 * ============================================================================
 *
 * Seeder untuk mengisi database dengan data awal untuk testing.
 *
 * DATA YANG DIBUAT:
 * - 1 Admin
 * - 2 Teachers
 * - 5 Students
 * - 4 Classrooms (2 per teacher)
 * - Sample materials per classroom
 * - Sample learning activities
 *
 * CARA MENJALANKAN:
 * php artisan db:seed
 *
 * ATAU fresh migration dengan seed:
 * php artisan migrate:fresh --seed
 * ============================================================================
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================================
        // CREATE ADMIN
        // =====================================================================
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // =====================================================================
        // CREATE TEACHERS
        // =====================================================================
        $teacher1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        $teacher2 = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@elearning.test',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        // =====================================================================
        // CREATE STUDENTS
        // =====================================================================
        $students = [];
        $studentNames = ['Andi Pratama', 'Dewi Lestari', 'Rudi Hermawan', 'Maya Sari', 'Fajar Nugroho'];

        foreach ($studentNames as $index => $name) {
            $students[] = User::create([
                'name' => $name,
                'email' => 'student' . ($index + 1) . '@elearning.test',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]);
        }

        // =====================================================================
        // CREATE CLASSROOMS
        // =====================================================================
        $classroom1 = Classroom::create([
            'name' => 'Matematika Dasar',
            'code' => 'MTK-001',
            'description' => 'Kelas pembelajaran matematika dasar untuk pemula. Meliputi aljabar, geometri, dan aritmatika.',
            'teacher_id' => $teacher1->id,
            'is_active' => true,
        ]);

        $classroom2 = Classroom::create([
            'name' => 'Fisika Terapan',
            'code' => 'FIS-001',
            'description' => 'Kelas fisika terapan dengan eksperimen praktis.',
            'teacher_id' => $teacher1->id,
            'is_active' => true,
        ]);

        $classroom3 = Classroom::create([
            'name' => 'Bahasa Indonesia',
            'code' => 'BIN-001',
            'description' => 'Kelas bahasa Indonesia untuk meningkatkan kemampuan berbahasa.',
            'teacher_id' => $teacher2->id,
            'is_active' => true,
        ]);

        $classroom4 = Classroom::create([
            'name' => 'Pemrograman Web',
            'code' => 'WEB-001',
            'description' => 'Belajar membuat website dengan HTML, CSS, dan JavaScript.',
            'teacher_id' => $teacher2->id,
            'is_active' => true,
        ]);

        // =====================================================================
        // ENROLL STUDENTS TO CLASSROOMS
        // =====================================================================
        // Student 1, 2, 3 join classroom 1 & 3
        $classroom1->students()->attach([$students[0]->id, $students[1]->id, $students[2]->id]);
        $classroom3->students()->attach([$students[0]->id, $students[1]->id, $students[2]->id]);

        // Student 3, 4, 5 join classroom 2 & 4
        $classroom2->students()->attach([$students[2]->id, $students[3]->id, $students[4]->id]);
        $classroom4->students()->attach([$students[2]->id, $students[3]->id, $students[4]->id]);

        // =====================================================================
        // CREATE SAMPLE MATERIALS
        // =====================================================================
        // Note: File paths are dummy - actual files need to be uploaded
        $materials1 = [
            ['title' => 'Pengenalan Aljabar', 'type' => 'pdf', 'description' => 'Materi dasar aljabar dan variabel'],
            ['title' => 'Video Operasi Hitung', 'type' => 'link', 'external_url' => 'https://youtube.com/watch?v=example1'],
            ['title' => 'Latihan Soal Bab 1', 'type' => 'pdf', 'description' => 'Kumpulan latihan soal'],
        ];

        foreach ($materials1 as $index => $mat) {
            Material::create([
                'classroom_id' => $classroom1->id,
                'title' => $mat['title'],
                'description' => $mat['description'] ?? null,
                'type' => $mat['type'],
                'external_url' => $mat['external_url'] ?? null,
                'order' => $index + 1,
                'is_published' => true,
            ]);
        }

        $materials4 = [
            ['title' => 'Pengenalan HTML', 'type' => 'pdf', 'description' => 'Dasar-dasar HTML untuk web'],
            ['title' => 'Tutorial CSS', 'type' => 'link', 'external_url' => 'https://youtube.com/watch?v=example2'],
            ['title' => 'JavaScript Dasar', 'type' => 'pdf', 'description' => 'Pemrograman JavaScript untuk pemula'],
            ['title' => 'Project: Website Portfolio', 'type' => 'link', 'external_url' => 'https://codepen.io/example'],
        ];

        foreach ($materials4 as $index => $mat) {
            Material::create([
                'classroom_id' => $classroom4->id,
                'title' => $mat['title'],
                'description' => $mat['description'] ?? null,
                'type' => $mat['type'],
                'external_url' => $mat['external_url'] ?? null,
                'order' => $index + 1,
                'is_published' => true,
            ]);
        }

        // =====================================================================
        // CREATE SAMPLE LEARNING ACTIVITIES
        // =====================================================================
        $materials = Material::all();

        foreach ($students as $student) {
            // Random activities for each student
            $randomMaterials = $materials->random(min(3, $materials->count()));

            foreach ($randomMaterials as $material) {
                LearningActivity::create([
                    'student_id' => $student->id,
                    'material_id' => $material->id,
                    'accessed_at' => now()->subDays(rand(1, 14))->subHours(rand(1, 12)),
                    'duration_seconds' => rand(60, 1800), // 1-30 menit
                    'is_completed' => rand(0, 1),
                ]);
            }
        }

        // =====================================================================
        // OUTPUT INFO
        // =====================================================================
        $this->command->info('');
        $this->command->info('===== DATABASE SEEDED SUCCESSFULLY =====');
        $this->command->info('');
        $this->command->info('LOGIN CREDENTIALS:');
        $this->command->info('');
        $this->command->info('Admin:');
        $this->command->info('  Email: admin@elearning.test');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('Teacher 1:');
        $this->command->info('  Email: budi@elearning.test');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('Teacher 2:');
        $this->command->info('  Email: siti@elearning.test');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('Students (student1-5@elearning.test):');
        $this->command->info('  Password: password');
        $this->command->info('');
        $this->command->info('=========================================');
    }
}
