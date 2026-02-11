@extends('layouts.app')

@section('title', 'API Documentation')

@section('content')
<div class="container mx-auto px-4 py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">API Documentation</h1>
        <p class="text-gray-600 mt-2">Complete API reference for Service Management System</p>
    </div>

    <!-- Authentication Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4">Authentication</h2>
        <p class="text-gray-600 mb-4">All API endpoints require authentication using Bearer tokens.</p>
        
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-medium text-gray-900 mb-2">Authorization Header</h3>
            <code class="block bg-gray-800 text-green-400 p-3 rounded text-sm">
                Authorization: Bearer YOUR_API_TOKEN
            </code>
        </div>
    </div>

    <!-- Services API -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4">Services API</h2>
        
        <!-- Get All Services -->
        <div class="border-l-4 border-blue-500 pl-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">GET /api/services</h3>
            <p class="text-gray-600 mb-2">Retrieve all services with optional filtering</p>
            
            <div class="mb-3">
                <h4 class="font-medium text-gray-900">Query Parameters:</h4>
                <ul class="list-disc list-inside text-gray-600 ml-4">
                    <li><code>service_type_id</code> - Filter by service type</li>
                    <li><code>status_id</code> - Filter by status</li>
                    <li><code>service_team_id</code> - Filter by service team</li>
                    <li><code>search</code> - Search by customer name, phone, or email</li>
                    <li><code>page</code> - Pagination page number</li>
                </ul>
            </div>
            
            <div class="bg-gray-50 p-3 rounded">
                <h4 class="font-medium text-gray-900">Example Request:</h4>
                <code class="block bg-gray-800 text-green-400 p-2 rounded text-sm mt-2">
                    GET /api/services?service_type_id=1&status_id=2&search=John&page=1
                </code>
            </div>
        </div>

        <!-- Get Single Service -->
        <div class="border-l-4 border-blue-500 pl-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">GET /api/services/{id}</h3>
            <p class="text-gray-600 mb-2">Retrieve a specific service by ID</p>
            
            <div class="bg-gray-50 p-3 rounded">
                <h4 class="font-medium text-gray-900">Example Request:</h4>
                <code class="block bg-gray-800 text-green-400 p-2 rounded text-sm mt-2">
                    GET /api/services/123
                </code>
            </div>
        </div>

        <!-- Create Service -->
        <div class="border-l-4 border-green-500 pl-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">POST /api/services</h3>
            <p class="text-gray-600 mb-2">Create a new service</p>
            
            <div class="mb-3">
                <h4 class="font-medium text-gray-900">Request Body:</h4>
                <pre class="bg-gray-800 text-green-400 p-3 rounded text-sm overflow-x-auto"><code>{
    "customer_name": "John Doe",
    "customer_phone": "+1234567890",
    "customer_email": "john@example.com",
    "service_type_id": 1,
    "status_id": 1,
    "service_team_id": 1,
    "latitude": "40.71280000",
    "longitude": "-74.00600000",
    "address": "123 Main St, New York, NY",
    "description": "Service description here",
    "scheduled_at": "2024-12-25T10:00:00"
}</code></pre>
            </div>
        </div>

        <!-- Update Service -->
        <div class="border-l-4 border-yellow-500 pl-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">PUT /api/services/{id}</h3>
            <p class="text-gray-600 mb-2">Update an existing service</p>
            
            <div class="bg-gray-50 p-3 rounded">
                <h4 class="font-medium text-gray-900">Example Request:</h4>
                <code class="block bg-gray-800 text-green-400 p-2 rounded text-sm mt-2">
                    PUT /api/services/123
                </code>
            </div>
        </div>

        <!-- Delete Service -->
        <div class="border-l-4 border-red-500 pl-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">DELETE /api/services/{id}</h3>
            <p class="text-gray-600 mb-2">Delete a service</p>
            
            <div class="bg-gray-50 p-3 rounded">
                <h4 class="font-medium text-gray-900">Example Request:</h4>
                <code class="block bg-gray-800 text-green-400 p-2 rounded text-sm mt-2">
                    DELETE /api/services/123
                </code>
            </div>
        </div>
    </div>

    <!-- Users API -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4">Users API</h2>
        
        <!-- Get All Users -->
        <div class="border-l-4 border-blue-500 pl-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">GET /api/users</h3>
            <p class="text-gray-600 mb-2">Retrieve all users (Admin only)</p>
            
            <div class="bg-gray-50 p-3 rounded">
                <h4 class="font-medium text-gray-900">Example Request:</h4>
                <code class="block bg-gray-800 text-green-400 p-2 rounded text-sm mt-2">
                    GET /api/users
                </code>
            </div>
        </div>

        <!-- Get Current User -->
        <div class="border-l-4 border-blue-500 pl-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">GET /api/users/me</h3>
            <p class="text-gray-600 mb-2">Get current authenticated user</p>
            
            <div class="bg-gray-50 p-3 rounded">
                <h4 class="font-medium text-gray-900">Example Request:</h4>
                <code class="block bg-gray-800 text-green-400 p-2 rounded text-sm mt-2">
                    GET /api/users/me
                </code>
            </div>
        </div>
    </div>

    <!-- Service Types API -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4">Service Types API</h2>
        
        <div class="border-l-4 border-blue-500 pl-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">GET /api/service-types</h3>
            <p class="text-gray-600 mb-2">Retrieve all service types</p>
            
            <div class="bg-gray-50 p-3 rounded">
                <h4 class="font-medium text-gray-900">Example Request:</h4>
                <code class="block bg-gray-800 text-green-400 p-2 rounded text-sm mt-2">
                    GET /api/service-types
                </code>
            </div>
        </div>
    </div>

    <!-- Statuses API -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4">Statuses API</h2>
        
        <div class="border-l-4 border-blue-500 pl-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">GET /api/statuses</h3>
            <p class="text-gray-600 mb-2">Retrieve all service statuses</p>
            
            <div class="bg-gray-50 p-3 rounded">
                <h4 class="font-medium text-gray-900">Example Request:</h4>
                <code class="block bg-gray-800 text-green-400 p-2 rounded text-sm mt-2">
                    GET /api/statuses
                </code>
            </div>
        </div>
    </div>

    <!-- Response Formats -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4">Response Formats</h2>
        
        <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">Success Response</h3>
            <pre class="bg-gray-800 text-green-400 p-3 rounded text-sm overflow-x-auto"><code>{
    "success": true,
    "data": {
        "id": 123,
        "customer_name": "John Doe",
        "customer_phone": "+1234567890",
        "customer_email": "john@example.com",
        "service_type_id": 1,
        "status_id": 1,
        "service_team_id": 1,
        "created_at": "2024-01-01T10:00:00.000000Z",
        "updated_at": "2024-01-01T10:00:00.000000Z"
    },
    "message": "Service retrieved successfully"
}</code></pre>
        </div>

        <div class="mb-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">Error Response</h3>
            <pre class="bg-gray-800 text-red-400 p-3 rounded text-sm overflow-x-auto"><code>{
    "success": false,
    "error": "Validation failed",
    "message": "The given data was invalid.",
    "errors": {
        "customer_name": ["The customer name field is required."],
        "customer_phone": ["The customer phone field is required."]
    }
}</code></pre>
        </div>
    </div>

    <!-- Error Codes -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4">HTTP Status Codes</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Success Codes</h3>
                <ul class="space-y-2">
                    <li><code class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">200</code> - OK</li>
                    <li><code class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">201</code> - Created</li>
                    <li><code class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">204</code> - No Content</li>
                </ul>
            </div>
            
            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Error Codes</h3>
                <ul class="space-y-2">
                    <li><code class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">400</code> - Bad Request</li>
                    <li><code class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">401</code> - Unauthorized</li>
                    <li><code class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">403</code> - Forbidden</li>
                    <li><code class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">404</code> - Not Found</li>
                    <li><code class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">422</code> - Validation Error</li>
                    <li><code class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">500</code> - Internal Server Error</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
