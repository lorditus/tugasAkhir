<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentSubmission extends Model
{
    protected $fillable = [
        'assignment_id',
        'student_id',
        'file_path',
        'file_name',
        'file_size',
        'student_notes',
        'submitted_at',
        'score',
        'teacher_feedback',
        'graded_by',
        'graded_at',
        'status',  // submitted | graded | late
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'graded_at'    => 'datetime',
        'score'        => 'decimal:2',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public function isGraded(): bool
    {
        return $this->status === 'graded';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'submitted' => 'Dikumpulkan',
            'graded'    => 'Sudah Dinilai',
            'late'      => 'Terlambat',
            default     => ucfirst($this->status),
        };
    }
}
