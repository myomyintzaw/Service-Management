@extends('layouts.app')

@section('title', 'Service Team Details')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Service Team Details</h1>
        <div class="flex space-x-3">
            <a href="{{ route('service-teams.edit', $serviceTeam) }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit
            </a>
            <form action="{{ route('service-teams.destroy', $serviceTeam) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service team?')">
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
            <!-- Team Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Team Information</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600">Team Name</p>
                        <p class="font-medium text-gray-900">{{ $serviceTeam->name }}</p>
                    </div>
                    @if($serviceTeam->description)
                        <div>
                            <p class="text-sm text-gray-600">Description</p>
                            <p class="text-gray-900 mt-1">{{ $serviceTeam->description }}</p>
                        </div>
                    @endif
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        @if($serviceTeam->is_active)
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                Active
                            </span>
                        @else
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                Inactive
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Team Capacity -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Team Capacity</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">Man Power</p>
                        <p class="font-medium text-gray-900">{{ $serviceTeam->man_power ?? 'N/A' }} members</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Max Job Count</p>
                        <p class="font-medium text-gray-900">{{ $serviceTeam->max_job_counts ?? 'N/A' }} jobs</p>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Contact Information</h2>
                <div class="space-y-4">
                    @if($serviceTeam->contact_person)
                        <div>
                            <p class="text-sm text-gray-600">Contact Person</p>
                            <p class="font-medium text-gray-900">{{ $serviceTeam->contact_person }}</p>
                        </div>
                    @endif
                    @if($serviceTeam->contact_phone)
                        <div>
                            <p class="text-sm text-gray-600">Contact Phone</p>
                            <p class="font-medium text-gray-900">{{ $serviceTeam->contact_phone }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Assigned Services -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Assigned Services</h2>
                @if($serviceTeam->services && $serviceTeam->services->count() > 0)
                    <div class="space-y-3">
                        @foreach($serviceTeam->services->take(5) as $service)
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
                    @if($serviceTeam->services->count() > 5)
                        <div class="mt-4 text-center">
                            <a href="{{ route('services.index', ['service_team_id' => $serviceTeam->id]) }}" class="text-blue-600 hover:text-blue-800">
                                View all {{ $serviceTeam->services->count() }} services
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-gray-500">No services are currently assigned to this team.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                <div class="space-y-3">
                    <a href="{{ route('service-teams.edit', $serviceTeam) }}" class="block w-full text-center bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Team
                    </a>
                    
                    <a href="{{ route('services.create', ['service_team_id' => $serviceTeam->id]) }}" class="block w-full text-center bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                        <i class="fas fa-plus mr-2"></i>Assign Service
                    </a>
                    
                    <a href="{{ route('service-teams.index') }}" class="block w-full text-center bg-gray-600 text-white px-4 py-2 rounded-md hover:bg-gray-700 transition-colors">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Teams
                    </a>
                </div>
            </div>

            <!-- Team Metadata -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Team Metadata</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Team ID</p>
                        <p class="font-medium text-gray-900">#{{ $serviceTeam->id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Created</p>
                        <p class="font-medium text-gray-900">{{ $serviceTeam->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Last Updated</p>
                        <p class="font-medium text-gray-900">{{ $serviceTeam->updated_at->format('M d, Y H:i') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Total Services</p>
                        <p class="font-medium text-gray-900">{{ $serviceTeam->services_count ?? $serviceTeam->services->count() ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
