<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Carbon\Carbon;

class AdminReservationOverviewController extends Controller
{
    public function index()
    {
        $reservations = Reservation::query()
            ->with([
                'user:id,name',
                'eventDay:id,event_id,date,capacity,pickup_start,pickup_end',
                'eventDay.event:id,organization_id,name,slug',
                'eventDay.event.organization:id,name,slug',
            ])
            ->get();

        $grouped = $reservations
            ->sort(function ($a, $b) {
                $orgA = $a->eventDay?->event?->organization?->name ?? '';
                $orgB = $b->eventDay?->event?->organization?->name ?? '';

                $eventA = $a->eventDay?->event?->name ?? '';
                $eventB = $b->eventDay?->event?->name ?? '';

                $dateA = $a->eventDay?->date ? Carbon::parse($a->eventDay->date)->format('Y-m-d') : '';
                $dateB = $b->eventDay?->date ? Carbon::parse($b->eventDay->date)->format('Y-m-d') : '';

                $timeA = $a->pickup_time ? substr((string) $a->pickup_time, 0, 5) : '99:99';
                $timeB = $b->pickup_time ? substr((string) $b->pickup_time, 0, 5) : '99:99';

                return [$orgA, $eventA, $dateA, $timeA, $a->id]
                    <=>
                    [$orgB, $eventB, $dateB, $timeB, $b->id];
            })
            ->groupBy(function ($r) {
                $orgName = $r->eventDay?->event?->organization?->name ?? '団体未設定';
                $eventName = $r->eventDay?->event?->name ?? 'イベント未設定';
                return $orgName . '___' . $eventName;
            });

        return view('admin.reservations_overview.index', [
            'grouped' => $grouped,
        ]);
    }
}