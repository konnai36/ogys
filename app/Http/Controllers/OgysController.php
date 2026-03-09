<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\Event;
use App\Models\EventDay;

class OgysController extends Controller
{
    public function index($org)
    {
        $organization = Organization::where('slug',$org)->firstOrFail();

        $event = Event::where('organization_id',$organization->id)->latest()->first();

        $days = EventDay::where('event_id',$event->id)->get();

        return view('ogys.index', compact('organization','event','days'));
    }
}

