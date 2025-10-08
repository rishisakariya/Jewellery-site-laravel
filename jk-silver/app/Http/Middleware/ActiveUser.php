<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ActiveUser
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->is_active === false) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Account is inactive'], 403);
            }

            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('home')->with('status', 'Your account is inactive. Please contact support.');
        }

        return $next($request);
    }
}


