<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'itch_url', 'cover', 'screenshots',
    ];

    protected function casts(): array
    {
        return [
            'screenshots' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover ? asset('storage/'.$this->cover) : null;
    }

    /** Kelas gradasi cadangan bila game belum punya cover. */
    public function getGradientAttribute(): string
    {
        return 'g'.($this->id % 6);
    }

    public function getScreenshotUrlsAttribute(): array
    {
        return collect($this->screenshots ?? [])
            ->map(fn ($path) => asset('storage/'.$path))
            ->all();
    }
}
