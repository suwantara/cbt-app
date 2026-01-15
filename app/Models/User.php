<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * ============================================================================
 * MODEL: USER
 * ============================================================================
 *
 * Model untuk data user dalam sistem E-Learning.
 * Mendukung 3 role: admin, teacher, student.
 *
 * RELASI:
 * - Teacher -> hasMany(Classroom) : Guru memiliki banyak kelas
 * - Student -> belongsToMany(Classroom) : Siswa enroll di banyak kelas
 * - Student -> hasMany(LearningActivity) : Siswa memiliki banyak aktivitas
 *
 * ROLE PRIVILEGES:
 * - Admin: Full access ke semua fitur
 * - Teacher: CRUD kelas sendiri, upload materi, lihat aktivitas siswa
 * - Student: Enroll kelas, akses materi, aktivitas tercatat
 * ============================================================================
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // =========================================================================
    // ROLE HELPER METHODS
    // =========================================================================

    /**
     * Cek apakah user adalah admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah user adalah teacher
     */
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    /**
     * Cek apakah user adalah student
     */
    public function isStudent(): bool
    {
        return $this->role === 'student';
    }

    /**
     * Cek apakah user dapat mengelola kelas (admin atau teacher)
     */
    public function canManageClasses(): bool
    {
        return $this->isAdmin() || $this->isTeacher();
    }

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * Kelas-kelas yang diajar oleh user ini (jika teacher)
     *
     * Relasi: User (Teacher) -> hasMany -> Classroom
     */
    public function teachingClasses(): HasMany
    {
        return $this->hasMany(Classroom::class, 'teacher_id');
    }

    /**
     * Kelas-kelas yang diikuti oleh user ini (jika student)
     *
     * Relasi: User (Student) <-> belongsToMany <-> Classroom
     * Melalui pivot table: class_student
     */
    public function enrolledClasses(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class, 'class_student', 'student_id', 'classroom_id')
                    ->withPivot('enrolled_at')
                    ->withTimestamps();
    }

    /**
     * Aktivitas belajar user ini (jika student)
     *
     * Relasi: User (Student) -> hasMany -> LearningActivity
     */
    public function learningActivities(): HasMany
    {
        return $this->hasMany(LearningActivity::class, 'student_id');
    }
}
