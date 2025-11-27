<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the authenticated user is a student
        if (!$request->user() || !($request->user() instanceof \App\Models\Student)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Student access only.'
            ], 403);
        }

        return $next($request);
    }
}
