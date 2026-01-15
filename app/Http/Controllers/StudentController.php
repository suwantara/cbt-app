<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

/**
 * ============================================================================
 * CONTROLLER: STUDENT (ENROLLMENT)
 * ============================================================================
 *
 * Controller untuk fitur enrollment siswa ke kelas.
 *
 * ENDPOINTS:
 * - GET  /browse-classes              : Browse kelas tersedia
 * - GET  /my-classes                  : Lihat kelas yang diikuti
 * - POST /classrooms/{classroom}/enroll    : Enroll ke kelas
 * - DELETE /classrooms/{classroom}/unenroll: Keluar dari kelas
 *
 * AKSES:
 * - Khusus untuk role Student
 * ============================================================================
 */
class StudentController extends Controller
{
    /**
     * Browse available classrooms to enroll.
     *
     * Menampilkan kelas-kelas aktif yang belum di-enroll.
     */
    public function browseClasses(Request $request)
    {
        $user = $request->user();

        // Get enrolled class IDs
        $enrolledClassIds = $user->enrolledClasses()->pluck('classrooms.id');

        // Get available classes (active and not enrolled)
        $availableClasses = Classroom::active()
            ->whereNotIn('id', $enrolledClassIds)
            ->with('teacher')
            ->withCount('students', 'materials')
            ->paginate(12);

        return view('student.browse', compact('availableClasses'));
    }

    /**
     * Display student's enrolled classes.
     */
    public function myClasses(Request $request)
    {
        $user = $request->user();

        $enrolledClasses = $user->enrolledClasses()
            ->with('teacher')
            ->withCount('materials')
            ->get();

        return view('student.my-classes', compact('enrolledClasses'));
    }

    /**
     * Enroll student to a classroom.
     *
     * Cara enroll:
     * 1. Via browse dan klik tombol enroll
     * 2. Via input kode kelas
     */
    public function enroll(Request $request, Classroom $classroom)
    {
        $user = $request->user();

        // Validate student role
        if (!$user->isStudent()) {
            return back()->with('error', 'Hanya siswa yang dapat mendaftar ke kelas.');
        }

        // Check if classroom is active
        if (!$classroom->is_active) {
            return back()->with('error', 'Kelas ini tidak aktif.');
        }

        // Check if already enrolled
        if ($classroom->hasStudent($user)) {
            return back()->with('error', 'Anda sudah terdaftar di kelas ini.');
        }

        // Enroll student
        $classroom->students()->attach($user->id, [
            'enrolled_at' => now(),
        ]);

        return redirect()
            ->route('classrooms.show', $classroom)
            ->with('success', 'Berhasil mendaftar ke kelas ' . $classroom->name);
    }

    /**
     * Enroll by classroom code.
     */
    public function enrollByCode(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|exists:classrooms,code',
        ]);

        $classroom = Classroom::where('code', $validated['code'])->first();

        return $this->enroll($request, $classroom);
    }

    /**
     * Unenroll student from a classroom.
     */
    public function unenroll(Request $request, Classroom $classroom)
    {
        $user = $request->user();

        // Validate student role
        if (!$user->isStudent()) {
            return back()->with('error', 'Invalid action.');
        }

        // Check if enrolled
        if (!$classroom->hasStudent($user)) {
            return back()->with('error', 'Anda tidak terdaftar di kelas ini.');
        }

        // Unenroll student
        $classroom->students()->detach($user->id);

        return redirect()
            ->route('student.my-classes')
            ->with('success', 'Berhasil keluar dari kelas ' . $classroom->name);
    }
}
