<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageLog extends Model
{
    protected $fillable = [
        'user_id',
        'route_name',
        'method',
        'path',
        'route_params',
        'ip',
        'user_agent',
        'accessed_at',
    ];

    protected $casts = [
        'route_params' => 'array',
        'accessed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}