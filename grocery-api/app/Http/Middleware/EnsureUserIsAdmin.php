<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // Use web guard for admin panel
        $user = Auth::guard('web')->user();
        
        if (! $user || ! $user->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Unauthorized. Full admin access required.',
                ], 403);
            }

            return redirect()->route('admin.dashboard')->with('error', 'Full admin access required.');
        }

        return $next($request);
    }
}
