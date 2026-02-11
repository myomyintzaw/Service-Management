@extends('layouts.app')

@section('title', 'Service Details')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Service Details</h1>
        <div class="flex space-x-3">
            <a href="{{ route('services.edit', $service) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form action="{{ route('services.destroy', $service) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Customer Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Customer Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Name</p>
                        <p class="font-medium text-gray-900">{{ $service->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Phone</p>
                        <p class="font-medium text-gray-900">{{ $service->customer_phone }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-medium text-gray-900">{{ $service->customer_email ?? 'Not provided' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Service ID</p>
                        <p class="font-medium text-gray-900">#{{ $service->id }}</p>
                    </div>
                </div>
            </div>

            <!-- Service Details -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Service Details</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Service Type</p>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $service->serviceType->name ?? 'N/A' }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                            {{ $service->status->name ?? 'N/A' }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Assigned Team</p>
                        <p class="font-medium text-gray-900">{{ $service->serviceTeam->name ?? 'Not assigned' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Scheduled Date</p>
                        <p class="font-medium text-gray-900">{{ $service->scheduled_at ? $service->scheduled_at->format('M d, Y H:i') : 'Not scheduled' }}</p>
                    </div>
                </div>

                @if($service->description)
                    <div class="mt-4">
                        <p class="text-sm text-gray-600">Description</p>
                        <p class="text-gray-900 mt-1">{{ $service->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Location Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Location Information</h2>
                @if($service->address)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600">Address</p>
                        <p class="text-gray-900 mt-1">{{ $service->address }}</p>
                    </div>
                @endif
                
                @if($service->latitude && $service->longitude)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Latitude</p>
                            <p class="font-medium text-gray-900">{{ $service->latitude }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Longitude</p>
                            <p class="font-medium text-gray-900">{{ $service->longitude }}</p>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="https://maps.google.com/?q={{ $service->latitude }},{{ $service->longitude }}" 
                           target="_blank" 
                           class="inline-flex items-center text-blue-600 hover:text-blue-800">
                            <i class="fas fa-map-marker-alt mr-2"></i>
                            View on Google Maps
                        </a>
                    </div>
                @else
                    <p class="text-gray-500">No location information available</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('services.edit', $service) }}" class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Service
                    </a>
                    
                    <form action="{{ route('services.update.status', $service) }}" method="POST" class="space-y-3">
                        @csrf
                        <select name="status_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}" {{ $service->status_id == $status->id ? 'selected' : '' }}>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                            <i class="fas fa-sync mr-2"></i>Update Status
                        </button>
                    </form>
                    
                    <form action="{{ route('services.assign.team', $service) }}" method="POST">
                        @csrf
                        <select name="service_team_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Team</option>
                            @foreach($serviceTeams as $team)
                                <option value="{{ $team->id }}" {{ $service->service_team_id == $team->id ? 'selected' : '' }}>
                                    {{ $team->name }}
                                </option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors mt-2">
                            <i class="fas fa-users mr-2"></i>Assign Team
                        </button>
                    </form>
                </div>
            </div>

            <!-- Service Metadata -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Service Metadata</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Created</p>
                        <p class="font-medium text-gray-900">{{ $service->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Last Updated</p>
                        <p class="font-medium text-gray-900">{{ $service->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Service ID</p>
                        <p class="font-medium text-gray-900">#{{ $service->id }}</p>
                    </div>
                </div>
            </div>

            <!-- Back Button -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <a href="{{ route('services.index') }}" class="block w-full text-center bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Services
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
