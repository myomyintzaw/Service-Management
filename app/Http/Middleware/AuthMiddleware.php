<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            // Add flash message for user feedback
            session()->flash('error', 'Please sign in to access this page.');
            
            // Redirect to login page
            return redirect()->route('login');
        }

        // Check if user account is active (if you have an is_active field)
        $user = Auth::user();
        if (isset($user->is_active) && !$user->is_active) {
            Auth::logout();
            session()->flash('error', 'Your account has been deactivated. Please contact administrator.');
            return redirect()->route('login');
        }

        // Check if user session is still valid (optional session timeout)
        $lastActivity = session('last_activity');
        $timeout = config('session.lifetime') * 60; // Convert minutes to seconds
        
        if ($lastActivity && (time() - $lastActivity) > $timeout) {
            Auth::logout();
            session()->flash('error', 'Your session has expired. Please sign in again.');
            return redirect()->route('login');
        }

        // Update last activity time
        session(['last_activity' => time()]);

        // Add user data to request for easy access in controllers
        $request->merge(['authenticated_user' => $user]);

        return $next($request);
    }
}
