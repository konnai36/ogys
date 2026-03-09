<?php

namespace App\Services;

use App\Models\LoginLog;
use App\Models\PageLog;
use App\Models\Reservation;
use App\Models\ReservationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuditLogService
{
    public function logLogin(?int $userId, ?string $provider, ?string $providerId, Request $request): void
    {
        LoginLog::create([
            'user_id' => $userId,
            'provider' => $provider,
            'provider_id' => $providerId,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'logged_in_at' => now(),
        ]);
    }

    public function logPage(Request $request): void
    {
        $route = $request->route();

        PageLog::create([
            'user_id' => Auth::id(),
            'route_name' => $route?->getName(),
            'method' => $request->method(),
            'path' => $request->path(),
            'route_params' => $route?->parameters() ?? [],
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'accessed_at' => now(),
        ]);
    }

    public function logReservationAction(
        string $action,
        ?Reservation $reservation,
        ?array $before,
        ?array $after,
        Request $request
    ): void {
        ReservationLog::create([
            'reservation_id' => $reservation?->id,
            'event_day_id' => $reservation?->event_day_id ?? $after['event_day_id'] ?? $before['event_day_id'] ?? null,
            'user_id' => $reservation?->user_id ?? $after['user_id'] ?? $before['user_id'] ?? null,
            'acted_by' => Auth::id(),
            'action' => $action,
            'before_data' => $before,
            'after_data' => $after,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'acted_at' => now(),
        ]);
    }
}