<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Keeps BOD accounts out of lead data; they see aggregates on their own page. */
class EnsureLeadWorkspace
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role === 'bod') {
            abort_unless($request->routeIs('dashboard'), 403);

            return redirect()->route('bod');
        }

        return $next($request);
    }
}
