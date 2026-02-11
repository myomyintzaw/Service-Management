@extends('layouts.app')

@section('title', 'Request Admin Access')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="max-w-2xl mx-auto">
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">Request Admin Access</h1>
            <p class="text-gray-600 mt-2">Submit a request to gain administrative privileges</p>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <form action="{{ route('admin-requests.store') }}" method="POST">
                @csrf
                
                <div class="mb-6">
                    <label for="reason" class="block text-sm font-medium text-gray-700 mb-2">Reason for Admin Access Request *</label>
                    <textarea id="reason" name="reason" rows="6" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Please explain why you need admin access and what responsibilities you will handle...">{{ old('reason') }}</textarea>
                    @error('reason')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-medium text-blue-900 mb-2">Admin Privileges Include:</h3>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• Manage user accounts</li>
                        <li>• Configure service types and statuses</li>
                        <li>• Manage service teams</li>
                        <li>• Review admin access requests</li>
                        <li>• Access system settings and reports</li>
                    </ul>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
                    <h3 class="text-sm font-medium text-yellow-900 mb-2">Important Notes:</h3>
                    <ul class="text-sm text-yellow-700 space-y-1">
                        <li>• Admin access requests require approval from existing administrators</li>
                        <li>• You can only have one pending request at a time</li>
                        <li>• Abuse of admin privileges may result in access revocation</li>
                        <li>• All admin actions are logged and monitored</li>
                    </ul>
                </div>

                <div class="flex justify-end space-x-4">
                    <a href="{{ route('dashboard') }}" class="px-6 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
