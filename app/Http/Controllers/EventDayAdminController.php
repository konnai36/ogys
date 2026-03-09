<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventDay;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class EventDayAdminController extends Controller
{
    public function show(string $org, string $event, string $date)
    {
        $orgModel = Organization::where('slug', $org)->firstOrFail();
        $eventModel = Event::where('organization_id', $orgModel->id)
            ->where('slug', $event)
            ->firstOrFail();

        Gate::authorize('manage-event', $eventModel);

        $day = EventDay::where('event_id', $eventModel->id)
            ->whereDate('date', $date)
            ->firstOrFail();
      

        $reservations = DB::table('reservations')
            ->join('users', 'reservations.user_id', '=', 'users.id')
            ->where('reservations.event_day_id', $day->id)
            ->select([
                'reservations.id',
                'reservations.pickup_time',
                'reservations.quantity',
                'reservations.note',
                'reservations.picked_up_at',
                'users.name',
            ])
            ->orderBy('reservations.pickup_time')
            ->orderBy('users.name')
            ->get();

        $limit = (int) ($day->capacity ?? 0);
        $totalQty = (int) $reservations->sum('quantity');
        $picked = (int) $reservations->whereNotNull('picked_up_at')->sum('quantity');
        $remaining = max($totalQty - $picked, 0);

        return view('eventday.admin', [
            'org' => $orgModel,
            'event' => $eventModel,
            'day' => $day,
            'reservations' => $reservations,
            'limit' => $limit,
            'totalQty' => $totalQty,
            'picked' => $picked,
            'remaining' => $remaining,
        ]);
    }
}