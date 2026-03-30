<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (! $user || ($user->role ?? 'user') !== 'admin') {
            // If the client expects JSON, return JSON 403.
            if ($request->is('api/*') || $request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Forbidden: admin only',
                    'data' => (object) [],
                ], 403);
            }

            // For web requests, redirect to login with a flash message.
            return redirect()->route('login')->with('error', 'Forbidden: admin only');
        }

        return $next($request);
    }
}
