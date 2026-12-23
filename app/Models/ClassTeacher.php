<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassTeacher extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'classroom_id',
        'teacher_id',
        'is_coordinator',
        'joined_at',
    ];

    protected $casts = [
        'is_coordinator' => 'boolean',
    ];

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }
}
