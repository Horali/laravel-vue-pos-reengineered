<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lets the request through only when the user has one of the given levels.
 * Usage: ->middleware('level:Admin') or ->middleware('level:Admin,Kasir').
 */
class EnsureUserHasLevel
{
    public function handle(Request $request, Closure $next, string ...$levels): Response
    {
        abort_unless(in_array($request->user()?->level, $levels, true), 403, 'Anda tidak punya akses ke halaman ini.');

        return $next($request);
    }
}
