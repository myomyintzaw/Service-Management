@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<script>
// Absolute back navigation prevention - NO original state access
document.addEventListener('DOMContentLoaded', function() {
    // Completely eliminate all back navigation possibilities
    function eliminateAllBackNavigation() {
        // Flood history with dashboard entries
        for (let i = 0; i < 20; i++) {
            history.pushState({dashboard: true, index: i, timestamp: Date.now()}, "", "{{ route('dashboard') }}");
        }
        
        // Replace current entry
        history.replaceState({dashboard: true, index: 20, timestamp: Date.now()}, "", "{{ route('dashboard') }}");
        
        // Aggressive popstate prevention
        window.addEventListener('popstate', function(event) {
            // Always block any navigation attempt
            event.preventDefault();
            event.stopPropagation();
            event.stopImmediatePropagation();
            
            // Force stay on dashboard
            history.replaceState({dashboard: true, index: 20, timestamp: Date.now()}, "", "{{ route('dashboard') }}");
            location.reload();
        });
        
        // Override ALL history methods
        const originalGo = window.history.go;
        const originalBack = window.history.back;
        const originalForward = window.history.forward;
        const originalPushState = window.history.pushState;
        const originalReplaceState = window.history.replaceState;
        
        window.history.go = function(delta) {
            if (delta < 0) {
                return; // Absolutely prevent going back
            }
            return originalGo.call(this, delta);
        };
        
        window.history.back = function() {
            return; // Absolutely prevent back navigation
        };
        
        window.history.forward = function() {
            return originalForward.call(this);
        };
        
        window.history.pushState = function(state, title, url) {
            if (url && (url.includes('/login') || url.includes('/register') || url.includes('/password'))) {
                return; // Prevent pushing auth pages
            }
            return originalPushState.call(this, state, title, url);
        };
        
        window.history.replaceState = function(state, title, url) {
            if (url && (url.includes('/login') || url.includes('/register') || url.includes('/password'))) {
                return; // Prevent replacing with auth pages
            }
            return originalReplaceState.call(this, state, title, url);
        };
        
        // Override history length property
        Object.defineProperty(window.history, 'length', {
            get: function() {
                return 1; // Always show only current page
            }
        });
        
        // Override history state property
        Object.defineProperty(window.history, 'state', {
            get: function() {
                return {dashboard: true, index: 20, timestamp: Date.now()};
            }
        });
    }
    
    // Always eliminate back navigation for authenticated users
    if ({{ auth()->check() ? 'true' : 'false' }}) {
        eliminateAllBackNavigation();
    }
    
    // Handle page reload - maintain no-back state
    if (performance.navigation.type === 1) {
        eliminateAllBackNavigation();
    }
    
    // Monitor and prevent any URL changes to non-dashboard pages
    let currentUrl = window.location.href;
    setInterval(function() {
        if (window.location.href !== currentUrl) {
            currentUrl = window.location.href;
            if (!currentUrl.includes('dashboard')) {
                // Force back to dashboard immediately
                window.location.href = "{{ route('dashboard') }}";
            }
        }
    }, 25); // Very frequent checking
    
    // Prevent ALL keyboard shortcuts for navigation
    document.addEventListener('keydown', function(e) {
        // Alt+Left Arrow (back)
        if (e.altKey && e.keyCode === 37) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            return false;
        }
        // Alt+Right Arrow (forward)
        if (e.altKey && e.keyCode === 39) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            return false;
        }
        // Backspace
        if (e.keyCode === 8 && !['INPUT', 'TEXTAREA'].includes(e.target.tagName)) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            return false;
        }
        // F5 (refresh) - allow but maintain state
        if (e.keyCode === 116) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            location.reload();
            return false;
        }
    });
    
    // Prevent right-click context menu back navigation
    document.addEventListener('contextmenu', function(e) {
        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();
        return false;
    });
    
    // Prevent drag and drop navigation
    document.addEventListener('dragover', function(e) {
        e.preventDefault();
        return false;
    });
    
    document.addEventListener('drop', function(e) {
        e.preventDefault();
        return false;
    });
    
    // Prevent window navigation attempts
    window.addEventListener('beforeunload', function(e) {
        // Store current state for reload
        sessionStorage.setItem('dashboardAbsoluteState', 'active');
    });
    
    // Check and restore dashboard state on load
    const dashboardState = sessionStorage.getItem('dashboardAbsoluteState');
    if (dashboardState === 'active') {
        sessionStorage.removeItem('dashboardAbsoluteState');
        eliminateAllBackNavigation();
    }
    
    // Continuous state enforcement
    setInterval(function() {
        // Ensure we're always on dashboard
        if (!window.location.href.includes('dashboard')) {
            window.location.href = "{{ route('dashboard') }}";
        }
        
        // Re-apply navigation prevention
        eliminateAllBackNavigation();
        
        // Clear any potential history entries
        if (window.history.length > 1) {
            for (let i = 0; i < window.history.length - 1; i++) {
                history.back();
            }
        }
    }, 3000); // Every 3 seconds
    
    // Override window location methods completely
    const originalAssign = window.location.assign;
    const originalReplace = window.location.replace;
    const originalHref = window.location.href;
    
    Object.defineProperty(window.location, 'href', {
        get: function() {
            return originalHref;
        },
        set: function(url) {
            if (url.includes('/login') || url.includes('/register') || url.includes('/password')) {
                return; // Prevent navigation to auth pages
            }
            return originalAssign.call(this, url);
        }
    });
    
    window.location.assign = function(url) {
        if (url.includes('/login') || url.includes('/register') || url.includes('/password')) {
            return; // Prevent navigation to auth pages
        }
        return originalAssign.call(this, url);
    };
    
    window.location.replace = function(url) {
        if (url.includes('/login') || url.includes('/register') || url.includes('/password')) {
            return; // Prevent navigation to auth pages
        }
        return originalReplace.call(this, url);
    };
    
    // Prevent browser history API access
    if (window.history && window.history.constructor) {
        const historyProto = window.history.constructor.prototype;
        Object.getOwnPropertyNames(historyProto).forEach(method => {
            if (method !== 'constructor' && typeof historyProto[method] === 'function') {
                const originalMethod = historyProto[method];
                historyProto[method] = function(...args) {
                    if (method === 'back' || method === 'go' && args[0] < 0) {
                        return; // Prevent back navigation
                    }
                    return originalMethod.apply(this, args);
                };
            }
        });
    }
    
    // Initial setup
    eliminateAllBackNavigation();
});

// Additional protection - prevent any browser history access
(function() {
    let blocked = false;
    
    // Block all history access attempts
    const originalGetOwnPropertyDescriptor = Object.getOwnPropertyDescriptor;
    Object.getOwnPropertyDescriptor = function(obj, prop) {
        if (obj === window.history && (prop === 'state' || prop === 'length')) {
            return { configurable: true, enumerable: true, value: {dashboard: true} };
        }
        return originalGetOwnPropertyDescriptor.call(this, obj, prop);
    };
    
    // Prevent history inspection
    Object.defineProperty(window.history, 'length', {
        get: function() {
            return 1; // Always show only current page
        }
    });
    
    // Prevent state access
    Object.defineProperty(window.history, 'state', {
        get: function() {
            return {dashboard: true, index: 20, timestamp: Date.now()};
        }
    });
})();
</script>

<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600 mt-2">Welcome to the Service Management System</p>
    </div>

    @if(auth()->user()->role === 'admin')
        <!-- Admin Dashboard -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Services</h3>
                        <p class="text-gray-600">Manage service requests</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('services.index') }}" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-center block">
                        View Services
                    </a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-users text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Users</h3>
                        <p class="text-gray-600">Manage user accounts</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.users') }}" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-center block">
                        Manage Users
                    </a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="p-3 bg-purple-100 rounded-full">
                        <i class="fas fa-cog text-purple-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Admin Panel</h3>
                        <p class="text-gray-600">System administration</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin.dashboard') }}" class="w-full bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 text-center block">
                        Admin Dashboard
                    </a>
                </div>
            </div>
        </div>
    @else
        <!-- Regular User Dashboard -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="p-3 bg-blue-100 rounded-full">
                        <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Services</h3>
                        <p class="text-gray-600">Manage service requests</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('services.index') }}" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 text-center block">
                        View Services
                    </a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="p-3 bg-green-100 rounded-full">
                        <i class="fas fa-user text-green-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Profile</h3>
                        <p class="text-gray-600">Update your information</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('profile') }}" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 text-center block">
                        Edit Profile
                    </a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex items-center">
                    <div class="p-3 bg-orange-100 rounded-full">
                        <i class="fas fa-user-shield text-orange-600 text-xl"></i>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900">Admin Access</h3>
                        <p class="text-gray-600">Request admin privileges</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('admin-requests.create') }}" class="w-full bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 text-center block">
                        Request Access
                    </a>
                </div>
            </div>
        </div>
    @endif

    <div class="mt-8 bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ \App\Models\Service::count() }}</div>
                <div class="text-sm text-gray-600">Total Services</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ \App\Models\Service::whereHas('status', function($q) { $q->where('name', 'Completed'); })->count() }}</div>
                <div class="text-sm text-gray-600">Completed</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-orange-600">{{ \App\Models\Service::whereHas('status', function($q) { $q->where('name', '!=', 'Completed'); })->count() }}</div>
                <div class="text-sm text-gray-600">Active</div>
            </div>
        </div>
    </div>
</div>
@endsection
