<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\Material;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * ============================================================================
 * TEST: MATERIAL MODULE
 * ============================================================================
 *
 * Unit test untuk modul Manajemen Materi.
 * ============================================================================
 */
class MaterialTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Teacher dapat upload materi PDF
     */
    public function test_teacher_can_upload_pdf_material(): void
    {
        Storage::fake('public');

        $teacher = User::factory()->create(['role' => 'teacher']);
        $classroom = Classroom::create([
            'name' => 'Test Class',
            'code' => 'TST-001',
            'teacher_id' => $teacher->id,
            'is_active' => true,
        ]);

        $file = UploadedFile::fake()->create('document.pdf', 1024, 'application/pdf');

        $response = $this->actingAs($teacher)->post("/classrooms/{$classroom->id}/materials", [
            'title' => 'Materi PDF Test',
            'description' => 'Deskripsi materi',
            'type' => 'pdf',
            'file' => $file,
            'order' => 1,
            'is_published' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('materials', [
            'title' => 'Materi PDF Test',
            'type' => 'pdf',
        ]);
    }

    /**
     * Test: Teacher dapat tambah materi link eksternal
     */
    public function test_teacher_can_add_external_link(): void
    {
        $teacher = User::factory()->create(['role' => 'teacher']);
        $classroom = Classroom::create([
            'name' => 'Test Class',
            'code' => 'TST-002',
            'teacher_id' => $teacher->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($teacher)->post("/classrooms/{$classroom->id}/materials", [
            'title' => 'Video YouTube',
            'type' => 'link',
            'external_url' => 'https://youtube.com/watch?v=test123',
            'order' => 1,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('materials', [
            'title' => 'Video YouTube',
            'type' => 'link',
        ]);
    }

    /**
     * Test: Enrolled student dapat akses materi
     */
    public function test_enrolled_student_can_view_material(): void
    {
        $student = User::factory()->create(['role' => 'student']);
        $teacher = User::factory()->create(['role' => 'teacher']);

        $classroom = Classroom::create([
            'name' => 'Test Class',
            'code' => 'TST-003',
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

        $response = $this->actingAs($student)->get("/classrooms/{$classroom->id}/materials/{$material->id}");

        $response->assertStatus(200);
    }
}
