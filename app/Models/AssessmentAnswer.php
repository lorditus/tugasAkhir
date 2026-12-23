<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentAnswer extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'attempt_id',
        'question_id',
        'answer_text',
        'points_earned',
    ];

    protected $casts = [
        'points_earned' => 'decimal:2',
    ];

    // ─── Relationships ───────────────────────────────────────────────────────

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(AssessmentAttempt::class, 'attempt_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function selectedOption(): BelongsTo
    {
        return $this->belongsTo(QuestionOption::class, 'selected_option_id');
    }
}
