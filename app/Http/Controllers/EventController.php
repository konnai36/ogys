<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventDay;
use App\Models\Organization;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EventController extends Controller
{
    public function info(string $org, string $event)
    {
        $orgModel = Organization::where('slug', $org)->firstOrFail();

        $eventModel = Event::where('slug', $event)
            ->where('organization_id', $orgModel->id)
            ->firstOrFail();

        return view('event.info', [
            'org' => $orgModel,
            'event' => $eventModel,
        ]);
    }
    public function home(string $org, string $event)
    {
        $orgModel = Organization::where('slug', $org)->firstOrFail();

        $eventModel = Event::where('slug', $event)
            ->where('organization_id', $orgModel->id)
            ->firstOrFail();

        $userId = Auth::id();

        $days = EventDay::query()
            ->where('event_days.event_id', $eventModel->id)
            ->leftJoin('reservations as r_all', 'r_all.event_day_id', '=', 'event_days.id')
            ->leftJoin('reservations as r_me', function ($join) use ($userId) {
                $join->on('r_me.event_day_id', '=', 'event_days.id')
                    ->where('r_me.user_id', '=', $userId);
            })
            ->select(
                'event_days.id',
                'event_days.date',
                'event_days.capacity',
                'event_days.is_open',
                'event_days.pickup_start',
                'event_days.pickup_end'
            )
            ->selectRaw('COALESCE(SUM(r_all.quantity), 0) as reserved_total')
            ->selectRaw('COALESCE(MAX(r_me.quantity), 0) as my_quantity')
            ->selectRaw('MAX(r_me.pickup_time) as my_pickup_time')
            ->selectRaw('MAX(r_me.note) as my_note')
            ->groupBy(
                'event_days.id',
                'event_days.date',
                'event_days.capacity',
                'event_days.is_open',
                'event_days.pickup_start',
                'event_days.pickup_end'
            )
            ->orderBy('event_days.date')
            ->get()
            ->map(function ($d) {
                $dObj = Carbon::parse($d->date);

                $reservedTotal = (int) $d->reserved_total;
                $myQuantity = (int) $d->my_quantity;
                $reservedOther = max($reservedTotal - $myQuantity, 0);
                $capacity = (int) $d->capacity;
                $free = max($capacity - $reservedTotal, 0);

                return [
                    'id' => $d->id,
                    'date' => $dObj->format('Y-m-d'),
                    'wday' => ['日', '月', '火', '水', '木', '金', '土'][$dObj->dayOfWeek],
                    'capacity' => $capacity,
                    'reserved_total' => $reservedTotal,
                    'reserved_me' => $myQuantity,
                    'reserved_other' => $reservedOther,
                    'free' => $free,
                    'has_me' => $myQuantity > 0,
                    'my_quantity' => $myQuantity,
                    'my_pickup_time' => $d->my_pickup_time,
                    'my_note' => $d->my_note ?? '',
                    'is_open' => (bool) $d->is_open,
                    'pickup_start' => $d->pickup_start,
                    'pickup_end' => $d->pickup_end,
                ];
            });

        $nowJst = now()->format('Y-m-d H:i:s');

        return view('event.home', [
            'days' => $days,
            'event' => $eventModel,
            'org' => $orgModel,
            'nowJst' => $nowJst,
        ]);
    }
}