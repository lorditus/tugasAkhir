<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'photo',
        'bio',
        'cefr_level_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function cefrLevel(): BelongsTo
    {
        return $this->belongsTo(CefrLevel::class);
    }
}
