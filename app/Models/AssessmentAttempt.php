<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssessmentAttempt extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'assessment_id',
        'student_id',
        'attempt_number',
        'started_at',
        'submitted_at',
        'score',
        'cefr_level_id',
    ];

    protected $casts = [
        'started_at'   => 'datetime',
        'submitted_at' => 'datetime',
        'score'        => 'decimal:2',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function cefrLevel(): BelongsTo
    {
        return $this->belongsTo(CefrLevel::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AssessmentAnswer::class, 'attempt_id');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public function isSubmitted(): bool
    {
        return $this->submitted_at !== null;
    }
}
