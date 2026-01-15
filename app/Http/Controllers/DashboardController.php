<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\LearningActivity;
use App\Models\Material;
use Illuminate\Http\Request;

/**
 * ============================================================================
 * CONTROLLER: DASHBOARD
 * ============================================================================
 *
 * Controller untuk menampilkan dashboard berdasarkan role user.
 * Setiap role memiliki tampilan dan data yang berbeda.
 *
 * ENDPOINT:
 * - GET /dashboard : Redirect ke dashboard sesuai role
 *
 * AKSES:
 * - Admin: Statistik keseluruhan sistem
 * - Teacher: Statistik kelas yang diajar
 * - Student: Progress belajar pribadi
 * ============================================================================
 */
class DashboardController extends Controller
{
    /**
     * Show the appropriate dashboard based on user role.
     *
     * Logic:
     * 1. Cek role user yang sedang login
     * 2. Redirect ke view dashboard yang sesuai
     * 3. Kirim data statistik yang relevan
     */
    public function index(Request $request)
    {
        $user = $request->user();

        return match ($user->role) {
            'admin' => $this->adminDashboard(),
            'teacher' => $this->teacherDashboard($user),
            'student' => $this->studentDashboard($user),
            default => redirect('/'),
        };
    }

    /**
     * Dashboard untuk Admin
     *
     * Menampilkan:
     * - Total users (guru & siswa)
     * - Total kelas aktif
     * - Total materi
     * - Aktivitas belajar terbaru
     */
    private function adminDashboard()
    {
        // TODO: Implement admin dashboard data
        $stats = [
            'total_teachers' => \App\Models\User::where('role', 'teacher')->count(),
            'total_students' => \App\Models\User::where('role', 'student')->count(),
            'total_classrooms' => Classroom::count(),
            'total_materials' => Material::count(),
        ];

        return view('dashboard.admin', compact('stats'));
    }

    /**
     * Dashboard untuk Teacher
     *
     * Menampilkan:
     * - Kelas-kelas yang diajar
     * - Total siswa di semua kelas
     * - Aktivitas belajar siswa terbaru
     */
    private function teacherDashboard($user)
    {
        // TODO: Implement teacher dashboard data
        $classrooms = $user->teachingClasses()->withCount('students', 'materials')->get();

        $stats = [
            'total_classrooms' => $classrooms->count(),
            'total_students' => $classrooms->sum('students_count'),
            'total_materials' => $classrooms->sum('materials_count'),
        ];

        return view('dashboard.teacher', compact('classrooms', 'stats'));
    }

    /**
     * Dashboard untuk Student
     *
     * Menampilkan:
     * - Kelas-kelas yang diikuti
     * - Progress belajar per kelas
     * - Materi yang belum diselesaikan
     */
    private function studentDashboard($user)
    {
        // TODO: Implement student dashboard data
        $enrolledClasses = $user->enrolledClasses()->with('teacher')->get();

        // Calculate progress for each class
        $classProgress = $enrolledClasses->map(function ($classroom) use ($user) {
            return [
                'classroom' => $classroom,
                'progress' => LearningActivity::getCompletionProgressForStudent($user->id, $classroom->id),
            ];
        });

        return view('dashboard.student', compact('enrolledClasses', 'classProgress'));
    }
}
