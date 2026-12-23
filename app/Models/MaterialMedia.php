<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialMedia extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'material_id',
        'media_type',
        'title',
        'url',
        'file_path',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function isYoutube(): bool
    {
        return $this->media_type === 'youtube' || (!empty($this->url) && (str_contains($this->url, 'youtube.com') || str_contains($this->url, 'youtu.be')));
    }

    public function getYoutubeEmbedUrl(): ?string
    {
        if (empty($this->url)) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/|youtube\.com\/shorts\/)([^"&?\/\s]{11})/i', $this->url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return null;
    }
}
