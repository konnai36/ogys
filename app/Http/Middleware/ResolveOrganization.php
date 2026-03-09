<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Organization;

class ResolveOrganization
{
    public function handle($request, Closure $next)
    {
        $slug = $request->route('org');

        $org = Organization::where('slug', $slug)->first();

        if (!$org) {
            return response()->view('errors.noorg', [], 404);
        }

        $request->attributes->set('organization', $org);

        return $next($request);
    }
}