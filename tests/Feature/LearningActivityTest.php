<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\LearningActivity;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ============================================================================
 * TEST: LEARNING ACTIVITY MODULE
 * ============================================================================
 *
 * Unit test untuk modul Rekap Aktivitas Belajar.
 * ============================================================================
 */
class LearningActivityTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Sistem mencatat aktivitas saat siswa akses materi
     */
    public function test_activity_is_tracked_when_student_access_material(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        $classroom = Classroom::create([
            'name' => 'Test Class',
            'code' => 'TST-001',
            'teacher_id' => $teacher->id,
            'is_active' => true,
        ]);

        $material = Material::create([
            'classroom_id' => $classroom->id,
            'title' => 'Test Material',
            'type' => 'link',
            'external_url' => 'https://example.com',
            'order' => 1,
            'is_published' => true,
        ]);

        // Enroll student
        $classroom->students()->attach($student->id);

        // Track activity
        $response = $this->actingAs($student)->post("/materials/{$material->id}/track");

        $response->assertStatus(200);
        $this->assertDatabaseHas('learning_activities', [
            'student_id' => $student->id,
            'material_id' => $material->id,
        ]);
    }

    /**
     * Test: Siswa dapat melihat aktivitas belajarnya
     */
    public function test_student_can_view_own_activities(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        $classroom = Classroom::create([
            'name' => 'Test Class',
            'code' => 'TST-002',
            'teacher_id' => $teacher->id,
            'is_active' => true,
        ]);

        $material = Material::create([
            'classroom_id' => $classroom->id,
            'title' => 'Test Material',
            'type' => 'link',
            'external_url' => 'https://example.com',
            'order' => 1,
            'is_published' => true,
        ]);

        LearningActivity::create([
            'student_id' => $student->id,
            'material_id' => $material->id,
            'accessed_at' => now(),
            'duration_seconds' => 120,
            'is_completed' => false,
        ]);

        $response = $this->actingAs($student)->get('/activities/my');

        $response->assertStatus(200);
    }

    /**
     * Test: Statistik aktivitas dihitung dengan benar
     */
    public function test_activity_statistics_are_correct(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        $classroom = Classroom::create([
            'name' => 'Test Class',
            'code' => 'TST-003',
            'teacher_id' => $teacher->id,
            'is_active' => true,
        ]);

        $material1 = Material::create([
            'classroom_id' => $classroom->id,
            'title' => 'Material 1',
            'type' => 'link',
            'external_url' => 'https://example.com/1',
            'order' => 1,
            'is_published' => true,
        ]);

        $material2 = Material::create([
            'classroom_id' => $classroom->id,
            'title' => 'Material 2',
            'type' => 'link',
            'external_url' => 'https://example.com/2',
            'order' => 2,
            'is_published' => true,
        ]);

        // Buat aktivitas
        LearningActivity::create([
            'student_id' => $student->id,
            'material_id' => $material1->id,
            'accessed_at' => now(),
            'duration_seconds' => 300,
            'is_completed' => true,
        ]);

        LearningActivity::create([
            'student_id' => $student->id,
            'material_id' => $material2->id,
            'accessed_at' => now(),
            'duration_seconds' => 600,
            'is_completed' => false,
        ]);

        // Hitung statistik
        $totalCompleted = LearningActivity::where('student_id', $student->id)
            ->where('is_completed', true)
            ->count();
        $totalDuration = LearningActivity::where('student_id', $student->id)
            ->sum('duration_seconds');

        $this->assertEquals(1, $totalCompleted);
        $this->assertEquals(900, $totalDuration);
    }
}
