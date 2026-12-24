<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentQuestion extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'assessment_id',
        'question_id',
        'question_order',
        'points',
        'points_override', // bobot poin per soal dalam assessment ini (nullable, pakai question.points jika null)
    ];

    protected $casts = [
        'points_override' => 'decimal:2',
    ];

    public function assessment(): BelongsTo
    {
        return $this->belongsTo(Assessment::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /** Poin efektif: points_override jika diset, fallback ke question.points */
    public function getEffectivePointsAttribute(): float
    {
        return (float) ($this->points_override ?? $this->points ?? $this->question?->points ?? 0);
    }
}
