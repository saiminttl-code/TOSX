<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pakai di route: ->middleware('role:gate,yard'). Admin selalu boleh.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        abort_unless($request->user()?->hasRole(...$roles), 403, 'Peran Anda tidak punya akses ke halaman ini.');

        return $next($request);
    }
}
