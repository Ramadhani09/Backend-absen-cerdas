<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TeacherMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if the authenticated user is a teacher or admin
        if (!$request->user() || !($request->user() instanceof \App\Models\User)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized. Teacher/Admin access only.'
            ], 403);
        }

        return $next($request);
    }
}
