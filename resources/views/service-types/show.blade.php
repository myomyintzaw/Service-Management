@extends('layouts.app')

@section('title', 'Service Type Details')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Service Type Details</h1>
        <div class="flex space-x-3">
            <a href="{{ route('service-types.edit', $serviceType) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form action="{{ route('service-types.destroy', $serviceType) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service type?')">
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
            <!-- Service Type Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Service Type Information</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Service Type Name</p>
                        <p class="font-medium text-gray-900">{{ $serviceType->name }}</p>
                    </div>
                    @if($serviceType->description)
                        <div>
                            <p class="text-sm text-gray-600">Description</p>
                            <p class="text-gray-900 mt-1">{{ $serviceType->description }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Pricing Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Pricing Information</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Base Price</p>
                        <p class="text-2xl font-bold text-green-600">${{ number_format($serviceType->base_price, 2) }}</p>
                    </div>
                    @if($serviceType->estimated_duration)
                        <div>
                            <p class="text-sm text-gray-600">Estimated Duration</p>
                            <p class="font-medium text-gray-900">{{ $serviceType->estimated_duration }} hours</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Services Using This Type -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Services Using This Type</h2>
                @if($serviceType->services && $serviceType->services->count() > 0)
                    <div class="space-y-3">
                        @foreach($serviceType->services->take(5) as $service)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $service->customer_name }}</p>
                                    <p class="text-sm text-gray-600">{{ $service->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $service->status->name ?? 'N/A' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($serviceType->services->count() > 5)
                        <div class="mt-4 text-center">
                            <a href="{{ route('services.index', ['service_type_id' => $serviceType->id]) }}" class="text-blue-600 hover:text-blue-800">
                                View all {{ $serviceType->services->count() }} services
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-gray-500">No services are currently using this service type.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('service-types.edit', $serviceType) }}" class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Service Type
                    </a>
                    
                    <a href="{{ route('services.create', ['service_type_id' => $serviceType->id]) }}" class="block w-full text-center bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Create Service
                    </a>
                    
                    <a href="{{ route('service-types.index') }}" class="block w-full text-center bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Service Types
                    </a>
                </div>
            </div>

            <!-- Service Type Metadata -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Service Type Metadata</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Service Type ID</p>
                        <p class="font-medium text-gray-900">#{{ $serviceType->id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Created</p>
                        <p class="font-medium text-gray-900">{{ $serviceType->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Last Updated</p>
                        <p class="font-medium text-gray-900">{{ $serviceType->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Services</p>
                        <p class="font-medium text-gray-900">{{ $serviceType->services_count ?? $serviceType->services->count() ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
