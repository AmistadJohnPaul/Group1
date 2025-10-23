<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    /**
     * Handle an incoming request.
     * Allow only normal (non-admin) users to access the route.
     */
    public function handle($request, Closure $next)
    {
        // Check if the user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }

        // If the user is an admin, deny access
        if (Auth::user()->is_admin) {
            return redirect()->route('admin.dashboard')->with('error', 'Admins cannot access user pages.');
        }

        // Otherwise, allow the user to proceed
        return $next($request);
    }
}
