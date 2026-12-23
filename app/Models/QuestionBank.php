<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuestionBank extends Model
{
    protected $fillable = [
        'created_by',
        'name',
        'description',
    ];

    protected $appends = [
        'title',
        'category',
        'total_questions',
        'used',
    ];

    public function getTitleAttribute(): string
    {
        return $this->name ?? '';
    }

    public function getCategoryAttribute(): string
    {
        return 'Deutsch';
    }

    public function getTotalQuestionsAttribute(): int
    {
        return $this->questions_count ?? $this->questions()->count();
    }

    public function getUsedAttribute(): string
    {
        return 'Tersedia';
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
