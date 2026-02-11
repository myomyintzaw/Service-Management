@extends('layouts.app')

@section('title', 'Edit Service Status')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Edit Service Status</h1>
            <p class="text-gray-600 mt-2">Update service status information</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('statuses.update', $status) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Status Information -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Status Information</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Status Name *</label>
                                <input type="text" id="name" name="name" required
                                       class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                                       value="{{ $status->name }}">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                                <textarea id="description" name="description" rows="4"
                                          class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">{{ $status->description }}</textarea>
                                @error('description')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Status Color -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Status Color</h3>
                        
                        <div>
                            <label for="color" class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                            <div class="flex items-center space-x-4">
                                <input type="color" id="color" name="color" value="{{ $status->color ?? '#3B82F6' }}"
                                       class="h-10 w-20 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                <input type="text" id="color_text" name="color_text" value="{{ $status->color ?? '#3B82F6' }}" readonly
                                       class="mt-1 block px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-50">
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Choose a color to represent this status in the system</p>
                        </div>
                    </div>

                    <!-- Status Information -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 border-b pb-2 mb-4">Status Information</h3>
                        
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600">Status ID</p>
                                    <p class="font-medium text-gray-900">#{{ $status->id }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Current Color</p>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full" style="background-color: {{ $status->color ?? '#3B82F6' }}; color: white;">
                                        {{ $status->name }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Created</p>
                                    <p class="font-medium text-gray-900">{{ $status->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Last Updated</p>
                                    <p class="font-medium text-gray-900">{{ $status->updated_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-4 pt-6 border-t">
                        <a href="{{ route('statuses.index') }}" class="px-6 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                            Cancel
                        </a>
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                            <i class="fas fa-save mr-2"></i>Update Status
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const colorInput = document.getElementById('color');
    const colorText = document.getElementById('color_text');
    
    colorInput.addEventListener('input', function() {
        colorText.value = this.value;
    });
});
</script>
@endsection
