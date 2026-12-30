<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BkspAccessMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        
        if ($user && $user->hasRole('admin')) {
            return $next($request);
        }

        
        if ($user && $user->hasRole('guru')) {
            $teacher = $user->teacher;

            if (
                $teacher &&
                $teacher->activePositions()
                    ->where('positions.code', 'BK')
                    ->exists()
            ) {
                return $next($request);
            }
        }

        
        return response()->json([
            'message' => 'Anda tidak memiliki akses ke fitur ini.',
        ], 403);
    }
}
