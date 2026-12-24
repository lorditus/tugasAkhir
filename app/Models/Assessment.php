<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Assessment extends Model
{
    protected $fillable = [
        'classroom_id',
        'material_id',
        'created_by',
        'title',
        'description',
        'activity_type',   // exercise | quiz | assessment
        'total_points',
        'deadline',
        'duration_minutes',
        'max_attempts',
        'show_correct_answers',
        'measures_cefr',
    ];

    protected $casts = [
        'deadline'             => 'datetime',
        'measures_cefr'        => 'boolean',
        'show_correct_answers' => 'boolean',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assessmentQuestions(): HasMany
    {
        return $this->hasMany(AssessmentQuestion::class)->orderBy('question_order');
    }

    /** Soal-soal yang terhubung ke assessment ini */
    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'assessment_questions')
            ->withPivot('question_order', 'points_override')
            ->orderByPivot('question_order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(AssessmentAttempt::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public function getActivityTypeLabelAttribute(): string
    {
        return match ($this->activity_type) {
            'exercise'   => 'Latihan',
            'quiz'       => 'Kuis',
            'assessment' => 'Evaluasi',
            default      => ucfirst($this->activity_type),
        };
    }

    /** Total poin maksimal dari semua soal (pakai points_override jika ada) */
    public function getTotalPointsAttribute(): float
    {
        return $this->assessmentQuestions()
            ->with('question')
            ->get()
            ->sum(function ($aq) {
                return $aq->points_override ?? $aq->points ?? $aq->question?->points ?? 0;
            });
    }

    public function getQuestionCountAttribute(): int
    {
        return $this->assessmentQuestions()->count();
    }
}
