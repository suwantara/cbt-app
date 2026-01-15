<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ============================================================================
 * CONTROLLER: MATERIAL
 * ============================================================================
 *
 * Controller untuk CRUD materi pembelajaran dengan upload file.
 * Nested resource di bawah Classroom.
 *
 * ENDPOINTS:
 * - GET    /classrooms/{classroom}/materials          : List materi dalam kelas
 * - GET    /classrooms/{classroom}/materials/create   : Form upload materi
 * - POST   /classrooms/{classroom}/materials          : Simpan materi baru
 * - GET    /classrooms/{classroom}/materials/{id}     : View/download materi
 * - GET    /classrooms/{classroom}/materials/{id}/edit: Form edit materi
 * - PUT    /classrooms/{classroom}/materials/{id}     : Update materi
 * - DELETE /classrooms/{classroom}/materials/{id}     : Hapus materi
 *
 * TIPE MATERI:
 * - pdf: File PDF (max 10MB)
 * - video: File video (max 50MB)
 * - link: Link eksternal (YouTube, Google Drive, dll)
 *
 * AKSES:
 * - Admin/Teacher: CRUD materi
 * - Student: View/download materi (jika enrolled)
 * ============================================================================
 */
class MaterialController extends Controller
{
    /**
     * File storage path for materials
     */
    private const STORAGE_PATH = 'public/materials';

    /**
     * Display a listing of materials in a classroom.
     */
    public function index(Classroom $classroom)
    {
        $this->authorizeClassroomAccess($classroom);

        $materials = $classroom->materials()
            ->when(request()->user()->isStudent(), fn($q) => $q->published())
            ->orderBy('order')
            ->get();

        return view('materials.index', compact('classroom', 'materials'));
    }

    /**
     * Show the form for creating a new material.
     */
    public function create(Classroom $classroom)
    {
        $this->authorizeClassroomManage($classroom);

        return view('materials.create', compact('classroom'));
    }

    /**
     * Store a newly created material.
     *
     * Proses:
     * 1. Validasi input dan file
     * 2. Upload file ke storage (jika ada)
     * 3. Simpan data material ke database
     */
    public function store(Request $request, Classroom $classroom)
    {
        $this->authorizeClassroomManage($classroom);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:pdf,video,link',
            'file' => 'required_if:type,pdf,video|file|max:51200', // max 50MB
            'external_url' => 'required_if:type,link|nullable|url',
        ]);

        $material = new Material([
            'classroom_id' => $classroom->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'order' => $classroom->materials()->max('order') + 1,
            'is_published' => true,
        ]);

        // Handle file upload
        if ($request->hasFile('file') && in_array($validated['type'], ['pdf', 'video'])) {
            $file = $request->file('file');
            $path = $file->store(self::STORAGE_PATH);

            $material->file_path = $path;
            $material->file_size = $file->getSize();
        }

        // Handle external link
        if ($validated['type'] === 'link') {
            $material->external_url = $validated['external_url'];
        }

        $material->save();

        return redirect()
            ->route('classrooms.materials.index', $classroom)
            ->with('success', 'Materi berhasil ditambahkan!');
    }

    /**
     * Display the specified material.
     *
     * Untuk student: Otomatis record learning activity
     */
    public function show(Classroom $classroom, Material $material)
    {
        $this->authorizeClassroomAccess($classroom);

        // Verify material belongs to classroom
        if ($material->classroom_id !== $classroom->id) {
            abort(404);
        }

        // Record learning activity for students
        $user = request()->user();
        if ($user->isStudent()) {
            \App\Models\LearningActivity::recordAccess($user->id, $material->id);
        }

        return view('materials.show', compact('classroom', 'material'));
    }

    /**
     * Show the form for editing the specified material.
     */
    public function edit(Classroom $classroom, Material $material)
    {
        $this->authorizeClassroomManage($classroom);

        return view('materials.edit', compact('classroom', 'material'));
    }

    /**
     * Update the specified material.
     */
    public function update(Request $request, Classroom $classroom, Material $material)
    {
        $this->authorizeClassroomManage($classroom);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:pdf,video,link',
            'file' => 'nullable|file|max:51200',
            'external_url' => 'required_if:type,link|nullable|url',
            'is_published' => 'boolean',
            'order' => 'integer|min:0',
        ]);

        $material->fill([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'is_published' => $validated['is_published'] ?? true,
            'order' => $validated['order'] ?? $material->order,
        ]);

        // Handle new file upload (replace old file)
        if ($request->hasFile('file')) {
            // Delete old file
            if ($material->file_path && Storage::exists($material->file_path)) {
                Storage::delete($material->file_path);
            }

            $file = $request->file('file');
            $path = $file->store(self::STORAGE_PATH);

            $material->file_path = $path;
            $material->file_size = $file->getSize();
        }

        // Handle external link update
        if ($validated['type'] === 'link') {
            $material->external_url = $validated['external_url'];
        }

        $material->save();

        return redirect()
            ->route('classrooms.materials.index', $classroom)
            ->with('success', 'Materi berhasil diupdate!');
    }

    /**
     * Remove the specified material.
     *
     * Juga menghapus file dari storage.
     */
    public function destroy(Classroom $classroom, Material $material)
    {
        $this->authorizeClassroomManage($classroom);

        // File akan dihapus otomatis via model event (lihat Material::booted)
        $material->delete();

        return redirect()
            ->route('classrooms.materials.index', $classroom)
            ->with('success', 'Materi berhasil dihapus!');
    }

    /**
     * Download material file.
     */
    public function download(Classroom $classroom, Material $material)
    {
        $this->authorizeClassroomAccess($classroom);

        if (!$material->file_path || !Storage::exists($material->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::download($material->file_path, $material->title . '.' . $material->type);
    }

    // =========================================================================
    // AUTHORIZATION HELPERS
    // =========================================================================

    private function authorizeClassroomAccess(Classroom $classroom): void
    {
        $user = request()->user();

        if ($user->isAdmin()) return;
        if ($user->isTeacher() && $classroom->teacher_id === $user->id) return;
        if ($user->isStudent() && $classroom->hasStudent($user)) return;

        abort(403, 'Anda tidak memiliki akses ke kelas ini.');
    }

    private function authorizeClassroomManage(Classroom $classroom): void
    {
        $user = request()->user();

        if ($user->isAdmin()) return;
        if ($user->isTeacher() && $classroom->teacher_id === $user->id) return;

        abort(403, 'Anda tidak memiliki akses untuk mengelola materi di kelas ini.');
    }
}
