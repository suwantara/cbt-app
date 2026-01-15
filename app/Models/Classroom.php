<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * ============================================================================
 * MODEL: CLASSROOM
 * ============================================================================
 *
 * Model untuk kelas/mata pelajaran dalam sistem E-Learning.
 *
 * RELASI:
 * - belongsTo(User) : Setiap kelas diajar oleh satu teacher
 * - belongsToMany(User) : Setiap kelas memiliki banyak students
 * - hasMany(Material) : Setiap kelas memiliki banyak materi
 *
 * FITUR:
 * - Kode kelas unik untuk enrollment siswa
 * - Status aktif/nonaktif
 * - Scope untuk filter kelas aktif
 * ============================================================================
 */
class Classroom extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'teacher_id',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * Guru yang mengajar kelas ini
     *
     * Relasi: Classroom -> belongsTo -> User (Teacher)
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Siswa-siswa yang enrolled di kelas ini
     *
     * Relasi: Classroom <-> belongsToMany <-> User (Student)
     * Melalui pivot table: class_student
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'class_student', 'classroom_id', 'student_id')
                    ->withPivot('enrolled_at')
                    ->withTimestamps();
    }

    /**
     * Materi-materi dalam kelas ini
     *
     * Relasi: Classroom -> hasMany -> Material
     */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class)->orderBy('order');
    }

    // =========================================================================
    // SCOPES
    // =========================================================================

    /**
     * Scope untuk filter kelas yang aktif saja
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // =========================================================================
    // HELPER METHODS
    // =========================================================================

    /**
     * Generate kode kelas unik
     * Format: KELAS-XXXXX (5 karakter random)
     */
    public static function generateCode(): string
    {
        do {
            $code = 'KELAS-' . strtoupper(substr(uniqid(), -5));
        } while (self::where('code', $code)->exists());

        return $code;
    }

    /**
     * Cek apakah student tertentu sudah enrolled di kelas ini
     */
    public function hasStudent(User $student): bool
    {
        return $this->students()->where('student_id', $student->id)->exists();
    }

    /**
     * Hitung jumlah siswa yang enrolled
     */
    public function getStudentCountAttribute(): int
    {
        return $this->students()->count();
    }

    /**
     * Hitung jumlah materi yang published
     */
    public function getPublishedMaterialCountAttribute(): int
    {
        return $this->materials()->where('is_published', true)->count();
    }
}
