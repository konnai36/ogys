<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\EventDay;
use App\Models\Reservation;

class EventDayAdminPageController extends Controller
{
    public function show(Request $request, string $org, string $event, string $date)
    {
        $orgModel   = $request->attributes->get('organization');
        $eventModel = $request->attributes->get('event');

        Gate::authorize('manage-event', $eventModel);

        $day = EventDay::where('event_id', $eventModel->id)
            ->where('date', $date)
            ->firstOrFail();

        $reservations = Reservation::where('event_day_id', $day->id)
            ->orderBy('pickup_time')
            ->orderBy('id')
            ->get();

        $limit = (int) ($day->capacity ?? 0);
        $totalQty = (int) $reservations->sum('quantity');
        $picked = (int) $reservations->whereNotNull('picked_up_at')->sum('quantity');
        $remaining = max($totalQty - $picked, 0);

        return view('day.admin', [
            'org'          => $orgModel,
            'event'        => $eventModel,
            'day'          => $day,
            'reservations' => $reservations,
            'limit'        => $limit,
            'totalQty'     => $totalQty,
            'picked'       => $picked,
            'remaining'    => $remaining,
        ]);
    }
}