<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Event;

class ResolveEvent
{
    public function handle(Request $request, Closure $next)
    {
        $org = $request->attributes->get('organization');
        $eventSlug = $request->route('event');

        if (!$org) {
            // ResolveOrganization が先に動く想定なので、保険
            return response()->view('errors.noorg', [], 404);
        }

        $event = Event::where('organization_id', $org->id)
            ->where('slug', $eventSlug)
            ->first();

        if (!$event) {
            return response()->view('errors.noevent', [], 404);
        }

        $request->attributes->set('event', $event);

        return $next($request);
    }
}
