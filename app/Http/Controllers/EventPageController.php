<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EventDay;

class EventPageController extends Controller
{
    public function show(Request $request)
    {
        $org   = $request->attributes->get('organization');
        $event = $request->attributes->get('event');

        // 可変日数：EventDayを全部取って日付順
        $days = EventDay::where('event_id', $event->id)
            ->orderBy('date')
            ->get();

        return view('event.show', compact('org', 'event', 'days'));
    }
}
