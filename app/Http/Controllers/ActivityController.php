<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\LearningActivity;
use App\Models\Material;
use Illuminate\Http\Request;

/**
 * ============================================================================
 * CONTROLLER: ACTIVITY
 * ============================================================================
 *
 * Controller untuk tracking dan rekap aktivitas belajar siswa.
 *
 * ENDPOINTS:
 * - GET  /activities                   : Rekap aktivitas (teacher/admin)
 * - GET  /activities/my                : Aktivitas saya (student)
 * - POST /materials/{material}/track   : Record aktivitas akses materi
 * - PUT  /activities/{activity}/complete: Tandai materi selesai
 *
 * AKSES:
 * - Admin: Lihat semua aktivitas
 * - Teacher: Lihat aktivitas di kelasnya
 * - Student: Lihat aktivitas pribadi
 * ============================================================================
 */
class ActivityController extends Controller
{
    /**
     * Display learning activity recap.
     *
     * Admin/Teacher: Lihat rekap aktivitas siswa
     * Student: Redirect ke aktivitas pribadi
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->isStudent()) {
            return $this->myActivities($request);
        }

        // Get filter parameters
        $classroomId = $request->get('classroom_id');
        $studentId = $request->get('student_id');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        $query = LearningActivity::with(['student', 'material.classroom']);

        // Teacher hanya lihat aktivitas di kelasnya
        if ($user->isTeacher()) {
            $teacherClassIds = $user->teachingClasses()->pluck('id');
            $query->whereHas('material', function ($q) use ($teacherClassIds) {
                $q->whereIn('classroom_id', $teacherClassIds);
            });
        }

        // Apply filters
        if ($classroomId) {
            $query->inClassroom($classroomId);
        }

        if ($studentId) {
            $query->where('student_id', $studentId);
        }

        if ($dateFrom && $dateTo) {
            $query->betweenDates($dateFrom, $dateTo);
        }

        $activities = $query->orderBy('accessed_at', 'desc')->paginate(20);

        // Get classrooms for filter dropdown
        $classrooms = $user->isAdmin()
            ? Classroom::all()
            : $user->teachingClasses;

        return view('activities.index', compact('activities', 'classrooms'));
    }

    /**
     * Display student's own learning activities.
     */
    public function myActivities(Request $request)
    {
        $user = $request->user();

        $activities = LearningActivity::with(['material.classroom'])
            ->where('student_id', $user->id)
            ->orderBy('accessed_at', 'desc')
            ->paginate(20);

        // Calculate overall stats
        $stats = [
            'total_accessed' => $activities->total(),
            'total_completed' => LearningActivity::where('student_id', $user->id)
                                                  ->completed()
                                                  ->count(),
            'total_duration' => LearningActivity::where('student_id', $user->id)
                                                 ->sum('duration_seconds'),
        ];

        return view('activities.my', compact('activities', 'stats'));
    }

    /**
     * Track material access.
     *
     * Dipanggil ketika student membuka materi.
     * Bisa dipanggil via AJAX untuk real-time tracking.
     */
    public function track(Request $request, Material $material)
    {
        $user = $request->user();

        if (!$user->isStudent()) {
            return response()->json(['error' => 'Only students can have activities tracked'], 403);
        }

        // Check if student is enrolled in the classroom
        $classroom = $material->classroom;
        if (!$classroom->hasStudent($user)) {
            return response()->json(['error' => 'Not enrolled in this classroom'], 403);
        }

        // Record access
        $activity = LearningActivity::recordAccess($user->id, $material->id);

        return response()->json([
            'success' => true,
            'activity_id' => $activity->id,
        ]);
    }

    /**
     * Update activity duration.
     *
     * Dipanggil periodically untuk update durasi belajar.
     * Contoh: Setiap 30 detik saat siswa membaca materi.
     */
    public function updateDuration(Request $request, LearningActivity $activity)
    {
        $user = $request->user();

        // Verify ownership
        if ($activity->student_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'duration_seconds' => 'required|integer|min:0',
        ]);

        $activity->update([
            'duration_seconds' => $validated['duration_seconds'],
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Mark material as completed.
     */
    public function complete(Request $request, LearningActivity $activity)
    {
        $user = $request->user();

        // Verify ownership
        if ($activity->student_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $activity->update(['is_completed' => true]);

        return response()->json(['success' => true]);
    }

    /**
     * Get activity summary for a classroom.
     *
     * Menampilkan:
     * - Total siswa aktif
     * - Rata-rata durasi belajar
     * - Persentase completion
     */
    public function classroomSummary(Classroom $classroom)
    {
        $user = request()->user();

        // Authorization
        if (!$user->isAdmin() &&
            !($user->isTeacher() && $classroom->teacher_id === $user->id)) {
            abort(403);
        }

        $students = $classroom->students;

        $summary = $students->map(function ($student) use ($classroom) {
            return [
                'student' => $student,
                'total_duration' => LearningActivity::getTotalDurationForStudent(
                    $student->id,
                    $classroom->id
                ),
                'completion_progress' => LearningActivity::getCompletionProgressForStudent(
                    $student->id,
                    $classroom->id
                ),
            ];
        });

        return view('activities.classroom-summary', compact('classroom', 'summary'));
    }
}
