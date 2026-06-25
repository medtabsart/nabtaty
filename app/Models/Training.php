<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Training extends Model
{
    protected $table = 'formations';

    protected $fillable = [
        'titre',
        'description',
        'video_url',
        'thumbnail',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTitleAttribute(): ?string
    {
        return $this->attributes['titre'] ?? null;
    }

    public function setTitleAttribute(string $value): void
    {
        $this->attributes['titre'] = $value;
    }

    public function getVideoAttribute(): ?string
    {
        return $this->attributes['video_url'] ?? null;
    }

    public function setVideoAttribute(string $value): void
    {
        $this->attributes['video_url'] = $value;
    }
}
