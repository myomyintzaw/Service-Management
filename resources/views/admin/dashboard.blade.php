@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
        <p class="text-gray-600 mt-2">System overview and management</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-full">
                    <i class="fas fa-users text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $stats['total_users'] }}</h3>
                    <p class="text-sm text-gray-600">Total Users</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-full">
                    <i class="fas fa-clipboard-list text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $stats['total_services'] }}</h3>
                    <p class="text-sm text-gray-600">Total Services</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-full">
                    <i class="fas fa-tools text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $stats['active_services'] }}</h3>
                    <p class="text-sm text-gray-600">Active Services</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-full">
                    <i class="fas fa-check-circle text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $stats['completed_services'] }}</h3>
                    <p class="text-sm text-gray-600">Completed Services</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Quick Actions</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-8 gap-4">
            <a href="{{ route('admin.users') }}" class="block p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                <i class="fas fa-users text-blue-600 text-2xl mb-2"></i>
                <h3 class="font-medium text-blue-900">Manage Users</h3>
                <p class="text-sm text-blue-700">Create and manage user accounts</p>
            </a>
            
            <a href="{{ route('services.index') }}" class="block p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
                <i class="fas fa-clipboard-list text-green-600 text-2xl mb-2"></i>
                <h3 class="font-medium text-green-900">Manage Services</h3>
                <p class="text-sm text-green-700">Handle service requests</p>
            </a>
            
            <a href="{{ route('service-teams.index') }}" class="block p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition-colors">
                <i class="fas fa-users-cog text-purple-600 text-2xl mb-2"></i>
                <h3 class="font-medium text-purple-900">Manage Teams</h3>
                <p class="text-sm text-purple-700">Configure service teams</p>
            </a>
            
            <a href="{{ route('statuses.index') }}" class="block p-4 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition-colors">
                <i class="fas fa-tasks text-red-600 text-2xl mb-2"></i>
                <h3 class="font-medium text-red-900">Manage Statuses</h3>
                <p class="text-sm text-red-700">Configure service statuses</p>
            </a>
            
            <a href="{{ route('service-types.index') }}" class="block p-4 bg-yellow-50 border border-yellow-200 rounded-lg hover:bg-yellow-100 transition-colors">
                <i class="fas fa-tools text-yellow-600 text-2xl mb-2"></i>
                <h3 class="font-medium text-yellow-900">Manage Types</h3>
                <p class="text-sm text-yellow-700">Configure service types</p>
            </a>
            
            <a href="{{ route('admin-requests.index') }}" class="block p-4 bg-indigo-50 border border-indigo-200 rounded-lg hover:bg-indigo-100 transition-colors">
                <i class="fas fa-user-shield text-indigo-600 text-2xl mb-2"></i>
                <h3 class="font-medium text-indigo-900">Admin Requests</h3>
                <p class="text-sm text-indigo-700">Review admin access requests</p>
            </a>
            
            <a href="{{ route('admin.settings') }}" class="block p-4 bg-orange-50 border border-orange-200 rounded-lg hover:bg-orange-100 transition-colors">
                <i class="fas fa-cog text-orange-600 text-2xl mb-2"></i>
                <h3 class="font-medium text-orange-900">System Settings</h3>
                <p class="text-sm text-orange-700">Configure system</p>
            </a>
            
            <a href="/api/documentation" target="_blank" class="block p-4 bg-teal-50 border border-teal-200 rounded-lg hover:bg-teal-100 transition-colors">
                <i class="fas fa-code text-teal-600 text-2xl mb-2"></i>
                <h3 class="font-medium text-teal-900">API Documentation</h3>
                <p class="text-sm text-teal-700">View API endpoints</p>
            </a>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Services -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Services</h2>
            <div class="space-y-3">
                @forelse($recentServices as $service)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">{{ $service->customer_name }}</p>
                            <p class="text-sm text-gray-600">{{ $service->serviceType->name ?? 'N/A' }}</p>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                {{ $service->status->name ?? 'N/A' }}
                            </span>
                            <p class="text-xs text-gray-500 mt-1">{{ $service->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No recent services</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Users -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-4">Recent Users</h2>
            <div class="space-y-3">
                @forelse($recentUsers as $user)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-xs font-bold mr-3">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $user->role === 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                {{ $user->getRoleLabel() }}
                            </span>
                            <p class="text-xs text-gray-500 mt-1">{{ $user->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-center py-4">No recent users</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
