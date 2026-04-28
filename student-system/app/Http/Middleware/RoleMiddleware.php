<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user || strcasecmp(trim((string) $user->role), trim($role)) !== 0) {
            // Instead of 403, redirect to the correct dashboard
            if ($user) {
                $correctRoute = $user->isAdmin() ? '/dashboard' : '/student/dashboard';
                return redirect($correctRoute);
            }
            return redirect('/login');
        }

        return $next($request);
    }
}
