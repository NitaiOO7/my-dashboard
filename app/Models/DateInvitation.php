<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DateInvitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'forever_response',
        'date_type',
        'preferred_date',
        'preferred_time',
        'dining_preference',
        'guest_name',
        'message',
        'status',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
            'responded_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
