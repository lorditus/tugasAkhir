<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionAnswer extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'question_id',
        'answer_text',
        'score_percentage',
    ];

    protected $casts = [
        'score_percentage' => 'decimal:2',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function getAnswerAttribute(): string
    {
        return $this->answer_text ?? '';
    }
}
