<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EventDay extends Model
{
    // ...既存...

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'event_day_id');
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

        protected $casts = [
        'date' => 'date',
        'deadline_at' => 'datetime',
        'is_open' => 'boolean',
    ];

    public function isReservable(): bool
    {
        if (!$this->is_open) {
            return false;
        }

        if ($this->deadline_at && now()->gte($this->deadline_at)) {
            return false;
        }

        return true;
    }
}
