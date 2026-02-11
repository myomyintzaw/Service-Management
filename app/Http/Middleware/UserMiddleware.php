<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            // Store the intended URL for redirect after login
            session(['url.intended' => $request->fullUrl()]);
            
            return redirect()->route('login')->with('error', 'Please sign in to access this page.');
        }

        return $next($request);
    }
}
