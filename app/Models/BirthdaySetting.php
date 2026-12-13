<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class BirthdaySetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'girlfriend_name',
        'nickname',
        'hero_heading',
        'hero_subtitle',
        'hero_image_path',
        'couple_image_path',
        'final_background_path',
        'birthday_date',
        'music_path',
        'music_title',
        'forever_heading',
        'forever_question',
        'final_heading',
        'final_message',
        'last_forever_choice',
    ];

    protected function casts(): array
    {
        return [
            'birthday_date' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return $this->publicUrl($this->hero_image_path);
    }

    public function getCoupleImageUrlAttribute(): ?string
    {
        return $this->publicUrl($this->couple_image_path);
    }

    public function getFinalBackgroundUrlAttribute(): ?string
    {
        return $this->publicUrl($this->final_background_path ?: $this->couple_image_path);
    }

    public function getMusicUrlAttribute(): ?string
    {
        return $this->publicUrl($this->music_path);
    }

    private function publicUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }
}
