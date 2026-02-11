@extends('layouts.app')

@section('title', 'Home')

@section('content')
@if(auth()->check())
    <!-- Redirect authenticated users to dashboard -->
    <script>
        // Replace current history entry to prevent back button
        history.replaceState({}, "", "{{ route('dashboard') }}");
        window.location.href = "{{ route('dashboard') }}";
    </script>
    <div class="min-h-screen bg-gray-50 flex items-center justify-center">
        <div class="text-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto mb-4"></div>
            <p class="text-gray-600">Redirecting to dashboard...</p>
        </div>
    </div>
@else
    <!-- Success message for logout -->
    @if(session('success'))
        <div class="fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded z-50">
            {{ session('success') }}
        </div>
    @endif
    
    <!-- Main Content -->
    <div class="min-h-screen bg-gray-50">
        <!-- Features Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 mb-4">Powerful Features</h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    Everything you need to manage your services efficiently
                    <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Service Management</h3>
                <p class="text-gray-600">Complete CRUD operations for service requests with advanced filtering and search capabilities.</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">User Management</h3>
                <p class="text-gray-600">Role-based access control with admin and user roles for secure system management.</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Analytics</h3>
                <p class="text-gray-600">Real-time statistics and reporting to track service performance and productivity.</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-mobile-alt text-orange-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Mobile Friendly</h3>
                <p class="text-gray-600">Responsive design that works seamlessly on desktop, tablet, and mobile devices.</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-shield-alt text-red-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Secure</h3>
                <p class="text-gray-600">Enterprise-grade security with authentication, authorization, and data protection.</p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-code text-teal-600 text-xl"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">API Ready</h3>
                <p class="text-gray-600">RESTful API endpoints for integration with external systems and applications.</p>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gray-900 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            @if(auth()->check())
                <h2 class="text-3xl font-bold text-white mb-4">Welcome Back!</h2>
                <p class="text-lg text-gray-300 mb-8 max-w-2xl mx-auto">
                    Continue managing your services efficiently with our comprehensive platform.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-blue-600 text-white rounded-md font-semibold hover:bg-blue-700 transition-colors">
                        Go to Dashboard
                    </a>
                    <a href="{{ route('services.index') }}" class="px-8 py-3 bg-transparent border-2 border-white text-white rounded-md font-semibold hover:bg-white hover:text-gray-900 transition-colors">
                        Manage Services
                    </a>
                </div>
            @else
                <h2 class="text-3xl font-bold text-white mb-4">Ready to Get Started?</h2>
                <p class="text-lg text-gray-300 mb-8 max-w-2xl mx-auto">
                    Join thousands of teams already using our platform to manage their services efficiently.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('login') }}" class="px-8 py-3 bg-white text-blue-600 rounded-md font-semibold hover:bg-gray-100 transition-colors">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}" class="px-8 py-3 bg-transparent border-2 border-white text-white rounded-md font-semibold hover:bg-white hover:text-blue-600 transition-colors">
                        Sign Up
                    </a>
                </div>
            @endif
        </div>
    </div>
@endif
</div>
@endsection
