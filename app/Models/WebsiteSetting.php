<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebsiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'site_title',
        'meta_description',
        'theme_preset',
        'primary_color',
        'secondary_color',
        'accent_color',
        'enable_floating_hearts',
        'enable_sparkles',
        'enable_custom_cursor',
        'enable_preloader',
        'music_enabled',
    ];

    protected function casts(): array
    {
        return [
            'enable_floating_hearts' => 'boolean',
            'enable_sparkles' => 'boolean',
            'enable_custom_cursor' => 'boolean',
            'enable_preloader' => 'boolean',
            'music_enabled' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
