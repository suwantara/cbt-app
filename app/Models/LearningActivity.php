<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ============================================================================
 * MODEL: LEARNING ACTIVITY
 * ============================================================================
 *
 * Model untuk tracking aktivitas belajar siswa dalam sistem E-Learning.
 * Digunakan untuk rekap progress dan engagement siswa.
 *
 * RELASI:
 * - belongsTo(User) : Setiap aktivitas dimiliki oleh satu student
 * - belongsTo(Material) : Setiap aktivitas terkait dengan satu materi
 *
 * FITUR:
 * - Record kapan siswa mengakses materi
 * - Record durasi belajar (dalam detik)
 * - Status completion per materi
 * - Query untuk laporan/rekap aktivitas
 * ============================================================================
 */
class LearningActivity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'student_id',
        'material_id',
        'accessed_at',
        'duration_seconds',
        'is_completed',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'accessed_at' => 'datetime',
            'duration_seconds' => 'integer',
            'is_completed' => 'boolean',
        ];
    }

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * Student yang melakukan aktivitas ini
     *
     * Relasi: LearningActivity -> belongsTo -> User (Student)
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Materi yang diakses dalam aktivitas ini
     *
     * Relasi: LearningActivity -> belongsTo -> Material
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    // =========================================================================
    // SCOPES
    // =========================================================================

    /**
     * Scope untuk filter aktivitas yang sudah completed
     */
    public function scopeCompleted($query)
    {
        return $query->where('is_completed', true);
    }

    /**
     * Scope untuk filter aktivitas dalam rentang waktu
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('accessed_at', [$startDate, $endDate]);
    }

    /**
     * Scope untuk filter berdasarkan classroom
     */
    public function scopeInClassroom($query, $classroomId)
    {
        return $query->whereHas('material', function ($q) use ($classroomId) {
            $q->where('classroom_id', $classroomId);
        });
    }

    // =========================================================================
    // ACCESSORS
    // =========================================================================

    /**
     * Format durasi untuk display
     * Contoh: "5 menit", "1 jam 30 menit"
     */
    public function getFormattedDurationAttribute(): string
    {
        $seconds = $this->duration_seconds;

        if ($seconds < 60) {
            return "{$seconds} detik";
        }

        $minutes = floor($seconds / 60);
        $remainingSeconds = $seconds % 60;

        if ($minutes < 60) {
            return "{$minutes} menit" . ($remainingSeconds > 0 ? " {$remainingSeconds} detik" : "");
        }

        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        return "{$hours} jam" . ($remainingMinutes > 0 ? " {$remainingMinutes} menit" : "");
    }

    // =========================================================================
    // STATIC HELPER METHODS
    // =========================================================================

    /**
     * Record aktivitas belajar baru atau update yang existing
     */
    public static function recordAccess(int $studentId, int $materialId): self
    {
        return self::create([
            'student_id' => $studentId,
            'material_id' => $materialId,
            'accessed_at' => now(),
            'duration_seconds' => 0,
            'is_completed' => false,
        ]);
    }

    /**
     * Hitung total durasi belajar siswa dalam suatu kelas
     */
    public static function getTotalDurationForStudent(int $studentId, int $classroomId): int
    {
        return self::where('student_id', $studentId)
                   ->inClassroom($classroomId)
                   ->sum('duration_seconds');
    }

    /**
     * Hitung progress completion siswa dalam suatu kelas (persentase)
     */
    public static function getCompletionProgressForStudent(int $studentId, int $classroomId): float
    {
        $totalMaterials = Material::where('classroom_id', $classroomId)
                                  ->where('is_published', true)
                                  ->count();

        if ($totalMaterials === 0) {
            return 0;
        }

        $completedMaterials = self::where('student_id', $studentId)
                                  ->inClassroom($classroomId)
                                  ->completed()
                                  ->distinct('material_id')
                                  ->count('material_id');

        return round(($completedMaterials / $totalMaterials) * 100, 2);
    }
}
