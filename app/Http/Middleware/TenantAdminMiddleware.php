<?php

namespace App\Http\Middleware;

use App\Models\Organization;
use Closure;
use Illuminate\Http\Request;

class TenantAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        $orgSlug = $request->route('org');

        abort_unless($user, 403);

        $org = Organization::where('slug', $orgSlug)->first();
        abort_unless($org, 404);

        $pivot = $user->organizations()
            ->where('organizations.id', $org->id)
            ->first();

        abort_unless($pivot, 403);

        $role = $pivot->pivot->role ?? null;

        abort_unless(in_array($role, ['owner', 'admin'], true), 403);

        return $next($request);
    }
}