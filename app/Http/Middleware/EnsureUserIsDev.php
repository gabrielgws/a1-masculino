<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsDev
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->isDev(), Response::HTTP_FORBIDDEN);

        return $next($request);
    }
}
