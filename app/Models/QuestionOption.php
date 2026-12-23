<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionOption extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'question_id',
        'option_text',
        'option_order',
        'score_percentage',
    ];

    protected $casts = [
        'score_percentage' => 'decimal:2',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function getTextAttribute(): string
    {
        return $this->option_text ?? '';
    }

    public function getLetterAttribute(): string
    {
        $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
        return $letters[$this->option_order] ?? chr(65 + (int) $this->option_order);
    }

    public function getPercentageAttribute(): float
    {
        return (float) ($this->score_percentage ?? 0);
    }

    public function getCorrectAttribute(): bool
    {
        return (float) ($this->score_percentage ?? 0) >= 100;
    }
}
