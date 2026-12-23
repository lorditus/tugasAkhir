<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vocabulary extends Model
{
    protected $fillable = [
        'material_id',
        'german_word',
        'translation',
        'example_sentence',
        'example_translation',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
