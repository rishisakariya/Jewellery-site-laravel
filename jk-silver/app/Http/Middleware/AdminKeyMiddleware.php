<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminKeyMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $configuredKey = config('app.admin_key');
        $providedKey = $request->header('X-Admin-Key') ?? $request->query('admin_key');

        if (!$configuredKey || $providedKey !== $configuredKey) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}


