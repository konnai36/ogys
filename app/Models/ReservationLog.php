<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationLog extends Model
{
    protected $fillable = [
        'reservation_id',
        'event_day_id',
        'user_id',
        'acted_by',
        'action',
        'before_data',
        'after_data',
        'ip',
        'user_agent',
        'acted_at',
    ];

    protected $casts = [
        'before_data' => 'array',
        'after_data' => 'array',
        'acted_at' => 'datetime',
    ];

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function eventDay(): BelongsTo
    {
        return $this->belongsTo(EventDay::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acted_by');
    }
}