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
}
