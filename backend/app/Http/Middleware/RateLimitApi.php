<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimitApi
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Rate limit untuk write operations (POST, PUT, PATCH, DELETE)
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            $key = 'api-write:' . $request->ip();
            
            // 30 requests per minute untuk write operations
            if (RateLimiter::tooManyAttempts($key, 30)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terlalu banyak permintaan. Silakan coba beberapa saat lagi.',
                    'retry_after' => RateLimiter::availableIn($key),
                ], 429);
            }

            RateLimiter::hit($key, 60);
        }

        return $next($request);
    }
}