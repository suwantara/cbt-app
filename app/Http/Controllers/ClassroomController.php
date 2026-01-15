<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

/**
 * ============================================================================
 * CONTROLLER: CLASSROOM
 * ============================================================================
 *
 * Controller untuk CRUD kelas/mata pelajaran.
 * Hanya dapat diakses oleh Admin dan Teacher.
 *
 * ENDPOINTS:
 * - GET    /classrooms          : List semua kelas
 * - GET    /classrooms/create   : Form buat kelas baru
 * - POST   /classrooms          : Simpan kelas baru
 * - GET    /classrooms/{id}     : Detail kelas
 * - GET    /classrooms/{id}/edit: Form edit kelas
 * - PUT    /classrooms/{id}     : Update kelas
 * - DELETE /classrooms/{id}     : Hapus kelas
 *
 * AKSES:
 * - Admin: CRUD semua kelas
 * - Teacher: CRUD kelas sendiri saja
 * ============================================================================
 */
class ClassroomController extends Controller
{
    /**
     * Display a listing of classrooms.
     *
     * Admin: Lihat semua kelas
     * Teacher: Lihat kelas yang diajar saja
     * Student: Lihat kelas yang tersedia untuk enroll
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $classrooms = match ($user->role) {
            'admin' => Classroom::with('teacher')->withCount('students', 'materials')->paginate(10),
            'teacher' => $user->teachingClasses()->withCount('students', 'materials')->paginate(10),
            'student' => Classroom::active()->with('teacher')->withCount('students', 'materials')->paginate(10),
        };

        return view('classrooms.index', compact('classrooms'));
    }

    /**
     * Show the form for creating a new classroom.
     */
    public function create()
    {
        // Authorization: Only admin and teacher can create
        $this->authorizeCreate();

        // Generate kode kelas otomatis
        $suggestedCode = Classroom::generateCode();

        return view('classrooms.create', compact('suggestedCode'));
    }

    /**
     * Store a newly created classroom.
     *
     * Validasi:
     * - name: required, max 255 karakter
     * - code: required, unique
     * - description: optional
     */
    public function store(Request $request)
    {
        // Authorization: Only admin and teacher can create
        $this->authorizeCreate();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:classrooms,code',
            'description' => 'nullable|string',
        ]);

        $classroom = Classroom::create([
            ...$validated,
            'teacher_id' => $request->user()->id,
            'is_active' => true,
        ]);

        return redirect()
            ->route('classrooms.show', $classroom)
            ->with('success', 'Kelas berhasil dibuat!');
    }

    /**
     * Display the specified classroom.
     *
     * Termasuk:
     * - Informasi kelas
     * - Daftar siswa enrolled
     * - Daftar materi
     */
    public function show(Classroom $classroom)
    {
        // Authorization: Admin, teacher pemilik, atau student yang enrolled
        $this->authorizeView($classroom);

        $classroom->load(['teacher', 'students', 'materials']);

        return view('classrooms.show', compact('classroom'));
    }

    /**
     * Show the form for editing the specified classroom.
     */
    public function edit(Classroom $classroom)
    {
        // Authorization: Admin atau teacher pemilik
        $this->authorizeManage($classroom);

        return view('classrooms.edit', compact('classroom'));
    }

    /**
     * Update the specified classroom.
     */
    public function update(Request $request, Classroom $classroom)
    {
        $this->authorizeManage($classroom);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:classrooms,code,' . $classroom->id,
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $classroom->update($validated);

        return redirect()
            ->route('classrooms.show', $classroom)
            ->with('success', 'Kelas berhasil diupdate!');
    }

    /**
     * Remove the specified classroom.
     *
     * Cascade delete:
     * - Semua enrollments (class_student)
     * - Semua materials
     * - Semua learning_activities terkait
     */
    public function destroy(Classroom $classroom)
    {
        $this->authorizeManage($classroom);

        $classroom->delete();

        return redirect()
            ->route('classrooms.index')
            ->with('success', 'Kelas berhasil dihapus!');
    }

    // =========================================================================
    // AUTHORIZATION HELPERS
    // =========================================================================

    private function authorizeView(Classroom $classroom): void
    {
        $user = request()->user();

        // Admin dapat melihat semua
        if ($user->isAdmin()) return;

        // Teacher hanya bisa lihat kelasnya sendiri
        if ($user->isTeacher() && $classroom->teacher_id === $user->id) return;

        // Student hanya bisa lihat kelas yang di-enroll
        if ($user->isStudent() && $classroom->hasStudent($user)) return;

        abort(403, 'Anda tidak memiliki akses ke kelas ini.');
    }

    private function authorizeManage(Classroom $classroom): void
    {
        $user = request()->user();

        // Admin dapat manage semua
        if ($user->isAdmin()) return;

        // Teacher hanya bisa manage kelasnya sendiri
        if ($user->isTeacher() && $classroom->teacher_id === $user->id) return;

        abort(403, 'Anda tidak memiliki akses untuk mengelola kelas ini.');
    }

    private function authorizeCreate(): void
    {
        $user = request()->user();

        // Only admin and teacher can create classrooms
        if ($user->isAdmin() || $user->isTeacher()) return;

        abort(403, 'Anda tidak memiliki akses untuk membuat kelas.');
    }
}
