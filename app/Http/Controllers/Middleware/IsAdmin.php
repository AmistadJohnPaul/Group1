<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is logged in
        if (!Auth::check()) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        $user = Auth::user();

        // ✅ Check if role column is 'admin'
        if ($user->role !== 'admin') {
            return redirect('/dashboard')->with('error', 'Access denied. Admins only.');
        }

        return $next($request);
    }
}
