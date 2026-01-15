<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ============================================================================
 * TEST: CLASSROOM MODULE
 * ============================================================================
 *
 * Unit test untuk modul Manajemen Kelas.
 * ============================================================================
 */
class ClassroomTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Teacher dapat membuat kelas baru
     */
    public function test_teacher_can_create_classroom(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        $response = $this->actingAs($teacher)->post('/classrooms', [
            'name' => 'Matematika Dasar',
            'code' => 'MTK-001',
            'description' => 'Belajar matematika dasar',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('classrooms', [
            'name' => 'Matematika Dasar',
            'code' => 'MTK-001',
        ]);
    }

    /**
     * Test: Teacher dapat melihat daftar kelas
     */
    public function test_teacher_can_view_classrooms(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);

        Classroom::create([
            'name' => 'Test Class',
            'code' => 'TST-001',
            'teacher_id' => $teacher->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($teacher)->get('/classrooms');

        $response->assertStatus(200);
    }

    /**
     * Test: Siswa dapat enrollment ke kelas
     */
    public function test_student_can_enroll_to_classroom(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        $classroom = Classroom::create([
            'name' => 'Test Class',
            'code' => 'TST-002',
            'teacher_id' => $teacher->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($student)->post("/classrooms/{$classroom->id}/enroll");

        $response->assertRedirect();
        $this->assertTrue($classroom->hasStudent($student));
    }
}
