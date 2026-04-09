<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Ensure the user is authenticated and has the requested role.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $userRole = Auth::user()->role;

        // Check if the user's role exists in the provided authorized roles list
        if (!in_array($userRole, $roles)) {
            abort(403, 'Unauthorized Access: You do not have the required permissions.');
        }

        return $next($request);
    }
}
