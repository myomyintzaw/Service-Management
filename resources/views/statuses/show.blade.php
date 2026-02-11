@extends('layouts.app')

@section('title', 'Status Details')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Status Details</h1>
        <div class="flex space-x-3">
            <a href="{{ route('statuses.edit', $status) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form action="{{ route('statuses.destroy', $status) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this status? This may affect services using this status.')">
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
            <!-- Status Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Status Information</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Status Name</p>
                        <p class="font-medium text-gray-900">{{ $status->name }}</p>
                    </div>
                    @if($status->description)
                        <div>
                            <p class="text-sm text-gray-600">Description</p>
                            <p class="text-gray-900 mt-1">{{ $status->description }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-600">Color</p>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full" style="background-color: {{ $status->color ?? '#3B82F6' }}; color: white;">
                            {{ $status->name }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Services with This Status -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Services with This Status</h2>
                @if($status->services && $status->services->count() > 0)
                    <div class="space-y-3">
                        @foreach($status->services->take(5) as $service)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $service->customer_name }}</p>
                                    <p class="text-sm text-gray-600">{{ $service->serviceType->name ?? 'N/A' }} - {{ $service->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $service->serviceTeam->name ?? 'Unassigned' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($status->services->count() > 5)
                        <div class="mt-4 text-center">
                            <a href="{{ route('services.index', ['status_id' => $status->id]) }}" class="text-blue-600 hover:text-blue-800">
                                View all {{ $status->services->count() }} services
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-gray-500">No services currently have this status.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('statuses.edit', $status) }}" class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Status
                    </a>
                    
                    <a href="{{ route('services.index', ['status_id' => $status->id]) }}" class="block w-full text-center bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                        <i class="fas fa-list mr-2"></i>View Services
                    </a>
                    
                    <a href="{{ route('statuses.index') }}" class="block w-full text-center bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Statuses
                    </a>
                </div>
            </div>

            <!-- Status Metadata -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Metadata</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Status ID</p>
                        <p class="font-medium text-gray-900">#{{ $status->id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Created</p>
                        <p class="font-medium text-gray-900">{{ $status->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Last Updated</p>
                        <p class="font-medium text-gray-900">{{ $status->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Services</p>
                        <p class="font-medium text-gray-900">{{ $status->services_count ?? $status->services->count() ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
