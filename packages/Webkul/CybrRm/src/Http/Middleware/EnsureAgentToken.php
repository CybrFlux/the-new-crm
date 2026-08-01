<?php

namespace Webkul\CybrRm\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAgentToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->status || ! $user->tokenCan('cybr-rm:agent')) {
            abort(403, 'This token cannot operate the CYBR-RM agent.');
        }

        return $next($request);
    }
}
