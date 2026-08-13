<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCanManageSettings
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->canManageSettings()) {
            abort(403);
        }

        return $next($request);
    }
}
