<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class LoginPreMiddleware
{
    /**
     * Handle an incoming request before login processing.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only apply to login routes
        if ($request->isMethod('POST') && $request->route()->getName() === 'login') {
            // Pre-login processing
            
            // Log login attempt
            $this->logLoginAttempt($request);
            
            // Check for brute force attempts
            if ($this->isBruteForceAttempt($request)) {
                Session::flash('error', 'Too many login attempts. Please try again later.');
                return redirect()->back()->withInput();
            }
            
            // Check if user account exists
            $email = $request->input('email');
            if ($this->shouldCheckAccount($email)) {
                $accountStatus = $this->checkAccountStatus($email);
                
                if (!$accountStatus['exists']) {
                    Session::flash('error', 'No account found with this email address.');
                    return redirect()->back()->withInput();
                }
                
                if (!$accountStatus['active']) {
                    Session::flash('error', 'This account has been deactivated. Please contact administrator.');
                    return redirect()->back()->withInput();
                }
                
                // Store login metadata for security
                Session::put('login_metadata', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'timestamp' => now(),
                    'email' => $email,
                ]);
            }
            
            // Rate limiting check
            if ($this->isRateLimited($request)) {
                Session::flash('error', 'Too many login attempts. Please wait before trying again.');
                return redirect()->back()->withInput();
            }
        }
        
        return $next($request);
    }
    
    /**
     * Log login attempt for security monitoring
     */
    private function logLoginAttempt(Request $request): void
    {
        $logData = [
            'email' => $request->input('email'),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'timestamp' => now()->toDateTimeString(),
            'url' => $request->fullUrl(),
        ];
        
        // Log to file or database (implement as needed)
        \Log::info('Login attempt', $logData);
    }
    
    /**
     * Check if this appears to be a brute force attempt
     */
    private function isBruteForceAttempt(Request $request): bool
    {
        $email = $request->input('email');
        $ip = $request->ip();
        
        // Check failed attempts from this IP in last 15 minutes
        $failedAttempts = Session::get("failed_attempts_{$ip}", 0);
        
        // Check failed attempts for this email in last hour
        $emailAttempts = Session::get("email_attempts_{$email}", 0);
        
        return $failedAttempts > 5 || $emailAttempts > 3;
    }
    
    /**
     * Check if we should verify account status
     */
    private function shouldCheckAccount(string $email): bool
    {
        // Don't check for obviously invalid emails
        return filter_var($email, FILTER_VALIDATE_EMAIL) && 
               !in_array($email, ['test@example.com', 'admin@example.com']);
    }
    
    /**
     * Check account status
     */
    private function checkAccountStatus(string $email): array
    {
        $user = \App\Models\User::where('email', $email)->first();
        
        return [
            'exists' => $user !== null,
            'active' => $user ? ($user->is_active ?? true) : false,
            'role' => $user ? $user->role : null,
            'last_login' => $user ? $user->last_login_at : null,
        ];
    }
    
    /**
     * Check if user is rate limited
     */
    private function isRateLimited(Request $request): bool
    {
        $ip = $request->ip();
        $key = "rate_limit_{$ip}";
        
        $attempts = Session::get($key, 0);
        $lastAttempt = Session::get("{$key}_last_attempt");
        
        // Allow 3 attempts per minute
        $window = 60; // 1 minute
        $maxAttempts = 3;
        
        if ($lastAttempt && (now()->timestamp() - $lastAttempt) < $window) {
            return $attempts >= $maxAttempts;
        }
        
        // Reset counter if window has passed
        if ($lastAttempt && (now()->timestamp() - $lastAttempt) >= $window) {
            Session::put($key, 0);
            Session::forget("{$key}_last_attempt");
        }
        
        return false;
    }
    
    /**
     * Increment failed attempt counter
     */
    public static function incrementFailedAttempts(Request $request): void
    {
        $ip = $request->ip();
        $email = $request->input('email');
        
        // Increment IP-based counter
        $ipKey = "failed_attempts_{$ip}";
        Session::put($ipKey, Session::get($ipKey, 0) + 1);
        
        // Increment email-based counter
        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailKey = "email_attempts_{$email}";
            Session::put($emailKey, Session::get($emailKey, 0) + 1);
        }
        
        // Set last attempt timestamp for rate limiting
        $key = "rate_limit_{$ip}";
        Session::put("{$key}_last_attempt", now()->timestamp);
    }
    
    /**
     * Clear failed attempt counters on successful login
     */
    public static function clearFailedAttempts(Request $request): void
    {
        $ip = $request->ip();
        $email = $request->input('email');
        
        // Clear IP-based counter
        Session::forget("failed_attempts_{$ip}");
        Session::forget("rate_limit_{$ip}");
        Session::forget("rate_limit_{$ip}_last_attempt");
        
        // Clear email-based counter
        if ($email && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::forget("email_attempts_{$email}");
        }
        
        // Clear login metadata
        Session::forget('login_metadata');
    }
}
