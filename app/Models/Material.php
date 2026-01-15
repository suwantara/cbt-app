<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

/**
 * ============================================================================
 * MODEL: MATERIAL
 * ============================================================================
 *
 * Model untuk materi pembelajaran dalam sistem E-Learning.
 * Mendukung 3 tipe: PDF, Video (upload), dan Link eksternal.
 *
 * RELASI:
 * - belongsTo(Classroom) : Setiap materi dimiliki oleh satu kelas
 * - hasMany(LearningActivity) : Setiap materi memiliki banyak aktivitas belajar
 *
 * FITUR:
 * - Upload file PDF (max 10MB recommended)
 * - Upload file Video (max 50MB recommended)
 * - Link eksternal (YouTube, Google Drive, dll)
 * - Ordering untuk urutan materi
 * - Publish/unpublish materi
 * ============================================================================
 */
class Material extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'classroom_id',
        'title',
        'description',
        'type',
        'file_path',
        'external_url',
        'file_size',
        'order',
        'is_published',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'file_size' => 'integer',
            'order' => 'integer',
        ];
    }

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * Kelas pemilik materi ini
     *
     * Relasi: Material -> belongsTo -> Classroom
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Aktivitas belajar terkait materi ini
     *
     * Relasi: Material -> hasMany -> LearningActivity
     */
    public function learningActivities(): HasMany
    {
        return $this->hasMany(LearningActivity::class);
    }

    // =========================================================================
    // SCOPES
    // =========================================================================

    /**
     * Scope untuk filter materi yang published saja
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope untuk filter berdasarkan tipe
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    // =========================================================================
    // ACCESSORS
    // =========================================================================

    /**
     * Dapatkan URL untuk mengakses file/materi
     *
     * Untuk file upload: URL dari storage
     * Untuk link eksternal: URL langsung
     */
    public function getAccessUrlAttribute(): ?string
    {
        if ($this->type === 'link') {
            return $this->external_url;
        }

        if ($this->file_path) {
            return Storage::url($this->file_path);
        }

        return null;
    }

    /**
     * Format ukuran file untuk display
     * Contoh: "2.5 MB", "500 KB"
     */
    public function getFormattedFileSizeAttribute(): ?string
    {
        if (!$this->file_size) {
            return null;
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->file_size;
        $unit = 0;

        while ($size >= 1024 && $unit < count($units) - 1) {
            $size /= 1024;
            $unit++;
        }

        return round($size, 2) . ' ' . $units[$unit];
    }

    /**
     * Dapatkan icon berdasarkan tipe materi
     */
    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'pdf' => 'document-text',
            'video' => 'play-circle',
            'link' => 'link',
            default => 'document',
        };
    }

    // =========================================================================
    // HELPER METHODS
    // =========================================================================

    /**
     * Cek apakah materi adalah file yang diupload
     */
    public function isUploadedFile(): bool
    {
        return in_array($this->type, ['pdf', 'video']) && $this->file_path;
    }

    /**
     * Cek apakah materi adalah link eksternal
     */
    public function isExternalLink(): bool
    {
        return $this->type === 'link';
    }

    /**
     * Hapus file dari storage saat materi dihapus
     */
    protected static function booted()
    {
        static::deleting(function ($material) {
            if ($material->file_path && Storage::exists($material->file_path)) {
                Storage::delete($material->file_path);
            }
        });
    }
}
