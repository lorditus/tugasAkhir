<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assignment extends Model
{
    protected $fillable = [
        'classroom_id',
        'created_by',
        'title',
        'description',
        'deadline',
        'max_points',
        'allowed_file_types',
        'max_file_size_mb',
    ];

    protected $casts = [
        'deadline'   => 'datetime',
        'max_points' => 'decimal:2',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    /** Cek apakah tenggat sudah lewat */
    public function isOverdue(): bool
    {
        return $this->deadline && now()->isAfter($this->deadline);
    }

    /** Format tipe file yang diizinkan menjadi array */
    public function getAllowedTypesArrayAttribute(): array
    {
        if (!$this->allowed_file_types) {
            return [];
        }
        return array_map('trim', explode(',', strtoupper($this->allowed_file_types)));
    }

    /** Ekstensi file konkret untuk validasi upload dan file picker. */
    public function getAllowedExtensionsArrayAttribute(): array
    {
        $types = $this->allowed_types_array;
        if (empty($types)) {
            $types = ['PDF', 'DOCX', 'DOC', 'PPT', 'PPTX', 'ZIP', 'JPG', 'PNG'];
        }

        $map = [
            'PDF' => ['pdf'],
            'DOCX' => ['docx'],
            'DOC' => ['doc'],
            'PPT' => ['ppt'],
            'PPTX' => ['pptx'],
            'MP3' => ['mp3', 'wav'],
            'WAV' => ['wav'],
            'M4A' => ['m4a'],
            'MP4' => ['mp4'],
            'JPG' => ['jpg', 'jpeg'],
            'JPEG' => ['jpg', 'jpeg'],
            'PNG' => ['png'],
            'JPG/PNG' => ['jpg', 'jpeg', 'png'],
            'ZIP' => ['zip'],
            'RAR' => ['rar'],
            'TXT' => ['txt'],
        ];

        return collect($types)
            ->flatMap(fn ($type) => $map[strtoupper(trim($type))] ?? [])
            ->unique()
            ->values()
            ->all();
    }
}
