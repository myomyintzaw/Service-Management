<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        // Check if auth session has expired
        if (\App\Http\Middleware\AuthPreMiddleware::isAuthSessionExpired()) {
            session()->flash('warning', 'Your session has expired. Please continue with authentication.');
        }
        
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            
            // Clear failed attempts and auth session on successful login
            \App\Http\Middleware\LoginPreMiddleware::clearFailedAttempts($request);
            \App\Http\Middleware\AuthPreMiddleware::cleanupAuthSession($request);
            
            // Set session variables for middleware
            session(['admin_authenticated' => true]);
            session(['user_id' => auth()->id()]);
            session(['user_role' => auth()->user()->role]);

            // Redirect to dashboard with history management
            return redirect('/dashboard')
                ->with('success', 'Welcome back! You have been successfully logged in.');
        }

        // Increment failed attempts
        \App\Http\Middleware\LoginPreMiddleware::incrementFailedAttempts($request);

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    public function showRegister(): View
    {
        // Check if auth session has expired
        if (\App\Http\Middleware\AuthPreMiddleware::isAuthSessionExpired()) {
            session()->flash('warning', 'Your session has expired. Please continue with registration.');
        }
        
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['role'] = 'user'; // Default role

        $user = \App\Models\User::create($validated);

        auth()->login($user);

        // Clear auth session on successful registration
        \App\Http\Middleware\AuthPreMiddleware::cleanupAuthSession($request);

        // Set session variables
        session(['admin_authenticated' => false]);
        session(['user_id' => $user->id]);
        session(['user_role' => $user->role]);

        // Redirect to dashboard with history management
        return redirect('/dashboard')
            ->with('success', 'Account created successfully! Welcome to the Service Management System.');
    }

    public function logout(Request $request)
    {
        // Quick logout - minimal operations for speed
        auth()->logout();
        session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Immediate redirect to homepage
        return redirect('/')->with('success', 'You have been logged out successfully.');
    }

    public function profile(): View
    {
        return view('auth.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$user->id,
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }
}
