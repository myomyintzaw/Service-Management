<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class AuthPreMiddleware
{
    /**
     * Handle an incoming request before authentication processing.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only apply to authentication routes
        if ($this->isAuthRoute($request)) {
            // Pre-authentication processing
            
            // Log page access
            $this->logAuthPageAccess($request);
            
            // Check for suspicious activity
            if ($this->isSuspiciousActivity($request)) {
                Session::flash('warning', 'Suspicious activity detected. Please proceed carefully.');
            }
            
            // Check if user is already authenticated
            if (auth()->check()) {
                return $this->handleAuthenticatedUser($request);
            }
            
            // Set up session for auth tracking
            $this->setupAuthSession($request);
            
            // Check for maintenance mode
            if ($this->isMaintenanceMode()) {
                Session::flash('info', 'System is currently in maintenance mode. Some features may be limited.');
            }
            
            // Validate request integrity
            if (!$this->validateRequestIntegrity($request)) {
                Session::flash('error', 'Invalid request detected. Please refresh the page and try again.');
                return redirect()->back();
            }
            
            // Check for rate limiting on page access
            if ($this->isPageAccessRateLimited($request)) {
                Session::flash('error', 'Too many page accesses. Please wait before trying again.');
                return redirect()->route('home');
            }
        }
        
        return $next($request);
    }
    
    /**
     * Check if this is an authentication route
     */
    private function isAuthRoute(Request $request): bool
    {
        $authRoutes = ['login', 'register', 'password.request', 'password.email', 'password.reset'];
        return in_array($request->route()->getName(), $authRoutes) ||
               in_array($request->path(), ['login', 'register', 'password/reset', 'forgot-password']);
    }
    
    /**
     * Log authentication page access for security monitoring
     */
    private function logAuthPageAccess(Request $request): void
    {
        $logData = [
            'page' => $request->route()->getName(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toDateTimeString(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'referrer' => $request->header('referer'),
        ];
        
        // Log to file or database
        \Log::info('Auth page access', $logData);
    }
    
    /**
     * Check for suspicious activity patterns
     */
    private function isSuspiciousActivity(Request $request): bool
    {
        $ip = $request->ip();
        $userAgent = $request->userAgent();
        
        // Check for rapid page accesses
        $recentAccesses = Session::get("auth_page_accesses_{$ip}", []);
        $now = now()->timestamp;
        
        // Filter accesses within last 5 minutes
        $recentAccesses = array_filter($recentAccesses, function($timestamp) use ($now) {
            return ($now - $timestamp) < 300; // 5 minutes
        });
        
        // Update session with recent accesses
        Session::put("auth_page_accesses_{$ip}", $recentAccesses);
        
        // Check if too many accesses in short time
        if (count($recentAccesses) > 20) {
            return true;
        }
        
        // Check for suspicious user agents
        $suspiciousAgents = ['bot', 'crawler', 'scraper', 'spider'];
        foreach ($suspiciousAgents as $agent) {
            if (stripos($userAgent, $agent) !== false) {
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Handle already authenticated users
     */
    private function handleAuthenticatedUser(Request $request)
    {
        $routeName = $request->route()->getName();
        
        // Redirect authenticated users away from auth pages
        if (in_array($routeName, ['login', 'register'])) {
            return redirect()->route('dashboard')
                ->with('info', 'You are already logged in.');
        }
        
        return null;
    }
    
    /**
     * Set up session for authentication tracking
     */
    private function setupAuthSession(Request $request): void
    {
        $ip = $request->ip();
        $routeName = $request->route()->getName();
        
        // Track page access
        $accessKey = "auth_page_accesses_{$ip}";
        $accesses = Session::get($accessKey, []);
        $accesses[] = now()->timestamp;
        Session::put($accessKey, $accesses);
        
        // Set up CSRF token if not present
        if (!$request->hasSession() || !Session::has('_token')) {
            Session::regenerateToken();
        }
        
        // Store auth session metadata
        Session::put('auth_session', [
            'start_time' => now()->timestamp,
            'ip' => $ip,
            'user_agent' => $request->userAgent(),
            'current_page' => $routeName,
        ]);
    }
    
    /**
     * Check if system is in maintenance mode
     */
    private function isMaintenanceMode(): bool
    {
        // Check Laravel's maintenance mode
        if (app()->isDownForMaintenance()) {
            return true;
        }
        
        // Check custom maintenance settings
        return config('app.auth_maintenance', false);
    }
    
    /**
     * Validate request integrity
     */
    private function validateRequestIntegrity(Request $request): bool
    {
        // Check for required headers
        if (!$request->header('User-Agent')) {
            return false;
        }
        
        // Check for valid referer on POST requests
        if ($request->isMethod('POST') && !$request->header('Referer')) {
            return false;
        }
        
        // Check for CSRF token on POST requests
        if ($request->isMethod('POST') && !$request->has('_token')) {
            return false;
        }
        
        return true;
    }
    
    /**
     * Check if page access is rate limited
     */
    private function isPageAccessRateLimited(Request $request): bool
    {
        $ip = $request->ip();
        $key = "page_access_rate_{$ip}";
        
        $accesses = Session::get($key, []);
        $now = now()->timestamp;
        
        // Filter accesses within last minute
        $recentAccesses = array_filter($accesses, function($timestamp) use ($now) {
            return ($now - $timestamp) < 60; // 1 minute
        });
        
        // Update session with recent accesses
        Session::put($key, $recentAccesses);
        
        // Check if too many page accesses
        return count($recentAccesses) > 30; // 30 page accesses per minute
    }
    
    /**
     * Clean up old session data
     */
    public static function cleanupAuthSession(Request $request): void
    {
        $ip = $request->ip();
        
        // Clean up old access logs
        Session::forget("auth_page_accesses_{$ip}");
        Session::forget("page_access_rate_{$ip}");
        Session::forget('auth_session');
    }
    
    /**
     * Get authentication session metadata
     */
    public static function getAuthSessionMetadata(): array
    {
        return Session::get('auth_session', []);
    }
    
    /**
     * Check if user has been on auth pages too long
     */
    public static function isAuthSessionExpired(): bool
    {
        $authSession = Session::get('auth_session', []);
        
        if (!isset($authSession['start_time'])) {
            return false;
        }
        
        $elapsed = now()->timestamp - $authSession['start_time'];
        return $elapsed > 1800; // 30 minutes
    }
}
