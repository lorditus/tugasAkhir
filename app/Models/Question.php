<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'question_bank_id',
        'question_type',
        'selection_mode',
        'question_text',
        'audio_path',
        'points',
    ];

    protected $appends = [
        'question',
        'type',
        'type_label',
        'audio_url',
    ];

    public function getQuestionAttribute(): string
    {
        return $this->question_text ?? '';
    }

    public function getTypeAttribute(): string
    {
        return $this->question_type ?? 'multiple_choice';
    }

    public function getTypeLabelAttribute(): string
    {
        if ($this->question_type === 'short_answer') {
            return 'Jawaban Singkat';
        }
        return $this->selection_mode === 'multiple' ? 'Pilihan Ganda Kompleks' : 'Pilihan Ganda';
    }

    public function getAudioUrlAttribute(): ?string
    {
        return $this->audio_path ? asset('storage/' . $this->audio_path) : null;
    }

    public function hasAudio(): bool
    {
        return !empty($this->audio_path);
    }

    public function isMultipleSelect(): bool
    {
        return $this->question_type === 'multiple_choice' && $this->selection_mode === 'multiple';
    }

    protected $casts = [
        'points' => 'decimal:2',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function questionBank(): BelongsTo
    {
        return $this->belongsTo(QuestionBank::class);
    }

    /** Pilihan jawaban (untuk multiple_choice) */
    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class)->orderBy('option_order');
    }

    /** Kunci jawaban (untuk short_answer) */
    public function answers(): HasMany
    {
        return $this->hasMany(QuestionAnswer::class);
    }

    public function assessmentQuestions(): HasMany
    {
        return $this->hasMany(AssessmentQuestion::class);
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    public function isMultipleChoice(): bool
    {
        return $this->question_type === 'multiple_choice';
    }

    public function isShortAnswer(): bool
    {
        return $this->question_type === 'short_answer';
    }
}
